<?php
// File: cek_history.php
// Untuk cek data di wifi_monitoring

require 'koneksi.php';

echo "<h2>Data wifi_monitoring</h2>";

$result = $conn->query("SELECT COUNT(*) as total FROM wifi_monitoring");
$row = $result->fetch_assoc();
echo "<p><strong>Total data: " . $row['total'] . "</strong></p>";

if ($row['total'] > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>ID</th>
            <th>Total User</th>
            <th>Active User</th>
            <th>Bandwidth</th>
            <th>Total Devices</th>
            <th>Signal</th>
            <th>Created At</th>
          </tr>";
    
    $result = $conn->query("SELECT * FROM wifi_monitoring ORDER BY created_at DESC LIMIT 25");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['total_users'] . "</td>";
        echo "<td>" . $row['active_users'] . "</td>";
        echo "<td>" . $row['bandwidth_usage'] . " Mbps</td>";
        echo "<td>" . $row['total_devices'] . "</td>";
        echo "<td>" . $row['signal_strength'] . "%</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>⚠️ TIDAK ADA DATA! Jalankan seed_monitoring_data.php terlebih dahulu.</p>";
}

echo "<h2>Data connected_devices</h2>";
$result = $conn->query("SELECT COUNT(*) as total FROM connected_devices");
$row = $result->fetch_assoc();
echo "<p><strong>Total data: " . $row['total'] . "</strong></p>";

if ($row['total'] > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>ID</th>
            <th>Device Name</th>
            <th>IP Address</th>
            <th>Status</th>
            <th>Bandwidth</th>
            <th>Last Active</th>
          </tr>";
    
    $result = $conn->query("SELECT * FROM connected_devices ORDER BY id DESC LIMIT 10");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['device_name'] . "</td>";
        echo "<td>" . $row['ip_address'] . "</td>";
        echo "<td>" . ($row['status'] === 'active' ? '✅ Online' : '❌ Offline') . "</td>";
        echo "<td>" . ($row['bandwidth_usage'] ? $row['bandwidth_usage'] . ' ms' : '-') . "</td>";
        echo "<td>" . $row['last_active'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

$conn->close();
?>