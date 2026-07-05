<?php
header('Content-Type: application/json');
require 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($method === 'GET') {
    if ($action === 'get_settings') {
        $query = "SELECT * FROM pengaturan LIMIT 1";
        $result = $conn->query($query);
        
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => true, 'data' => [
                'zona_waktu' => 'Asia/Makassar',
                'format_tanggal' => 'd/m/Y',
                'format_waktu' => '12 Jam (AM/PM)',
                'bahasa' => 'Bahasa Indonesia',
                'hari_pertama' => 'Minggu'
            ]]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} 
elseif ($method === 'POST') {
    if ($action === 'update_settings') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $zona_waktu = $input['zona_waktu'] ?? 'Asia/Makassar';
        $format_tanggal = $input['format_tanggal'] ?? 'd/m/Y';
        $format_waktu = $input['format_waktu'] ?? '12 Jam (AM/PM)';
        $bahasa = $input['bahasa'] ?? 'Bahasa Indonesia';
        $hari_pertama = $input['hari_pertama'] ?? 'Minggu';
        
        $check = $conn->query("SELECT id FROM pengaturan LIMIT 1");
        
        if ($check->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE pengaturan SET zona_waktu = ?, format_tanggal = ?, format_waktu = ?, bahasa = ?, hari_pertama = ? WHERE id = 1");
            $stmt->bind_param("sssss", $zona_waktu, $format_tanggal, $format_waktu, $bahasa, $hari_pertama);
        } else {
            $stmt = $conn->prepare("INSERT INTO pengaturan (zona_waktu, format_tanggal, format_waktu, bahasa, hari_pertama) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $zona_waktu, $format_tanggal, $format_waktu, $bahasa, $hari_pertama);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Pengaturan berhasil disimpan']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . $conn->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}
$conn->close();
?>