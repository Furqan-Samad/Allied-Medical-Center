<?php
// modules/appointment/my_appointments.php - Doctor's Appointments (FIXED)
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get doctor's user_id
$user_id = $_SESSION['user_id'];

// Get doctor's appointments - FIXED QUERY (removed p.phone)
$query = "SELECT a.*, u.full_name as patient_name, p.patient_number
          FROM appointments a
          JOIN patients p ON a.patient_id = p.patient_id
          JOIN users u ON p.user_id = u.user_id
          JOIN doctors d ON a.doctor_id = d.doctor_id
          WHERE d.user_id = :user_id
          ORDER BY a.appointment_date DESC, a.appointment_time";

$stmt = $db->prepare($query);
$stmt->execute([':user_id' => $user_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Doctor</title>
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
        .status-scheduled { background: #ffc107; color: #000; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .status-completed { background: #28a745; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .status-cancelled { background: #dc3545; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> HMS</h4>
        <nav>
            <a href="../../doctor_dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="my_appointments.php" class="nav-link active"><i class="fas fa-calendar-alt"></i> My Appointments</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h2><i class="fas fa-calendar-alt"></i> My Appointments</h2>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">All Appointments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Patient Name</th>
                                <th>Patient ID</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($appointments)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No appointments found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($appointments as $apt): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($apt['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($apt['patient_name']); ?></br>
                                    <td><?php echo $apt['patient_number']; ?></br>
                                    <td><?php echo htmlspecialchars(substr($apt['symptoms'], 0, 30) ?: 'None'); ?></br>
                                    <td>
                                        <span class="status-<?php echo strtolower($apt['status']); ?>">
                                            <?php echo $apt['status']; ?>
                                        </span>
                                     </br>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $apt['appointment_id']; ?>">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                     </br>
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
                                                <p><strong>Patient:</strong> <?php echo htmlspecialchars($apt['patient_name']); ?></p>
                                                <p><strong>Patient ID:</strong> <?php echo $apt['patient_number']; ?></p>
                                                <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($apt['appointment_date'])); ?></p>
                                                <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></p>
                                                <p><strong>Symptoms:</strong> <?php echo nl2br(htmlspecialchars($apt['symptoms'] ?: 'None')); ?></p>
                                                <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($apt['notes'] ?: 'None')); ?></p>
                                                <p><strong>Status:</strong> <?php echo $apt['status']; ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>