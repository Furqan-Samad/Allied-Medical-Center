<?php
// logout.php - End user session
session_start();

// Log the logout activity if database connection exists
try {
    require_once 'config/database.php';
    if (isset($_SESSION['user_id'])) {
        $database = new Database();
        $db = $database->getConnection();
        
        // Log logout activity (optional - creates audit trail)
        $log_query = "INSERT INTO audit_logs (user_id, action, entity_type, ip_address) 
                      VALUES (:user_id, 'User logged out', 'Authentication', :ip)";
        $stmt = $db->prepare($log_query);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->bindParam(':ip', $ip);
        $stmt->execute();
    }
} catch(Exception $e) {
    // Continue logout even if logging fails
}

// Clear all session variables
$_SESSION = array();

// Delete session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?>