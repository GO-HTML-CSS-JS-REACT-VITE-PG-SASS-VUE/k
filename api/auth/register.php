<?php
// ВСЕГДА включаем заголовки в самом начале
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Обработка preflight OPTIONS запроса
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Включаем вывод ВСЕХ ошибок
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Функция для записи логов
function logMessage($message) {
    $logFile = __DIR__ . '/debug.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Записываем что пришло
logMessage("=== НОВЫЙ ЗАПРОС НА РЕГИСТРАЦИЮ ===");
logMessage("Метод: " . $_SERVER['REQUEST_METHOD']);
logMessage("IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

// Получаем RAW данные
$rawInput = file_get_contents('php://input');
logMessage("RAW данные: " . $rawInput);

// Пробуем получить данные ВСЕМИ способами
$data = [];

// 1. Пробуем JSON
if (!empty($rawInput)) {
    $jsonData = json_decode($rawInput, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        $data = $jsonData;
        logMessage("Данные из JSON получены");
    }
}

// 2. Если JSON не получился, пробуем POST
if (empty($data) && !empty($_POST)) {
    $data = $_POST;
    logMessage("Данные из POST получены");
}

// 3. Если всё еще пусто, пробуем GET (только для теста!)
if (empty($data) && !empty($_GET) && isset($_GET['test'])) {
    $data = $_GET;
    logMessage("Данные из GET получены (тестовый режим)");
}

logMessage("Обработанные данные: " . print_r($data, true));

// Проверяем наличие данных
if (empty($data)) {
    logMessage("ОШИБКА: Нет данных в запросе");
    echo json_encode([
        'success' => false,
        'message' => 'Нет данных. Отправьте JSON или форму.',
        'debug' => [
            'raw_input_length' => strlen($rawInput),
            'has_post' => !empty($_POST),
            'has_get' => !empty($_GET),
            'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'не указан'
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Извлекаем поля
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

logMessage("Извлеченные поля: name='$name', email='$email', password=" . (empty($password) ? 'пусто' : 'есть'));

// Проверяем обязательные поля
if (empty($name) || empty($email) || empty($password)) {
    logMessage("ОШИБКА: Не все поля заполнены");
    echo json_encode([
        'success' => false,
        'message' => 'Заполните все поля: имя, email и пароль',
        'received_fields' => [
            'name' => !empty($name) ? 'есть' : 'нет',
            'email' => !empty($email) ? 'есть' : 'нет',
            'password' => !empty($password) ? 'есть' : 'нет'
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Проверяем email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    logMessage("ОШИБКА: Неверный email формат");
    echo json_encode([
        'success' => false,
        'message' => 'Неверный формат email'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Проверяем пароль
if (strlen($password) < 6) {
    logMessage("ОШИБКА: Слишком короткий пароль");
    echo json_encode([
        'success' => false,
        'message' => 'Пароль должен быть не менее 6 символов'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// ПОДКЛЮЧЕНИЕ К БАЗЕ ДАННЫХ
logMessage("Попытка подключения к БД...");

try {
    // Настройки подключения - УКАЖИТЕ СВОИ!
    $host = "localhost";
    $dbname = "online_courses";
    $username = "root";
    $password_db = "root"; // укажите ваш пароль
    
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password_db
    );
    
    // Настройки PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    logMessage("✅ Подключение к БД успешно");
    
} catch (PDOException $e) {
    $errorMessage = "Ошибка подключения к БД: " . $e->getMessage();
    logMessage($errorMessage);
    
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка подключения к базе данных',
        'error' => $e->getMessage(),
        'hint' => 'Проверьте настройки подключения в файле register.php'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// РЕГИСТРАЦИЯ ПОЛЬЗОВАТЕЛЯ
try {
    // 1. Проверяем, существует ли пользователь
    logMessage("Проверка существования пользователя с email: $email");
    
    $checkQuery = "SELECT id FROM users WHERE email = :email";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':email', $email);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        logMessage("❌ Пользователь с email $email уже существует");
        echo json_encode([
            'success' => false,
            'message' => 'Пользователь с таким email уже зарегистрирован'
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    logMessage("✅ Пользователь с email $email не найден, можно регистрировать");
    
    // 2. Хешируем пароль
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    logMessage("Пароль захэширован");
    
    // 3. Создаем пользователя
    $insertQuery = "INSERT INTO users (email, password, full_name, role, created_at, status) 
                    VALUES (:email, :password, :name, 'student', NOW(), 'active')";
    
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bindParam(':email', $email);
    $insertStmt->bindParam(':password', $hashedPassword);
    $insertStmt->bindParam(':name', $name);
    
    if ($insertStmt->execute()) {
        $userId = $conn->lastInsertId();
        logMessage("✅ Пользователь создан, ID: $userId");
        
        // 4. Создаем сессию
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = 'student';
        $_SESSION['logged_in'] = true;
        
        // 5. Генерируем токен
        $token = bin2hex(random_bytes(32));
        $_SESSION['token'] = $token;
        
        logMessage("✅ Сессия создана для пользователя ID: $userId");
        
        // 6. Возвращаем успешный ответ
        echo json_encode([
            'success' => true,
            'message' => 'Регистрация успешно завершена!',
            'user' => [
                'id' => $userId,
                'name' => $name,
                'email' => $email,
                'role' => 'student'
            ],
            'token' => $token,
            'session_id' => session_id()
        ], JSON_UNESCAPED_UNICODE);
        
    } else {
        throw new Exception("Не удалось выполнить INSERT запрос");
    }
    
} catch (PDOException $e) {
    $errorMessage = "Ошибка при регистрации: " . $e->getMessage();
    logMessage($errorMessage);
    
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при регистрации в базе данных',
        'error' => $e->getMessage(),
        'error_code' => $e->getCode()
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    logMessage("Общая ошибка: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Произошла ошибка: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

logMessage("=== ЗАПРОС ОБРАБОТАН ===");
?>