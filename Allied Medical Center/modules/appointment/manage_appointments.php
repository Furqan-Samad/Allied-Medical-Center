<?php
// modules/appointment/manage_appointments.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Handle status update
if(isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];
    
    $update = "UPDATE appointments SET status = :status WHERE appointment_id = :id";
    $stmt = $db->prepare($update);
    $stmt->execute([':status' => $status, ':id' => $appointment_id]);
    $success = "Appointment status updated!";
}

// Handle cancellation
if(isset($_GET['cancel'])) {
    $appointment_id = $_GET['cancel'];
    $update = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = :id";
    $stmt = $db->prepare($update);
    $stmt->execute([':id' => $appointment_id]);
    header('Location: manage_appointments.php');
    exit();
}

// Filter by date
$filter_date = $_GET['date'] ?? date('Y-m-d');

// Fetch appointments
$query = "SELECT a.*, u.full_name as patient_name, p.patient_number, 
          doc.full_name as doctor_name, d.specialization
          FROM appointments a
          JOIN patients p ON a.patient_id = p.patient_id
          JOIN users u ON p.user_id = u.user_id
          JOIN doctors d ON a.doctor_id = d.doctor_id
          JOIN users doc ON d.user_id = doc.user_id
          WHERE a.appointment_date = :date
          ORDER BY a.appointment_time";
$stmt = $db->prepare($query);
$stmt->execute([':date' => $filter_date]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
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
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 20px;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .status-scheduled { background: #17a2b8; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-completed { background: #28a745; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-cancelled { background: #dc3545; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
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
            <a href="book_appointment.php" class="nav-link"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
            <a href="manage_appointments.php" class="nav-link active"><i class="fas fa-calendar-alt"></i> Manage Appointments</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h2><i class="fas fa-calendar-alt"></i> Manage Appointments</h2>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label>Filter by Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo $filter_date; ?>">
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary form-control">Filter</button>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="book_appointment.php" class="btn btn-success">
                            <i class="fas fa-plus"></i> New Appointment
                        </a>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <?php if(count($appointments) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Token</th>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($appointments as $apt): ?>
                            <tr>
                                <td><span class="badge bg-secondary">#<?php echo $apt['token_number']; ?></span></td>
                                <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                <td>
                                    <strong><?php echo $apt['patient_name']; ?></strong><br>
                                    <small class="text-muted">ID: <?php echo $apt['patient_number']; ?></small>
                                </td>
                                <td><?php echo $apt['doctor_name']; ?> <br>
                                    <small><?php echo $apt['specialization']; ?></small>
                                </td>
                                <td>
                                    <span class="status-<?php echo strtolower($apt['status']); ?>">
                                        <?php echo $apt['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $apt['appointment_id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $apt['appointment_id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?cancel=<?php echo $apt['appointment_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </td>
                            </tr>
                            
                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $apt['appointment_id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Appointment Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Appointment #:</strong> <?php echo $apt['appointment_number']; ?></p>
                                            <p><strong>Patient:</strong> <?php echo $apt['patient_name']; ?></p>
                                            <p><strong>Doctor:</strong> <?php echo $apt['doctor_name']; ?></p>
                                            <p><strong>Date:</strong> <?php echo $apt['appointment_date']; ?></p>
                                            <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></p>
                                            <p><strong>Symptoms:</strong> <?php echo $apt['symptoms'] ?: 'N/A'; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status Modal -->
                            <div class="modal fade" id="statusModal<?php echo $apt['appointment_id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <div class="modal-header bg-warning">
                                                <h5 class="modal-title">Update Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="appointment_id" value="<?php echo $apt['appointment_id']; ?>">
                                                <select name="status" class="form-control" required>
                                                    <option value="Scheduled" <?php echo $apt['status'] == 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                                    <option value="Completed" <?php echo $apt['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="Cancelled" <?php echo $apt['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="alert alert-info">No appointments found for this date.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>