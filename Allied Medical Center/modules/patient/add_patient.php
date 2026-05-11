<?php
// modules/patient/add_patient.php - COMPLETE WORKING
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

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $gender = $_POST['gender'];
    $blood_group = !empty($_POST['blood_group']) ? $_POST['blood_group'] : null;
    $address = trim($_POST['address']);
    $emergency_name = trim($_POST['emergency_name']);
    $emergency_phone = trim($_POST['emergency_phone']);
    $medical_history = trim($_POST['medical_history']);
    $allergies = trim($_POST['allergies']);
    
    // Validate required fields
    if(empty($full_name) || empty($email) || empty($phone) || empty($gender)) {
        $_SESSION['error'] = "Please fill all required fields (Name, Email, Phone, Gender)";
        header('Location: manage_patients.php');
        exit();
    }
    
    try {
        // Check if email already exists
        $check = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $check->execute([$email]);
        if($check->fetchColumn() > 0) {
            $_SESSION['error'] = "Email '$email' already exists! Please use a different email.";
            header('Location: manage_patients.php');
            exit();
        }
        
        // Start transaction
        $db->beginTransaction();
        
        // Generate patient number
        $patient_number = 'PAT' . date('Ymd') . rand(1000, 9999);
        
        // Create username
        $username = 'pat_' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $full_name)) . rand(100, 999);
        $password_hash = password_hash('patient123', PASSWORD_DEFAULT);
        
        // ========== TABLE 1: Insert into USERS table ==========
        $user_sql = "INSERT INTO users (username, password_hash, email, phone, full_name, role_id, is_active, created_at) 
                     VALUES (:username, :password, :email, :phone, :name, 3, 1, NOW())";
        $user_stmt = $db->prepare($user_sql);
        $user_stmt->execute([
            ':username' => $username,
            ':password' => $password_hash,
            ':email' => $email,
            ':phone' => $phone,
            ':name' => $full_name
        ]);
        $user_id = $db->lastInsertId();
        
        // ========== TABLE 2: Insert into PATIENTS table ==========
        $patient_sql = "INSERT INTO patients (patient_number, user_id, date_of_birth, gender, blood_group, 
                          address, emergency_contact_name, emergency_contact_phone, medical_history, allergies, registered_date) 
                        VALUES (:pat_no, :user_id, :dob, :gender, :blood, :address, :emergency_name, :emergency_phone, 
                                :medical_history, :allergies, CURDATE())";
        $patient_stmt = $db->prepare($patient_sql);
        $patient_stmt->execute([
            ':pat_no' => $patient_number,
            ':user_id' => $user_id,
            ':dob' => $dob,
            ':gender' => $gender,
            ':blood' => $blood_group,
            ':address' => $address,
            ':emergency_name' => $emergency_name,
            ':emergency_phone' => $emergency_phone,
            ':medical_history' => $medical_history,
            ':allergies' => $allergies
        ]);
        
        // Commit transaction
        $db->commit();
        
        $_SESSION['success'] = "✅ Patient added successfully!<br>
                                📋 Patient ID: $patient_number<br>
                                👤 Username: $username<br>
                                🔑 Password: patient123<br>
                                📧 Email: $email";
        
    } catch(PDOException $e) {
        $db->rollBack();
        $_SESSION['error'] = "Database Error: " . $e->getMessage();
    } catch(Exception $e) {
        $db->rollBack();
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    header('Location: manage_patients.php');
    exit();
} else {
    // If someone tries to access this file directly without POST
    header('Location: manage_patients.php');
    exit();
}
?>