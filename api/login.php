<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../koneksi.php';  // Perbaiki path ke root
require_once '../log_manager.php';  // Perbaiki path ke root

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['username']) || !isset($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Username and password required']);
    exit;
}

$username = $input['username'];
$password = $input['password'];

try {
    $query = "SELECT id, username, email, password, full_name, role, status FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                logActivity('warning', 'login_failed', "Login gagal: Akun $username tidak aktif", null, ['username' => $username]);
                echo json_encode(['success' => false, 'message' => 'Account is inactive']);
                exit;
            }
            
            $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            if ($updateStmt) {
                $updateStmt->bind_param("i", $user['id']);
                $updateStmt->execute();
            }
            
            logActivity('success', 'login', "User {$user['username']} login ke sistem", $user['id'], ['username' => $user['username']]);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            logActivity('warning', 'login_failed', "Login gagal: Password salah untuk $username", null, ['username' => $username]);
            echo json_encode(['success' => false, 'message' => 'Invalid password']);
        }
    } else {
        logActivity('warning', 'login_failed', "Login gagal: User $username tidak ditemukan", null, ['username' => $username]);
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>