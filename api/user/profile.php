<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT');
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

switch ($method) {
    case 'GET':
        // Получение профиля пользователя
        $query = "SELECT id, email, full_name, role, avatar, phone, created_at, last_login 
                  FROM users WHERE id = :user_id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
        $stmt->execute();
        
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($profile) {
            // Получение статистики пользователя
            $statsQuery = "SELECT 
                            COUNT(DISTINCT e.course_id) as total_courses,
                            COUNT(DISTINCT lp.lesson_id) as total_lessons,
                            COUNT(DISTINCT CASE WHEN lp.is_completed = 1 THEN lp.lesson_id END) as completed_lessons,
                            ROUND(AVG(e.progress_percent), 2) as avg_progress,
                            COUNT(DISTINCT c.id) as total_certificates
                          FROM users u
                          LEFT JOIN enrollments e ON u.id = e.user_id
                          LEFT JOIN lesson_progress lp ON u.id = lp.user_id
                          LEFT JOIN certificates c ON u.id = c.user_id
                          WHERE u.id = :user_id";
            
            $statsStmt = $db->prepare($statsQuery);
            $statsStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
            $statsStmt->execute();
            $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
            
            // Получение последних активных курсов
            $coursesQuery = "SELECT 
                                c.id, c.title, c.thumbnail, 
                                e.progress_percent, e.last_accessed
                              FROM enrollments e
                              JOIN courses c ON e.course_id = c.id
                              WHERE e.user_id = :user_id
                              ORDER BY e.last_accessed DESC
                              LIMIT 5";
            
            $coursesStmt = $db->prepare($coursesQuery);
            $coursesStmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
            $coursesStmt->execute();
            $courses = $coursesStmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'profile' => $profile,
                    'stats' => $stats,
                    'courses' => $courses
                ]
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Профиль не найден']);
        }
        break;
        
    case 'PUT':
        // Обновление профиля
        $data = json_decode(file_get_contents('php://input'), true);
        
        $updates = [];
        $params = [':id' => $user['id']];
        
        if (isset($data['full_name'])) {
            $updates[] = 'full_name = :full_name';
            $params[':full_name'] = $data['full_name'];
        }
        
        if (isset($data['phone'])) {
            $updates[] = 'phone = :phone';
            $params[':phone'] = $data['phone'];
        }
        
        if (isset($data['avatar'])) {
            $updates[] = 'avatar = :avatar';
            $params[':avatar'] = $data['avatar'];
        }
        
        if (!empty($updates)) {
            $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute($params)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Профиль обновлен'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Ошибка при обновлении профиля'
                ]);
            }
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Нет данных для обновления'
            ]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
}
?>
