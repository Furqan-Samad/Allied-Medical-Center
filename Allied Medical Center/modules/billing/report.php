<?php
// modules/billing/report.php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
$db = (new Database())->getConnection();

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

$revenue = $db->prepare("SELECT COALESCE(SUM(total_amount), 0) as total FROM bills WHERE MONTH(bill_date) = ? AND YEAR(bill_date) = ? AND payment_status = 'Paid'");
$revenue->execute([$month, $year]);
$total_revenue = $revenue->fetch(PDO::FETCH_ASSOC)['total'];

$bills = $db->prepare("SELECT * FROM bills WHERE MONTH(bill_date) = ? AND YEAR(bill_date) = ? ORDER BY bill_date DESC");
$bills->execute([$month, $year]);
$bills_list = $bills->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Report - Allied Medical Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Financial Report</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="row mb-4">
                <div class="col-md-4">
                    <select name="month" class="form-control">
                        <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo $m == $month ? 'selected' : ''; ?>><?php echo date('F', mktime(0,0,0,$m,1)); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="year" class="form-control">
                        <?php for($y=2020; $y<=date('Y'); $y++): ?>
                        <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </div>
            </form>

            <h4>Report for <?php echo date('F Y', mktime(0,0,0,$month,1,$year)); ?></h4>
            <p><strong>Total Revenue:</strong> $<?php echo number_format($total_revenue, 2); ?></p>
            
            <table class="table table-bordered">
                <thead>
                    <tr><th>Bill No</th><th>Date</th><th>Amount</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach($bills_list as $bill): ?>
                    <tr>
                        <td><?php echo $bill['bill_number']; ?></td>
                        <td><?php echo $bill['bill_date']; ?></td>
                        <td>$<?php echo number_format($bill['total_amount'], 2); ?></td>
                        <td><?php echo $bill['payment_status']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>