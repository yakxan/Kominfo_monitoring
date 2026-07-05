<?php
// File: test_ping.php
// Untuk testing ping ke router

$routers = [
    '103.94.11.34',
    '103.94.11.35',
    '103.94.11.36',
    '103.94.11.37',
    '103.94.11.38'
];

echo "<h2>Test Ping Router Kominfo</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>IP Address</th><th>Status</th><th>Output</th></tr>";

foreach ($routers as $ip) {
    $ping_cmd = "ping -n 2 -w 2000 " . escapeshellarg($ip);
    $output = [];
    $return_var = 0;
    exec($ping_cmd, $output, $return_var);
    
    $hasil_teks = strtolower(implode(" ", $output));
    $is_online = (strpos($hasil_teks, 'ttl=') !== false || 
                  strpos($hasil_teks, 'reply from') !== false ||
                  strpos($hasil_teks, 'bytes=') !== false);
    
    $status = $is_online ? '✅ ONLINE' : '❌ OFFLINE';
    $color = $is_online ? 'green' : 'red';
    
    echo "<tr style='color:$color;'>";
    echo "<td><strong>$ip</strong></td>";
    echo "<td><strong>$status</strong></td>";
    echo "<td style='font-size:11px;'>" . htmlspecialchars(substr($hasil_teks, 0, 200)) . "...</td>";
    echo "</tr>";
}

echo "</table>";

// Cek koneksi database
echo "<h2>Database Connection</h2>";
require 'koneksi.php';
if ($conn) {
    echo "✅ Koneksi database berhasil!<br>";
    
    // Cek tabel
    $result = $conn->query("SHOW TABLES");
    echo "<h3>Tables:</h3><ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
    
    // Cek data di connected_devices
    $result = $conn->query("SELECT COUNT(*) as total FROM connected_devices");
    $row = $result->fetch_assoc();
    echo "<p>Total data di connected_devices: " . $row['total'] . "</p>";
    
    $result = $conn->query("SELECT COUNT(*) as total FROM wifi_monitoring");
    $row = $result->fetch_assoc();
    echo "<p>Total data di wifi_monitoring: " . $row['total'] . "</p>";
}
?>