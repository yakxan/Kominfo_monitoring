<?php
header('Content-Type: application/json');
require 'koneksi.php';
require 'log_manager.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $query = "SELECT p.*, COALESCE(e.durasi_menyala_menit, 0) as durasi_menyala 
              FROM perangkat_iot p 
              LEFT JOIN log_energi e ON p.id_perangkat = e.id_perangkat AND e.tanggal = CURDATE() 
              ORDER BY p.id_perangkat ASC";
    $result = $conn->query($query);
    $data = [];
    
    while ($row = $result->fetch_assoc()) {
        $ip = trim($row['ip_address']);
        $id = $row['id_perangkat'];
        
        $status_power = 'OFFLINE';
        $is_online = false;
        
        if (!empty($ip)) {
            $ping_cmd = "ping -n 1 -w 1000 " . escapeshellarg($ip);
            $output = [];
            $return_var = 0;
            exec($ping_cmd, $output, $return_var);
            
            $hasil_teks = strtolower(implode(" ", $output));
            
            if (strpos($hasil_teks, 'ttl=') !== false || strpos($hasil_teks, 'reply from') !== false) {
                $status_power = 'ON';
                $is_online = true;
            }
        }
        
        if ($row['status_power'] != $status_power) {
            $update = $conn->prepare("UPDATE perangkat_iot SET status_power = ?, terakhir_dilihat = NOW() WHERE id_perangkat = ?");
            $update->bind_param("si", $status_power, $id);
            $update->execute();
            $row['status_power'] = $status_power;
            
            $userId = $_SESSION['user_id'] ?? null;
            logActivity('info', 'device_status', "Perangkat {$row['nama_perangkat']} berubah menjadi $status_power", $userId, ['device_id' => $id, 'ip' => $ip]);
        } else {
            $update = $conn->prepare("UPDATE perangkat_iot SET terakhir_dilihat = NOW() WHERE id_perangkat = ?");
            $update->bind_param("i", $id);
            $update->execute();
        }
        
        if ($is_online) {
            $cek_energi = $conn->query("SELECT id_energi, durasi_menyala_menit FROM log_energi WHERE id_perangkat = $id AND tanggal = CURDATE()");
            
            if ($cek_energi->num_rows > 0) {
                $energi_row = $cek_energi->fetch_assoc();
                $now_minute = date('Y-m-d H:i');
                $last_check = date('Y-m-d H:i', strtotime($row['terakhir_dilihat']));
                
                if ($now_minute != $last_check) {
                    $conn->query("UPDATE log_energi SET durasi_menyala_menit = durasi_menyala_menit + 1 WHERE id_perangkat = $id AND tanggal = CURDATE()");
                }
            } else {
                $conn->query("INSERT INTO log_energi (id_perangkat, tanggal, durasi_menyala_menit) VALUES ($id, CURDATE(), 1)");
            }
        } else {
            $conn->query("UPDATE log_energi SET durasi_menyala_menit = 0 WHERE id_perangkat = $id AND tanggal = CURDATE()");
        }
        
        $durasi_query = $conn->query("SELECT durasi_menyala_menit FROM log_energi WHERE id_perangkat = $id AND tanggal = CURDATE()");
        if ($durasi_query->num_rows > 0) {
            $durasi_row = $durasi_query->fetch_assoc();
            $row['durasi_menyala'] = $durasi_row['durasi_menyala_menit'];
        } else {
            $row['durasi_menyala'] = 0;
        }
        
        $data[] = $row;
    }
    echo json_encode($data);
} 
elseif ($method === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $userId = $_SESSION['user_id'] ?? null;
    $username = $_SESSION['username'] ?? 'Unknown';
    
    if ($action === 'tambah') {
        $nama = isset($_POST['nama_perangkat']) ? $_POST['nama_perangkat'] : '';
        $jenis = isset($_POST['jenis_perangkat']) ? $_POST['jenis_perangkat'] : 'Laptop';
        $ip = isset($_POST['ip_address']) ? $_POST['ip_address'] : '';
        
        if ($nama != '' && $ip != '') {
            $stmt = $conn->prepare("INSERT INTO perangkat_iot (nama_perangkat, jenis_perangkat, ip_address, status_power) VALUES (?, ?, ?, 'OFFLINE')");
            $stmt->bind_param("sss", $nama, $jenis, $ip);
            
            if ($stmt->execute()) {
                $id = $conn->insert_id;
                logActivity('success', 'device_add', "User $username menambah perangkat: $nama ($ip) - Jenis: $jenis", $userId, ['device_id' => $id, 'ip' => $ip]);
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(["status" => "error", "message" => "Input tidak lengkap"]);
        }
    } 
    elseif ($action === 'hapus') {
        $id = isset($_POST['id_perangkat']) ? (int)$_POST['id_perangkat'] : 0;
        
        $getData = $conn->query("SELECT nama_perangkat, ip_address FROM perangkat_iot WHERE id_perangkat = $id");
        $device = $getData->fetch_assoc();
        
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM perangkat_iot WHERE id_perangkat = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                logActivity('warning', 'device_delete', "User $username menghapus perangkat: {$device['nama_perangkat']} ({$device['ip_address']})", $userId, ['device_id' => $id]);
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(["status" => "error", "message" => "ID tidak valid"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Aksi tidak valid"]);
    }
}
$conn->close();
?>