<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'dashboard_stats': getDashboardStats($db); break;
    case 'network_devices': getNetworkDevices($db); break;
    case 'iot_devices': getIoTDevices($db); break;
    case 'ping_status': getPingStatus($db); break;
    case 'bandwidth_history': getBandwidthHistory($db); break;
    case 'activity_logs': getActivityLogs($db); break;
    case 'update_iot': updateIoTDevice($db); break;
    case 'get_settings': getSettings($db); break;
    default: echo json_encode(['error' => 'Invalid action']);
}

function getDashboardStats($db) {
    try {
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE status = 'active'");
        $stmt->execute();
        $users = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt = $db->prepare("SELECT SUM(CASE WHEN status = 'UP' THEN 1 ELSE 0 END) as up_count, SUM(CASE WHEN status = 'DOWN' THEN 1 ELSE 0 END) as down_count, COUNT(*) as total FROM network_devices");
        $stmt->execute();
        $network = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $uptime_percent = $network['total'] > 0 ? round(($network['up_count'] / $network['total']) * 100) : 0;
        
        echo json_encode([
            'success' => true, 
            'data' => [
                'total_users' => number_format($users['total']),
                'active_users' => number_format($users['total']),
                'up_devices' => $network['up_count'],
                'down_devices' => $network['down_count'],
                'total_devices' => $network['total'],
                'uptime_percent' => $uptime_percent,
                'bandwidth' => '45,678.90'
            ]
        ]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

function getNetworkDevices($db) {
    $stmt = $db->prepare("SELECT id, device_name, ip_address, location_name, latitude, longitude, status, bandwidth, last_ping_ms FROM network_devices ORDER BY id");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

function getIoTDevices($db) {
    $stmt = $db->prepare("SELECT id, device_name, device_type, status, location FROM iot_devices ORDER BY id");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

function getPingStatus($db) {
    $stmt = $db->prepare("SELECT device_name, ip_address, status, last_ping_ms, last_check FROM network_devices ORDER BY CASE WHEN status = 'DOWN' THEN 1 WHEN status = 'WARNING' THEN 2 ELSE 3 END");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

function getBandwidthHistory($db) {
    echo json_encode([
        'success' => true,
        'data' => [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'values' => [36000, 42000, 36000, 32000, 48000, 72000, 47000, 60000, 49000, 40000, 34000, 25000]
        ]
    ]);
}

function getActivityLogs($db) {
    $stmt = $db->prepare("SELECT al.*, u.username FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 50");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

function updateIoTDevice($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!isset($input['id']) || !isset($input['status'])) {
        echo json_encode(['success' => false, 'error' => 'Missing parameters']);
        return;
    }
    $stmt = $db->prepare("UPDATE iot_devices SET status = :status, last_command = NOW() WHERE id = :id");
    $stmt->bindParam(':status', $input['status']);
    $stmt->bindParam(':id', $input['id']);
    echo json_encode(['success' => $stmt->execute(), 'message' => 'Device updated']);
}

function getSettings($db) {
    $stmt = $db->prepare("SELECT setting_key, setting_value FROM system_settings");
    $stmt->execute();
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_KEY_PAIR)]);
}
?>