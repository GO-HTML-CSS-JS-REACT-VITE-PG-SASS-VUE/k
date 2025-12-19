<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../config/auth.php';

$auth = new Auth();
$user = $auth->validateToken();

if (!$user) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents('php://input'));
$course_id = isset($data->course_id) ? (int)$data->course_id : 0;

if (!$course_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID курса не указан']);
    exit;
}

// Проверка существования курса
$courseQuery = "SELECT id, price FROM courses WHERE id = :id AND is_published = 1";
$courseStmt = $db->prepare($courseQuery);
$courseStmt->bindParam(':id', $course_id, PDO::PARAM_INT);
$courseStmt->execute();

if ($courseStmt->rowCount() == 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Курс не найден']);
    exit;
}

$course = $courseStmt->fetch(PDO::FETCH_ASSOC);

// Проверка, записан ли уже пользователь
$checkQuery = "SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id";
$checkStmt = $db->prepare($checkQuery);
$checkStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
$checkStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
$checkStmt->execute();

if ($checkStmt->rowCount() > 0) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Вы уже записаны на этот курс']);
    exit;
}

// Если курс платный, создаем запись о платеже
if ($course['price'] > 0) {
    $paymentQuery = "INSERT INTO payments (user_id, course_id, amount, status, created_at) 
                     VALUES (:user_id, :course_id, :amount, 'pending', NOW())";
    $paymentStmt = $db->prepare($paymentQuery);
    $paymentStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
    $paymentStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
    $paymentStmt->bindParam(':amount', $course['price']);
    $paymentStmt->execute();
    
    $payment_id = $db->lastInsertId();
    
    // Здесь должна быть интеграция с платежной системой
    // Для демо просто меняем статус на completed
    $updatePayment = "UPDATE payments SET status = 'completed', transaction_id = :transaction_id 
                      WHERE id = :payment_id";
    $updateStmt = $db->prepare($updatePayment);
    $transaction_id = 'DEMO_' . time() . '_' . $payment_id;
    $updateStmt->bindParam(':transaction_id', $transaction_id);
    $updateStmt->bindParam(':payment_id', $payment_id, PDO::PARAM_INT);
    $updateStmt->execute();
}

// Запись пользователя на курс
$enrollQuery = "INSERT INTO enrollments (user_id, course_id, enrolled_at, progress_percent) 
                VALUES (:user_id, :course_id, NOW(), 0)";
$enrollStmt = $db->prepare($enrollQuery);
$enrollStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
$enrollStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);

if ($enrollStmt->execute()) {
    // Обновление счетчика студентов
    $updateCountQuery = "UPDATE courses SET total_students = total_students + 1 WHERE id = :course_id";
    $updateCountStmt = $db->prepare($updateCountQuery);
    $updateCountStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
    $updateCountStmt->execute();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Вы успешно записаны на курс'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при записи на курс'
    ]);
}
?>
