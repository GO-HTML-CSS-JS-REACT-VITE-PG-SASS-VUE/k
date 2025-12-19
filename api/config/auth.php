<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function login($data) {
        // Проверяем наличие обязательных полей
        if (empty($data['email']) || empty($data['password'])) {
            return ['success' => false, 'message' => 'Неполные данные'];
        }
        
        $email = sanitize($data['email']);
        $password = $data['password'];
        
        $query = "SELECT id, email, password, full_name, role FROM users 
                  WHERE email = ? AND status = 'active'";
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                if (password_verify($password, $user['password'])) {
                    // Обновляем время последнего входа
                    $updateQuery = "UPDATE users SET last_login = NOW() WHERE id = ?";
                    $updateStmt = $this->db->prepare($updateQuery);
                    $updateStmt->execute([$user['id']]);
                    
                    // Создаем сессию
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    return [
                        'success' => true,
                        'message' => 'Успешный вход',
                        'user' => [
                            'id' => $user['id'],
                            'email' => $user['email'],
                            'name' => $user['full_name'],
                            'role' => $user['role']
                        ]
                    ];
                }
            }
            
            return ['success' => false, 'message' => 'Неверный email или пароль'];
            
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Ошибка сервера'];
        }
    }
    
    public function register($data) {
        // Проверяем обязательные поля
        $required = ['email', 'password', 'name'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => 'Неполные данные'];
            }
        }
        
        $email = sanitize($data['email']);
        $password = $data['password'];
        $name = sanitize($data['name']);
        
        // Проверяем email
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => 'Неверный формат email'];
        }
        
        // Проверяем длину пароля
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Пароль должен содержать не менее 6 символов'];
        }
        
        // Проверяем существование пользователя
        $checkQuery = "SELECT id FROM users WHERE email = ?";
        $checkStmt = $this->db->prepare($checkQuery);
        $checkStmt->execute([$email]);
        
        if ($checkStmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $query = "INSERT INTO users (email, password, full_name, role, created_at) 
                      VALUES (?, ?, ?, 'student', NOW()) 
                      RETURNING id, email, full_name, role";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$email, $hashed_password, $name]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                // Создаем сессию
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                
                return [
                    'success' => true,
                    'message' => 'Регистрация успешна',
                    'user' => [
                        'id' => $user['id'],
                        'email' => $user['email'],
                        'name' => $user['full_name'],
                        'role' => $user['role']
                    ]
                ];
            }
            
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Ошибка при регистрации'];
        }
        
        return ['success' => false, 'message' => 'Ошибка при регистрации'];
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Вы вышли из системы'];
    }
    
    public function validateToken() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            return false;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role']
        ];
    }
    
    public function requireAuth() {
        $user = $this->validateToken();
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
            exit();
        }
        
        return $user;
    }
    
    public function requireAdmin() {
        $user = $this->requireAuth();
        
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
            exit();
        }
        
        return $user;
    }
}

// Создаем отдельные файлы для обработки запросов

// 1. login.php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';
require_once 'auth.php';

// Получаем данные
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($input)) {
        echo json_encode(['success' => false, 'message' => 'Нет данных']);
        exit();
    }
    
    $auth = new Auth();
    $result = $auth->login($input);
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
}

// 2. register.php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';
require_once 'auth.php';

$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($input)) {
        echo json_encode(['success' => false, 'message' => 'Нет данных']);
        exit();
    }
    
    $auth = new Auth();
    $result = $auth->register($input);
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
}

// 3. validate.php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';
require_once 'auth.php';

$auth = new Auth();
$user = $auth->validateToken();

if ($user) {
    echo json_encode([
        'success' => true,
        'user' => $user
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Требуется авторизация'
    ], JSON_UNESCAPED_UNICODE);
}

// 4. logout.php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';
require_once 'auth.php';

$auth = new Auth();
$result = $auth->logout();

echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>