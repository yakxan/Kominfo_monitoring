<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Aktifkan error reporting untuk debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../koneksi.php';
require_once '../log_manager.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';
$userId = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Unknown';

try {
    switch($method) {
        case 'GET':
            if ($action === 'get_all') {
                getAllUsers($conn);
            } elseif ($action === 'get_one' && isset($_GET['id'])) {
                getUserById($conn, $_GET['id']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
            }
            break;
        case 'POST':
            createUser($conn, $userId, $username);
            break;
        case 'PUT':
            if (isset($_GET['id'])) {
                updateUser($conn, $_GET['id'], $userId, $username);
            } else {
                echo json_encode(['success' => false, 'message' => 'ID required for update']);
            }
            break;
        case 'DELETE':
            if (isset($_GET['id'])) {
                deleteUser($conn, $_GET['id'], $userId, $username);
            } else {
                echo json_encode(['success' => false, 'message' => 'ID required for delete']);
            }
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

function getAllUsers($db) {
    try {
        $stmt = $db->prepare("SELECT id, username, email, full_name, role, status, last_login FROM users ORDER BY id");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $data]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function getUserById($db, $id) {
    try {
        $stmt = $db->prepare("SELECT id, username, email, full_name, role, status FROM users WHERE id = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        echo json_encode($user ? ['success' => true, 'data' => $user] : ['success' => false, 'message' => 'User not found']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function createUser($db, $userId, $username) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['username']) || empty($input['email']) || empty($input['password']) || empty($input['full_name'])) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }
    
    try {
        $check_stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        if (!$check_stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $check_stmt->bind_param("s", $input['email']);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }
        
        $role = isset($input['role']) ? $input['role'] : 'guest';
        $status = isset($input['status']) ? $input['status'] : 'active';
        $hashed_password = password_hash($input['password'], PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name, role, status) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $stmt->bind_param("ssssss", $input['username'], $input['email'], $hashed_password, $input['full_name'], $role, $status);
        
        if ($stmt->execute()) {
            logActivity('success', 'user_add', "User $username menambah user baru: {$input['username']} (Role: $role)", $userId, ['new_user' => $input['username']]);
            echo json_encode(['success' => true, 'message' => 'User created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create user: ' . $stmt->error]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function updateUser($db, $id, $userId, $username) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input === null) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
        return;
    }
    
    try {
        $oldData = $db->prepare("SELECT username, role, status FROM users WHERE id = ?");
        if (!$oldData) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $oldData->bind_param("i", $id);
        $oldData->execute();
        $oldUser = $oldData->get_result()->fetch_assoc();
        
        $update_password = !empty($input['password']);
        
        if ($update_password) {
            $hashed_password = password_hash($input['password'], PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, role = ?, status = ?, password = ? WHERE id = ?");
            if (!$stmt) {
                echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
                return;
            }
            $stmt->bind_param("ssssssi", $input['username'], $input['email'], $input['full_name'], $input['role'], $input['status'], $hashed_password, $id);
        } else {
            $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, role = ?, status = ? WHERE id = ?");
            if (!$stmt) {
                echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
                return;
            }
            $stmt->bind_param("sssssi", $input['username'], $input['email'], $input['full_name'], $input['role'], $input['status'], $id);
        }
        
        if ($stmt->execute()) {
            $changes = [];
            if ($oldUser['username'] != $input['username']) $changes[] = "username: {$oldUser['username']} -> {$input['username']}";
            if ($oldUser['role'] != $input['role']) $changes[] = "role: {$oldUser['role']} -> {$input['role']}";
            if ($oldUser['status'] != $input['status']) $changes[] = "status: {$oldUser['status']} -> {$input['status']}";
            $changeMsg = !empty($changes) ? " (" . implode(', ', $changes) . ")" : "";
            
            logActivity('info', 'user_update', "User $username mengupdate user: {$input['username']}$changeMsg", $userId, ['updated_user' => $input['username']]);
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update user: ' . $stmt->error]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function deleteUser($db, $id, $userId, $username) {
    if ($id == $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'You cannot delete yourself']);
        return;
    }
    
    try {
        $getUser = $db->prepare("SELECT username FROM users WHERE id = ?");
        if (!$getUser) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $getUser->bind_param("i", $id);
        $getUser->execute();
        $deletedUser = $getUser->get_result()->fetch_assoc();
        
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
            return;
        }
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            logActivity('warning', 'user_delete', "User $username menghapus user: {$deletedUser['username']}", $userId, ['deleted_user' => $deletedUser['username']]);
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete user: ' . $stmt->error]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}
?>