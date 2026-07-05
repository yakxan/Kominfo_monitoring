<?php
// File: update_wifi_cron.php
// Jalankan dengan cron setiap 5 menit
// Cron: */5 * * * * php /path/to/update_wifi_cron.php

require 'koneksi.php';

$routers = [
    ['ip' => '103.94.11.34', 'name' => 'Router Kominfo 1'],
    ['ip' => '103.94.11.35', 'name' => 'Router Kominfo 2'],
    ['ip' => '103.94.11.36', 'name' => 'Router Kominfo 3'],
    ['ip' => '103.94.11.37', 'name' => 'Router Kominfo 4'],
    ['ip' => '103.94.11.38', 'name' => 'Router Kominfo 5']
];

$online_count = 0;
$total_latency = 0;
$latency_count = 0;
$results = [];

foreach ($routers as $router) {
    $ip = $router['ip'];
    $name = $router['name'];
    
    // Ping dengan timeout 1 detik
    $ping_cmd = "ping -n 1 -w 1000 " . escapeshellarg($ip);
    $output = [];
    $return_var = 0;
    exec($ping_cmd, $output, $return_var);
    
    $hasil_teks = strtolower(implode(" ", $output));
    $is_online = (strpos($hasil_teks, 'ttl=') !== false || strpos($hasil_teks, 'reply from') !== false);
    $latency = 0;
    
    if ($is_online) {
        $online_count++;
        if (preg_match('/(\d+)ms/', $hasil_teks, $matches)) {
            $latency = (int)$matches[1];
            $total_latency += $latency;
            $latency_count++;
        }
    }
    
    $results[] = [
        'ip' => $ip,
        'name' => $name,
        'status' => $is_online ? 'active' : 'inactive',
        'latency' => $latency,
        'last_check' => date('Y-m-d H:i:s')
    ];
}

// Simpan ke wifi_monitoring
$total_devices = $online_count;
$active_users = $online_count * 3;
$total_users = $online_count * 5;
$signal_strength = $online_count > 0 ? round(($online_count / count($routers)) * 100) : 0;
$bandwidth_usage = $online_count * 10;

$stmt = $conn->prepare("INSERT INTO wifi_monitoring (total_users, active_users, bandwidth_usage, total_devices, signal_strength) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iidii", $total_users, $active_users, $bandwidth_usage, $total_devices, $signal_strength);
$stmt->execute();

// Simpan ke connected_devices
$conn->query("DELETE FROM connected_devices WHERE device_type = 'router'");
foreach ($results as $router) {
    $stmt2 = $conn->prepare("INSERT INTO connected_devices (device_name, ip_address, device_type, status, last_active, bandwidth_usage) VALUES (?, ?, 'router', ?, NOW(), ?)");
    $stmt2->bind_param("ssssd", $router['name'], $router['ip'], $router['status'], $router['latency']);
    $stmt2->execute();
}

// Log hasil
$log = date('Y-m-d H:i:s') . " - Online: $online_count/" . count($routers) . " routers\n";
file_put_contents('ping_log.txt', $log, FILE_APPEND);

echo json_encode([
    'status' => 'success',
    'online' => $online_count,
    'total' => count($routers),
    'time' => date('Y-m-d H:i:s')
]);

$conn->close();
?>