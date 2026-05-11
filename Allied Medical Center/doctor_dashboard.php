<?php
// doctor_dashboard.php - Allied Medical Center Doctor Dashboard
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';
$db = (new Database())->getConnection();

// Get doctor's info
$stmt = $db->prepare("SELECT d.*, u.full_name, u.email 
                      FROM doctors d 
                      JOIN users u ON d.user_id = u.user_id 
                      WHERE d.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

// Get today's appointments
$today = $db->prepare("SELECT a.*, u.full_name as patient_name, p.patient_number 
                       FROM appointments a
                       JOIN patients p ON a.patient_id = p.patient_id
                       JOIN users u ON p.user_id = u.user_id
                       WHERE a.doctor_id = ? AND a.appointment_date = CURDATE()
                       ORDER BY a.appointment_time");
$today->execute([$doctor['doctor_id']]);
$today_appointments = $today->fetchAll();

// Get upcoming appointments
$upcoming = $db->prepare("SELECT a.*, u.full_name as patient_name, p.patient_number 
                          FROM appointments a
                          JOIN patients p ON a.patient_id = p.patient_id
                          JOIN users u ON p.user_id = u.user_id
                          WHERE a.doctor_id = ? AND a.appointment_date > CURDATE() AND a.status != 'Cancelled'
                          ORDER BY a.appointment_date LIMIT 10");
$upcoming->execute([$doctor['doctor_id']]);
$upcoming_appointments = $upcoming->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Medical Center - Doctor Dashboard</title>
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
        .status-scheduled { background: #ffc107; color: #000; padding: 5px 10px; border-radius: 20px; font-size: 11px; display: inline-block; }
        .status-completed { background: #28a745; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; display: inline-block; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="doctor_dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="modules/appointment/my_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> My Appointments</a>
            <a href="modules/patient/search_patient.php" class="nav-link"><i class="fas fa-search"></i> Search Patients</a>
            <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="welcome-card">
            <div class="row">
                <div class="col-md-8">
                    <h2><i class="fas fa-user-md"></i> Welcome, Dr. <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
                    <p class="mb-0"><?php echo htmlspecialchars($doctor['specialization']); ?> | <?php echo htmlspecialchars($doctor['qualification']); ?></p>
                    <p class="mb-0"><small><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($doctor['email']); ?></small></p>
                </div>
                <div class="col-md-4 text-end">
                    <h3><?php echo date('d M Y'); ?></h3>
                    <p><?php echo date('l'); ?></p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Today's Appointments</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($today_appointments)): ?>
                            <div class="alert alert-info">No appointments scheduled for today.</div>
                        <?php else: ?>
                            <?php foreach($today_appointments as $apt): ?>
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></strong><br>
                                        <?php echo htmlspecialchars($apt['patient_name']); ?>
                                    </div>
                                    <div>
                                        <span class="status-scheduled"><?php echo $apt['status']; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-week"></i> Upcoming Appointments</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($upcoming_appointments)): ?>
                            <div class="alert alert-info">No upcoming appointments.</div>
                        <?php else: ?>
                            <?php foreach($upcoming_appointments as $apt): ?>
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><?php echo date('d M Y', strtotime($apt['appointment_date'])); ?></strong><br>
                                        <?php echo htmlspecialchars($apt['patient_name']); ?>
                                    </div>
                                    <div>
                                        <span class="status-scheduled"><?php echo $apt['status']; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-chart-simple"></i> Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-box">
                            <h3><?php echo count($today_appointments); ?></h3>
                            <p>Today's Appointments</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box">
                            <h3><?php echo count($upcoming_appointments); ?></h3>
                            <p>Upcoming Appointments</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box">
                            <h3>$<?php echo number_format($doctor['consultation_fee'], 2); ?></h3>
                            <p>Consultation Fee</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>