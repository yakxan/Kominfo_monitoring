<?php
// File: cek_db.php
// Untuk cek koneksi database dan tabel

require 'koneksi.php';

echo "<h2>🔍 Cek Database NetMon</h2>";

// Cek koneksi
if ($conn) {
    echo "<p style='color:green;'>✅ Koneksi database berhasil!</p>";
} else {
    echo "<p style='color:red;'>❌ Koneksi database gagal!</p>";
    exit;
}

// Cek tabel
echo "<h3>📋 Daftar Tabel:</h3>";
$result = $conn->query("SHOW TABLES");
echo "<ul>";
while ($row = $result->fetch_array()) {
    echo "<li>" . $row[0] . "</li>";
}
echo "</ul>";

// Cek data users
echo "<h3>👤 Data Users:</h3>";
$result = $conn->query("SELECT id, username, email, role, status FROM users");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:orange;'>⚠️ Tidak ada data user! Jalankan SQL untuk insert user admin.</p>";
}

// Cek data perangkat_iot
echo "<h3>💻 Data Perangkat IoT:</h3>";
$result = $conn->query("SELECT id_perangkat, nama_perangkat, jenis_perangkat, ip_address, status_power FROM perangkat_iot");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Jenis</th><th>IP</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id_perangkat'] . "</td>";
        echo "<td>" . $row['nama_perangkat'] . "</td>";
        echo "<td>" . $row['jenis_perangkat'] . "</td>";
        echo "<td>" . $row['ip_address'] . "</td>";
        echo "<td>" . $row['status_power'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:orange;'>⚠️ Tidak ada data perangkat IoT.</p>";
}

$conn->close();
?>