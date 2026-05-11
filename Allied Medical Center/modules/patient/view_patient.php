<?php
// modules/patient/view_patient.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$patient_id = $_GET['id'] ?? 0;

$query = "SELECT p.*, u.full_name, u.email, u.phone, u.created_at 
          FROM patients p 
          JOIN users u ON p.user_id = u.user_id 
          WHERE p.patient_id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $patient_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$patient) {
    header('Location: manage_patients.php');
    exit();
}

// Get appointments
$apt_query = "SELECT * FROM appointments WHERE patient_id = :id ORDER BY appointment_date DESC LIMIT 5";
$apt_stmt = $db->prepare($apt_query);
$apt_stmt->execute([':id' => $patient_id]);
$appointments = $apt_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get bills
$bill_query = "SELECT * FROM bills WHERE patient_id = :id ORDER BY bill_date DESC LIMIT 5";
$bill_stmt = $db->prepare($bill_query);
$bill_stmt->execute([':id' => $patient_id]);
$bills = $bill_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient - Hospital Management System</title>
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
        .profile-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .info-card { background: white; border-radius: 15px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> HMS</h4>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_patients.php" class="nav-link active"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="profile-header">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <i class="fas fa-user-circle fa-5x"></i>
                </div>
                <div class="col-md-10">
                    <h2><?php echo $patient['full_name']; ?></h2>
                    <p><i class="fas fa-id-card"></i> Patient ID: <?php echo $patient['patient_number']; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo $patient['email']; ?> | <i class="fas fa-phone"></i> <?php echo $patient['phone']; ?></p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="info-card">
                    <h5><i class="fas fa-info-circle"></i> Personal Information</h5>
                    <hr>
                    <table class="table table-borderless">
                        <tr><th>Gender:</th><td><?php echo $patient['gender']; ?></td></tr>
                        <tr><th>Blood Group:</th><td><?php echo $patient['blood_group']; ?></td></tr>
                        <tr><th>Date of Birth:</th><td><?php echo $patient['date_of_birth']; ?></td></tr>
                        <tr><th>Address:</th><td><?php echo nl2br($patient['address']); ?></td></tr>
                        <tr><th>Registered Date:</th><td><?php echo date('d M Y', strtotime($patient['registered_date'])); ?></td></tr>
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card">
                    <h5><i class="fas fa-ambulance"></i> Emergency Contact</h5>
                    <hr>
                    <table class="table table-borderless">
                        <tr><th>Contact Person:</th><td><?php echo $patient['emergency_contact_name']; ?></td></tr>
                        <tr><th>Contact Number:</th><td><?php echo $patient['emergency_contact_phone']; ?></td></tr>
                    </table>
                </div>
                <div class="info-card">
                    <h5><i class="fas fa-notes-medical"></i> Medical Information</h5>
                    <hr>
                    <p><strong>Medical History:</strong><br><?php echo nl2br($patient['medical_history']); ?></p>
                    <p><strong>Allergies:</strong><br><?php echo nl2br($patient['allergies']); ?></p>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h5><i class="fas fa-calendar-alt"></i> Recent Appointments</h5>
            <hr>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Date</th><th>Time</th><th>Doctor</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($appointments as $apt): ?>
                        <tr>
                            <td><?php echo $apt['appointment_date']; ?></td>
                            <td><?php echo $apt['appointment_time']; ?></td>
                            <td><?php echo $apt['doctor_id']; ?></td>
                            <td><span class="badge bg-info"><?php echo $apt['status']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>