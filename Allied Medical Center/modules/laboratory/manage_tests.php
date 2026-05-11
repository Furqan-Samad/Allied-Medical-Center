<?php
// modules/laboratory/manage_tests.php - Allied Medical Center Laboratory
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
    $stmt = $db->prepare("DELETE FROM laboratory_tests WHERE test_id = ?");
    $stmt->execute([$_GET['delete']]);
    $_SESSION['success'] = "Test deleted successfully!";
    header('Location: manage_tests.php');
    exit();
}

// Get all tests
$tests = $db->query("SELECT lt.*, u.full_name as patient_name, p.patient_number, 
                     doc.full_name as doctor_name, d.specialization
                     FROM laboratory_tests lt
                     LEFT JOIN patients p ON lt.patient_id = p.patient_id
                     LEFT JOIN users u ON p.user_id = u.user_id
                     LEFT JOIN doctors d ON lt.doctor_id = d.doctor_id
                     LEFT JOIN users doc ON d.user_id = doc.user_id
                     ORDER BY lt.test_id DESC")->fetchAll();

// Get patients and doctors for dropdown
$patients = $db->query("SELECT p.*, u.full_name FROM patients p JOIN users u ON p.user_id = u.user_id")->fetchAll();
$doctors = $db->query("SELECT d.*, u.full_name FROM doctors d JOIN users u ON d.user_id = u.user_id")->fetchAll();

// Test types with their normal ranges
$test_types = [
    'Complete Blood Count (CBC)' => [
        'components' => ['WBC', 'RBC', 'Hemoglobin', 'Hematocrit', 'Platelets'],
        'normal_ranges' => [
            'WBC' => '4.5-11.0 x10^3/uL',
            'RBC' => '4.5-5.9 x10^6/uL',
            'Hemoglobin' => '13.5-17.5 g/dL',
            'Hematocrit' => '38.8-50.0 %',
            'Platelets' => '150-450 x10^3/uL'
        ]
    ],
    'Blood Sugar (Glucose)' => [
        'components' => ['Fasting Blood Sugar', 'Random Blood Sugar', 'HbA1c'],
        'normal_ranges' => [
            'Fasting Blood Sugar' => '70-100 mg/dL',
            'Random Blood Sugar' => '<140 mg/dL',
            'HbA1c' => '4-5.6%'
        ]
    ],
    'Lipid Profile' => [
        'components' => ['Total Cholesterol', 'HDL', 'LDL', 'Triglycerides'],
        'normal_ranges' => [
            'Total Cholesterol' => '<200 mg/dL',
            'HDL' => '>40 mg/dL',
            'LDL' => '<100 mg/dL',
            'Triglycerides' => '<150 mg/dL'
        ]
    ],
    'Liver Function Test (LFT)' => [
        'components' => ['ALT', 'AST', 'ALP', 'Bilirubin Total', 'Protein Total'],
        'normal_ranges' => [
            'ALT' => '10-40 U/L',
            'AST' => '10-40 U/L',
            'ALP' => '30-120 U/L',
            'Bilirubin Total' => '0.3-1.2 mg/dL',
            'Protein Total' => '6.0-8.3 g/dL'
        ]
    ],
    'Kidney Function Test (KFT)' => [
        'components' => ['Urea', 'Creatinine', 'Uric Acid', 'Sodium', 'Potassium'],
        'normal_ranges' => [
            'Urea' => '7-20 mg/dL',
            'Creatinine' => '0.6-1.2 mg/dL',
            'Uric Acid' => '3.5-7.2 mg/dL',
            'Sodium' => '135-145 mEq/L',
            'Potassium' => '3.5-5.0 mEq/L'
        ]
    ],
    'Urine Analysis' => [
        'components' => ['Color', 'Appearance', 'pH', 'Specific Gravity', 'Protein', 'Glucose', 'Ketones', 'Blood'],
        'normal_ranges' => [
            'Color' => 'Yellow/Clear',
            'Appearance' => 'Clear',
            'pH' => '4.5-8.0',
            'Specific Gravity' => '1.005-1.030',
            'Protein' => 'Negative',
            'Glucose' => 'Negative',
            'Ketones' => 'Negative',
            'Blood' => 'Negative'
        ]
    ],
    'Thyroid Profile' => [
        'components' => ['TSH', 'T3', 'T4'],
        'normal_ranges' => [
            'TSH' => '0.4-4.0 mIU/L',
            'T3' => '80-200 ng/dL',
            'T4' => '5.0-12.0 ug/dL'
        ]
    ],
    'Vitamin D Test' => [
        'components' => ['Vitamin D (25-Hydroxy)'],
        'normal_ranges' => [
            'Vitamin D (25-Hydroxy)' => '30-100 ng/mL'
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory Management - Allied Medical Center</title>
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
        .btn-primary { background: linear-gradient(135deg, #1e5799, #2b7abf); border: none; }
        .btn-primary:hover { transform: translateY(-2px); }
        .table thead th { background: #000000; color: white; }
        .status-Requested { background: #ffc107; color: #000; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-In-Progress { background: #17a2b8; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-Completed { background: #28a745; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-Cancelled { background: #dc3545; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header text-center mb-4">
            <i class="fas fa-hospital fa-2x"></i>
            <h4 class="mt-2">Allied Medical Center</h4>
            <small>Laboratory Module</small>
        </div>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="../patient/manage_patients.php" class="nav-link"><i class="fas fa-users"></i> Patient Management</a>
            <a href="../doctor/manage_doctors.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Management</a>
            <a href="../appointment/manage_appointments.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="../billing/manage_bills.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="../pharmacy/manage_medicines.php" class="nav-link"><i class="fas fa-capsules"></i> Pharmacy</a>
            <a href="manage_tests.php" class="nav-link active"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../room/manage_rooms.php" class="nav-link"><i class="fas fa-bed"></i> Room Management</a>
            <a href="../reports/daily_report.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-flask"></i> Laboratory Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTestModal">
                <i class="fas fa-plus"></i> Request New Test
            </button>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                <h5 class="mb-0"><i class="fas fa-list"></i> All Test Requests</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="testsTable" class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Test ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Test Name</th>
                                <th>Test Date</th>
                                <th>Fee</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tests as $test): ?>
                            <tr>
                                <td><?php echo $test['test_number']; ?></td>
                                <td><?php echo $test['patient_name']; ?><br><small><?php echo $test['patient_number']; ?></small></td>
                                <td><?php echo $test['doctor_name']; ?><br><small><?php echo $test['specialization']; ?></small></td>
                                <td><?php echo $test['test_name']; ?><br><small><?php echo $test['test_type']; ?></small></td>
                                <td><?php echo date('d M Y', strtotime($test['test_date'])); ?></td>
                                <td>$<?php echo number_format($test['fee'], 2); ?></td>
                                <td><span class="status-<?php echo $test['status']; ?>"><?php echo $test['status']; ?></span></td>
                                <td>
                                    <a href="view_test.php?id=<?php echo $test['test_id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="?delete=<?php echo $test['test_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this test?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                 </br>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Test Modal -->
    <div class="modal fade" id="addTestModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                    <h5 class="modal-title"><i class="fas fa-flask"></i> Request New Laboratory Test</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="add_test.php" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Select Patient <span class="text-danger">*</span></label>
                                <select name="patient_id" class="form-control" required>
                                    <option value="">Select Patient</option>
                                    <?php foreach($patients as $patient): ?>
                                        <option value="<?php echo $patient['patient_id']; ?>">
                                            <?php echo $patient['full_name']; ?> (<?php echo $patient['patient_number']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Referring Doctor <span class="text-danger">*</span></label>
                                <select name="doctor_id" class="form-control" required>
                                    <option value="">Select Doctor</option>
                                    <?php foreach($doctors as $doctor): ?>
                                        <option value="<?php echo $doctor['doctor_id']; ?>">
                                            <?php echo $doctor['full_name']; ?> - <?php echo $doctor['specialization']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Test Name <span class="text-danger">*</span></label>
                                <select name="test_name" id="test_name" class="form-control" required>
                                    <option value="">Select Test Type</option>
                                    <?php foreach($test_types as $test_name => $details): ?>
                                        <option value="<?php echo $test_name; ?>"><?php echo $test_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Test Date <span class="text-danger">*</span></label>
                                <input type="date" name="test_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Test Fee ($)</label>
                                <input type="number" name="fee" class="form-control" step="0.01" placeholder="Enter test fee">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Priority</label>
                                <select name="priority" class="form-control">
                                    <option value="Routine">Routine</option>
                                    <option value="Urgent">Urgent</option>
                                    <option value="Emergency">Emergency</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label>Clinical Notes / Symptoms</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Any specific clinical information..."></textarea>
                            </div>
                        </div>
                        
                        <!-- Test Components Info -->
                        <div class="alert alert-info mt-2" id="testInfo">
                            <i class="fas fa-info-circle"></i> Select a test above to see its components and normal ranges.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Request Test</button>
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
            $('#testsTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc']]
            });
        });
        
        // Test information display
        const testTypes = <?php echo json_encode($test_types); ?>;
        
        $('#test_name').change(function() {
            const testName = $(this).val();
            if(testName && testTypes[testName]) {
                const details = testTypes[testName];
                let html = '<strong>' + testName + '</strong><br>';
                html += '<strong>Components tested:</strong><br>';
                html += '<ul>';
                details.components.forEach(comp => {
                    html += '<li><strong>' + comp + ':</strong> Normal range: ' + details.normal_ranges[comp] + '</li>';
                });
                html += '</ul>';
                $('#testInfo').html(html).removeClass('alert-info').addClass('alert-success');
            } else {
                $('#testInfo').html('<i class="fas fa-info-circle"></i> Select a test above to see its components and normal ranges.')
                    .removeClass('alert-success').addClass('alert-info');
            }
        });
    </script>
</body>
</html>