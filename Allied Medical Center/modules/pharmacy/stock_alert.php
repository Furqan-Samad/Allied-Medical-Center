<?php
// modules/pharmacy/stock_alerts.php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
$db = (new Database())->getConnection();

// Get low stock medicines
$low_stock = $db->query("SELECT * FROM medicines WHERE current_stock <= reorder_level AND is_active = 1 ORDER BY current_stock ASC")->fetchAll();

// Get expired/expiring medicines
$expiring = $db->query("SELECT * FROM medicines WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND is_active = 1 ORDER BY expiry_date ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Alerts - Allied Medical Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            padding: 20px;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
            margin: 5px 0;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .nav-link i { width: 25px; margin-right: 10px; }
        .alert-low { background: #fff3cd; border-left: 4px solid #ffc107; }
        .alert-critical { background: #f8d7da; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="../../pharmacist_dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Manage Medicines</a>
            <a href="stock_alerts.php" class="nav-link active"><i class="fas fa-exclamation-triangle"></i> Stock Alerts</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h2><i class="fas fa-exclamation-triangle"></i> Stock Alerts</h2>

        <!-- Low Stock Alerts -->
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-box"></i> Low Stock Items</h5>
            </div>
            <div class="card-body">
                <?php if(empty($low_stock)): ?>
                    <div class="alert alert-success">No low stock items. All medicines have sufficient stock.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr><th>Code</th><th>Medicine Name</th><th>Current Stock</th><th>Reorder Level</th><th>Status</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($low_stock as $item): ?>
                                <tr class="alert-low">
                                    <td><?php echo $item['medicine_code']; ?></td>
                                    <td><?php echo $item['medicine_name']; ?></td>
                                    <td><span class="badge bg-danger"><?php echo $item['current_stock']; ?> units</span></td>
                                    <td><?php echo $item['reorder_level']; ?> units</td>
                                    <td><?php echo $item['current_stock'] <= 0 ? 'Out of Stock' : 'Low Stock'; ?></td>
                                    <td><a href="edit_medicine.php?id=<?php echo $item['medicine_id']; ?>" class="btn btn-sm btn-primary">Restock</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Expiring Soon Alerts -->
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-times"></i> Expiring Soon (Within 30 Days)</h5>
            </div>
            <div class="card-body">
                <?php if(empty($expiring)): ?>
                    <div class="alert alert-success">No medicines expiring within 30 days.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr><th>Code</th><th>Medicine Name</th><th>Current Stock</th><th>Expiry Date</th><th>Days Left</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($expiring as $item): ?>
                                <?php 
                                    $days_left = (strtotime($item['expiry_date']) - time()) / (60 * 60 * 24);
                                    $alert_class = $days_left < 7 ? 'alert-critical' : 'alert-low';
                                ?>
                                <tr class="<?php echo $alert_class; ?>">
                                    <td><?php echo $item['medicine_code']; ?></td>
                                    <td><?php echo $item['medicine_name']; ?></td>
                                    <td><?php echo $item['current_stock']; ?> units</td>
                                    <td><?php echo date('d M Y', strtotime($item['expiry_date'])); ?></td>
                                    <td><span class="badge bg-warning"><?php echo round($days_left); ?> days</span></td>
                                    <td><a href="edit_medicine.php?id=<?php echo $item['medicine_id']; ?>" class="btn btn-sm btn-info">View</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>