<?php
header('Content-Type: application/json');
require 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ============================================
// KONFIGURASI ROUTER KOMINFO (IP REAL)
// ============================================
$routers = [
    ['ip' => '103.94.11.34', 'name' => 'Router Kominfo 1'],
    ['ip' => '103.94.11.35', 'name' => 'Router Kominfo 2'],
    ['ip' => '103.94.11.36', 'name' => 'Router Kominfo 3'],
    ['ip' => '103.94.11.37', 'name' => 'Router Kominfo 4'],
    ['ip' => '103.94.11.38', 'name' => 'Router Kominfo 5']
];

if ($method === 'GET') {
    switch($action) {
        case 'get_stats':
            getStats($conn);
            break;
        case 'get_devices':
            getDevices($conn);
            break;
        case 'get_bandwidth_history':
            getBandwidthHistory($conn);
            break;
        case 'get_realtime':
            getRealtime($conn);
            break;
        case 'ping_routers':
            pingRouters($conn);
            break;
        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action: ' . $action]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}

function getStats($conn) {
    $query = "SELECT * FROM wifi_monitoring ORDER BY created_at DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo json_encode(['success' => true, 'data' => [
            'total_users' => 0,
            'active_users' => 0,
            'bandwidth_usage' => 0,
            'total_devices' => 0,
            'signal_strength' => 0
        ]]);
    }
}

function getDevices($conn) {
    $query = "SELECT * FROM connected_devices ORDER BY id DESC LIMIT 20";
    $result = $conn->query($query);
    
    $devices = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $devices[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $devices]);
}

function getBandwidthHistory($conn) {
    $query = "SELECT created_at as timestamp, total_users, active_users, bandwidth_usage as total_bandwidth, total_devices, signal_strength FROM wifi_monitoring ORDER BY created_at DESC LIMIT 24";
    $result = $conn->query($query);
    
    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
}

function getRealtime($conn) {
    $query = "SELECT * FROM wifi_monitoring ORDER BY created_at DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $stats = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $stats]);
    } else {
        echo json_encode(['success' => true, 'data' => [
            'total_users' => 0,
            'active_users' => 0,
            'bandwidth_usage' => 0,
            'total_devices' => 0,
            'signal_strength' => 0
        ]]);
    }
}

// ============================================
// FUNGSI PING ROUTER KOMINFO (DATA REAL)
// ============================================
function pingRouters($conn) {
    global $routers;
    
    $results = [];
    $online_count = 0;
    $total_latency = 0;
    $latency_count = 0;
    
    foreach ($routers as $router) {
        $ip = $router['ip'];
        $name = $router['name'];
        
        // Ping dengan timeout 3 detik
        $ping_cmd = "ping -n 2 -w 3000 " . escapeshellarg($ip);
        $output = [];
        $return_var = 0;
        exec($ping_cmd, $output, $return_var);
        
        $hasil_teks = strtolower(implode(" ", $output));
        
        // Deteksi status
        $is_online = (strpos($hasil_teks, 'ttl=') !== false || 
                      strpos($hasil_teks, 'reply from') !== false ||
                      strpos($hasil_teks, 'bytes=') !== false);
        $latency = 0;
        
        if ($is_online) {
            // Ambil latency dari output
            if (preg_match('/(\d+)ms/', $hasil_teks, $matches)) {
                $latency = (int)$matches[1];
                $total_latency += $latency;
                $latency_count++;
            }
            $online_count++;
        }
        
        $results[] = [
            'ip' => $ip,
            'name' => $name,
            'status' => $is_online ? 'ONLINE' : 'OFFLINE',
            'latency' => $latency,
            'last_check' => date('Y-m-d H:i:s')
        ];
    }
    
    // Hitung statistik
    $total_devices = $online_count;
    $active_users = $online_count * 3;
    $total_users = $online_count * 5;
    $signal_strength = $online_count > 0 ? round(($online_count / count($routers)) * 100) : 0;
    $bandwidth_usage = $online_count * 10;
    $avg_latency = $latency_count > 0 ? round($total_latency / $latency_count) : 0;
    
    // Simpan ke wifi_monitoring
    $stmt = $conn->prepare("INSERT INTO wifi_monitoring (total_users, active_users, bandwidth_usage, total_devices, signal_strength) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iidii", $total_users, $active_users, $bandwidth_usage, $total_devices, $signal_strength);
    $stmt->execute();
    $stmt->close();
    
    // Hapus data router lama
    $conn->query("DELETE FROM connected_devices WHERE device_type = 'router'");
    
    // Simpan detail router ke connected_devices
    foreach ($results as $router) {
        $status = $router['status'] === 'ONLINE' ? 'active' : 'inactive';
        $latency = $router['latency'];
        $device_name = $router['name'];
        $ip_address = $router['ip'];
        
        $stmt2 = $conn->prepare("INSERT INTO connected_devices (device_name, ip_address, device_type, status, last_active, bandwidth_usage) VALUES (?, ?, 'router', ?, NOW(), ?)");
        $stmt2->bind_param("sssd", $device_name, $ip_address, $status, $latency);
        $stmt2->execute();
        $stmt2->close();
    }
    
    echo json_encode([
        'success' => true,
        'data' => $results,
        'summary' => [
            'total_routers' => count($routers),
            'online' => $online_count,
            'offline' => count($routers) - $online_count,
            'avg_latency' => $avg_latency,
            'total_users' => $total_users,
            'active_users' => $active_users,
            'bandwidth_usage' => $bandwidth_usage,
            'signal_strength' => $signal_strength
        ]
    ]);
}
?>