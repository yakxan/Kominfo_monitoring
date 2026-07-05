<?php
require 'koneksi.php';

// Ambil semua perangkat yang memiliki IP
$result = $conn->query("SELECT id_perangkat, ip_address, nama_perangkat FROM perangkat_iot WHERE ip_address != ''");

$log_file = fopen("log_ping.txt", "a");
fwrite($log_file, "\n=== Eksekusi Jam: " . date('Y-m-d H:i:s') . " ===\n");

while ($row = $result->fetch_assoc()) {
    $ip = trim($row['ip_address']);
    $id = $row['id_perangkat'];
    $nama = $row['nama_perangkat'];
    
    // Lakukan ping dengan timeout 1 detik (1000ms)
    $ping_cmd = "ping -n 1 -w 1000 " . escapeshellarg($ip);
    
    $output = [];
    $status = 0;
    exec($ping_cmd, $output, $status);
    
    $hasil_teks = strtolower(implode(" ", $output));
    fwrite($log_file, "Ping ke $ip ($nama): $hasil_teks\n");
    
    // Deteksi status berdasarkan output ping
    if (strpos($hasil_teks, 'ttl=') !== false || strpos($hasil_teks, 'reply from') !== false) {
        $status_power = 'ON';
        $is_online = true;
    } else {
        $status_power = 'OFFLINE';
        $is_online = false;
    }
    
    // Update status di database
    $stmt = $conn->prepare("UPDATE perangkat_iot SET status_power = ?, terakhir_dilihat = NOW() WHERE id_perangkat = ?");
    $stmt->bind_param("si", $status_power, $id);
    $stmt->execute();
    
    // Update log energi jika perangkat ON
    if ($is_online) {
        $cek_energi = $conn->query("SELECT id_energi FROM log_energi WHERE id_perangkat = $id AND tanggal = CURDATE()");
        if ($cek_energi->num_rows > 0) {
            $conn->query("UPDATE log_energi SET durasi_menyala_menit = durasi_menyala_menit + 1 WHERE id_perangkat = $id AND tanggal = CURDATE()");
        } else {
            $conn->query("INSERT INTO log_energi (id_perangkat, tanggal, durasi_menyala_menit) VALUES ($id, CURDATE(), 1)");
        }
    }
}
fclose($log_file);
$conn->close();

echo "Ping monitoring selesai pada " . date('Y-m-d H:i:s');
?>