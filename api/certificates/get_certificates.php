<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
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

$query = "SELECT 
            c.id as certificate_id,
            c.certificate_url,
            c.issued_at,
            c.certificate_id as certificate_number,
            cr.id as course_id,
            cr.title as course_title,
            cr.description as course_description,
            u.full_name as user_name
          FROM certificates c
          JOIN courses cr ON c.course_id = cr.id
          JOIN users u ON c.user_id = u.id
          WHERE c.user_id = :user_id
          ORDER BY c.issued_at DESC";

$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
$stmt->execute();

$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'certificates' => $certificates,
        'total' => count($certificates)
    ]
]);
?>
