<?php
// scan_history.php - Scan history and management interface
require_once 'config.php';

// Set timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Initialize database
$db = initDatabase();

function getScanHistory($limit = 100, $offset = 0) {
    global $db;
    if (!$db) return [];
    
    try {
        $query = $db->prepare("
            SELECT * FROM scan_history 
            ORDER BY created_at DESC 
            LIMIT :limit OFFSET :offset
        ");
        $query->bindValue(':limit', (int)$limit, SQLITE3_INTEGER);
        $query->bindValue(':offset', (int)$offset, SQLITE3_INTEGER);
        $result = $query->execute();
        
        $history = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $history[] = $row;
        }
        return $history;
    } catch (Exception $e) {
        error_log("Error fetching scan history: " . $e->getMessage());
        return [];
    }
}

function getStatistics() {
    global $db;
    if (!$db) return [];
    
    try {
        $stats = [];
        
        // Total scans
        $result = $db->query("SELECT COUNT(*) as total FROM scan_history");
        $stats['total_scans'] = $result->fetchArray(SQLITE3_NUM)[0];
        
        // Clean files
        $result = $db->query("SELECT COUNT(*) as clean FROM scan_history WHERE scan_result = 'clean'");
        $stats['clean_files'] = $result->fetchArray(SQLITE3_NUM)[0];
        
        // Infected files
        $result = $db->query("SELECT COUNT(*) as infected FROM scan_history WHERE scan_result = 'infected'");
        $stats['infected_files'] = $result->fetchArray(SQLITE3_NUM)[0];
        
        // Error scans
        $result = $db->query("SELECT COUNT(*) as errors FROM scan_history WHERE scan_result = 'error'");
        $stats['error_scans'] = $result->fetchArray(SQLITE3_NUM)[0];
        
        // Recent infections (last 7 days)
        $sevenDaysAgo = (new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh')))
            ->modify('-7 days')
            ->format('Y-m-d H:i:s');
            
        $result = $db->query("
            SELECT COUNT(*) as recent_infections 
            FROM scan_history 
            WHERE scan_result = 'infected' 
            AND created_at >= '" . $db->escapeString($sevenDaysAgo) . "'
        ");
        $stats['recent_infections'] = $result->fetchArray(SQLITE3_NUM)[0];
        
        return $stats;
    } catch (Exception $e) {
        error_log("Error fetching statistics: " . $e->getMessage());
        return [];
    }
}

function deleteHistoryRecord($id) {
    global $db;
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("DELETE FROM scan_history WHERE id = ?");
        $stmt->bindValue(1, $id, SQLITE3_INTEGER);
        return $stmt->execute();
    } catch (Exception $e) {
        error_log("Error deleting history record: " . $e->getMessage());
        return false;
    }
}

// Handle actions
$action = $_POST['action'] ?? '';
$message = '';

if ($action === 'delete_record' && isset($_POST['record_id'])) {
    if (deleteHistoryRecord($_POST['record_id'])) {
        $message = '<div class="alert alert-success">Record deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error!</div>';
    }
}

if ($action === 'clear_all') {
    if ($db) {
        $db->exec("DELETE FROM scan_history");
        $message = '<div class="alert alert-success">All history deleted successfully!</div>';
    }
}

// Get data for display
$stats = getStatistics();
$history = getScanHistory();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử quét - ClamAV Scanner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .infected { background-color: #f8d7da; }
        .clean { background-color: #d1edff; }
        .error { background-color: #fff3cd; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container-fluid { background: rgba(255, 255, 255, 0.95); border-radius: 15px; margin: 20px; padding: 30px; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col">
                <h1><i class="fas fa-history"></i> Scan history & Statistics</h1>
            </div>
        </div>

        <?php echo $message; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-2 mb-3">
                <div class="card stat-card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['total_scans'] ?? 0; ?></h4>
                                <span>Total Scans</span>
                            </div>
                            <i class="fas fa-scan fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['clean_files'] ?? 0; ?></h4>
                                <span>Clean file</span>
                            </div>
                            <i class="fas fa-check-circle fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card text-white bg-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['infected_files'] ?? 0; ?></h4>
                                <span>Infected file</span>
                            </div>
                            <i class="fas fa-virus fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-2 mb-3">
                <div class="card stat-card text-white bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['error_scans'] ?? 0; ?></h4>
                                <span>Lỗi quét</span>
                            </div>
                            <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="col-md-2 mb-3">
                <div class="card stat-card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['recent_infections'] ?? 0; ?></h4>
                                <span>Recent</span>
                            </div>
                            <i class="fas fa-calendar-week fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list"></i> Scan history</h5>
                <form method="post" onsubmit="return confirm('Are you sure you want to delete all history?');">
                    <input type="hidden" name="action" value="clear_all">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Delete all history
                    </button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>File name</th>
                                <th>Size</th>
                                <th>Result</th>
                                <th>Virus name</th>
                                <th>Scan time</th>
                                <th>IP address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted"></td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($history as $record): ?>
                                <tr class="<?php 
                                    echo $record['scan_result'] === 'infected' ? 'table-danger' : 
                                         ($record['scan_result'] === 'error' ? 'table-warning' : 'table-success'); 
                                ?>">
                                    <td><?php echo htmlspecialchars($record['id']); ?></td>
                                    <td><?php echo htmlspecialchars($record['filename']); ?></td>
                                    <td><?php echo formatFileSize($record['file_size']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $record['scan_result'] === 'clean' ? 'success' : 
                                                 ($record['scan_result'] === 'infected' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php 
                                            if ($record['scan_result'] === 'clean') echo 'CLEAN';
                                            elseif ($record['scan_result'] === 'infected') echo 'INFECTED';
                                            else echo 'LỖI';
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['virus_name'] ?: 'NULL'); ?></td>
                                    <td>
                                        <?php 
                                        $date = new DateTime($record['created_at'], new DateTimeZone('UTC'));
                                        $date->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
                                        echo $date->format('H:i d/m/Y');
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['ip_address']); ?></td>
                                    <td>
                                        <form method="post" style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this record?');">
                                            <input type="hidden" name="action" value="delete_record">
                                            <input type="hidden" name="record_id" value="<?php echo $record['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3 text-center">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Back to Scanner
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 B';
    
    $units = ['B', 'KB', 'MB', 'GB'];
    $base = log($bytes, 1024);
    $unit = $units[floor($base)];
    
    return round(pow(1024, $base - floor($base)), 2) . ' ' . $unit;
}
?>