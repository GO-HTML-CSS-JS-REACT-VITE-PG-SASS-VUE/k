<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$course_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID курса не указан']);
    exit;
}

// Получение информации о курсе
$query = "SELECT 
            c.*,
            cat.name as category_name,
            u.full_name as instructor_name,
            u.email as instructor_email
          FROM courses c
          LEFT JOIN categories cat ON c.category_id = cat.id
          LEFT JOIN users u ON c.instructor_id = u.id
          WHERE c.id = :id AND c.is_published = 1";

$stmt = $db->prepare($query);
$stmt->bindParam(':id', $course_id, PDO::PARAM_INT);
$stmt->execute();

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Курс не найден']);
    exit;
}

// Получение уроков курса
$lessonsQuery = "SELECT * FROM lessons WHERE course_id = :course_id ORDER BY sort_order";
$lessonsStmt = $db->prepare($lessonsQuery);
$lessonsStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
$lessonsStmt->execute();
$lessons = $lessonsStmt->fetchAll(PDO::FETCH_ASSOC);

// Получение отзывов
$reviewsQuery = "SELECT r.*, u.full_name as user_name 
                 FROM reviews r 
                 LEFT JOIN users u ON r.user_id = u.id 
                 WHERE r.course_id = :course_id 
                 ORDER BY r.created_at DESC 
                 LIMIT 10";
$reviewsStmt = $db->prepare($reviewsQuery);
$reviewsStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
$reviewsStmt->execute();
$reviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'course' => $course,
        'lessons' => $lessons,
        'reviews' => $reviews
    ]
]);
?>
