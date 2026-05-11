<?php
// modules/billing/generate_bill.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$error = '';
$success = '';
$bill_number = generateBillNumber($db);

// Fetch patients
$patients = $db->query("SELECT p.*, u.full_name FROM patients p JOIN users u ON p.user_id = u.user_id")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $db->beginTransaction();
        
        $patient_id = $_POST['patient_id'];
        $bill_date = $_POST['bill_date'];
        $subtotal = $_POST['subtotal'];
        $tax = $_POST['tax'] ?? 0;
        $discount = $_POST['discount'] ?? 0;
        $total = $subtotal + $tax - $discount;
        
        // Insert bill
        $query = "INSERT INTO bills (bill_number, patient_id, bill_date, subtotal, tax_amount, discount_amount, total_amount, created_by) 
                  VALUES (:bill_no, :patient_id, :date, :subtotal, :tax, :discount, :total, :user)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':bill_no' => $bill_number,
            ':patient_id' => $patient_id,
            ':date' => $bill_date,
            ':subtotal' => $subtotal,
            ':tax' => $tax,
            ':discount' => $discount,
            ':total' => $total,
            ':user' => $_SESSION['user_id']
        ]);
        
        $bill_id = $db->lastInsertId();
        
        // Insert bill items
        $item_names = $_POST['item_name'] ?? [];
        $item_quantities = $_POST['quantity'] ?? [];
        $item_prices = $_POST['price'] ?? [];
        
        for($i = 0; $i < count($item_names); $i++) {
            if(!empty($item_names[$i]) && !empty($item_prices[$i])) {
                $item_total = ($item_quantities[$i] ?? 1) * $item_prices[$i];
                $item_query = "INSERT INTO bill_items (bill_id, item_description, quantity, unit_price, total_price) 
                               VALUES (:bill_id, :desc, :qty, :price, :total)";
                $item_stmt = $db->prepare($item_query);
                $item_stmt->execute([
                    ':bill_id' => $bill_id,
                    ':desc' => $item_names[$i],
                    ':qty' => $item_quantities[$i] ?? 1,
                    ':price' => $item_prices[$i],
                    ':total' => $item_total
                ]);
            }
        }
        
        $db->commit();
        $_SESSION['success'] = "Bill generated successfully! Bill #: " . $bill_number;
        header("Location: view_bill.php?id=" . $bill_id);
        exit();
        
    } catch(Exception $e) {
        $db->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Bill - HMS</title>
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
        .form-container { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .item-row { background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 10px; }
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
            <a href="manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="generate_bill.php" class="nav-link active"><i class="fas fa-plus-circle"></i> New Bill</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h2><i class="fas fa-plus-circle"></i> Generate New Bill</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" id="billForm">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Bill Number</label>
                        <input type="text" class="form-control" value="<?php echo $bill_number; ?>" readonly>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Bill Date</label>
                        <input type="date" name="bill_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Select Patient</label>
                        <select name="patient_id" class="form-control" required>
                            <option value="">Select Patient</option>
                            <?php foreach($patients as $patient): ?>
                            <option value="<?php echo $patient['patient_id']; ?>">
                                <?php echo $patient['full_name']; ?> (<?php echo $patient['patient_number']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <h4 class="mt-4">Bill Items</h4>
                <div id="itemsContainer">
                    <div class="item-row">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="item_name[]" class="form-control" placeholder="Item description">
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="quantity[]" class="form-control quantity" placeholder="Qty" value="1">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="price[]" class="form-control price" placeholder="Price" step="0.01">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger remove-item"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="button" id="addItem" class="btn btn-secondary mt-2"><i class="fas fa-plus"></i> Add Item</button>

                <div class="row mt-4">
                    <div class="col-md-4 offset-md-8">
                        <div class="card">
                            <div class="card-body">
                                <p><strong>Subtotal:</strong> $<span id="subtotal">0.00</span></p>
                                <p><strong>Tax (10%):</strong> $<span id="tax">0.00</span></p>
                                <p><strong>Discount:</strong> $<input type="number" name="discount" id="discount" class="form-control" value="0" step="0.01"></p>
                                <hr>
                                <h4><strong>Total:</strong> $<span id="total">0.00</span></h4>
                                <input type="hidden" name="subtotal" id="subtotal_input">
                                <input type="hidden" name="tax" id="tax_input">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Generate Bill</button>
                    <a href="manage_bills.php" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function calculateTotal() {
            let subtotal = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                let qty = parseFloat(row.querySelector('.quantity').value) || 0;
                let price = parseFloat(row.querySelector('.price').value) || 0;
                subtotal += qty * price;
            });
            
            let tax = subtotal * 0.10;
            let discount = parseFloat(document.getElementById('discount').value) || 0;
            let total = subtotal + tax - discount;
            
            document.getElementById('subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('tax').innerText = tax.toFixed(2);
            document.getElementById('total').innerText = total.toFixed(2);
            document.getElementById('subtotal_input').value = subtotal;
            document.getElementById('tax_input').value = tax;
        }
        
        document.getElementById('addItem').addEventListener('click', function() {
            let container = document.getElementById('itemsContainer');
            let newRow = document.createElement('div');
            newRow.className = 'item-row';
            newRow.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="item_name[]" class="form-control" placeholder="Item description">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="quantity[]" class="form-control quantity" placeholder="Qty" value="1">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="price[]" class="form-control price" placeholder="Price" step="0.01">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-item"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(newRow);
            attachEvents();
        });
        
        function attachEvents() {
            document.querySelectorAll('.quantity, .price, #discount').forEach(el => {
                el.removeEventListener('input', calculateTotal);
                el.addEventListener('input', calculateTotal);
            });
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.removeEventListener('click', function(e) {
                    if(document.querySelectorAll('.item-row').length > 1) {
                        this.closest('.item-row').remove();
                        calculateTotal();
                    } else {
                        alert("At least one item is required");
                    }
                });
                btn.addEventListener('click', function(e) {
                    if(document.querySelectorAll('.item-row').length > 1) {
                        this.closest('.item-row').remove();
                        calculateTotal();
                    } else {
                        alert("At least one item is required");
                    }
                });
            });
        }
        
        attachEvents();
        calculateTotal();
    </script>
</body>
</html>