<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$database = new Database();
$db = $database->getConnection();
$action = isset($_GET['action']) ? $_GET['action'] : '';
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if ($action === 'get_all') getAllDevices($db);
        elseif ($action === 'get_one' && isset($_GET['id'])) getDeviceById($db, $_GET['id']);
        break;
    case 'POST': createDevice($db); break;
    case 'PUT': if (isset($_GET['id'])) updateDevice($db, $_GET['id']); break;
    case 'DELETE': if (isset($_GET['id'])) deleteDevice($db, $_GET['id']); break;
    default: echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

function getAllDevices($db) {
    $stmt = $db->prepare("SELECT * FROM network_devices ORDER BY id");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

function getDeviceById($db, $id) {
    $stmt = $db->prepare("SELECT * FROM network_devices WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $device = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($device ? ['success' => true, 'data' => $device] : ['success' => false, 'message' => 'Device not found']);
}

function createDevice($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("INSERT INTO network_devices (device_name, ip_address, location_name, latitude, longitude, status, bandwidth) VALUES (:name, :ip, :location, :lat, :lng, :status, :bandwidth)");
    $stmt->execute([
        ':name' => $input['device_name'],
        ':ip' => $input['ip_address'],
        ':location' => $input['location_name'],
        ':lat' => $input['latitude'],
        ':lng' => $input['longitude'],
        ':status' => $input['status'],
        ':bandwidth' => $input['bandwidth']
    ]);
    logActivity($db, $_SESSION['user_id'], 'create_device', "Menambah device: {$input['device_name']}");
    echo json_encode(['success' => true, 'message' => 'Device created']);
}

function updateDevice($db, $id) {
    $input = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("UPDATE network_devices SET device_name = :name, ip_address = :ip, location_name = :location, latitude = :lat, longitude = :lng, status = :status, bandwidth = :bandwidth WHERE id = :id");
    $stmt->execute([
        ':name' => $input['device_name'],
        ':ip' => $input['ip_address'],
        ':location' => $input['location_name'],
        ':lat' => $input['latitude'],
        ':lng' => $input['longitude'],
        ':status' => $input['status'],
        ':bandwidth' => $input['bandwidth'],
        ':id' => $id
    ]);
    logActivity($db, $_SESSION['user_id'], 'update_device', "Mengupdate device ID: $id");
    echo json_encode(['success' => true, 'message' => 'Device updated']);
}

function deleteDevice($db, $id) {
    $stmt = $db->prepare("DELETE FROM network_devices WHERE id = :id");
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        logActivity($db, $_SESSION['user_id'], 'delete_device', "Menghapus device ID: $id");
        echo json_encode(['success' => true, 'message' => 'Device deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete device']);
    }
}

function logActivity($db, $user_id, $action, $details) {
    $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (:user_id, :action, :details, :ip)");
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt->execute([
        ':user_id' => $user_id,
        ':action' => $action,
        ':details' => $details,
        ':ip' => $ip
    ]);
}
?>