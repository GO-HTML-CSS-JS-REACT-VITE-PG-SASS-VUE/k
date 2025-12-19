<?php
class Database {
    private $host = "localhost";
    private $db_name = "online_courses";
    private $username = "root";
    private $password = "root";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            if (defined('DEV_MODE') && DEV_MODE) {
                die("Connection error: " . $exception->getMessage());
            } else {
                die("Database connection error. Please try again later.");
            }
        }

        return $this->conn;
    }

    public function executeQuery($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            error_log("Query error: " . $e->getMessage() . " SQL: " . $sql);
            return false;
        }
    }

    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }
}

class UserManager {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function register($email, $password, $full_name) {
        $checkQuery = "SELECT id FROM users WHERE email = ?";
        $checkStmt = $this->db->prepare($checkQuery);
        $checkStmt->execute([$email]);

        if ($checkStmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (email, password, full_name, role, created_at) 
                  VALUES (?, ?, ?, 'student', NOW())";
        
        $stmt = $this->db->prepare($query);
        $success = $stmt->execute([$email, $hashed_password, $full_name]);

        if ($success) {
            return ['success' => true, 'user_id' => $this->db->lastInsertId()];
        } else {
            return ['success' => false, 'message' => 'Ошибка при регистрации'];
        }
    }

    public function login($email, $password) {
        $query = "SELECT id, email, password, full_name, role FROM users 
                  WHERE email = ? AND status = 'active'";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            
            if (password_verify($password, $user['password'])) {
                $updateQuery = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $updateStmt = $this->db->prepare($updateQuery);
                $updateStmt->execute([$user['id']]);
                
                return [
                    'success' => true,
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
    }

    public function getUserStats($user_id) {
        $stats = [
            'total_courses' => 0,
            'active_courses' => 0,
            'completed_courses' => 0,
            'total_lessons' => 0,
            'completed_lessons' => 0,
            'average_progress' => 0
        ];

        $query = "SELECT 
                    COUNT(*) as total_courses,
                    SUM(CASE WHEN progress_percent = 100 THEN 1 ELSE 0 END) as completed_courses,
                    AVG(progress_percent) as avg_progress
                  FROM enrollments 
                  WHERE user_id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);
        $courseStats = $stmt->fetch();
        
        if ($courseStats) {
            $stats['total_courses'] = $courseStats['total_courses'];
            $stats['completed_courses'] = $courseStats['completed_courses'];
            $stats['average_progress'] = round($courseStats['avg_progress'] ?? 0);
        }

        $query = "SELECT 
                    COUNT(*) as total_lessons,
                    SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) as completed_lessons
                  FROM lesson_progress 
                  WHERE user_id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);
        $lessonStats = $stmt->fetch();
        
        if ($lessonStats) {
            $stats['total_lessons'] = $lessonStats['total_lessons'];
            $stats['completed_lessons'] = $lessonStats['completed_lessons'];
        }

        return $stats;
    }
}

class CourseManager {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getCourses($filters = []) {
        $sql = "SELECT c.*, cat.name as category_name, u.full_name as instructor_name
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN users u ON c.instructor_id = u.id
                WHERE c.is_published = 1";
        
        $params = [];
        
        if (!empty($filters['category'])) {
            $sql .= " AND c.category_id = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['level'])) {
            $sql .= " AND c.level = ?";
            $params[] = $filters['level'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = (int)$filters['limit'];
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }

    public function enrollUser($user_id, $course_id) {
        $checkQuery = "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?";
        $checkStmt = $this->db->prepare($checkQuery);
        $checkStmt->execute([$user_id, $course_id]);
        
        if ($checkStmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Вы уже записаны на этот курс'];
        }
        
        $query = "INSERT INTO enrollments (user_id, course_id, enrolled_at, progress_percent) 
                  VALUES (?, ?, NOW(), 0)";
        
        $stmt = $this->db->prepare($query);
        $success = $stmt->execute([$user_id, $course_id]);
        
        if ($success) {
            $updateQuery = "UPDATE courses SET total_students = total_students + 1 WHERE id = ?";
            $updateStmt = $this->db->prepare($updateQuery);
            $updateStmt->execute([$course_id]);
            
            return ['success' => true, 'message' => 'Вы успешно записались на курс'];
        } else {
            return ['success' => false, 'message' => 'Ошибка при записи на курс'];
        }
    }

    public function updateProgress($user_id, $course_id, $progress) {
        $query = "UPDATE enrollments 
                  SET progress_percent = ?, 
                      last_accessed = NOW(),
                      completed_at = CASE WHEN ? = 100 THEN NOW() ELSE completed_at END
                  WHERE user_id = ? AND course_id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$progress, $progress, $user_id, $course_id]);
    }
}

class AdminStats {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getDashboardStats() {
        $stats = [];
        
        $query = "SELECT COUNT(*) as total_users FROM users WHERE status = 'active'";
        $stmt = $this->db->query($query);
        $stats['total_users'] = $stmt->fetch()['total_users'];
        
        $query = "SELECT COUNT(*) as new_users FROM users 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $this->db->query($query);
        $stats['new_users'] = $stmt->fetch()['new_users'];
        
        $query = "SELECT COUNT(*) as total_courses FROM courses WHERE is_published = 1";
        $stmt = $this->db->query($query);
        $stats['total_courses'] = $stmt->fetch()['total_courses'];
        
        $query = "SELECT COUNT(*) as total_enrollments FROM enrollments";
        $stmt = $this->db->query($query);
        $stats['total_enrollments'] = $stmt->fetch()['total_enrollments'];
        
        $query = "SELECT COUNT(DISTINCT user_id) as active_students 
                  FROM enrollments 
                  WHERE last_accessed >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $this->db->query($query);
        $stats['active_students'] = $stmt->fetch()['active_students'];
        
        $query = "SELECT SUM(amount) as total_revenue FROM payments WHERE status = 'completed'";
        $stmt = $this->db->query($query);
        $stats['total_revenue'] = $stmt->fetch()['total_revenue'] ?? 0;
        
        $query = "SELECT SUM(amount) as monthly_revenue FROM payments 
                  WHERE status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $this->db->query($query);
        $stats['monthly_revenue'] = $stmt->fetch()['monthly_revenue'] ?? 0;
        
        $query = "SELECT 
                    ROUND(AVG(CASE WHEN progress_percent = 100 THEN 1 ELSE 0 END) * 100, 2) as completion_rate
                  FROM enrollments";
        $stmt = $this->db->query($query);
        $stats['completion_rate'] = $stmt->fetch()['completion_rate'] ?? 0;
        
        $query = "SELECT ROUND(AVG(rating), 2) as avg_rating FROM reviews";
        $stmt = $this->db->query($query);
        $stats['avg_rating'] = $stmt->fetch()['avg_rating'] ?? 0;
        
        return $stats;
    }

    public function getCategoryStats() {
        $query = "SELECT 
                    c.name as category,
                    COUNT(DISTINCT cr.id) as course_count,
                    COUNT(DISTINCT e.id) as student_count,
                    ROUND(AVG(e.progress_percent), 2) as avg_progress
                  FROM categories c
                  LEFT JOIN courses cr ON c.id = cr.category_id AND cr.is_published = 1
                  LEFT JOIN enrollments e ON cr.id = e.course_id
                  GROUP BY c.id
                  ORDER BY student_count DESC";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }

    public function getRevenueTrend($period = 'month') {
        $interval = $period === 'month' ? '30 DAY' : '7 DAY';
        
        $query = "SELECT 
                    DATE(created_at) as date,
                    SUM(amount) as revenue,
                    COUNT(*) as transactions
                  FROM payments 
                  WHERE status = 'completed' 
                    AND created_at >= DATE_SUB(NOW(), INTERVAL $interval)
                  GROUP BY DATE(created_at)
                  ORDER BY date";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }

    public function getUserGrowth($period = 'month') {
        $interval = $period === 'month' ? '30 DAY' : '7 DAY';
        
        $query = "SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as new_users
                  FROM users 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL $interval)
                  GROUP BY DATE(created_at)
                  ORDER BY date";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
}

function checkAuth() {
    session_start();
    
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: /login.php');
        exit();
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role']
    ];
}

function checkAdmin() {
    $user = checkAuth();
    
    if ($user['role'] !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo json_encode(['error' => 'Доступ запрещен']);
        exit();
    }
    
    return $user;
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
