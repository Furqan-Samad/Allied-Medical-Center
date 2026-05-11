<?php
// includes/security.php - Security functions
session_start();

// CSRF Protection
function generateCSRFToken() {
    if(empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if(!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed. Please refresh the page and try again.');
    }
    return true;
}

// Rate Limiting
function checkRateLimit($key, $limit = 5, $window = 60) {
    $filename = sys_get_temp_dir() . '/rate_limit_' . md5($key);
    $data = @json_decode(file_get_contents($filename), true);
    
    if(!$data) {
        $data = ['count' => 1, 'first_request' => time()];
    } else {
        if(time() - $data['first_request'] < $window) {
            if($data['count'] >= $limit) {
                return false;
            }
            $data['count']++;
        } else {
            $data = ['count' => 1, 'first_request' => time()];
        }
    }
    
    file_put_contents($filename, json_encode($data));
    return true;
}

// Input Validation
function validateInput($data, $type) {
    switch($type) {
        case 'email':
            return filter_var($data, FILTER_VALIDATE_EMAIL);
        case 'phone':
            return preg_match('/^[0-9+\-\s()]{10,20}$/', $data);
        case 'name':
            return preg_match('/^[a-zA-Z\s]{2,100}$/', $data);
        case 'date':
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', $data);
        default:
            return htmlspecialchars(strip_tags(trim($data)));
    }
}

// Sanitize Input
function sanitizeInput($data) {
    if(is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)));
}

// Activity Logging
function logActivity($user_id, $action, $details = null) {
    global $db;
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    $stmt = $db->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address, user_agent, created_at) 
                          VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $action, $details, $ip, $user_agent]);
}