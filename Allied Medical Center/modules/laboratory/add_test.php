<?php
// modules/laboratory/add_test.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';
require_once '../../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $test_number = 'LAB' . date('Ymd') . rand(100, 999);
        
        $query = "INSERT INTO laboratory_tests (test_number, patient_id, doctor_id, test_name, test_type, test_date, fee, status, notes) 
                  VALUES (:number, :patient, :doctor, :name, :type, :date, :fee, 'Requested', :notes)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':number' => $test_number,
            ':patient' => $_POST['patient_id'],
            ':doctor' => $_POST['doctor_id'],
            ':name' => $_POST['test_name'],
            ':type' => $_POST['test_type'],
            ':date' => $_POST['test_date'],
            ':fee' => $_POST['fee'],
            ':notes' => $_POST['notes']
        ]);
        
        logActivity($db, $_SESSION['user_id'], 'Added new laboratory test', 'LaboratoryTest', $db->lastInsertId());
        $_SESSION['success'] = "Test requested successfully! Test ID: " . $test_number;
        
    } catch(Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    header('Location: manage_tests.php');
    exit();
}
?>