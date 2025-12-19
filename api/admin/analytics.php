<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../config/auth.php';

$auth = new Auth();
$user = $auth->requireAdmin();

$database = new Database();
$db = $database->getConnection();

$period = isset($_GET['period']) ? $_GET['period'] : 'month'; // day, week, month, year

// Определяем период
switch ($period) {
    case 'day':
        $interval = '1 DAY';
        $date_format = '%H:00';
        $group_by = 'HOUR(created_at)';
        break;
    case 'week':
        $interval = '7 DAY';
        $date_format = '%Y-%m-%d';
        $group_by = 'DATE(created_at)';
        break;
    case 'year':
        $interval = '1 YEAR';
        $date_format = '%Y-%m';
        $group_by = 'MONTH(created_at)';
        break;
    default: // month
        $interval = '30 DAY';
        $date_format = '%Y-%m-%d';
        $group_by = 'DATE(created_at)';
        break;
}

// Статистика пользователей
$usersQuery = "SELECT 
                DATE_FORMAT(created_at, '$date_format') as date,
                COUNT(*) as new_users
              FROM users 
              WHERE created_at >= DATE_SUB(NOW(), INTERVAL $interval)
              GROUP BY $group_by
              ORDER BY date";

$usersStmt = $db->query($usersQuery);
$usersStats = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

// Статистика курсов
$coursesQuery = "SELECT 
                  DATE_FORMAT(created_at, '$date_format') as date,
                  COUNT(*) as new_courses
                FROM courses 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL $interval)
                GROUP BY $group_by
                ORDER BY date";

$coursesStmt = $db->query($coursesQuery);
$coursesStats = $coursesStmt->fetchAll(PDO::FETCH_ASSOC);

// Статистика записей на курсы
$enrollmentsQuery = "SELECT 
                      DATE_FORMAT(enrolled_at, '$date_format') as date,
                      COUNT(*) as new_enrollments,
                      SUM(CASE WHEN progress_percent = 100 THEN 1 ELSE 0 END) as completed_enrollments
                    FROM enrollments 
                    WHERE enrolled_at >= DATE_SUB(NOW(), INTERVAL $interval)
                    GROUP BY $group_by
                    ORDER BY date";

$enrollmentsStmt = $db->query($enrollmentsQuery);
$enrollmentsStats = $enrollmentsStmt->fetchAll(PDO::FETCH_ASSOC);

// Финансовая статистика
$revenueQuery = "SELECT 
                  DATE_FORMAT(created_at, '$date_format') as date,
                  SUM(amount) as revenue,
                  COUNT(*) as transactions
                FROM payments 
                WHERE status = 'completed' 
                  AND created_at >= DATE_SUB(NOW(), INTERVAL $interval)
                GROUP BY $group_by
                ORDER BY date";

$revenueStmt = $db->query($revenueQuery);
$revenueStats = $revenueStmt->fetchAll(PDO::FETCH_ASSOC);

// Топ курсов
$topCoursesQuery = "SELECT 
                      c.id,
                      c.title,
                      c.thumbnail,
                      COUNT(e.id) as enrollments_count,
                      ROUND(AVG(e.progress_percent), 2) as avg_progress,
                      ROUND(AVG(r.rating), 2) as avg_rating,
                      COUNT(r.id) as reviews_count,
                      SUM(p.amount) as revenue
                    FROM courses c
                    LEFT JOIN enrollments e ON c.id = e.course_id
                    LEFT JOIN reviews r ON c.id = r.course_id
                    LEFT JOIN payments p ON c.id = p.course_id AND p.status = 'completed'
                    WHERE c.is_published = 1
                    GROUP BY c.id
                    ORDER BY enrollments_count DESC
                    LIMIT 10";

$topCoursesStmt = $db->query($topCoursesQuery);
$topCourses = $topCoursesStmt->fetchAll(PDO::FETCH_ASSOC);

// Топ пользователей (по активности)
$topUsersQuery = "SELECT 
                    u.id,
                    u.full_name,
                    u.email,
                    COUNT(DISTINCT e.course_id) as courses_count,
                    COUNT(DISTINCT lp.lesson_id) as lessons_completed,
                    SUM(p.amount) as total_spent
                  FROM users u
                  LEFT JOIN enrollments e ON u.id = e.user_id
                  LEFT JOIN lesson_progress lp ON u.id = lp.user_id AND lp.is_completed = 1
                  LEFT JOIN payments p ON u.id = p.user_id AND p.status = 'completed'
                  WHERE u.role = 'student' AND u.status = 'active'
                  GROUP BY u.id
                  ORDER BY courses_count DESC, lessons_completed DESC
                  LIMIT 10";

$topUsersStmt = $db->query($topUsersQuery);
$topUsers = $topUsersStmt->fetchAll(PDO::FETCH_ASSOC);

// География пользователей (если есть данные о стране/городе)
$geoQuery = "SELECT 
               COUNT(*) as user_count,
               'Russia' as country
             FROM users 
             WHERE status = 'active'
             GROUP BY country";

$geoStmt = $db->query($geoQuery);
$geoStats = $geoStmt->fetchAll(PDO::FETCH_ASSOC);

// Средние показатели
$averagesQuery = "SELECT 
                    ROUND(AVG(e.progress_percent), 2) as avg_course_progress,
                    ROUND(AVG(r.rating), 2) as avg_course_rating,
                    ROUND(AVG(TIMESTAMPDIFF(DAY, e.enrolled_at, e.completed_at)), 2) as avg_completion_days
                  FROM enrollments e
                  LEFT JOIN reviews r ON e.course_id = r.course_id AND e.user_id = r.user_id
                  WHERE e.progress_percent = 100";

$averagesStmt = $db->query($averagesQuery);
$averages = $averagesStmt->fetch(PDO::FETCH_ASSOC);

// Сводка
$summary = [
    'total_users' => count($usersStats) > 0 ? array_sum(array_column($usersStats, 'new_users')) : 0,
    'total_courses' => count($coursesStats) > 0 ? array_sum(array_column($coursesStats, 'new_courses')) : 0,
    'total_enrollments' => count($enrollmentsStats) > 0 ? array_sum(array_column($enrollmentsStats, 'new_enrollments')) : 0,
    'total_revenue' => count($revenueStats) > 0 ? array_sum(array_column($revenueStats, 'revenue')) : 0,
    'completion_rate' => count($enrollmentsStats) > 0 ? 
        (array_sum(array_column($enrollmentsStats, 'completed_enrollments')) / 
         array_sum(array_column($enrollmentsStats, 'new_enrollments')) * 100) : 0
];

echo json_encode([
    'success' => true,
    'data' => [
        'period' => $period,
        'summary' => $summary,
        'users' => $usersStats,
        'courses' => $coursesStats,
        'enrollments' => $enrollmentsStats,
        'revenue' => $revenueStats,
        'top_courses' => $topCourses,
        'top_users' => $topUsers,
        'geo_stats' => $geoStats,
        'averages' => $averages
    ]
]);
?>
