<?php
// includes/functions.php - COMPLETE VERSION

// ============= GENERATION FUNCTIONS =============
function generateDoctorNumber($db) {
    $query = "SELECT MAX(CAST(SUBSTRING(doctor_number, 4) AS UNSIGNED)) as max_num FROM doctors";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $next_num = ($result['max_num'] ?? 0) + 1;
    return 'DOC' . str_pad($next_num, 3, '0', STR_PAD_LEFT);
}

function generatePatientNumber($db) {
    $query = "SELECT MAX(CAST(SUBSTRING(patient_number, 4) AS UNSIGNED)) as max_num FROM patients";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $next_num = ($result['max_num'] ?? 0) + 1;
    return 'PAT' . str_pad($next_num, 3, '0', STR_PAD_LEFT);
}

function generateBillNumber($db) {
    $query = "SELECT MAX(CAST(SUBSTRING(bill_number, 4) AS UNSIGNED)) as max_num FROM bills";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $next_num = ($result['max_num'] ?? 0) + 1;
    return 'BIL' . str_pad($next_num, 4, '0', STR_PAD_LEFT);
}

function generateAppointmentNumber($db) {
    $query = "SELECT MAX(CAST(SUBSTRING(appointment_number, 4) AS UNSIGNED)) as max_num FROM appointments";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $next_num = ($result['max_num'] ?? 0) + 1;
    return 'APT' . str_pad($next_num, 5, '0', STR_PAD_LEFT);
}

// ============= STATISTICS FUNCTIONS =============
function getTotalPatients($db) {
    $query = "SELECT COUNT(*) as total FROM patients";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function getTotalDoctors($db) {
    $query = "SELECT COUNT(*) as total FROM doctors";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function getTodayAppointments($db) {
    $query = "SELECT COUNT(*) as total FROM appointments WHERE appointment_date = CURDATE() AND status != 'Cancelled'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function getAvailableBeds($db) {
    $query = "SELECT COUNT(*) as total FROM beds WHERE is_occupied = 0 AND is_active = 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function getTodayRevenue($db) {
    $query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM bills WHERE bill_date = CURDATE() AND payment_status = 'Paid'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function getMonthlyRevenue($db) {
    $query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM bills WHERE MONTH(bill_date) = MONTH(CURDATE()) AND YEAR(bill_date) = YEAR(CURDATE()) AND payment_status = 'Paid'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function getRecentPatients($db, $limit) {
    $query = "SELECT p.*, u.full_name FROM patients p 
              JOIN users u ON p.user_id = u.user_id 
              ORDER BY p.registered_date DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTodayAppointmentsList($db) {
    $query = "SELECT a.*, p.patient_number, u.full_name as patient_name, 
              CONCAT(doc.full_name, ' (', d.specialization, ')') as doctor_name
              FROM appointments a
              JOIN patients p ON a.patient_id = p.patient_id
              JOIN users u ON p.user_id = u.user_id
              JOIN doctors d ON a.doctor_id = d.doctor_id
              JOIN users doc ON d.user_id = doc.user_id
              WHERE a.appointment_date = CURDATE() AND a.status != 'Cancelled'
              ORDER BY a.appointment_time";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ============= LOGGING FUNCTION =============
function logActivity($db, $user_id, $action, $entity_type = null, $entity_id = null) {
    try {
        $query = "INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_address) 
                  VALUES (:user_id, :action, :entity_type, :entity_id, :ip_address)";
        $stmt = $db->prepare($query);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':entity_type', $entity_type);
        $stmt->bindParam(':entity_id', $entity_id);
        $stmt->bindParam(':ip_address', $ip);
        $stmt->execute();
    } catch(Exception $e) {
        // Silent fail
    }
}
?>