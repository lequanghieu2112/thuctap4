<?php
require_once 'config.php';

if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.php?result=error');
    exit;
}

// Validate file trước khi xử lý
$filename = basename($_FILES['file']['name']);
if (empty($filename) || strpos($filename, '..') !== false) {
    header('Location: index.php?result=error');
    exit;
}

$safeFilename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $filename);
$filePath = UPLOAD_DIR . $safeFilename;

if (!move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
    header('Location: index.php?result=error');
    exit;
}

// Kiểm tra file tồn tại và readable
if (!file_exists($filePath) || !is_readable($filePath)) {
    header('Location: index.php?result=error');
    exit;
}

// Lưu thông tin trước khi xóa
$fileSize = $_FILES['file']['size'];
$fileHash = md5_file($filePath);

try {
    $clamavSocket = fsockopen(CLAMAV_HOST, CLAMAV_PORT, $errno, $errstr, 10);
    if (!$clamavSocket) throw new Exception("Cannot connect to ClamAV");
    
    fwrite($clamavSocket, "nINSTREAM\n");
    
    $fileHandle = fopen($filePath, 'rb');
    if (!$fileHandle) throw new Exception("Cannot open file for reading");
    
    while (!feof($fileHandle)) {
        $chunk = fread($fileHandle, 4096);
        if ($chunk === false) break;
        
        $size = pack('N', strlen($chunk));
        fwrite($clamavSocket, $size . $chunk);
    }
    
    fwrite($clamavSocket, pack('N', 0));
    
    $result = fgets($clamavSocket);
    fclose($clamavSocket);
    fclose($fileHandle);
    
    $scanResult = 'error';
    $virusName = null;
    
    // Debug: ghi log kết quả
    error_log("ClamAV Result: " . $result);
    
    if (strpos($result, 'OK') !== false) {
        $scanResult = 'clean';
    } elseif (strpos($result, 'FOUND') !== false) {
        $scanResult = 'infected';
        // Sửa regex để bắt tên virus chính xác hơn
        if (preg_match('/: (.+) FOUND/', $result, $matches)) {
            $virusName = $matches[1];
        } elseif (preg_match('/FOUND (.+)$/', $result, $matches)) {
            $virusName = $matches[1];
        } else {
            // Nếu không bắt được bằng regex, thử cắt chuỗi
            $parts = explode('FOUND', $result);
            if (count($parts) > 1) {
                $virusName = trim($parts[1]);
            } else {
                $virusName = 'Unknown';
            }
        }
    }
    
    // Xóa file và log
    unlink($filePath);
    logScanResult($safeFilename, $fileSize, $scanResult, $virusName, $fileHash);
    
    // Chuyển hướng với tên virus
    if ($scanResult === 'clean') {
        header('Location: index.php?result=clean');
    } elseif ($scanResult === 'infected') {
        $virusParam = $virusName ? '&virus_name=' . urlencode($virusName) : '';
        header('Location: index.php?result=infected' . $virusParam);
    } else {
        header('Location: index.php?result=error');
    }
    exit;
    
} catch (Exception $e) {
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    error_log("ClamAV Scan Error: " . $e->getMessage());
    header('Location: index.php?result=error');
    exit;
}
?>