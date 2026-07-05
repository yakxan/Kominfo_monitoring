<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'get_profile': getProfile($db, $user_id); break;
    case 'update_profile': updateProfile($db, $user_id); break;
    case 'change_password': changePassword($db, $user_id); break;
    default: echo json_encode(['error' => 'Invalid action']);
}

function getProfile($db, $user_id) {
    $stmt = $db->prepare("SELECT id, username, email, full_name, role, avatar, status, email_verified, last_login FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetch(PDO::FETCH_ASSOC)]);
}

function updateProfile($db, $user_id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Jika ada password, update password juga
    if (!empty($input['password'])) {
        $hashed_password = password_hash($input['password'], PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET full_name = :full_name, email = :email, password = :password WHERE id = :id");
        $stmt->execute([
            ':full_name' => $input['full_name'],
            ':email' => $input['email'],
            ':password' => $hashed_password,
            ':id' => $user_id
        ]);
    } else {
        $stmt = $db->prepare("UPDATE users SET full_name = :full_name, email = :email WHERE id = :id");
        $stmt->execute([
            ':full_name' => $input['full_name'],
            ':email' => $input['email'],
            ':id' => $user_id
        ]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Profile updated']);
}

function changePassword($db, $user_id) {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("SELECT password FROM users WHERE id = :id");
    $stmt->execute([':id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!password_verify($input['passwordLama'], $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
        return;
    }
    
    $new_password = password_hash($input['passwordBaru'], PASSWORD_DEFAULT);
    $updateStmt = $db->prepare("UPDATE users SET password = :password WHERE id = :id");
    if ($updateStmt->execute([':password' => $new_password, ':id' => $user_id])) {
        echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Password change failed']);
    }
}
?>