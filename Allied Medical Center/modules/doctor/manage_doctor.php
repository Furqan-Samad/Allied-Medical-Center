<?php
// modules/doctor/manage_doctors.php - ALLIED MEDICAL CENTER
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle delete
if(isset($_GET['delete'])) {
    try {
        $stmt = $db->prepare("SELECT user_id FROM doctors WHERE doctor_id = ?");
        $stmt->execute([$_GET['delete']]);
        $user_id = $stmt->fetchColumn();
        $stmt = $db->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $stmt->execute([$_GET['delete']]);
        if($user_id) {
            $stmt = $db->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
        }
        $_SESSION['success'] = "Doctor deleted successfully!";
    } catch(Exception $e) {
        $_SESSION['error'] = "Cannot delete doctor with existing appointments";
    }
    header('Location: manage_doctors.php');
    exit();
}

// Toggle status
if(isset($_GET['toggle'])) {
    $stmt = $db->prepare("UPDATE doctors SET is_available = NOT is_available WHERE doctor_id = ?");
    $stmt->execute([$_GET['toggle']]);
    header('Location: manage_doctors.php');
    exit();
}

// FORCE READ FROM DATABASE - NO CACHING
$query = "SELECT d.*, u.full_name, u.email, u.phone, dept.dept_name 
          FROM doctors d 
          LEFT JOIN users u ON d.user_id = u.user_id 
          LEFT JOIN departments dept ON d.dept_id = dept.dept_id 
          ORDER BY d.doctor_id DESC";

$doctors = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

// Get departments for modal
$departments = $db->query("SELECT * FROM departments")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Management - Allied Medical Center</title>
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
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .status-available { background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-busy { background: #f8d7da; color: #721c24; padding: 5px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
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
        .btn-primary:hover { transform: translateY(-2px); }
        .table thead th {
            background: #000000;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="manage_doctors.php" class="nav-link active"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/book_appointment.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-md"></i> Doctor Management</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                <i class="fas fa-plus"></i> Add New Doctor
            </button>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                <h5 class="mb-0"><i class="fas fa-list"></i> All Doctors (Database: <?php echo count($doctors); ?> records)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Specialization</th>
                                <th>Department</th>
                                <th>Qualification</th>
                                <th>Experience</th>
                                <th>Fee ($)</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($doctors)): ?>
                                <tr>
                                    <td colspan="9" class="text-center">No doctors found in database. Click "Add New Doctor" to add.绍
                                </tr>
                            <?php else: ?>
                                <?php foreach($doctors as $doctor): ?>
                                <tr>
                                    <td><?php echo $doctor['doctor_number']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($doctor['full_name'] ?? 'N/A'); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($doctor['email'] ?? 'N/A'); ?></small>
                                     </br>
                                    <td><?php echo htmlspecialchars($doctor['specialization'] ?? 'N/A'); ?></br>
                                    <td><?php echo $doctor['dept_name'] ?: 'N/A'; ?></br>
                                    <td><?php echo htmlspecialchars($doctor['qualification'] ?? 'N/A'); ?></br>
                                    <td><?php echo ($doctor['experience_years'] ?? 0); ?> yrs</br>
                                    <td>$<?php echo number_format($doctor['consultation_fee'] ?? 0, 2); ?></br>
                                    <td>
                                        <span class="status-<?php echo ($doctor['is_available'] ?? 1) ? 'available' : 'busy'; ?>">
                                            <?php echo ($doctor['is_available'] ?? 1) ? 'Available' : 'Busy'; ?>
                                        </span>
                                     </br>
                                    <td>
                                        <a href="?toggle=<?php echo $doctor['doctor_id']; ?>" class="btn btn-sm btn-<?php echo ($doctor['is_available'] ?? 1) ? 'warning' : 'success'; ?>" title="Toggle Status">
                                            <i class="fas <?php echo ($doctor['is_available'] ?? 1) ? 'fa-pause' : 'fa-play'; ?>"></i>
                                        </a>
                                        <a href="?delete=<?php echo $doctor['doctor_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this doctor?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                     </br>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Doctor Modal -->
    <div class="modal fade" id="addDoctorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                    <h5 class="modal-title"><i class="fas fa-user-md"></i> Add New Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="add_doctor.php" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Specialization <span class="text-danger">*</span></label>
                                <input type="text" name="specialization" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Qualification <span class="text-danger">*</span></label>
                                <input type="text" name="qualification" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Experience (Years)</label>
                                <input type="number" name="experience" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Consultation Fee ($) <span class="text-danger">*</span></label>
                                <input type="number" name="fee" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Department</label>
                                <select name="dept_id" class="form-control">
                                    <option value="">Select Department</option>
                                    <?php foreach($departments as $dept): ?>
                                        <option value="<?php echo $dept['dept_id']; ?>"><?php echo $dept['dept_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="alert alert-info mt-2">
                            <i class="fas fa-info-circle"></i> Default password: <strong>doctor123</strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>