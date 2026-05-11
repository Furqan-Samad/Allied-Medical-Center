<?php
// modules/patient/search_patient.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
$db = (new Database())->getConnection();

$search = isset($_GET['search']) ? $_GET['search'] : '';
$patients = [];

if($search) {
    $stmt = $db->prepare("SELECT p.*, u.full_name, u.email, u.phone 
                          FROM patients p 
                          JOIN users u ON p.user_id = u.user_id 
                          WHERE u.full_name LIKE :search OR p.patient_number LIKE :search");
    $stmt->execute([':search' => "%$search%"]);
    $patients = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Search Patients</h3>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or patient ID..." value="<?php echo $search; ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
            
            <?php if($search): ?>
                <h4 class="mt-4">Results (<?php echo count($patients); ?>)</h4>
                <table class="table">
                    <thead>
                        <tr><th>Patient ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($patients as $p): ?>
                        <tr>
                            <td><?php echo $p['patient_number']; ?></td>
                            <td><?php echo $p['full_name']; ?></td>
                            <td><?php echo $p['email']; ?></td>
                            <td><?php echo $p['phone']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>