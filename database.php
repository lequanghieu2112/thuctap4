<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
class Database {
    private $pdo;
    private $dbFile = 'scans.db';

    public function __construct() {
        try {
            $this->pdo = new PDO("sqlite:" . $this->dbFile);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTables();
        } catch (PDOException $e) {
            // Không hiển thị lỗi ra ngoài
            error_log("Database error: " . $e->getMessage());
        }
    }

    private function createTables() {
        $query = "
        CREATE TABLE IF NOT EXISTS scan_history (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            original_filename TEXT NOT NULL,
            stored_filename TEXT NOT NULL,
            file_size INTEGER NOT NULL,
            file_type TEXT NOT NULL,
            scan_result TEXT NOT NULL,
            virus_name TEXT,
            scan_time REAL NOT NULL,
            scan_timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
            ip_address TEXT
        )
        ";
        $this->pdo->exec($query);
    }

    public function saveScan($fileData) {
        try {
            $query = "
            INSERT INTO scan_history 
            (original_filename, stored_filename, file_size, file_type, scan_result, virus_name, scan_time, ip_address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([
                $fileData['original_filename'],
                $fileData['stored_filename'],
                $fileData['file_size'],
                $fileData['file_type'],
                $fileData['scan_result'],
                $fileData['virus_name'] ?? null,
                $fileData['scan_time'],
                $_SERVER['REMOTE_ADDR'] ?? 'unknown'
            ]);
            
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Save scan error: " . $e->getMessage());
            return false;
        }
    }

    public function getStats() {
        try {
            $query = "
            SELECT 
                COUNT(*) as total_scans,
                SUM(CASE WHEN scan_result = 'clean' THEN 1 ELSE 0 END) as clean_files,
                SUM(CASE WHEN scan_result = 'infected' THEN 1 ELSE 0 END) as infected_files,
                AVG(scan_time) as avg_scan_time
            FROM scan_history
            ";
            
            $stmt = $this->pdo->query($query);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get stats error: " . $e->getMessage());
            return null;
        }
    }

    public function getRecentScans($limit = 10) {
        try {
            $query = "
            SELECT * FROM scan_history 
            ORDER BY scan_timestamp DESC 
            LIMIT ?
            ";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get recent scans error: " . $e->getMessage());
            return [];
        }
    }

    public function getScanById($id) {
        try {
            $query = "SELECT * FROM scan_history WHERE id = ?";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get scan by ID error: " . $e->getMessage());
            return null;
        }
    }

    public function getDailyStats() {
        try {
            $query = "
            SELECT 
                DATE(scan_timestamp) as scan_date,
                COUNT(*) as scan_count,
                SUM(CASE WHEN scan_result = 'infected' THEN 1 ELSE 0 END) as infected_count
            FROM scan_history 
            GROUP BY DATE(scan_timestamp) 
            ORDER BY scan_date DESC 
            LIMIT 7
            ";
            
            $stmt = $this->pdo->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get daily stats error: " . $e->getMessage());
            return [];
        }
    }
}
?>