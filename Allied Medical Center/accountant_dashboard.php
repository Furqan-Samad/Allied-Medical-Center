<?php
// accountant_dashboard.php - Allied Medical Center Accountant Dashboard
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';
$db = (new Database())->getConnection();

// Get financial statistics
$total_bills = $db->query("SELECT COUNT(*) FROM bills")->fetchColumn();
$paid_bills = $db->query("SELECT COUNT(*) FROM bills WHERE payment_status = 'Paid'")->fetchColumn();
$pending_bills = $db->query("SELECT COUNT(*) FROM bills WHERE payment_status = 'Pending'")->fetchColumn();
$total_revenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE payment_status = 'Paid'")->fetchColumn();
$today_revenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE bill_date = CURDATE() AND payment_status = 'Paid'")->fetchColumn();
$monthly_revenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE MONTH(bill_date) = MONTH(CURDATE()) AND YEAR(bill_date) = YEAR(CURDATE()) AND payment_status = 'Paid'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Medical Center - Accountant Dashboard</title>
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
        .revenue-box {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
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
            <a href="accountant_dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="modules/billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Manage Bills</a>
            <a href="modules/billing/generate_bill.php" class="nav-link"><i class="fas fa-plus-circle"></i> Generate Bill</a>
            <a href="modules/reports/financial_report.php" class="nav-link"><i class="fas fa-chart-line"></i> Financial Reports</a>
            <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="welcome-card">
            <div class="row">
                <div class="col-md-8">
                    <h2><i class="fas fa-chart-line"></i> Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
                    <p class="mb-0">Accountant Dashboard - Financial Overview</p>
                </div>
                <div class="col-md-4 text-end">
                    <h3><?php echo date('d M Y'); ?></h3>
                    <p><?php echo date('l'); ?></p>
                </div>
            </div>
        </div>

        <!-- Revenue Statistics -->
        <div class="row">
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-calendar-day fa-3x" style="color: #1e5799;"></i>
                    <h3 class="mt-2">$<?php echo number_format($today_revenue, 2); ?></h3>
                    <p class="text-muted">Today's Revenue</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-calendar-month fa-3x" style="color: #28a745;"></i>
                    <h3 class="mt-2">$<?php echo number_format($monthly_revenue, 2); ?></h3>
                    <p class="text-muted">Monthly Revenue</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box revenue-box">
                    <i class="fas fa-dollar-sign fa-3x"></i>
                    <h3 class="mt-2">$<?php echo number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <!-- Bills Statistics -->
        <div class="row">
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-file-invoice fa-3x" style="color: #17a2b8;"></i>
                    <h3 class="mt-2"><?php echo $total_bills; ?></h3>
                    <p class="text-muted">Total Bills</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-check-circle fa-3x" style="color: #28a745;"></i>
                    <h3 class="mt-2"><?php echo $paid_bills; ?></h3>
                    <p class="text-muted">Paid Bills</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-clock fa-3x" style="color: #ffc107;"></i>
                    <h3 class="mt-2"><?php echo $pending_bills; ?></h3>
                    <p class="text-muted">Pending Bills</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="modules/billing/manage_bills.php" class="btn btn-primary btn-custom">
                                <i class="fas fa-list"></i> View All Bills
                            </a>
                            <a href="modules/billing/generate_bill.php" class="btn btn-success btn-custom">
                                <i class="fas fa-plus"></i> Generate New Bill
                            </a>
                            <a href="modules/billing/report.php" class="btn btn-info btn-custom">
                                <i class="fas fa-chart-bar"></i> Generate Financial Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-credit-card"></i> Payment Methods Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $payment_methods = $db->query("SELECT payment_method, COUNT(*) as count, SUM(amount) as total FROM payments GROUP BY payment_method")->fetchAll();
                        ?>
                        <?php if(!empty($payment_methods)): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr><th>Method</th><th>Count</th><th>Total</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($payment_methods as $method): ?>
                                        <tr>
                                            <td><?php echo $method['payment_method']; ?></br>
                                            <td><?php echo $method['count']; ?></br>
                                            <td>$<?php echo number_format($method['total'], 2); ?></br>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                 </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No payment data available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>