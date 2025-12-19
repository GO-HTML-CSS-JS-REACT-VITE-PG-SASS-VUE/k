<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../config/auth.php';

$auth = new Auth();
$user = $auth->requireAdmin();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Получение списка курсов для админки
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = ($page - 1) * $limit;
        
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        $query = "SELECT SQL_CALC_FOUND_ROWS 
                    c.*,
                    cat.name as category_name,
                    u.full_name as instructor_name,
                    COUNT(DISTINCT e.id) as enrollments_count,
                    COUNT(DISTINCT r.id) as reviews_count
                  FROM courses c
                  LEFT JOIN categories cat ON c.category_id = cat.id
                  LEFT JOIN users u ON c.instructor_id = u.id
                  LEFT JOIN enrollments e ON c.id = e.course_id
                  LEFT JOIN reviews r ON c.id = r.course_id
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $query .= " AND (c.title LIKE :search OR c.description LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if ($category > 0) {
            $query .= " AND c.category_id = :category";
            $params[':category'] = $category;
        }
        
        if ($status === 'published') {
            $query .= " AND c.is_published = 1";
        } elseif ($status === 'draft') {
            $query .= " AND c.is_published = 0";
        }
        
        $query .= " GROUP BY c.id
                    ORDER BY c.created_at DESC
                    LIMIT :limit OFFSET :offset";
        
        $stmt = $db->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Общее количество
        $totalStmt = $db->query("SELECT FOUND_ROWS() as total");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Категории для фильтров
        $categoriesQuery = "SELECT id, name FROM categories ORDER BY name";
        $categoriesStmt = $db->query($categoriesQuery);
        $categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'courses' => $courses,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'categories' => $categories
            ]
        ]);
        break;
        
    case 'POST':
        // Создание нового курса
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['title', 'description', 'category_id', 'price', 'level'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => "Не заполнено поле: $field"]);
                exit;
            }
        }
        
        // Генерация slug
        $slug = generateSlug($data['title']);
        $counter = 1;
        $originalSlug = $slug;
        
        while (slugExists($db, $slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        $query = "INSERT INTO courses 
                  (title, slug, description, short_description, category_id, instructor_id, 
                   price, level, duration_hours, is_published, created_at)
                  VALUES (:title, :slug, :description, :short_description, :category_id, :instructor_id,
                          :price, :level, :duration_hours, :is_published, NOW())";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':short_description', $data['short_description'] ?? '');
        $stmt->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
        $stmt->bindParam(':instructor_id', $data['instructor_id'] ?? $user['id'], PDO::PARAM_INT);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':level', $data['level']);
        $stmt->bindParam(':duration_hours', $data['duration_hours'] ?? 0, PDO::PARAM_INT);
        $stmt->bindParam(':is_published', $data['is_published'] ?? 0, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            $course_id = $db->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Курс создан',
                'course_id' => $course_id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка при создании курса'
            ]);
        }
        break;
        
    case 'PUT':
        // Обновление курса
        parse_str(file_get_contents("php://input"), $putData);
        $course_id = isset($putData['id']) ? (int)$putData['id'] : 0;
        
        if (!$course_id) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID курса не указан']);
            exit;
        }
        
        $updates = [];
        $params = [':id' => $course_id];
        
        $fields = [
            'title', 'description', 'short_description', 'category_id',
            'instructor_id', 'price', 'discount_price', 'level',
            'duration_hours', 'is_published'
        ];
        
        foreach ($fields as $field) {
            if (isset($putData[$field])) {
                $updates[] = "$field = :$field";
                $params[":$field"] = $putData[$field];
            }
        }
        
        if (!empty($updates)) {
            $query = "UPDATE courses SET " . implode(', ', $updates) . 
                     " WHERE id = :id";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute($params)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Курс обновлен'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Ошибка при обновлении курса'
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
        
    case 'DELETE':
        // Удаление курса
        parse_str(file_get_contents("php://input"), $deleteData);
        $course_id = isset($deleteData['id']) ? (int)$deleteData['id'] : 0;
        
        if (!$course_id) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID курса не указан']);
            exit;
        }
        
        // Проверка наличия записей на курс
        $checkQuery = "SELECT COUNT(*) as count FROM enrollments WHERE course_id = :id";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':id', $course_id, PDO::PARAM_INT);
        $checkStmt->execute();
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => 'Нельзя удалить курс, на который есть записи'
            ]);
            exit;
        }
        
        $query = "DELETE FROM courses WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $course_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Курс удален'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка при удалении курса'
            ]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
}

// Вспомогательные функции
function generateSlug($title) {
    $slug = mb_strtolower($title, 'UTF-8');
    $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $slug);
    $slug = preg_replace('/[-\s]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function slugExists($db, $slug) {
    $query = "SELECT id FROM courses WHERE slug = :slug";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':slug', $slug);
    $stmt->execute();
    return $stmt->rowCount() > 0;
}
?>
