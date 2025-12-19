<?php
// Основной конфигурационный файл
define('SITE_NAME', 'IT Academy');
define('SITE_URL', 'http://localhost/online-courses-platform');
define('ADMIN_EMAIL', 'admin@itacademy.ru');

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'online_courses');
define('DB_USER', 'root');
define('DB_PASS', 'root');

// Режим отладки
define('DEBUG_MODE', true);

// Автозагрузка классов
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/../api/config/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Начало сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Настройки безопасности


// Обработка ошибок
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Функция для защиты от XSS
function sanitize($input) {
    if (is_array($input)) {
        foreach($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
    } else {
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
    return $input;
}

// Функция для проверки email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Функция для редиректа
function redirect($url) {
    header("Location: $url");
    exit();
}

// Функция для генерации CSRF токена
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Функция для проверки CSRF токена
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
