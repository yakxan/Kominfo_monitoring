<?php
// File: log_manager.php
// Manajemen Log untuk NetMon

if (!isset($conn)) {
    include_once('koneksi.php');
}

class LogManager {
    private $conn;
    
    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }
    
    /**
     * Tambah log sistem
     * @param string $logType info, warning, error, success
     * @param string $category Kategori event
     * @param string $message Pesan event
     * @param int $userId ID user (opsional)
     * @param array $additionalData Data tambahan (opsional)
     */
    public function addLog($logType, $category, $message, $userId = null, $additionalData = null) {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        // Ambil username dari session jika ada
        $username = $_SESSION['username'] ?? 'System';
        
        $sql = "INSERT INTO system_logs (log_type, event_category, event_message, user_id, ip_address, user_agent, additional_data) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $additionalDataJson = $additionalData ? json_encode($additionalData) : null;
        $stmt->bind_param("sssisss", $logType, $category, $message, $userId, $ipAddress, $userAgent, $additionalDataJson);
        
        return $stmt->execute();
    }
    
    /**
     * Log aktivitas user
     */
    public function logUserActivity($userId, $username, $action, $details) {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        $sql = "INSERT INTO system_logs (log_type, event_category, event_message, user_id, ip_address, user_agent) 
                VALUES ('info', 'user_activity', ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $message = "User $username melakukan: $action - $details";
        $stmt->bind_param("siss", $message, $userId, $ipAddress, $userAgent);
        
        return $stmt->execute();
    }
    
    /**
     * Ambil logs dengan filter
     */
    public function getLogs($limit = 50, $offset = 0, $filters = []) {
        $sql = "SELECT * FROM system_logs WHERE 1=1";
        $params = [];
        $types = "";
        
        if (!empty($filters['log_type'])) {
            $sql .= " AND log_type = ?";
            $params[] = $filters['log_type'];
            $types .= "s";
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(created_at) >= ?";
            $params[] = $filters['date_from'];
            $types .= "s";
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(created_at) <= ?";
            $params[] = $filters['date_to'];
            $types .= "s";
        }
        
        if (!empty($filters['category'])) {
            $sql .= " AND event_category LIKE ?";
            $params[] = "%{$filters['category']}%";
            $types .= "s";
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    /**
     * Ambil detail log
     */
    public function getLogDetail($id) {
        $sql = "SELECT * FROM system_logs WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    /**
     * Statistik logs
     */
    public function getLogStatistics() {
        $stats = [];
        
        // By type
        $sql = "SELECT log_type, COUNT(*) as total FROM system_logs GROUP BY log_type";
        $result = $this->conn->query($sql);
        while($row = $result->fetch_assoc()) {
            $stats['by_type'][$row['log_type']] = $row['total'];
        }
        
        // Total
        $result = $this->conn->query("SELECT COUNT(*) as total FROM system_logs");
        $stats['total'] = $result->fetch_assoc()['total'];
        
        return $stats;
    }
    
    /**
     * Hapus log lama
     */
    public function deleteOldLogs($days = 30) {
        $sql = "DELETE FROM system_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $days);
        return $stmt->execute();
    }
    
    /**
     * Hapus semua logs
     */
    public function clearAllLogs() {
        return $this->conn->query("TRUNCATE TABLE system_logs");
    }
}

// Buat instance global
$logManager = new LogManager($conn);

// Fungsi helper untuk log dari mana saja
function logActivity($logType, $category, $message, $userId = null, $additionalData = null) {
    global $logManager;
    return $logManager->addLog($logType, $category, $message, $userId, $additionalData);
}
?>