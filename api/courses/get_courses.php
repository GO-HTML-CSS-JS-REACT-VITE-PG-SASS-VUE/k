<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Параметры фильтрации
$category = isset($_GET['category']) ? $_GET['category'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

// Базовый запрос
$query = "SELECT 
            c.id, c.title, c.slug, c.description, c.short_description,
            c.price, c.discount_price, c.duration_hours, c.level,
            c.thumbnail, c.rating, c.total_students, c.total_lessons,
            cat.name as category_name,
            u.full_name as instructor_name
          FROM courses c
          LEFT JOIN categories cat ON c.category_id = cat.id
          LEFT JOIN users u ON c.instructor_id = u.id
          WHERE c.is_published = 1";

$params = [];

if ($category) {
    $query .= " AND c.category_id = :category";
    $params[':category'] = $category;
}

$query .= " ORDER BY c.created_at DESC LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($query);
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

if ($category) {
    $stmt->bindParam(':category', $category, PDO::PARAM_INT);
}

$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение общего количества
$countQuery = "SELECT COUNT(*) as total FROM courses WHERE is_published = 1";
if ($category) {
    $countQuery .= " AND category_id = :category";
}

$countStmt = $db->prepare($countQuery);
if ($category) {
    $countStmt->bindParam(':category', $category, PDO::PARAM_INT);
}
$countStmt->execute();
$total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

echo json_encode([
    'success' => true,
    'data' => [
        'courses' => $courses,
        'total' => $total,
        'limit' => $limit,
        'offset' => $offset
    ]
]);
?>
