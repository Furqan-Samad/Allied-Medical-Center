<?php
// modules/billing/manage_bills.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Handle payment update
if(isset($_POST['update_payment'])) {
    $stmt = $db->prepare("UPDATE bills SET payment_status = :status, payment_method = :method, payment_date = NOW() WHERE bill_id = :id");
    $stmt->execute([
        ':status' => $_POST['payment_status'],
        ':method' => $_POST['payment_method'],
        ':id' => $_POST['bill_id']
    ]);
    $_SESSION['success'] = "Payment status updated!";
    header('Location: manage_bills.php');
    exit();
}

// Get all bills
$query = "SELECT b.*, u.full_name as patient_name, p.patient_number,
          (SELECT COUNT(*) FROM bill_items WHERE bill_id = b.bill_id) as items_count
          FROM bills b
          JOIN patients p ON b.patient_id = p.patient_id
          JOIN users u ON p.user_id = u.user_id
          ORDER BY b.bill_id DESC";
$bills = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Management - HMS</title>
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
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 20px;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-primary { background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; }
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
        .status-Paid { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-Pending { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-Partial { background: #cce5ff; color: #004085; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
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
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="manage_bills.php" class="nav-link active"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="generate_bill.php" class="nav-link"><i class="fas fa-plus-circle"></i> New Bill</a>
            <a href="../pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="../laboratory/manage_tests.php" class="nav-link"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../room/manage_rooms.php" class="nav-link"><i class="fas fa-bed"></i> Room Management</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-file-invoice-dollar"></i> Billing Management</h2>
            <a href="generate_bill.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Generate New Bill
            </a>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> All Bills</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Bill No</th>
                                <th>Patient</th>
                                <th>Bill Date</th>
                                <th>Subtotal</th>
                                <th>Tax</th>
                                <th>Discount</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($bills)): ?>
                                <tr>
                                    <td colspan="9" class="text-center">No bills found. Click "Generate New Bill" to create.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($bills as $bill): ?>
                                <tr>
                                    <td><?php echo $bill['bill_number']; ?></br><small><?php echo $bill['items_count']; ?> items</small></td>
                                    <td><?php echo $bill['patient_name']; ?><br><small><?php echo $bill['patient_number']; ?></small></br>
                                    <td><?php echo date('d M Y', strtotime($bill['bill_date'])); ?></td>
                                    <td>$<?php echo number_format($bill['subtotal'], 2); ?></br>
                                    <td>$<?php echo number_format($bill['tax_amount'], 2); ?></br>
                                    <td>$<?php echo number_format($bill['discount_amount'], 2); ?></br>
                                    <td><strong>$<?php echo number_format($bill['total_amount'], 2); ?></strong></br>
                                    <td>
                                        <span class="status-<?php echo $bill['payment_status']; ?>">
                                            <?php echo $bill['payment_status']; ?>
                                        </span>
                                     </br>
                                    <td>
                                        <a href="view_bill.php?id=<?php echo $bill['bill_id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="print_bill.php?id=<?php echo $bill['bill_id']; ?>" class="btn btn-sm btn-secondary" target="_blank">
                                            <i class="fas fa-print"></i> Print
                                        </a>
                                        <?php if($bill['payment_status'] != 'Paid'): ?>
                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal<?php echo $bill['bill_id']; ?>">
                                            <i class="fas fa-money-bill"></i> Pay
                                        </button>
                                        <?php endif; ?>
                                     </br>
                                </tr>

                                <!-- Payment Modal -->
                                <div class="modal fade" id="paymentModal<?php echo $bill['bill_id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Process Payment</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="bill_id" value="<?php echo $bill['bill_id']; ?>">
                                                    <p><strong>Bill Amount:</strong> $<?php echo number_format($bill['total_amount'], 2); ?></p>
                                                    <div class="mb-3">
                                                        <label>Payment Status</label>
                                                        <select name="payment_status" class="form-control" required>
                                                            <option value="Paid">Paid</option>
                                                            <option value="Partial">Partial Payment</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Payment Method</label>
                                                        <select name="payment_method" class="form-control" required>
                                                            <option value="Cash">Cash</option>
                                                            <option value="Credit Card">Credit Card</option>
                                                            <option value="Debit Card">Debit Card</option>
                                                            <option value="Online">Online Transfer</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="update_payment" class="btn btn-success">Process Payment</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>