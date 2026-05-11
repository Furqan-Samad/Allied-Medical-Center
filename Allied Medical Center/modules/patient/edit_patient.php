<?php
// modules/patient/edit_patient.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$patient_id = $_GET['id'] ?? 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query = "UPDATE patients SET gender=:gender, blood_group=:blood, address=:address, 
              emergency_contact_name=:emergency_name, emergency_contact_phone=:emergency_phone,
              medical_history=:medical_history, allergies=:allergies 
              WHERE patient_id=:id";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':gender' => $_POST['gender'],
        ':blood' => $_POST['blood_group'],
        ':address' => $_POST['address'],
        ':emergency_name' => $_POST['emergency_name'],
        ':emergency_phone' => $_POST['emergency_phone'],
        ':medical_history' => $_POST['medical_history'],
        ':allergies' => $_POST['allergies'],
        ':id' => $patient_id
    ]);
    
    $_SESSION['success'] = "Patient updated successfully!";
    header('Location: view_patient.php?id=' . $patient_id);
    exit();
}

$query = "SELECT p.*, u.full_name, u.email, u.phone FROM patients p JOIN users u ON p.user_id = u.user_id WHERE p.patient_id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $patient_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Edit Patient: <?php echo $patient['full_name']; ?></h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control">
                                <option value="Male" <?php echo $patient['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo $patient['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo $patient['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Blood Group</label>
                            <input type="text" name="blood_group" class="form-control" value="<?php echo $patient['blood_group']; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="2"><?php echo $patient['address']; ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Emergency Contact Name</label>
                            <input type="text" name="emergency_name" class="form-control" value="<?php echo $patient['emergency_contact_name']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Emergency Contact Phone</label>
                            <input type="text" name="emergency_phone" class="form-control" value="<?php echo $patient['emergency_contact_phone']; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Medical History</label>
                            <textarea name="medical_history" class="form-control" rows="3"><?php echo $patient['medical_history']; ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Allergies</label>
                            <textarea name="allergies" class="form-control" rows="3"><?php echo $patient['allergies']; ?></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Patient</button>
                    <a href="view_patient.php?id=<?php echo $patient_id; ?>" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>