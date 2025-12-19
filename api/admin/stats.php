<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';
require_once '../config/auth.php';

$auth = new Auth();
$user = $auth->validateToken();

if (!$user || $user['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Общая статистика
$stats = [];

// Количество пользователей
$usersQuery = "SELECT 
                COUNT(*) as total_users,
                COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_users_30d,
                COUNT(CASE WHEN role = 'admin' THEN 1 END) as admin_count,
                COUNT(CASE WHEN role = 'instructor' THEN 1 END) as instructor_count,
                COUNT(CASE WHEN role = 'student' THEN 1 END) as student_count
              FROM users 
              WHERE status = 'active'";
$usersStmt = $db->query($usersQuery);
$stats['users'] = $usersStmt->fetch(PDO::FETCH_ASSOC);

// Статистика курсов
$coursesQuery = "SELECT 
                  COUNT(*) as total_courses,
                  COUNT(CASE WHEN is_published = 1 THEN 1 END) as published_courses,
                  COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_courses_30d,
                  ROUND(AVG(rating), 2) as avg_rating,
                  SUM(total_students) as total_students_all
                FROM courses";
$coursesStmt = $db->query($coursesQuery);
$stats['courses'] = $coursesStmt->fetch(PDO::FETCH_ASSOC);

// Статистика записей на курсы
$enrollmentsQuery = "SELECT 
                       COUNT(*) as total_enrollments,
                       COUNT(CASE WHEN enrolled_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_enrollments_30d,
                       COUNT(CASE WHEN progress_percent = 100 THEN 1 END) as completed_enrollments,
                       ROUND(AVG(progress_percent), 2) as avg_progress
                     FROM enrollments";
$enrollmentsStmt = $db->query($enrollmentsQuery);
$stats['enrollments'] = $enrollmentsStmt->fetch(PDO::FETCH_ASSOC);

// Финансовая статистика
$revenueQuery = "SELECT 
                   SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as total_revenue,
                   SUM(CASE WHEN status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN amount ELSE 0 END) as revenue_30d,
                   COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_payments,
                   COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_payments
                 FROM payments";
$revenueStmt = $db->query($revenueQuery);
$stats['revenue'] = $revenueStmt->fetch(PDO::FETCH_ASSOC);

// Статистика по категориям
$categoriesQuery = "SELECT 
                      c.name as category,
                      COUNT(DISTINCT cr.id) as course_count,
                      COUNT(DISTINCT e.id) as enrollment_count,
                      COALESCE(SUM(p.amount), 0) as revenue
                    FROM categories c
                    LEFT JOIN courses cr ON c.id = cr.category_id
                    LEFT JOIN enrollments e ON cr.id = e.course_id
                    LEFT JOIN payments p ON cr.id = p.course_id AND p.status = 'completed'
                    GROUP BY c.id
                    ORDER BY revenue DESC";
$categoriesStmt = $db->query($categoriesQuery);
$stats['categories'] = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

// Активность пользователей (последние 7 дней)
$activityQuery = "SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as count,
                    'user' as type
                  FROM users
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                  GROUP BY DATE(created_at)
                  
                  UNION ALL
                  
                  SELECT 
                    DATE(enrolled_at) as date,
                    COUNT(*) as count,
                    'enrollment' as type
                  FROM enrollments
                  WHERE enrolled_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                  GROUP BY DATE(enrolled_at)
                  
                  UNION ALL
                  
                  SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as count,
                    'payment' as type
                  FROM payments
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                    AND status = 'completed'
                  GROUP BY DATE(created_at)
                  
                  ORDER BY date DESC";
$activityStmt = $db->query($activityQuery);
$stats['activity'] = $activityStmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => $stats
]);
?>
