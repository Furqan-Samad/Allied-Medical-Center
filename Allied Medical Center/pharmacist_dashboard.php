<?php
// pharmacist_dashboard.php - Allied Medical Center Pharmacist Dashboard
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';
$db = (new Database())->getConnection();

// Get statistics
$total_medicines = $db->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$low_stock = $db->query("SELECT COUNT(*) FROM medicines WHERE current_stock <= reorder_level")->fetchColumn();
$expired_soon = $db->query("SELECT COUNT(*) FROM medicines WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Medical Center - Pharmacist Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            padding: 20px;
            overflow-y: auto;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .welcome-card {
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .stat-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-box:hover {
            transform: translateY(-5px);
        }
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
        .btn-custom {
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="pharmacist_dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="modules/pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Manage Medicines</a>
            <a href="modules/pharmacy/stock_alerts.php" class="nav-link"><i class="fas fa-exclamation-triangle"></i> Stock Alerts</a>
            <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="welcome-card">
            <div class="row">
                <div class="col-md-8">
                    <h2><i class="fas fa-capsules"></i> Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
                    <p class="mb-0">Pharmacist Dashboard</p>
                </div>
                <div class="col-md-4 text-end">
                    <h3><?php echo date('d M Y'); ?></h3>
                    <p><?php echo date('l'); ?></p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-capsules fa-3x" style="color: #1e5799;"></i>
                    <h3 class="mt-2"><?php echo $total_medicines; ?></h3>
                    <p class="text-muted">Total Medicines</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-exclamation-triangle fa-3x" style="color: #dc3545;"></i>
                    <h3 class="mt-2"><?php echo $low_stock; ?></h3>
                    <p class="text-muted">Low Stock Items</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-calendar-times fa-3x" style="color: #ffc107;"></i>
                    <h3 class="mt-2"><?php echo $expired_soon; ?></h3>
                    <p class="text-muted">Expiring Soon (30 days)</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="modules/pharmacy/manage_medicines.php" class="btn btn-primary btn-custom">
                                <i class="fas fa-capsules"></i> Manage Medicines Inventory
                            </a>
                            <a href="modules/pharmacy/add_medicine.php" class="btn btn-success btn-custom">
                                <i class="fas fa-plus"></i> Add New Medicine
                            </a>
                            <a href="modules/pharmacy/stock_alerts.php" class="btn btn-warning btn-custom">
                                <i class="fas fa-bell"></i> View Stock Alerts
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Pharmacy Info</h5>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-clock"></i> <strong>Working Hours:</strong> 8:00 AM - 8:00 PM</p>
                        <p><i class="fas fa-phone"></i> <strong>Pharmacy Contact:</strong> +1 234 567 8910</p>
                        <p><i class="fas fa-location-dot"></i> <strong>Location:</strong> Ground Floor, Near Main Entrance</p>
                        <hr>
                        <small class="text-muted">For urgent medication requests, please contact the pharmacy directly.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>