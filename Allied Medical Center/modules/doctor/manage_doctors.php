<?php
// modules/doctor/manage_doctors.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Handle status toggle
if(isset($_GET['toggle_status'])) {
    $doctor_id = $_GET['toggle_status'];
    $stmt = $db->prepare("UPDATE doctors SET is_available = NOT is_available WHERE doctor_id = ?");
    $stmt->execute([$doctor_id]);
    header('Location: manage_doctors.php');
    exit();
}

// Handle deletion
if(isset($_GET['delete'])) {
    $doctor_id = $_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $stmt->execute([$doctor_id]);
        $_SESSION['success'] = "Doctor deleted successfully!";
    } catch(Exception $e) {
        $_SESSION['error'] = "Cannot delete doctor with existing appointments";
    }
    header('Location: manage_doctors.php');
    exit();
}

// Get all doctors with details
$query = "SELECT d.*, u.full_name, u.email, u.phone, dept.dept_name 
          FROM doctors d 
          JOIN users u ON d.user_id = u.user_id 
          LEFT JOIN departments dept ON d.dept_id = dept.dept_id 
          ORDER BY d.doctor_id DESC";
$doctors = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

// Get departments for dropdown
$departments = $db->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Management - Hospital Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
            overflow-y: auto;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-primary { background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; }
        .btn-success { background: #28a745; border: none; }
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
        .status-available { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-busy { background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header text-center mb-4">
            <i class="fas fa-hospital fa-2x"></i>
            <h4 class="mt-2">HMS</h4>
            <small>Hospital Management</small>
        </div>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="manage_doctors.php" class="nav-link active"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="../pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="../laboratory/manage_tests.php" class="nav-link"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../room/manage_rooms.php" class="nav-link"><i class="fas fa-bed"></i> Room Management</a>
            <a href="../reports/view_reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-md"></i> Doctor Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                <i class="fas fa-plus"></i> Add New Doctor
            </button>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="doctorsTable" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Doctor ID</th>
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
                            <?php foreach($doctors as $doctor): ?>
                            <tr>
                                <td><?php echo $doctor['doctor_id']; ?></td>
                                <td><?php echo $doctor['doctor_number']; ?></td>
                                <td><?php echo $doctor['full_name']; ?></br><small class="text-muted"><?php echo $doctor['email']; ?></small></td>
                                <td><?php echo $doctor['specialization']; ?></td>
                                <td><?php echo $doctor['dept_name']; ?></td>
                                <td><?php echo $doctor['qualification']; ?></td>
                                <td><?php echo $doctor['experience_years']; ?> years</br><small>Since <?php echo date('Y', strtotime($doctor['joining_date'])); ?></small></td>
                                <td>$<?php echo number_format($doctor['consultation_fee'], 2); ?></td>
                                <td>
                                    <?php if($doctor['is_available']): ?>
                                        <span class="status-available"><i class="fas fa-check-circle"></i> Available</span>
                                    <?php else: ?>
                                        <span class="status-busy"><i class="fas fa-clock"></i> Busy</span>
                                    <?php endif; ?>
                                 </br>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewDoctor(<?php echo $doctor['doctor_id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="editDoctor(<?php echo $doctor['doctor_id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?toggle_status=<?php echo $doctor['doctor_id']; ?>" class="btn btn-sm <?php echo $doctor['is_available'] ? 'btn-secondary' : 'btn-success'; ?>">
                                        <i class="fas <?php echo $doctor['is_available'] ? 'fa-pause' : 'fa-play'; ?>"></i>
                                    </a>
                                    <a href="?delete=<?php echo $doctor['doctor_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this doctor?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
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
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-user-md"></i> Add New Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="add_doctor.php" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Specialization *</label>
                                <input type="text" name="specialization" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Qualification *</label>
                                <input type="text" name="qualification" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience (Years)</label>
                                <input type="number" name="experience" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Consultation Fee ($) *</label>
                                <input type="number" name="fee" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <select name="dept_id" class="form-control">
                                    <option value="">Select Department</option>
                                    <?php foreach($departments as $dept): ?>
                                        <option value="<?php echo $dept['dept_id']; ?>"><?php echo $dept['dept_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Available Days</label>
                                <input type="text" name="available_days" class="form-control" placeholder="Mon, Wed, Fri">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Available Time</label>
                                <input type="text" name="available_time" class="form-control" placeholder="9:00 AM - 5:00 PM">
                            </div>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#doctorsTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc']]
            });
        });
        
        function viewDoctor(id) {
            window.location.href = 'view_doctor.php?id=' + id;
        }
        
        function editDoctor(id) {
            window.location.href = 'edit_doctor.php?id=' + id;
        }
    </script>
</body>
</html>