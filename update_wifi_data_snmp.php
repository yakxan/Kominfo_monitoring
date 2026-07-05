<?php
header('Content-Type: application/json');
require 'koneksi.php';

// ============================================
// KONFIGURASI SNMP
// ============================================
$router_ip = '192.168.88.1';  // GANTI DENGAN IP ROUTER KOMINFO
$community = 'public';       // SNMP community string
$interface_index = 1;        // Indeks interface

// ============================================
// CEK EKSTENSI SNMP
// ============================================
if (!extension_loaded('snmp')) {
    echo json_encode(['status' => 'error', 'message' => 'Ekstensi SNMP tidak diaktifkan']);
    exit;
}

// ============================================
// FUNGSI SNMP
// ============================================
function getSNMPData($host, $community, $oid) {
    try {
        $result = @snmp2_get($host, $community, $oid);
        return $result !== false ? (float) $result : 0;
    } catch (Exception $e) {
        return 0;
    }
}

function getSNMPWalk($host, $community, $oid) {
    try {
        return @snmp2_walk($host, $community, $oid);
    } catch (Exception $e) {
        return [];
    }
}

// ============================================
// AMBIL BANDWIDTH
// ============================================
$oid_rx = "1.3.6.1.2.1.2.2.1.10.$interface_index";
$oid_tx = "1.3.6.1.2.1.2.2.1.16.$interface_index";

$rx_bytes = getSNMPData($router_ip, $community, $oid_rx);
$tx_bytes = getSNMPData($router_ip, $community, $oid_tx);

$cache_file = 'snmp_bandwidth_cache.json';
$prev_data = file_exists($cache_file) ? json_decode(file_get_contents($cache_file), true) : [];
$now = time();

$prev_rx = $prev_data['rx'] ?? $rx_bytes;
$prev_tx = $prev_data['tx'] ?? $tx_bytes;
$prev_time = $prev_data['time'] ?? $now;

$time_diff = max($now - $prev_time, 1);
$rx_diff = max($rx_bytes - $prev_rx, 0);
$tx_diff = max($tx_bytes - $prev_tx, 0);

$bandwidth_rx = ($rx_diff / $time_diff) * 8 / 1000000;
$bandwidth_tx = ($tx_diff / $time_diff) * 8 / 1000000;
$bandwidth_total = $bandwidth_rx + $bandwidth_tx;

file_put_contents($cache_file, json_encode(['rx' => $rx_bytes, 'tx' => $tx_bytes, 'time' => $now]));

// ============================================
// AMBIL PERANGKAT (ARP TABLE)
// ============================================
$oid_arp = "1.3.6.1.2.1.4.22.1.2";
$arp_entries = getSNMPWalk($router_ip, $community, $oid_arp);

$devices = [];
if (!empty($arp_entries)) {
    foreach ($arp_entries as $entry) {
        $parts = explode(' ', trim($entry));
        if (count($parts) >= 2) {
            $ip = $parts[0];
            $mac = $parts[1];
            if (strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0) {
                $devices[] = ['ip' => $ip, 'mac' => $mac];
            }
        }
    }
}

// ============================================
// SIMPAN KE DATABASE
// ============================================
$total_users = count($devices);
$active_users = $total_users;
$bandwidth_usage = round($bandwidth_total, 2);
$total_devices = $total_users;
$signal_strength = 80;

// Hapus data lama
$conn->query("TRUNCATE TABLE wifi_monitoring");
$conn->query("TRUNCATE TABLE connected_devices");

// Simpan data baru
if ($total_users > 0 || $bandwidth_usage > 0) {
    $stmt = $conn->prepare("INSERT INTO wifi_monitoring (total_users, active_users, bandwidth_usage, total_devices, signal_strength) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iidii", $total_users, $active_users, $bandwidth_usage, $total_devices, $signal_strength);
    $stmt->execute();
}

foreach ($devices as $device) {
    $device_name = 'Perangkat ' . substr($device['mac'], 0, 8);
    $mac_address = $device['mac'];
    $ip_address = $device['ip'];
    $device_type = 'Unknown';
    $bandwidth_usage_dev = 0;
    
    $stmt2 = $conn->prepare("INSERT INTO connected_devices (device_name, mac_address, ip_address, device_type, bandwidth_usage, status, last_active) VALUES (?, ?, ?, ?, ?, 'active', NOW())");
    $stmt2->bind_param("ssssd", $device_name, $mac_address, $ip_address, $device_type, $bandwidth_usage_dev);
    $stmt2->execute();
}

echo json_encode([
    'status' => 'success',
    'message' => 'Data SNMP berhasil diupdate',
    'devices' => count($devices),
    'bandwidth' => $bandwidth_total,
    'users' => $total_users
]);
?>