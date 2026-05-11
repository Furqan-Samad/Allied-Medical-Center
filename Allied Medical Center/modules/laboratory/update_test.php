<?php
// modules/laboratory/update_test.php - SIMPLE WORKING VERSION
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

if(isset($_POST['update_test'])) {
    $test_id = $_POST['test_id'];
    $findings = $_POST['findings'];
    
    // Collect all result values
    $results = array();
    foreach($_POST as $key => $value) {
        if(strpos($key, 'result_') === 0) {
            $field_name = str_replace('result_', '', $key);
            $field_name = str_replace('_', ' ', $field_name);
            $results[$field_name] = $value;
        }
    }
    
    $results_json = json_encode($results);
    
    try {
        $sql = "UPDATE laboratory_tests 
                SET status = 'Completed', 
                    result = :result, 
                    findings = :findings, 
                    result_date = NOW() 
                WHERE test_id = :test_id";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':result' => $results_json,
            ':findings' => $findings,
            ':test_id' => $test_id
        ]);
        
        $_SESSION['success'] = "Test results saved successfully!";
        header('Location: view_test.php?id=' . $test_id);
        exit();
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header('Location: view_test.php?id=' . $test_id);
        exit();
    }
} else {
    header('Location: manage_tests.php');
    exit();
}
?>