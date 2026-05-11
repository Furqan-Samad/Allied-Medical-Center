<?php
// modules/patient/manage_patients.php - WITH BLACK TABLE HEADERS
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Handle deletion
if(isset($_GET['delete'])) {
    $patient_id = $_GET['delete'];
    try {
        // Get user_id first to delete from users table as well
        $stmt = $db->prepare("SELECT user_id FROM patients WHERE patient_id = ?");
        $stmt->execute([$patient_id]);
        $user_id = $stmt->fetchColumn();
        
        $stmt = $db->prepare("DELETE FROM patients WHERE patient_id = ?");
        $stmt->execute([$patient_id]);
        
        if($user_id) {
            $stmt = $db->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
        }
        
        $_SESSION['success'] = "Patient deleted successfully!";
        header('Location: manage_patients.php');
        exit();
    } catch(Exception $e) {
        $_SESSION['error'] = "Cannot delete patient with existing records";
    }
}

// Get all patients with JOIN
$query = "SELECT p.*, u.full_name, u.email, u.phone, u.created_at 
          FROM patients p 
          JOIN users u ON p.user_id = u.user_id 
          ORDER BY p.patient_id DESC";
$patients = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Management - Allied Medical Center</title>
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
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            padding: 20px;
            overflow-y: auto;
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-primary { background: linear-gradient(135deg, #1e5799, #2b7abf); border: none; }
        .btn-primary:hover { transform: translateY(-2px); }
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
        
        /* BLACK TABLE HEADERS */
        .table thead th {
            background: #000000 !important;
            color: #ffffff !important;
            font-weight: 600;
            border: none;
        }
        
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin-bottom: 15px;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #1e5799 !important;
            color: white !important;
            border: none;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header text-center mb-4">
            <i class="fas fa-hospital fa-2x"></i>
            <h4 class="mt-2">Allied Medical Center</h4>
            <small>Patient Management</small>
        </div>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_patients.php" class="nav-link active"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="../pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="../laboratory/manage_tests.php" class="nav-link"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../room/manage_rooms.php" class="nav-link"><i class="fas fa-bed"></i> Room Management</a>
            <a href="../reports/daily_report.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users"></i> Patient Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPatientModal">
                <i class="fas fa-plus"></i> Add New Patient
            </button>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="patientsTable" class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Number</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Blood Group</th>
                                <th>Registration Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($patients)): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-info-circle"></i> No patients found. Click "Add New Patient" to add.
                                    </br>
                                </tr>
                            <?php else: ?>
                                <?php foreach($patients as $patient): ?>
                                <tr>
                                    <td><?php echo $patient['patient_id']; ?></td>
                                    <td><span class="badge bg-primary"><?php echo $patient['patient_number']; ?></span></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($patient['full_name']); ?></strong><br>
                                        <small class="text-muted">ID: <?php echo $patient['patient_id']; ?></small>
                                     </br>
                                    <td><?php echo $patient['email']; ?></br>
                                    <td><?php echo $patient['phone']; ?></br>
                                    <td>
                                        <?php 
                                        $gender_badge = ($patient['gender'] == 'Male') ? 'primary' : (($patient['gender'] == 'Female') ? 'danger' : 'secondary');
                                        ?>
                                        <span class="badge bg-<?php echo $gender_badge; ?>"><?php echo $patient['gender']; ?></span>
                                     </br>
                                    <td><?php echo $patient['blood_group'] ?: '<span class="text-muted">N/A</span>'; ?></br>
                                    <td><?php echo date('d M Y', strtotime($patient['registered_date'])); ?></br>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="viewPatient(<?php echo $patient['patient_id']; ?>)" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning" onclick="editPatient(<?php echo $patient['patient_id']; ?>)" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?delete=<?php echo $patient['patient_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this patient?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                     </br>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    <tr>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Patient Modal -->
    <div class="modal fade" id="addPatientModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> Add New Patient</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="add_patient.php" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="dob" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-control" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Group</label>
                                <select name="blood_group" class="form-control">
                                    <option value="">Select</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Name</label>
                                <input type="text" name="emergency_name" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Phone</label>
                                <input type="text" name="emergency_phone" class="form-control">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Medical History</label>
                                <textarea name="medical_history" class="form-control" rows="2" placeholder="Any previous medical conditions?"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Allergies</label>
                                <textarea name="allergies" class="form-control" rows="2" placeholder="Any known allergies?"></textarea>
                            </div>
                        </div>
                        <div class="alert alert-info mt-2">
                            <i class="fas fa-info-circle"></i> Default login password for patient: <strong>patient123</strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Patient</button>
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
            $('#patientsTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc']],
                language: {
                    search: "🔍 Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ patients",
                    infoEmpty: "Showing 0 to 0 of 0 patients",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "→",
                        previous: "←"
                    }
                }
            });
        });
        
        function viewPatient(id) {
            window.location.href = 'view_patient.php?id=' + id;
        }
        
        function editPatient(id) {
            window.location.href = 'edit_patient.php?id=' + id;
        }
    </script>
</body>
</html>