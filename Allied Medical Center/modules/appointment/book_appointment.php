<?php
// modules/appointment/book_appointment.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

// Get patients for dropdown
$patients = $db->query("SELECT p.*, u.full_name FROM patients p JOIN users u ON p.user_id = u.user_id")->fetchAll();

// Get doctors for dropdown
$doctors = $db->query("SELECT d.*, u.full_name FROM doctors d JOIN users u ON d.user_id = u.user_id WHERE d.is_available = 1")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $symptoms = $_POST['symptoms'];
    $notes = $_POST['notes'];
    
    // Validate
    if(empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        $error = "Please fill all required fields";
    } else {
        try {
            // Check if slot is available
            $check = $db->prepare("SELECT COUNT(*) FROM appointments 
                                   WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? 
                                   AND status != 'Cancelled'");
            $check->execute([$doctor_id, $appointment_date, $appointment_time]);
            
            if($check->fetchColumn() > 0) {
                $error = "This time slot is already booked!";
            } else {
                // Generate appointment number
                $apt_num = 'APT' . date('Ymd') . rand(100, 999);
                
                // Insert into database
                $insert = $db->prepare("INSERT INTO appointments 
                    (appointment_number, patient_id, doctor_id, appointment_date, appointment_time, symptoms, notes, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'Scheduled')");
                
                if($insert->execute([$apt_num, $patient_id, $doctor_id, $appointment_date, $appointment_time, $symptoms, $notes])) {
                    $success = "Appointment booked successfully! Reference: " . $apt_num;
                } else {
                    $error = "Failed to book appointment";
                }
            }
        } catch(Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - HMS</title>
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
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> HMS</h4>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="book_appointment.php" class="nav-link active"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
            <a href="manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Manage Appointments</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h2><i class="fas fa-calendar-plus"></i> Book New Appointment</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Patient *</label>
                        <select name="patient_id" class="form-control" required>
                            <option value="">-- Select Patient --</option>
                            <?php foreach($patients as $patient): ?>
                                <option value="<?php echo $patient['patient_id']; ?>">
                                    <?php echo $patient['full_name']; ?> (<?php echo $patient['patient_number']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Doctor *</label>
                        <select name="doctor_id" class="form-control" required>
                            <option value="">-- Select Doctor --</option>
                            <?php foreach($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['doctor_id']; ?>">
                                    <?php echo $doctor['full_name']; ?> - <?php echo $doctor['specialization']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Appointment Date *</label>
                        <input type="date" name="appointment_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Appointment Time *</label>
                        <select name="appointment_time" class="form-control" required>
                            <option value="">-- Select Time --</option>
                            <option value="09:00:00">09:00 AM</option>
                            <option value="10:00:00">10:00 AM</option>
                            <option value="11:00:00">11:00 AM</option>
                            <option value="12:00:00">12:00 PM</option>
                            <option value="14:00:00">02:00 PM</option>
                            <option value="15:00:00">03:00 PM</option>
                            <option value="16:00:00">04:00 PM</option>
                        </select>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label">Symptoms</label>
                        <textarea name="symptoms" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-lg">Book Appointment</button>
                        <a href="manage_appointments.php" class="btn btn-secondary btn-lg">View Appointments</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>