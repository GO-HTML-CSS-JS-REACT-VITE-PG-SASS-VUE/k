<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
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

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Обновление прогресса урока
    $data = json_decode(file_get_contents('php://input'));
    
    if (!isset($data->lesson_id) || !isset($data->course_id) || !isset($data->progress)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неполные данные']);
        exit;
    }
    
    // Проверка существования прогресса
    $checkQuery = "SELECT id FROM lesson_progress 
                   WHERE user_id = :user_id AND lesson_id = :lesson_id";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
    $checkStmt->bindParam(':lesson_id', $data->lesson_id, PDO::PARAM_INT);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        // Обновление существующей записи
        $updateQuery = "UPDATE lesson_progress 
                        SET watched_percent = :progress,
                            is_completed = :is_completed,
                            last_watched = NOW(),
                            completed_at = CASE WHEN :is_completed = 1 THEN NOW() ELSE completed_at END
                        WHERE user_id = :user_id AND lesson_id = :lesson_id";
        
        $is_completed = $data->progress >= 90 ? 1 : 0;
        
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bindParam(':progress', $data->progress, PDO::PARAM_INT);
        $updateStmt->bindParam(':is_completed', $is_completed, PDO::PARAM_INT);
        $updateStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
        $updateStmt->bindParam(':lesson_id', $data->lesson_id, PDO::PARAM_INT);
    } else {
        // Создание новой записи
        $insertQuery = "INSERT INTO lesson_progress 
                        (user_id, lesson_id, course_id, watched_percent, is_completed, last_watched, completed_at)
                        VALUES (:user_id, :lesson_id, :course_id, :progress, :is_completed, NOW(), 
                                CASE WHEN :is_completed = 1 THEN NOW() ELSE NULL END)";
        
        $is_completed = $data->progress >= 90 ? 1 : 0;
        
        $updateStmt = $db->prepare($insertQuery);
        $updateStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
        $updateStmt->bindParam(':lesson_id', $data->lesson_id, PDO::PARAM_INT);
        $updateStmt->bindParam(':course_id', $data->course_id, PDO::PARAM_INT);
        $updateStmt->bindParam(':progress', $data->progress, PDO::PARAM_INT);
        $updateStmt->bindParam(':is_completed', $is_completed, PDO::PARAM_INT);
    }
    
    if ($updateStmt->execute()) {
        // Обновление общего прогресса по курсу
        $courseProgressQuery = "SELECT 
                                  ROUND(AVG(watched_percent), 0) as avg_progress,
                                  COUNT(CASE WHEN is_completed = 1 THEN 1 END) as completed_lessons,
                                  COUNT(*) as total_lessons
                                FROM lesson_progress 
                                WHERE user_id = :user_id AND course_id = :course_id";
        
        $progressStmt = $db->prepare($courseProgressQuery);
        $progressStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
        $progressStmt->bindParam(':course_id', $data->course_id, PDO::PARAM_INT);
        $progressStmt->execute();
        $courseProgress = $progressStmt->fetch(PDO::FETCH_ASSOC);
        
        // Обновление прогресса в записи на курс
        $enrollmentQuery = "UPDATE enrollments 
                            SET progress_percent = :progress,
                                last_accessed = NOW(),
                                completed_at = CASE WHEN :progress = 100 THEN NOW() ELSE completed_at END
                            WHERE user_id = :user_id AND course_id = :course_id";
        
        $enrollmentStmt = $db->prepare($enrollmentQuery);
        $enrollmentStmt->bindParam(':progress', $courseProgress['avg_progress'], PDO::PARAM_INT);
        $enrollmentStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
        $enrollmentStmt->bindParam(':course_id', $data->course_id, PDO::PARAM_INT);
        $enrollmentStmt->execute();
        
        // Проверка на выдачу сертификата
        if ($courseProgress['avg_progress'] >= 90) {
            $certCheckQuery = "SELECT id FROM certificates 
                               WHERE user_id = :user_id AND course_id = :course_id";
            $certCheckStmt = $db->prepare($certCheckQuery);
            $certCheckStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
            $certCheckStmt->bindParam(':course_id', $data->course_id, PDO::PARAM_INT);
            $certCheckStmt->execute();
            
            if ($certCheckStmt->rowCount() == 0) {
                // Генерация сертификата
                $certId = 'CERT-' . time() . '-' . $user['id'] . '-' . $data->course_id;
                $certUrl = '/uploads/certificates/' . $certId . '.pdf';
                
                $certQuery = "INSERT INTO certificates 
                              (user_id, course_id, certificate_url, certificate_id)
                              VALUES (:user_id, :course_id, :cert_url, :cert_id)";
                
                $certStmt = $db->prepare($certQuery);
                $certStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
                $certStmt->bindParam(':course_id', $data->course_id, PDO::PARAM_INT);
                $certStmt->bindParam(':cert_url', $certUrl);
                $certStmt->bindParam(':cert_id', $certId);
                $certStmt->execute();
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Прогресс обновлен',
            'data' => [
                'lesson_progress' => $data->progress,
                'course_progress' => $courseProgress['avg_progress'],
                'completed_lessons' => $courseProgress['completed_lessons'],
                'total_lessons' => $courseProgress['total_lessons']
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Ошибка при обновлении прогресса'
        ]);
    }
} elseif ($method === 'GET') {
    // Получение прогресса по курсу
    $course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
    
    if (!$course_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID курса не указан']);
        exit;
    }
    
    $query = "SELECT 
                lp.lesson_id,
                l.title as lesson_title,
                lp.watched_percent,
                lp.is_completed,
                lp.last_watched,
                lp.completed_at
              FROM lesson_progress lp
              JOIN lessons l ON lp.lesson_id = l.id
              WHERE lp.user_id = :user_id AND lp.course_id = :course_id
              ORDER BY l.sort_order";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
    $stmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
    $stmt->execute();
    
    $progress = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Общий прогресс по курсу
    $totalQuery = "SELECT progress_percent, last_accessed, completed_at 
                   FROM enrollments 
                   WHERE user_id = :user_id AND course_id = :course_id";
    
    $totalStmt = $db->prepare($totalQuery);
    $totalStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
    $totalStmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
    $totalStmt->execute();
    $totalProgress = $totalStmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'lessons' => $progress,
            'total_progress' => $totalProgress
        ]
    ]);
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
}
?>
