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
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'get_settings') {
    $stmt = $db->prepare("SELECT setting_key, setting_value FROM system_settings");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_KEY_PAIR)]);
} elseif ($action === 'update_settings') {
    $input = json_decode(file_get_contents('php://input'), true);
    foreach ($input as $key => $value) {
        $stmt = $db->prepare("UPDATE system_settings SET setting_value = :value WHERE setting_key = :key");
        $stmt->execute([':value' => $value, ':key' => $key]);
    }
    echo json_encode(['success' => true, 'message' => 'Settings updated']);
} else {
    echo json_encode(['error' => 'Invalid action']);
}
?>