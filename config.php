<?php
// config.php - Configuration file for ClamAV Scanner

// Database configuration - Sử dụng SQLite
define('DB_PATH', __DIR__ . '/database/scan_history.db');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// ClamAV configuration
define('CLAMAV_HOST', 'clamav');
define('CLAMAV_PORT', 3310);
define('CLAMAV_TIMEOUT', 30);

// File upload configuration
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_EXTENSIONS', [
    'txt', 'pdf', 'doc', 'docx', 'xls', 'xlsx',
    'jpg', 'jpeg', 'png', 'gif', 'zip', 'rar'
]);

// Application settings
define('APP_TIMEZONE', 'Asia/Ho_Chi_Minh');

// Create database connection - Sử dụng SQLite3
function initDatabase() {
    if (!file_exists(dirname(DB_PATH))) {
        mkdir(dirname(DB_PATH), 0755, true);
    }
    
    $db = new SQLite3(DB_PATH);
    $db->exec('
        CREATE TABLE IF NOT EXISTS scan_history (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            filename TEXT NOT NULL,
            file_size INTEGER,
            scan_result TEXT NOT NULL,
            virus_name TEXT,
            md5_hash TEXT,
            ip_address TEXT,
            user_agent TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ');
    return $db;
}

// Log scan result to database
function logScanResult($filename, $fileSize, $result, $virusName = null, $fileHash = null) {
    $db = initDatabase();
    $stmt = $db->prepare('
        INSERT INTO scan_history 
        (filename, file_size, scan_result, virus_name, md5_hash, ip_address, user_agent) 
        VALUES (:filename, :size, :result, :virus, :hash, :ip, :agent)
    ');
    $stmt->bindValue(':filename', $filename);
    $stmt->bindValue(':size', $fileSize);
    $stmt->bindValue(':result', $result);
    $stmt->bindValue(':virus', $virusName);
    $stmt->bindValue(':hash', $fileHash);
    $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $stmt->bindValue(':agent', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown');
    return $stmt->execute();
}

// Hàm getDBConnection cho tương thích (nếu cần)
function getDBConnection() {
    return initDatabase();
}

// Hàm lấy phiên bản ClamAV
function getClamAVVersion() {
    try {
        $socket = @fsockopen(CLAMAV_HOST, CLAMAV_PORT, $errno, $errstr, 5);
        if ($socket) {
            fwrite($socket, "VERSION\n");
            $version = fgets($socket);
            fclose($socket);
            return trim($version) ?: 'Unknown';
        }
        return 'Unknown';
    } catch (Exception $e) {
        return 'Unknown';
    }
}

// Hàm lấy phiên bản SQLite
function getSQLiteVersion() {
    try {
        $db = initDatabase();
        if ($db) {
            $version = $db->querySingle('SELECT sqlite_version()');
            return $version ?: 'Unknown';
        }
        return 'Unknown';
    } catch (Exception $e) {
        return 'Unknown';
    }
}
?>