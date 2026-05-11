<?php
// modules/laboratory/view_test.php - COMPLETE WORKING WITH SIMPLE RESULT ENTRY
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$test_id = isset($_GET['id']) ? $_GET['id'] : 0;

$query = "SELECT lt.*, u.full_name as patient_name, p.patient_number, p.gender, p.date_of_birth,
          doc.full_name as doctor_name, d.specialization
          FROM laboratory_tests lt
          JOIN patients p ON lt.patient_id = p.patient_id
          JOIN users u ON p.user_id = u.user_id
          JOIN doctors d ON lt.doctor_id = d.doctor_id
          JOIN users doc ON d.user_id = doc.user_id
          WHERE lt.test_id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $test_id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$result) {
    header('Location: manage_tests.php');
    exit();
}

// Parse results if they exist
$test_results = [];
if($result['result']) {
    $test_results = json_decode($result['result'], true);
}

// Test specific fields based on test name
$test_fields = [];
switch($result['test_name']) {
    case 'Complete Blood Count (CBC)':
        $test_fields = [
            'WBC (White Blood Cells)' => '4.5-11.0 x10^3/uL',
            'RBC (Red Blood Cells)' => '4.5-5.9 x10^6/uL',
            'Hemoglobin' => '13.5-17.5 g/dL',
            'Hematocrit' => '38.8-50.0 %',
            'Platelets' => '150-450 x10^3/uL',
            'MCV' => '80-100 fL',
            'MCH' => '27-33 pg',
            'MCHC' => '32-36 g/dL',
            'Neutrophils' => '40-70 %',
            'Lymphocytes' => '20-40 %',
            'Monocytes' => '2-8 %',
            'Eosinophils' => '1-4 %',
            'Basophils' => '0.5-1 %'
        ];
        break;
    case 'Blood Sugar (Glucose)':
        $test_fields = [
            'Fasting Blood Sugar' => '70-100 mg/dL',
            'Random Blood Sugar' => '<140 mg/dL',
            'Postprandial Blood Sugar' => '<140 mg/dL',
            'HbA1c' => '4-5.6 %'
        ];
        break;
    case 'Lipid Profile':
        $test_fields = [
            'Total Cholesterol' => '<200 mg/dL',
            'HDL Cholesterol' => '>40 mg/dL',
            'LDL Cholesterol' => '<100 mg/dL',
            'Triglycerides' => '<150 mg/dL',
            'VLDL Cholesterol' => '5-40 mg/dL'
        ];
        break;
    case 'Liver Function Test (LFT)':
        $test_fields = [
            'ALT (SGPT)' => '10-40 U/L',
            'AST (SGOT)' => '10-40 U/L',
            'ALP' => '30-120 U/L',
            'Total Bilirubin' => '0.3-1.2 mg/dL',
            'Direct Bilirubin' => '0.0-0.3 mg/dL',
            'Total Protein' => '6.0-8.3 g/dL',
            'Albumin' => '3.5-5.0 g/dL'
        ];
        break;
    case 'Kidney Function Test (KFT)':
        $test_fields = [
            'Urea' => '7-20 mg/dL',
            'Creatinine' => '0.6-1.2 mg/dL',
            'Uric Acid' => '3.5-7.2 mg/dL',
            'Sodium' => '135-145 mEq/L',
            'Potassium' => '3.5-5.0 mEq/L',
            'Chloride' => '98-106 mEq/L'
        ];
        break;
    case 'Urine Analysis':
        $test_fields = [
            'Color' => 'Yellow/Clear',
            'Appearance' => 'Clear',
            'pH' => '4.5-8.0',
            'Specific Gravity' => '1.005-1.030',
            'Protein' => 'Negative',
            'Glucose' => 'Negative',
            'Ketones' => 'Negative',
            'Blood' => 'Negative',
            'Pus Cells' => '0-5 /HPF',
            'RBCs' => '0-2 /HPF'
        ];
        break;
    case 'Thyroid Profile':
        $test_fields = [
            'TSH' => '0.4-4.0 mIU/L',
            'T3' => '80-200 ng/dL',
            'T4' => '5.0-12.0 ug/dL',
            'Free T3' => '2.3-4.2 pg/mL',
            'Free T4' => '0.8-1.8 ng/dL'
        ];
        break;
    case 'Vitamin D Test':
        $test_fields = [
            'Vitamin D (25-Hydroxy)' => '30-100 ng/mL',
            'Vitamin D3' => '30-100 ng/mL',
            'Calcium' => '8.5-10.2 mg/dL'
        ];
        break;
    default:
        $test_fields = ['Test Result' => 'N/A'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Test Results - Allied Medical Center</title>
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
        }
        .main-content { margin-left: 260px; padding: 20px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .report-header {
            background: linear-gradient(135deg, #1e5799, #2b7abf);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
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
        .btn-primary { background: linear-gradient(135deg, #1e5799, #2b7abf); border: none; }
        .btn-primary:hover { transform: translateY(-2px); }
        .table thead th { background: #000000; color: white; }
        .status-Requested { background: #ffc107; color: #000; padding: 5px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-Completed { background: #28a745; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .result-normal { color: #28a745; font-weight: bold; }
        .result-abnormal { color: #dc3545; font-weight: bold; }
        @media print {
            .sidebar, .no-print { display: none; }
            .main-content { margin-left: 0; }
        }
        .result-input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4"><i class="fas fa-hospital"></i> Allied Medical Center</h4>
        <nav>
            <a href="../../dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_tests.php" class="nav-link active"><i class="fas fa-flask"></i> Laboratory</a>
            <a href="../../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="report-header">
            <div class="row">
                <div class="col-md-8">
                    <h2><i class="fas fa-flask"></i> Laboratory Test Report</h2>
                    <p>Test ID: <?php echo $result['test_number']; ?> | <?php echo $result['test_name']; ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <p><strong>Test Date:</strong> <?php echo date('d M Y', strtotime($result['test_date'])); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-<?php echo $result['status']; ?>"><?php echo $result['status']; ?></span>
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, #1e5799, #2b7abf); color: white;">
                        <h5 class="mb-0"><i class="fas fa-user"></i> Patient Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?php echo $result['patient_name']; ?></p>
                        <p><strong>Patient ID:</strong> <?php echo $result['patient_number']; ?></p>
                        <p><strong>Gender:</strong> <?php echo $result['gender']; ?></p>
                        <p><strong>Date of Birth:</strong> <?php echo $result['date_of_birth'] ?: 'N/A'; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-user-md"></i> Doctor Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Referring Doctor:</strong> <?php echo $result['doctor_name']; ?></p>
                        <p><strong>Specialization:</strong> <?php echo $result['specialization']; ?></p>
                        <p><strong>Test Type:</strong> <?php echo $result['test_type'] ?: 'Routine'; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Results Section -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-microscope"></i> Test Results - <?php echo $result['test_name']; ?></h5>
            </div>
            <div class="card-body">
                <?php if($result['status'] == 'Completed' && !empty($test_results)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Parameter</th>
                                    <th>Result</th>
                                    <th>Normal Range</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($test_fields as $field => $normal_range): ?>
                                <tr>
                                    <td><strong><?php echo $field; ?></strong></td>
                                    <td><?php echo isset($test_results[$field]) ? $test_results[$field] : 'Not tested'; ?></td>
                                    <td><?php echo $normal_range; ?></td>
                                    <td>-</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if($result['findings']): ?>
                    <div class="alert alert-info mt-3">
                        <strong>Clinical Findings / Interpretation:</strong><br>
                        <?php echo nl2br($result['findings']); ?>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-clock"></i> Test results are not yet available. Please enter the results below.
                    </div>
                    
                    <!-- SIMPLE ENTER RESULTS FORM -->
                    <form action="update_test.php" method="POST">
                        <input type="hidden" name="test_id" value="<?php echo $test_id; ?>">
                        
                        <div class="row">
                            <?php foreach($test_fields as $field => $normal_range): ?>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong><?php echo $field; ?></strong></label>
                                <input type="text" name="result_<?php echo str_replace(' ', '_', $field); ?>" 
                                       class="form-control" 
                                       placeholder="Enter <?php echo $field; ?> value">
                                <small class="text-muted">Normal range: <?php echo $normal_range; ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><strong>Clinical Findings / Interpretation</strong></label>
                            <textarea name="findings" class="form-control" rows="4" 
                                      placeholder="Enter clinical findings, interpretation, and recommendations..."></textarea>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" name="update_test" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Save Results
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if($result['notes']): ?>
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-sticky-note"></i> Clinical Notes</h5>
            </div>
            <div class="card-body">
                <?php echo nl2br($result['notes']); ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="text-center mt-3 no-print">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Print Report
            </button>
            <a href="manage_tests.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>