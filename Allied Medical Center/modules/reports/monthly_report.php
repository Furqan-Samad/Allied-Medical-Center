<?php
// modules/reports/monthly_report.php - Monthly Report
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$month = isset($_GET['month']) ? $_GET['month'] : date('m');

// Get monthly statistics
$total_patients = $db->query("SELECT COUNT(*) FROM patients WHERE MONTH(registered_date) = $month AND YEAR(registered_date) = $year")->fetchColumn();
$total_appointments = $db->query("SELECT COUNT(*) FROM appointments WHERE MONTH(appointment_date) = $month AND YEAR(appointment_date) = $year")->fetchColumn();
$completed_appointments = $db->query("SELECT COUNT(*) FROM appointments WHERE MONTH(appointment_date) = $month AND YEAR(appointment_date) = $year AND status = 'Completed'")->fetchColumn();
$total_revenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE MONTH(bill_date) = $month AND YEAR(bill_date) = $year AND payment_status = 'Paid'")->fetchColumn();
$pending_bills = $db->query("SELECT COUNT(*) FROM bills WHERE MONTH(bill_date) = $month AND YEAR(bill_date) = $year AND payment_status = 'Pending'")->fetchColumn();

// Get monthly appointments
$appointments = $db->prepare("SELECT a.*, u.full_name as patient_name, doc.full_name as doctor_name
                              FROM appointments a
                              JOIN patients p ON a.patient_id = p.patient_id
                              JOIN users u ON p.user_id = u.user_id
                              JOIN doctors d ON a.doctor_id = d.doctor_id
                              JOIN users doc ON d.user_id = doc.user_id
                              WHERE MONTH(a.appointment_date) = :month AND YEAR(a.appointment_date) = :year
                              ORDER BY a.appointment_date DESC");
$appointments->execute([':month' => $month, ':year' => $year]);
$appointments_list = $appointments->fetchAll(PDO::FETCH_ASSOC);

// Get daily revenue for chart
$daily_revenue = [];
for($d=1; $d<=31; $d++) {
    $daily_revenue[$d] = 0;
}
$revenue_data = $db->query("SELECT DAY(bill_date) as day, COALESCE(SUM(total_amount), 0) as total 
                            FROM bills WHERE MONTH(bill_date) = $month AND YEAR(bill_date) = $year AND payment_status = 'Paid'
                            GROUP BY DAY(bill_date)")->fetchAll();
foreach($revenue_data as $data) {
    $daily_revenue[$data['day']] = $data['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report - Allied Medical Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            .sidebar, .no-print, canvas { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="daily_report.php" class="nav-link"><i class="fas fa-calendar-day"></i> Daily Report</a>
            <a href="monthly_report.php" class="nav-link active"><i class="fas fa-calendar-month"></i> Monthly Report</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2><i class="fas fa-calendar-month"></i> Monthly Report</h2>
            <form method="GET" class="row g-2">
                <div class="col-auto">
                    <select name="year" class="form-control">
                        <?php for($y=2020; $y<=date('Y'); $y++): ?>
                            <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <select name="month" class="form-control">
                        <option value="01" <?php echo $month == '01' ? 'selected' : ''; ?>>January</option>
                        <option value="02" <?php echo $month == '02' ? 'selected' : ''; ?>>February</option>
                        <option value="03" <?php echo $month == '03' ? 'selected' : ''; ?>>March</option>
                        <option value="04" <?php echo $month == '04' ? 'selected' : ''; ?>>April</option>
                        <option value="05" <?php echo $month == '05' ? 'selected' : ''; ?>>May</option>
                        <option value="06" <?php echo $month == '06' ? 'selected' : ''; ?>>June</option>
                        <option value="07" <?php echo $month == '07' ? 'selected' : ''; ?>>July</option>
                        <option value="08" <?php echo $month == '08' ? 'selected' : ''; ?>>August</option>
                        <option value="09" <?php echo $month == '09' ? 'selected' : ''; ?>>September</option>
                        <option value="10" <?php echo $month == '10' ? 'selected' : ''; ?>>October</option>
                        <option value="11" <?php echo $month == '11' ? 'selected' : ''; ?>>November</option>
                        <option value="12" <?php echo $month == '12' ? 'selected' : ''; ?>>December</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </div>
                <div class="col-auto">
                    <button onclick="window.print()" class="btn btn-success">Print Report</button>
                </div>
            </form>
        </div>

        <div class="card text-center">
            <div class="card-body">
                <h3><i class="fas fa-hospital"></i> Allied Medical Center</h3>
                <h5>Monthly Report - <?php echo date('F Y', mktime(0,0,0,$month,1,$year)); ?></h5>
            </div>
        </div>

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

        <!-- Revenue Chart -->
        <div class="card no-print">
            <div class="card-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Daily Revenue Chart</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>

        <!-- Monthly Appointments -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> <?php echo date('F Y', mktime(0,0,0,$month,1,$year)); ?> Appointments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient Name</th>
                                <th>Doctor Name</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($appointments_list)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No appointments for this month</br>
                                </tr>
                            <?php else: ?>
                                <?php foreach($appointments_list as $apt): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($apt['appointment_date'])); ?></td>
                                    <td><?php echo $apt['patient_name']; ?></td>
                                    <td><?php echo $apt['doctor_name']; ?></td>
                                    <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                    <td><?php echo $apt['status']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Revenue Chart
        var ctx = document.getElementById('revenueChart').getContext('2d');
        var revenueChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [<?php for($i=1; $i<=31; $i++) echo "'Day $i',"; ?>],
                datasets: [{
                    label: 'Daily Revenue ($)',
                    data: [<?php for($i=1; $i<=31; $i++) echo $daily_revenue[$i] . ","; ?>],
                    backgroundColor: '#1e5799',
                    borderColor: '#2b7abf',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Revenue ($)' }
                    },
                    x: {
                        title: { display: true, text: 'Day of Month' }
                    }
                }
            }
        });
    </script>
</body>
</html>