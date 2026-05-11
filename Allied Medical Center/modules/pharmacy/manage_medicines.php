<?php
// modules/pharmacy/manage_medicines.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle delete
if(isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM medicines WHERE medicine_id = ?");
    $stmt->execute([$_GET['delete']]);
    $_SESSION['success'] = "Medicine deleted successfully!";
    header('Location: manage_medicines.php');
    exit();
}

// Get all medicines
$medicines = $db->query("SELECT * FROM medicines ORDER BY medicine_id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Management - Allied Medical Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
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
        .btn-primary { background: linear-gradient(135deg, #1e5799, #2b7abf); border: none; }
        .btn-primary:hover { transform: translateY(-2px); }
        .table thead th { background: #000000; color: white; }
        .stock-low { background: #fff3cd; }
        .stock-critical { background: #f8d7da; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header text-center mb-4">
            <i class="fas fa-hospital fa-2x"></i>
            <h4 class="mt-2">Allied Medical Center</h4>
            <small>Pharmacy Module</small>
        </div>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="manage_medicines.php" class="nav-link active"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="../laboratory/manage_tests.php" class="nav-link"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../room/manage_rooms.php" class="nav-link"><i class="fas fa-bed"></i> Room Management</a>
            <a href="../reports/daily_report.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-capsules"></i> Pharmacy Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
                <i class="fas fa-plus"></i> Add New Medicine
            </button>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                <h5 class="mb-0"><i class="fas fa-list"></i> Medicine Inventory</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="medicinesTable" class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Medicine Name</th>
                                <th>Category</th>
                                <th>Manufacturer</th>
                                <th>Stock</th>
                                <th>Selling Price</th>
                                <th>Expiry Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($medicines as $med): ?>
                            <tr class="<?php echo $med['current_stock'] <= 0 ? 'stock-critical' : ($med['current_stock'] <= $med['reorder_level'] ? 'stock-low' : ''); ?>">
                                <td><?php echo $med['medicine_code']; ?></td>
                                <td>
                                    <strong><?php echo $med['medicine_name']; ?></strong><br>
                                    <small class="text-muted"><?php echo $med['generic_name']; ?></small>
                                 </br>
                                <td><?php echo $med['category']; ?></br>
                                <td><?php echo $med['manufacturer']; ?></br>
                                <td>
                                    <?php 
                                    $stock_class = '';
                                    if($med['current_stock'] <= 0) {
                                        echo '<span class="badge bg-danger">Out of Stock</span>';
                                    } elseif($med['current_stock'] <= $med['reorder_level']) {
                                        echo '<span class="badge bg-warning">Low: ' . $med['current_stock'] . '</span>';
                                    } else {
                                        echo '<span class="badge bg-success">' . $med['current_stock'] . ' units</span>';
                                    }
                                    ?>
                                 </br>
                                <td>$<?php echo number_format($med['selling_price'], 2); ?></br>
                                <td>
                                    <?php 
                                    if($med['expiry_date']) {
                                        $expiry = strtotime($med['expiry_date']);
                                        $today = strtotime(date('Y-m-d'));
                                        $days_left = ($expiry - $today) / (60 * 60 * 24);
                                        if($days_left < 30) {
                                            echo '<span class="text-danger">⚠️ ' . date('d M Y', strtotime($med['expiry_date'])) . '</span>';
                                        } else {
                                            echo date('d M Y', strtotime($med['expiry_date']));
                                        }
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                 </br>
                                <td>
                                    <a href="?delete=<?php echo $med['medicine_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this medicine?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                 </br>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Medicine Modal -->
    <div class="modal fade" id="addMedicineModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Medicine</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="add_medicine.php" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Medicine Name <span class="text-danger">*</span></label>
                                <input type="text" name="medicine_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Generic Name</label>
                                <input type="text" name="generic_name" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-control" required>
                                    <option value="Tablet">Tablet</option>
                                    <option value="Capsule">Capsule</option>
                                    <option value="Syrup">Syrup</option>
                                    <option value="Injection">Injection</option>
                                    <option value="Cream">Cream</option>
                                    <option value="Ointment">Ointment</option>
                                    <option value="Drops">Drops</option>
                                    <option value="Inhaler">Inhaler</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Manufacturer</label>
                                <input type="text" name="manufacturer" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Unit</label>
                                <select name="unit" class="form-control">
                                    <option value="Tablet">Tablet</option>
                                    <option value="Capsule">Capsule</option>
                                    <option value="ml">ml</option>
                                    <option value="Injection">Injection</option>
                                    <option value="gm">gm</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Purchase Price ($)</label>
                                <input type="number" name="purchase_price" class="form-control" step="0.01">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Selling Price ($) <span class="text-danger">*</span></label>
                                <input type="number" name="selling_price" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Current Stock <span class="text-danger">*</span></label>
                                <input type="number" name="current_stock" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Reorder Level</label>
                                <input type="number" name="reorder_level" class="form-control" value="10">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control">
                            </div>
                        </div>
                        <div class="alert alert-info mt-2">
                            <i class="fas fa-info-circle"></i> Sample medicines: Paracetamol, Ibuprofen, Amoxicillin, Vitamin C, etc.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Medicine</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#medicinesTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc']]
            });
        });
    </script>
</body>
</html>