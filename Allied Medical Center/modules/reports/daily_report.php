<?php
// modules/reports/daily_report.php - Daily Report
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$report_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Get daily statistics
$total_patients = $db->query("SELECT COUNT(*) FROM patients WHERE registered_date = '$report_date'")->fetchColumn();
$total_appointments = $db->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = '$report_date'")->fetchColumn();
$completed_appointments = $db->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = '$report_date' AND status = 'Completed'")->fetchColumn();
$cancelled_appointments = $db->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = '$report_date' AND status = 'Cancelled'")->fetchColumn();
$total_revenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE bill_date = '$report_date' AND payment_status = 'Paid'")->fetchColumn();
$pending_bills = $db->query("SELECT COUNT(*) FROM bills WHERE bill_date = '$report_date' AND payment_status = 'Pending'")->fetchColumn();

// Get today's appointments
$appointments = $db->prepare("SELECT a.*, u.full_name as patient_name, p.patient_number, 
                              doc.full_name as doctor_name, d.specialization
                              FROM appointments a
                              JOIN patients p ON a.patient_id = p.patient_id
                              JOIN users u ON p.user_id = u.user_id
                              JOIN doctors d ON a.doctor_id = d.doctor_id
                              JOIN users doc ON d.user_id = doc.user_id
                              WHERE a.appointment_date = :date
                              ORDER BY a.appointment_time");
$appointments->execute([':date' => $report_date]);
$appointments_list = $appointments->fetchAll(PDO::FETCH_ASSOC);

// Get today's bills
$bills = $db->prepare("SELECT b.*, u.full_name as patient_name, p.patient_number 
                       FROM bills b
                       JOIN patients p ON b.patient_id = p.patient_id
                       JOIN users u ON p.user_id = u.user_id
                       WHERE b.bill_date = :date
                       ORDER BY b.bill_id DESC");
$bills->execute([':date' => $report_date]);
$bills_list = $bills->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Report - Allied Medical Center</title>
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
        .stat-box { background: white; border-radius: 10px; padding: 20px; text-align: center; transition: transform 0.3s; }
        .stat-box:hover { transform: translateY(-5px); }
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
        .table thead th { background: #000000; color: white; }
        @media print {
            .sidebar, .no-print { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="../pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="../laboratory/manage_tests.php" class="nav-link"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../room/manage_rooms.php" class="nav-link"><i class="fas fa-bed"></i> Room Management</a>
            <a href="daily_report.php" class="nav-link active"><i class="fas fa-chart-line"></i> Daily Report</a>
            <a href="monthly_report.php" class="nav-link"><i class="fas fa-calendar-month"></i> Monthly Report</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2><i class="fas fa-chart-line"></i> Daily Report</h2>
            <div>
                <form method="GET" class="row g-2">
                    <div class="col-auto">
                        <input type="date" name="date" class="form-control" value="<?php echo $report_date; ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">View Report</button>
                    </div>
                    <div class="col-auto">
                        <button onclick="window.print()" class="btn btn-success">Print Report</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Report Header -->
        <div class="card text-center">
            <div class="card-body">
                <h3><i class="fas fa-hospital"></i> Allied Medical Center</h3>
                <h5>Daily Report - <?php echo date('d F Y', strtotime($report_date)); ?></h5>
                <p class="text-muted">Generated on: <?php echo date('d M Y h:i A'); ?></p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-users fa-2x text-primary"></i>
                    <h3><?php echo $total_patients; ?></h3>
                    <p>New Patients</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-calendar-check fa-2x text-success"></i>
                    <h3><?php echo $total_appointments; ?></h3>
                    <p>Total Appointments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-check-circle fa-2x text-info"></i>
                    <h3><?php echo $completed_appointments; ?></h3>
                    <p>Completed</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-dollar-sign fa-2x text-warning"></i>
                    <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <!-- Today's Appointments -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Today's Appointments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Patient Name</th>
                                <th>Patient ID</th>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($appointments_list)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No appointments for this day</br>
                                </tr>
                            <?php else: ?>
                                <?php foreach($appointments_list as $apt): ?>
                                <tr>
                                    <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                    <td><?php echo $apt['patient_name']; ?></td>
                                    <td><?php echo $apt['patient_number']; ?></td>
                                    <td><?php echo $apt['doctor_name']; ?></td>
                                    <td><?php echo $apt['specialization']; ?></td>
                                    <td><?php echo $apt['status']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Today's Bills -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Today's Bills</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Bill No</th>
                                <th>Patient Name</th>
                                <th>Patient ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($bills_list)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No bills for this day</br>
                                </tr>
                            <?php else: ?>
                                <?php foreach($bills_list as $bill): ?>
                                <tr>
                                    <td><?php echo $bill['bill_number']; ?></td>
                                    <td><?php echo $bill['patient_name']; ?></td>
                                    <td><?php echo $bill['patient_number']; ?></td>
                                    <td>$<?php echo number_format($bill['total_amount'], 2); ?></td>
                                    <td><?php echo $bill['payment_status']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <td colspan="3"><strong>Total Revenue</strong></td>
                                <td colspan="2"><strong>$<?php echo number_format($total_revenue, 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>