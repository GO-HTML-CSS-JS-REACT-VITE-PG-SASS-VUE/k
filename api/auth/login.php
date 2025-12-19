<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Обработка preflight запросов
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Включаем вывод ошибок для отладки
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Простой способ найти config/database.php
$configPath = __DIR__ . '/../config/database.php';
if (!file_exists($configPath)) {
    $configPath = __DIR__ . '/config/database.php';
}

if (!file_exists($configPath)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Файл конфигурации не найден',
        'path' => $configPath
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

require_once $configPath;

// Подключение к базе данных
try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка подключения к базе данных: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Получаем данные разными способами
$email = null;
$password = null;

// Способ 1: Из JSON
$rawInput = file_get_contents('php://input');
if (!empty($rawInput)) {
    $data = json_decode($rawInput, true);
    if ($data) {
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
    }
}

// Способ 2: Из обычного POST (если JSON не пришел)
if (empty($email) || empty($password)) {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;
}

// Способ 3: Из GET (для тестирования)
if (empty($email) || empty($password)) {
    $email = $_GET['email'] ?? null;
    $password = $_GET['password'] ?? null;
}

// Для отладки - логируем что получили
error_log("Login attempt - Email: " . ($email ?: 'empty') . ", Password: " . ($password ? 'set' : 'empty'));

// Проверка данных
if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Неполные данные. Требуется email и пароль.',
        'debug' => [
            'email_received' => !empty($email),
            'password_received' => !empty($password),
            'request_method' => $_SERVER['REQUEST_METHOD'],
            'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set'
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Поиск пользователя по email
try {
    $query = "SELECT id, email, password, full_name, role FROM users WHERE email = :email AND status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Проверка пароля
        if (password_verify($password, $user['password'])) {
            // Обновление времени последнего входа
            $updateQuery = "UPDATE users SET last_login = NOW() WHERE id = :id";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(':id', $user['id']);
            $updateStmt->execute();
            
            // Старт сессии
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            
            // Генерация токена
            $token = bin2hex(random_bytes(32));
            $_SESSION['token'] = $token;
            
            // Ответ
            echo json_encode([
                'success' => true,
                'message' => 'Успешный вход',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ],
                'token' => $token
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Неверный пароль'
            ], JSON_UNESCAPED_UNICODE);
        }
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Пользователь не найден или неактивен'
        ], JSON_UNESCAPED_UNICODE);
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка базы данных',
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>