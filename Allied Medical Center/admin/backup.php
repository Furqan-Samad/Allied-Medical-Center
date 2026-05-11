<?php
// admin/backup.php - Database backup functionality
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header('Location: ../login.php');
    exit();
}

require_once '../config/database.php';

function backupDatabase($db, $tables = '*') {
    $backupSQL = "-- Database Backup: " . date('Y-m-d H:i:s') . "\n";
    $backupSQL .= "-- Hospital Management System\n\n";
    
    if($tables == '*') {
        $tables = array();
        $result = $db->query("SHOW TABLES");
        while($row = $result->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
    }
    
    foreach($tables as $table) {
        $backupSQL .= "-- Table: $table\n";
        $backupSQL .= "DROP TABLE IF EXISTS `$table`;\n";
        
        $create = $db->query("SHOW CREATE TABLE $table")->fetch(PDO::FETCH_ASSOC);
        $backupSQL .= $create['Create Table'] . ";\n\n";
        
        $rows = $db->query("SELECT * FROM $table");
        while($row = $rows->fetch(PDO::FETCH_ASSOC)) {
            $backupSQL .= "INSERT INTO `$table` VALUES(";
            $values = array_map(function($value) use ($db) {
                return $db->quote($value);
            }, array_values($row));
            $backupSQL .= implode(',', $values) . ");\n";
        }
        $backupSQL .= "\n";
    }
    
    // Create backups directory if not exists
    if(!is_dir('../backups')) {
        mkdir('../backups', 0777, true);
    }
    
    $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    file_put_contents('../backups/' . $filename, $backupSQL);
    return $filename;
}

// Handle backup request
if(isset($_GET['create'])) {
    $filename = backupDatabase($db);
    $_SESSION['success'] = "Backup created successfully: " . $filename;
    header('Location: backup.php');
    exit();
}

// Get existing backups
$backups = glob('../backups/*.sql');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Backup - Allied Medical Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Database Backup Manager</h3>
        </div>
        <div class="card-body">
            <a href="?create=1" class="btn btn-success mb-3" onclick="return confirm('Create database backup?')">
                <i class="fas fa-database"></i> Create New Backup
            </a>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Backup File</th>
                        <th>Size</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach(array_reverse($backups) as $backup): ?>
                    <tr>
                        <td><?php echo basename($backup); ?></td>
                        <td><?php echo round(filesize($backup) / 1024, 2); ?> KB</td>
                        <td><?php echo date('d M Y H:i:s', filemtime($backup)); ?></td>
                        <td>
                            <a href="../backups/<?php echo basename($backup); ?>" class="btn btn-sm btn-info" download>Download</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>