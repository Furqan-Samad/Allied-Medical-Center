<?php
// receptionist_dashboard.php - Allied Medical Center Receptionist Dashboard
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';
$db = (new Database())->getConnection();

// Get counts
$today_appointments = $db->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()")->fetchColumn();
$total_patients = $db->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$total_doctors = $db->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Medical Center - Receptionist Dashboard</title>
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
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            padding: 20px;
            overflow-y: auto;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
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
        .welcome-card {
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .btn-primary, .btn-success, .btn-info {
            transition: transform 0.2s;
        }
        .btn-primary:hover, .btn-success:hover, .btn-info:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="receptionist_dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="modules/patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patients</a>
            <a href="modules/appointment/book_appointment.php" class="nav-link"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
            <a href="modules/appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="welcome-card">
            <div class="row">
                <div class="col-md-8">
                    <h2><i class="fas fa-tty"></i> Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
                    <p class="mb-0">Receptionist Dashboard</p>
                </div>
                <div class="col-md-4 text-end">
                    <h3><?php echo date('d M Y'); ?></h3>
                    <p><?php echo date('l'); ?></p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-calendar-day fa-3x" style="color: #1e5799;"></i>
                        <h3><?php echo $today_appointments; ?></h3>
                        <p>Today's Appointments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x" style="color: #28a745;"></i>
                        <h3><?php echo $total_patients; ?></h3>
                        <p>Total Patients</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-md fa-3x" style="color: #17a2b8;"></i>
                        <h3><?php echo $total_doctors; ?></h3>
                        <p>Total Doctors</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-user-plus fa-3x" style="color: #1e5799;"></i>
                        <h5 class="mt-2">Add New Patient</h5>
                        <a href="modules/patient/manage_patients.php" class="btn btn-primary btn-sm mt-2">Go</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-plus fa-3x" style="color: #28a745;"></i>
                        <h5 class="mt-2">Book Appointment</h5>
                        <a href="modules/appointment/book_appointment.php" class="btn btn-success btn-sm mt-2">Go</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-alt fa-3x" style="color: #17a2b8;"></i>
                        <h5 class="mt-2">View Appointments</h5>
                        <a href="modules/appointment/manage_appointments.php" class="btn btn-info btn-sm mt-2">Go</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>