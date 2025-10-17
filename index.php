<?php 
date_default_timezone_set('Asia/Ho_Chi_Minh');
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VirusACE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo i {
            color: #e53e3e;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .history-btn {
            background: #4a5568;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .history-btn:hover {
            background: #2d3748;
        }

        /* Main Content */
        main {
            padding: 2rem 0;
            min-height: calc(100vh - 140px);
        }

        .upload-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            transition: transform 0.3s ease;
        }

        .upload-container:hover {
            transform: translateY(-5px);
        }

        .upload-container h1 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .upload-container p {
            color: #718096;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        /* System Info */
        .system-info {
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid #e9ecef;
            text-align: left;
        }

        .system-info h3 {
            color: #2d3748;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }

        .system-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .system-grid div {
            padding: 0.5rem 0;
        }

        /* Status */
        .status {
            margin-bottom: 1.5rem;
            padding: 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-weight: 600;
        }

        .status.ready {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status.not-ready {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        /* Upload Box */
        .upload-box {
            border: 3px dashed #cbd5e0;
            border-radius: 15px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .upload-box:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }

        .upload-box.dragover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .upload-icon {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .upload-box:hover .upload-icon {
            color: #667eea;
        }

        .upload-text {
            color: #718096;
            margin-bottom: 1rem;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        /* Button */
        .upload-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin: 0 auto;
        }

        .upload-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .upload-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Results */
        .results {
            margin-top: 2rem;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            font-weight: 600;
        }

        .clean {
            background: #f0fff4;
            border: 2px solid #9ae6b4;
            color: #2f855a;
        }

        .error {
            background: #fffaf0;
            border: 2px solid #faf089;
            color: #d69e2e;
        }

        .infected {
            background: #fed7d7;
            border: 2px solid #fc8181;
            color: #c53030;
        }

        /* Loading */
        .loading {
            display: none;
            margin-top: 1rem;
            text-align: center;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: #f0f0f0;
            border-radius: 2px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress {
            width: 0%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
        }

        /* Dashboard */
        .dashboard {
            margin-top: 3rem;
            text-align: left;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: transform 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #718096;
            font-size: 0.875rem;
        }

        /* Recent Scans */
        .recent-scans h3 {
            color: white;
            margin-bottom: 1rem;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .scan-list {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .scan-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            transition: background 0.3s ease;
        }

        .scan-item:hover {
            background: #f7fafc;
        }

        .scan-item:last-child {
            border-bottom: none;
        }

        .scan-info {
            flex: 1;
        }

        .scan-filename {
            font-weight: 500;
            color: #2d3748;
            display: block;
        }

        .scan-time {
            font-size: 0.875rem;
            color: #718096;
        }

        .scan-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .status-clean {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-infected {
            background: #fed7d7;
            color: #c53030;
        }

        .status-error {
            background: #feebcb;
            color: #d69e2e;
        }

        /* Footer */
        footer {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 0;
            text-align: center;
            color: #718096;
            border-top: 1px solid #e2e8f0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .upload-container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            .upload-box {
                padding: 2rem 1rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .system-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-shield-virus"></i>
                    VirusACE
                </div>
                <div class="header-actions">
                    <a href="history2.php" class="history-btn">
                        <i class="fas fa-history"></i> Scan history
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <div class="upload-container">
                <h1><i class="fas fa-search"></i> Scan with VirusACE</h1>
                
                <?php
                // Kiểm tra trạng thái ClamAV
                function checkClamAVStatus() {
                    try {
                        $socket = @fsockopen(CLAMAV_HOST, CLAMAV_PORT, $errno, $errstr, 5);
                        if ($socket) {
                            fclose($socket);
                            return true;
                        }
                        return false;
                    } catch (Exception $e) {
                        return false;
                    }
                }

                // Lấy thông tin hệ thống
                function getSystemInfo() {
                    $info = [];
                    
                    // Phiên bản PHP
                    $info['php_version'] = PHP_VERSION;
                    
                    // Trạng thái ClamAV
                    $info['clamav_status'] = checkClamAVStatus() ? getClamAVVersion() : 'Starting up...';
                    
                    // Database status
                    $db = initDatabase();
                    $info['db_status'] = $db ? getSQLiteVersion() : 'Connection error!';
                    
                    return $info;
                }
                
                $systemReady = checkClamAVStatus();
                $systemInfo = getSystemInfo();
                ?>
                
                <!-- Hiển thị thông tin hệ thống -->
                <div class="system-info">
                    <h3>
                        <i class="fas fa-info-circle"></i> System information
                    </h3>
                    <div class="system-grid">
                        <div class="left">
                            <div><strong>PHP Version:</strong> <?php echo $systemInfo['php_version']; ?></div>
                            <div><strong>ClamAV Version:</strong> 
                                <span class="status-<?php echo $systemInfo['clamav_status'] === 'Running' ? 'ready' : 'not-ready'; ?>">
                                    <?php echo $systemInfo['clamav_status']; ?>
                                </span>
                            </div>
                        </div>
                        <div class="right">
                            <div><strong>Database Version:</strong> 
                                <span class="status-<?php echo $systemInfo['db_status'] === 'Connection' ? 'ready' : 'not-ready'; ?>">
                                    <?php echo $systemInfo['db_status']; ?>
                                </span>
                            </div>
                            <div><strong>Max File Size:</strong> <?php echo round(MAX_FILE_SIZE / 1024 / 1024); ?>MB</div>
                        </div>                      
                    </div>
                </div>

                <!-- Hiển thị trạng thái hệ thống -->
                <!-- <div class="status <?php echo $systemReady ? 'ready' : 'not-ready'; ?>">
                    <i class="fas <?php echo $systemReady ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                    <?php echo $systemReady ? 'Hệ thống sẵn sàng quét file' : 'Hệ thống đang khởi tạo, vui lòng chờ...'; ?>
                </div> -->
                
                <form action="scan.php" method="post" enctype="multipart/form-data" id="uploadForm">
                    <div class="upload-box" id="uploadBox">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text" id="uploadText">
                            <strong>Drag and drop a file here or click to select</strong>
                            <br>
                            <small>Support: <?php echo implode(', ', ALLOWED_EXTENSIONS); ?> (Maximum <?php echo round(MAX_FILE_SIZE / 1024 / 1024); ?>MB)</small>
                        </div>
                        <input type="file" name="file" class="file-input" id="fileInput" required <?php echo !$systemReady ? 'disabled' : ''; ?>>
                    </div>

                    <div class="progress-bar">
                        <div class="progress" id="progressBar"></div>
                    </div>
                    
                    <div class="loading" id="loading">
                        <div class="spinner"></div>
                        <p>🔄 Scanning file... Please wait</p>
                    </div>

                    <button type="submit" class="upload-btn" id="submitBtn" <?php echo !$systemReady ? 'disabled' : ''; ?>>
                        <?php echo $systemReady ? 'SCAN' : '<i class="fas fa-clock"></i> Initializing...'; ?>
                    </button>
                </form>

                <!-- HIỂN THỊ KẾT QUẢ QUÉT -->
                <?php if (isset($_GET['result'])): ?>
                    <div class="results <?php echo $_GET['result']; ?>">
                        <?php if ($_GET['result'] === 'clean'): ?>
                            <i class="fas fa-check-circle"></i> Safe file! No virus detected.
                        <?php elseif ($_GET['result'] === 'infected'): ?>
                            <i class="fas fa-skull-crossbones"></i> VIRUS DETECTED! 
                            <?php 
                            if (isset($_GET['virus_name'])) {
                                echo "<strong>" . htmlspecialchars($_GET['virus_name']) . "</strong>";
                            } else {
                                echo "The file is infected with malware.";
                            }
                            ?>
                        <?php else: ?>
                            <i class="fas fa-exclamation-triangle"></i> Error while scanning file.
                            <?php 
                            if (isset($_GET['message'])) {
                                echo "<br>Details: " . htmlspecialchars($_GET['message']);
                            }
                            ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Dashboard với thống kê và lịch sử -->
        <div class="dashboard">
            <?php
            try {
                $db = initDatabase();
                
                if ($db) {
                    // Lấy thống kê
                    // $totalScans = $db->querySingle("SELECT COUNT(*) FROM scan_history");
                    // $cleanFiles = $db->querySingle("SELECT COUNT(*) FROM scan_history WHERE scan_result = 'clean'");
                    // $infectedFiles = $db->querySingle("SELECT COUNT(*) FROM scan_history WHERE scan_result = 'infected'");
                    // $errorFiles = $db->querySingle("SELECT COUNT(*) FROM scan_history WHERE scan_result = 'error'");
                    
                    // // Thống kê
                    // echo '<div class="stats-grid">';
                    // echo '<div class="stat-card">';
                    // echo '<div class="stat-number">' . $totalScans . '</div>';
                    // echo '<div class="stat-label">Tổng số lần quét</div>';
                    // echo '</div>';
                    
                    // echo '<div class="stat-card">';
                    // echo '<div class="stat-number" style="color: #10B981;">' . $cleanFiles . '</div>';
                    // echo '<div class="stat-label">File sạch</div>';
                    // echo '</div>';
                    
                    // echo '<div class="stat-card">';
                    // echo '<div class="stat-number" style="color: #EF4444;">' . $infectedFiles . '</div>';
                    // echo '<div class="stat-label">File nhiễm virus</div>';
                    // echo '</div>';
                    
                    // echo '<div class="stat-card">';
                    // echo '<div class="stat-number" style="color: #F59E0B;">' . $errorFiles . '</div>';
                    // echo '<div class="stat-label">Lỗi quét</div>';
                    // echo '</div>';
                    // echo '</div>';
                    
                    // Lấy lịch sử quét gần đây
                    $result = $db->query("
                        SELECT filename, file_size, scan_result, virus_name, created_at, ip_address 
                        FROM scan_history 
                        ORDER BY created_at DESC 
                        LIMIT 5
                    ");
                                       
                    $hasRecords = false;
                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        $hasRecords = true;
                        $statusClass = 'status-' . strtolower($row['scan_result']);
                        $statusIcon = $row['scan_result'] === 'clean' ? 'fa-check-circle' : 
                                    ($row['scan_result'] === 'infected' ? 'fa-skull-crossbones' : 'fa-exclamation-triangle');
                        $statusText = $row['scan_result'] === 'clean' ? 'Clean' : 
                                    ($row['scan_result'] === 'infected' ? 'Infected' : 'Error');
                        if($hasRecords){  
                            echo '<div class="recent-scans">';
                            echo '<h3><i class="fas fa-history"></i> Recent scans</h3>';
                            echo '<div class="scan-list">';
                            
                            echo '<div class="scan-item">';
                            echo '<div class="scan-info">';
                            echo '<span class="scan-filename" title="' . htmlspecialchars($row['filename']) . '">';
                            echo htmlspecialchars(mb_strimwidth($row['filename'], 0, 25, '...'));
                            echo '</span>';
                            echo '<span class="scan-time">' . date('H:i d/m/Y', strtotime($row['created_at'] . ' UTC')) . '</span>';
                            echo '</div>';
                            echo '<div class="scan-status">';
                            echo '<span class="status-badge ' . $statusClass . '">';
                            echo '<i class="fas ' . $statusIcon . '"></i> ' . $statusText;
                            if ($row['virus_name']) {
                                echo ' <small>(' . htmlspecialchars($row['virus_name']) . ')</small>';
                            }
                            echo '</span>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                    
                    
                    // if (!$hasRecords) {
                    //     echo '<div class="scan-item">';
                    //     echo '<div class="scan-info" style="text-align: center; color: #718096;">';
                    //     echo '<i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 0.5rem;"></i><br>';
                    //     echo 'No scan history yet';
                    //     echo '</div>';
                    //     echo '</div>';
                    // }
                    
                    // echo '</div></div>';
                }
                
            } catch (Exception $e) {
                // Không hiển thị lỗi nếu không kết nối được database
                error_log("Dashboard error: " . $e->getMessage());
            }
            ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 VirusACE - Protect your files.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadBox = document.getElementById('uploadBox');
            const uploadText = document.getElementById('uploadText');
            const fileInput = document.getElementById('fileInput');
            const submitBtn = document.getElementById('submitBtn');
            const loading = document.getElementById('loading');
            const progressBar = document.getElementById('progressBar');
            const uploadForm = document.getElementById('uploadForm');

            // Constants
            const MAX_FILE_SIZE = 50 * 1024 * 1024; // 50MB
            const ALLOWED_EXTENSIONS = ['txt', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'zip', 'rar'];

            // Drag and drop functionality
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadBox.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadBox.addEventListener(eventName, () => uploadBox.classList.add('dragover'), false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadBox.addEventListener(eventName, () => uploadBox.classList.remove('dragover'), false);
            });

            uploadBox.addEventListener('drop', handleDrop, false);
            fileInput.addEventListener('change', handleFileSelect, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                fileInput.files = files;
                handleFileSelect();
            }

            function handleFileSelect() {
                const files = fileInput.files;
                if (files.length > 0) {
                    const file = files[0];
                    
                    // Kiểm tra kích thước file
                    if (file.size > MAX_FILE_SIZE) {
                        alert(`File quá lớn! Kích thước tối đa là ${formatFileSize(MAX_FILE_SIZE)}`);
                        fileInput.value = '';
                        resetUploadText();
                        return;
                    }
                    
                    // Kiểm tra loại file
                    const fileExtension = file.name.split('.').pop().toLowerCase();
                    if (!ALLOWED_EXTENSIONS.includes(fileExtension)) {
                        alert(`Loại file không được hỗ trợ! Các loại file được hỗ trợ: ${ALLOWED_EXTENSIONS.join(', ')}`);
                        fileInput.value = '';
                        resetUploadText();
                        return;
                    }
                    
                    uploadText.innerHTML = 
                        `<strong>${file.name}</strong><br>
                         <small>Kích thước: ${formatFileSize(file.size)}</small>`;
                } else {
                    resetUploadText();
                }
            }

            function resetUploadText() {
                uploadText.innerHTML = 
                    `<strong>Drag and drop a file here or click to select</strong><br>
                     <small>Support: ${ALLOWED_EXTENSIONS.join(', ')} (Tối đa ${formatFileSize(MAX_FILE_SIZE)})</small>`;
            }

            // Form submission
            uploadForm.addEventListener('submit', function(e) {
                const files = fileInput.files;
                if (files.length === 0) {
                    e.preventDefault();
                    alert('Please select a file to scan!');
                    return;
                }

                const file = files[0];
                
                // Kiểm tra lại kích thước file
                if (file.size > MAX_FILE_SIZE) {
                    e.preventDefault();
                    alert(`File too large! Maximum size is ${formatFileSize(MAX_FILE_SIZE)}`);
                    return;
                }

                // Kiểm tra lại loại file
                const fileExtension = file.name.split('.').pop().toLowerCase();
                if (!ALLOWED_EXTENSIONS.includes(fileExtension)) {
                    e.preventDefault();
                    alert(`Unsupported file type! Supported file types are: ${ALLOWED_EXTENSIONS.join(', ')}`);
                    return;
                }

                loading.style.display = 'block';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Scanning...';
                
                // Hiệu ứng progress bar
                let progress = 0;
                const interval = setInterval(() => {
                    progress += Math.random() * 10;
                    if (progress >= 90) {
                        progress = 90;
                        clearInterval(interval);
                    }
                    progressBar.style.width = progress + '%';
                }, 200);
            });

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 B';
                const units = ['B', 'KB', 'MB', 'GB'];
                const base = Math.log(bytes) / Math.log(1024);
                return Math.round(Math.pow(1024, base - Math.floor(base)) * 100) / 100 + ' ' + units[Math.floor(base)];
            }

            // Add click event to upload box
            uploadBox.addEventListener('click', function() {
                if (!fileInput.disabled) {
                    fileInput.click();
                }
            });
        });

        // Sửa lỗi click chọn file
        uploadBox.addEventListener('click', function(e) {
            // Ngăn chặn sự kiện click lan đến file input
            e.stopPropagation();
            if (!fileInput.disabled) {
                fileInput.click();
            }
        });

        // Ngăn chặn sự kiện click trên file input lan ra ngoài
        fileInput.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    </script>
</body>
</html>