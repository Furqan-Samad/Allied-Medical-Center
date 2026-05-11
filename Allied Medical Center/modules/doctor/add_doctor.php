<?php
// modules/doctor/add_doctor.php - SIMPLE WORKING VERSION
session_start();
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'] ?: 0;
    $fee = $_POST['fee'];
    
    // Generate doctor number
    $doctor_number = 'DOC' . date('Ymd') . rand(1000, 9999);
    
    // Create username
    $username = 'dr_' . strtolower(str_replace(' ', '_', $full_name)) . rand(100, 999);
    $password_hash = password_hash('doctor123', PASSWORD_DEFAULT);
    
    try {
        // Insert into users
        $user_sql = "INSERT INTO users (username, password_hash, email, phone, full_name, role_id, is_active) 
                     VALUES ('$username', '$password_hash', '$email', '$phone', '$full_name', 2, 1)";
        $db->exec($user_sql);
        $user_id = $db->lastInsertId();
        
        // Insert into doctors
        $doctor_sql = "INSERT INTO doctors (doctor_number, user_id, specialization, qualification, experience_years, consultation_fee, joining_date, is_available) 
                       VALUES ('$doctor_number', '$user_id', '$specialization', '$qualification', '$experience', '$fee', CURDATE(), 1)";
        $db->exec($doctor_sql);
        
        echo "<h2 style='color:green'>✅ Doctor added successfully! ID: $doctor_number</h2>";
        echo "<a href='manage_doctors.php'>Go back</a>";
        
    } catch(Exception $e) {
        echo "<h2 style='color:red'>❌ Error: " . $e->getMessage() . "</h2>";
    }
} else {
    header('Location: manage_doctors.php');
}
?>