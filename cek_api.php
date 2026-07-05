<?php
// File: cek_api.php
// Untuk cek apakah API berfungsi

echo "<h2>🔍 Cek API Users</h2>";

// Cek file users.php
$file = 'api/users.php';
if (file_exists($file)) {
    echo "<p style='color:green;'>✅ File users.php ditemukan</p>";
} else {
    echo "<p style='color:red;'>❌ File users.php tidak ditemukan di: " . realpath(dirname($file)) . "</p>";
}

// Cek koneksi database
require 'koneksi.php';
if ($conn) {
    echo "<p style='color:green;'>✅ Koneksi database berhasil</p>";
    
    // Cek tabel users
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "<p style='color:green;'>✅ Tabel users ada</p>";
        
        // Cek data users
        $result = $conn->query("SELECT COUNT(*) as total FROM users");
        $row = $result->fetch_assoc();
        echo "<p>Total users: " . $row['total'] . "</p>";
    } else {
        echo "<p style='color:red;'>❌ Tabel users tidak ada!</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Koneksi database gagal</p>";
}

// Test API users
echo "<h2>📡 Test API users.php</h2>";
echo "<p>Mengakses: <code>api/users.php?action=get_all</code></p>";

$url = "http://localhost/projek_python/api/users.php?action=get_all";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<p>HTTP Status Code: <strong>" . $httpCode . "</strong></p>";

if ($httpCode == 200) {
    echo "<p style='color:green;'>✅ API merespon dengan status 200</p>";
    echo "<pre style='background:#f5f5f5;padding:10px;max-height:300px;overflow:auto;'>";
    echo htmlspecialchars(substr($response, 0, 500));
    echo "</pre>";
} else {
    echo "<p style='color:red;'>❌ API tidak merespon dengan benar (HTTP $httpCode)</p>";
    echo "<pre style='background:#f5f5f5;padding:10px;max-height:300px;overflow:auto;'>";
    echo htmlspecialchars(substr($response, 0, 500));
    echo "</pre>";
}
?>