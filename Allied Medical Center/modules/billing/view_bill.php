<?php
// modules/billing/view_bill.php - COMPLETE WORKING CODE
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$bill_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get bill details
$query = "SELECT b.*, u.full_name as patient_name, p.patient_number, p.address
          FROM bills b
          JOIN patients p ON b.patient_id = p.patient_id
          JOIN users u ON p.user_id = u.user_id
          WHERE b.bill_id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $bill_id]);
$bill = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$bill) {
    header('Location: manage_bills.php');
    exit();
}

// Get bill items
$items_query = "SELECT * FROM bill_items WHERE bill_id = :id";
$items_stmt = $db->prepare($items_query);
$items_stmt->execute([':id' => $bill_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bill - Hospital Management System</title>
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
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 20px;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .invoice {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #2a5298;
        }
        .bill-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .total-row {
            background: #e9ecef;
            font-weight: bold;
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
        .btn-primary { background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; }
        @media print {
            .sidebar, .no-print { display: none; }
            .main-content { margin-left: 0; }
            .invoice { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header text-center mb-4">
            <i class="fas fa-hospital fa-2x"></i>
            <h4 class="mt-2">HMS</h4>
            <small>Hospital Management</small>
        </div>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_bills.php" class="nav-link active"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="generate_bill.php" class="nav-link"><i class="fas fa-plus-circle"></i> New Bill</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="invoice">
            <div class="invoice-header">
                <i class="fas fa-hospital fa-3x" style="color: #2a5298;"></i>
                <div class="invoice-title">HOSPITAL MANAGEMENT SYSTEM</div>
                <p>123 Healthcare Avenue, Medical City<br>Phone: +1 234 567 8900 | Email: info@hospitalms.com</p>
            </div>

            <div class="bill-info">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Bill To:</strong><br>
                        <?php echo htmlspecialchars($bill['patient_name']); ?><br>
                        Patient ID: <?php echo $bill['patient_number']; ?><br>
                        <?php echo nl2br(htmlspecialchars($bill['address'])); ?>
                    </div>
                    <div class="col-md-6 text-end">
                        <strong>Invoice Details:</strong><br>
                        Bill Number: <?php echo $bill['bill_number']; ?><br>
                        Bill Date: <?php echo date('d M Y', strtotime($bill['bill_date'])); ?><br>
                        Payment Status: 
                        <span class="badge bg-<?php echo $bill['payment_status'] == 'Paid' ? 'success' : 'warning'; ?>">
                            <?php echo $bill['payment_status']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Unit Price ($)</th>
                        <th class="text-end">Total ($)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach($items as $item): ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($item['item_description']); ?></td>
                        <td class="text-center"><?php echo $item['quantity']; ?></td>
                        <td class="text-end"><?php echo number_format($item['unit_price'], 2); ?></td>
                        <td class="text-end"><?php echo number_format($item['total_price'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                        <td class="text-end">$<?php echo number_format($bill['subtotal'], 2); ?></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Tax (10%):</strong></td>
                        <td class="text-end">$<?php echo number_format($bill['tax_amount'], 2); ?></td>
                    </tr>
                    <?php if($bill['discount_amount'] > 0): ?>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Discount:</strong></td>
                        <td class="text-end">-$<?php echo number_format($bill['discount_amount'], 2); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr class="total-row">
                        <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                        <td class="text-end"><strong>$<?php echo number_format($bill['total_amount'], 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>

            <div class="text-center mt-4 no-print">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print Invoice
                </button>
                <a href="manage_bills.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>