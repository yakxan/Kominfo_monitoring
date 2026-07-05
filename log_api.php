<?php
// File: log_api.php
// API endpoint untuk logs

include_once('koneksi.php');
include_once('log_manager.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch($action) {
    case 'get_logs':
        $page = (int)($_GET['page'] ?? 0);
        $limit = (int)($_GET['limit'] ?? 20);
        $offset = $page * $limit;
        
        $filters = [
            'log_type' => $_GET['log_type'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'category' => $_GET['category'] ?? ''
        ];
        
        foreach($filters as $key => $value) {
            if(empty($value)) unset($filters[$key]);
        }
        
        $result = $logManager->getLogs($limit, $offset, $filters);
        $logs = [];
        while($row = $result->fetch_assoc()) {
            $row['additional_data'] = json_decode($row['additional_data'], true);
            $logs[] = $row;
        }
        
        // Hitung total
        $totalResult = $conn->query("SELECT COUNT(*) as total FROM system_logs");
        $total = $totalResult->fetch_assoc()['total'];
        
        echo json_encode([
            'success' => true,
            'data' => $logs,
            'page' => $page,
            'total_pages' => ceil($total / $limit),
            'total' => $total
        ]);
        break;
        
    case 'get_stats':
        $stats = $logManager->getLogStatistics();
        echo json_encode(['success' => true, 'stats' => $stats]);
        break;
        
    case 'get_detail':
        $id = (int)$_GET['id'];
        $log = $logManager->getLogDetail($id);
        if($log) {
            $log['additional_data'] = json_decode($log['additional_data'], true);
            echo json_encode(['success' => true, 'log' => $log]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Log tidak ditemukan']);
        }
        break;
        
    case 'delete_old':
        $days = (int)($_POST['days'] ?? 30);
        if($logManager->deleteOldLogs($days)) {
            $deleted = $conn->affected_rows;
            echo json_encode(['success' => true, 'deleted' => $deleted]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal hapus log']);
        }
        break;
        
    case 'clear_all':
        if($logManager->clearAllLogs()) {
            echo json_encode(['success' => true, 'message' => 'Semua log dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal hapus log']);
        }
        break;
        
    case 'export':
        $filters = [
            'log_type' => $_GET['log_type'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? ''
        ];
        foreach($filters as $key => $value) {
            if(empty($value)) unset($filters[$key]);
        }
        
        $result = $logManager->getLogs(10000, 0, $filters);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="logs_' . date('Y-m-d_H-i-s') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Tipe', 'Kategori', 'Pesan', 'IP Address', 'User Agent', 'Waktu']);
        
        while($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                $row['log_type'],
                $row['event_category'],
                $row['event_message'],
                $row['ip_address'],
                $row['user_agent'],
                $row['created_at']
            ]);
        }
        fclose($output);
        break;

    case 'add_log':
        $logType = $_POST['log_type'] ?? 'info';
        $category = $_POST['category'] ?? 'system';
        $message = $_POST['message'] ?? '';
        $userId = isset($_POST['user_id']) && $_POST['user_id'] !== 'null' ? (int)$_POST['user_id'] : null;
        
        if (empty($message)) {
            echo json_encode(['success' => false, 'message' => 'Message is required']);
            break;
        }
        
        if ($logManager->addLog($logType, $category, $message, $userId)) {
            echo json_encode(['success' => true, 'message' => 'Log added']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add log']);
        }
        break;    
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak ditemukan']);
}
?>