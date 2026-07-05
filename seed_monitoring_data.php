<?php
// File: seed_monitoring_data.php
// Untuk mengisi data dummy ke wifi_monitoring (agar grafik terisi)

require 'koneksi.php';

// Hapus data lama (kecuali data terakhir)
$conn->query("DELETE FROM wifi_monitoring WHERE id < (SELECT MAX(id) FROM (SELECT MAX(id) as id FROM wifi_monitoring) as t)");

// Buat 24 data untuk 24 jam terakhir
for ($i = 24; $i >= 1; $i--) {
    $timestamp = date('Y-m-d H:i:s', strtotime("-$i hours"));
    
    // Random data untuk simulasi (disesuaikan dengan hasil ping real)
    $total_users = rand(15, 30);
    $active_users = rand(10, 20);
    $bandwidth_usage = rand(30, 80);
    $total_devices = rand(3, 5);
    $signal_strength = rand(70, 95);
    
    $query = "INSERT INTO wifi_monitoring (total_users, active_users, bandwidth_usage, total_devices, signal_strength, created_at) 
              VALUES ($total_users, $active_users, $bandwidth_usage, $total_devices, $signal_strength, '$timestamp')";
    
    $conn->query($query);
}

// Tambahkan data real terakhir dari ping
// Jalankan ping terlebih dahulu
echo "✅ Seed data selesai!<br>";
echo "Total data: " . $conn->query("SELECT COUNT(*) as total FROM wifi_monitoring")->fetch_assoc()['total'];

$conn->close();
?>