<?php
// modules/reports/export_excel.php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$type = $_GET['type'] ?? 'appointments';
$format = $_GET['format'] ?? 'excel';

// Fetch data based on type
if($type == 'appointments') {
    $data = $db->query("SELECT a.appointment_number, u.full_name as patient, doc.full_name as doctor, 
                        a.appointment_date, a.appointment_time, a.status
                        FROM appointments a
                        JOIN patients p ON a.patient_id = p.patient_id
                        JOIN users u ON p.user_id = u.user_id
                        JOIN doctors d ON a.doctor_id = d.doctor_id
                        JOIN users doc ON d.user_id = doc.user_id
                        ORDER BY a.appointment_date DESC")->fetchAll();
    $filename = 'appointments_report';
} elseif($type == 'patients') {
    $data = $db->query("SELECT p.patient_number, u.full_name, u.email, u.phone, p.gender, p.blood_group, p.registered_date
                        FROM patients p JOIN users u ON p.user_id = u.user_id
                        ORDER BY p.patient_id DESC")->fetchAll();
    $filename = 'patients_report';
} elseif($type == 'bills') {
    $data = $db->query("SELECT b.bill_number, u.full_name as patient, b.bill_date, b.total_amount, b.payment_status
                        FROM bills b
                        JOIN patients p ON b.patient_id = p.patient_id
                        JOIN users u ON p.user_id = u.user_id
                        ORDER BY b.bill_date DESC")->fetchAll();
    $filename = 'bills_report';
} else {
    $data = [];
    $filename = 'report';
}

if($format == 'excel') {
    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.xls"');
    
    echo '<table border="1">';
    // Add headers
    if(!empty($data)) {
        echo '<tr>';
        foreach(array_keys($data[0]) as $header) {
            echo '<th>' . str_replace('_', ' ', ucfirst($header)) . '</th>';
        }
        echo '</tr>';
        
        // Add data
        foreach($data as $row) {
            echo '<tr>';
            foreach($row as $cell) {
                echo '<td>' . $cell . '</td>';
            }
            echo '</tr>';
        }
    }
    echo '</table>';
} else {
    // PDF export would go here
    echo "PDF export coming soon";
}
?>