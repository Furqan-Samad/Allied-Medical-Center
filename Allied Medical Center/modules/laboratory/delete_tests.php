<?php
// modules/laboratory/delete_test.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$test_id = isset($_GET['id']) ? $_GET['id'] : 0;

if($test_id) {
    try {
        $stmt = $db->prepare("DELETE FROM laboratory_tests WHERE test_id = ?");
        $stmt->execute([$test_id]);
        $_SESSION['success'] = "Test deleted successfully!";
    } catch(Exception $e) {
        $_SESSION['error'] = "Cannot delete test: " . $e->getMessage();
    }
}

header('Location: manage_tests.php');
exit();
?>