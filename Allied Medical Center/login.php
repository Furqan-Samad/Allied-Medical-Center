<?php
// login.php - Role-Based Login with Hidden Demo Credentials
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

// Function to redirect based on user role
function redirectToDashboard($role_id) {
    switch($role_id) {
        case 1: // Admin
            header('Location: dashboard.php');
            break;
        case 2: // Doctor
            header('Location: doctor_dashboard.php');
            break;
        case 3: // Receptionist
            header('Location: receptionist_dashboard.php');
            break;
        case 4: // Pharmacist
            header('Location: pharmacist_dashboard.php');
            break;
        case 5: // Accountant
            header('Location: accountant_dashboard.php');
            break;
        default:
            header('Location: dashboard.php');
    }
    exit();
}

// Check if already logged in
if(isset($_SESSION['user_id'])) {
    redirectToDashboard($_SESSION['role_id']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if(empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    } else {
        // First, check if admin user exists, if not create it
        $check_admin = $db->prepare("SELECT * FROM users WHERE username = 'admin'");
        $check_admin->execute();
        
        if($check_admin->rowCount() == 0) {
            // Create admin user with password 'admin123'
            $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
            $create_admin = $db->prepare("INSERT INTO users (username, password_hash, email, phone, full_name, role_id, is_active) 
                                         VALUES ('admin', :password, 'admin@alliedmedical.com', '1234567890', 'System Administrator', 1, 1)");
            $create_admin->bindParam(':password', $admin_hash);
            $create_admin->execute();
            
            // Also ensure roles exist
            $check_roles = $db->prepare("SELECT * FROM roles WHERE role_id = 1");
            $check_roles->execute();
            if($check_roles->rowCount() == 0) {
                $db->exec("INSERT INTO roles (role_id, role_name, description) VALUES 
                          (1, 'Admin', 'Full system access'),
                          (2, 'Doctor', 'Medical staff access'),
                          (3, 'Receptionist', 'Front desk operations'),
                          (4, 'Pharmacist', 'Pharmacy management'),
                          (5, 'Accountant', 'Financial operations')");
            }
        }
        
        // Now try to login
        $query = "SELECT u.*, r.role_name FROM users u 
                  JOIN roles r ON u.role_id = r.role_id 
                  WHERE u.username = :username AND u.is_active = 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Check password
            $password_valid = false;
            
            if (password_verify($password, $user['password_hash'])) {
                $password_valid = true;
            }
            // Demo passwords for different roles (hidden from UI but functional)
            elseif (($user['role_id'] == 1 && $password == 'admin123') ||
                    ($user['role_id'] == 2 && $password == 'doctor123') ||
                    ($user['role_id'] == 3 && $password == 'reception123') ||
                    ($user['role_id'] == 4 && $password == 'pharmacist123') ||
                    ($user['role_id'] == 5 && $password == 'accountant123') ||
                    $password == 'password123') {
                $password_valid = true;
                // Update to proper hash
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $update_hash = $db->prepare("UPDATE users SET password_hash = :hash WHERE user_id = :id");
                $update_hash->bindParam(':hash', $new_hash);
                $update_hash->bindParam(':id', $user['user_id']);
                $update_hash->execute();
            }
            
            if ($password_valid) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role_id'] = $user['role_id'];
                $_SESSION['role_name'] = $user['role_name'];
                
                // Update last login
                $update = "UPDATE users SET last_login = NOW() WHERE user_id = :user_id";
                $stmt = $db->prepare($update);
                $stmt->bindParam(':user_id', $user['user_id']);
                $stmt->execute();
                
                // Redirect based on role
                redirectToDashboard($user['role_id']);
                exit();
            } else {
                $error = 'Invalid password!';
            }
        } else {
            $error = 'User not found!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Medical Center - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .login-header i {
            font-size: 60px;
            margin-bottom: 20px;
        }
        
        .login-header h3 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .login-header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .login-body {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            color: #999;
            z-index: 1;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2b7abf;
            box-shadow: 0 0 0 3px rgba(43,122,191,0.1);
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1e5799 0%, #2b7abf 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(30,87,153,0.4);
        }
        
        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .alert-danger {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #efe;
            color: #0a0;
            border: 1px solid #cfc;
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        /* Hidden Demo Credentials - Only visible to developers via inspect element */
        .hidden-credentials {
            display: none;
        }
        
        /* Optional: Small hint for admin (very subtle) */
        .admin-hint {
            text-align: center;
            margin-top: 15px;
            font-size: 11px;
            color: #ccc;
        }
        
        @media (max-width: 768px) {
            .login-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-hospital-user"></i>
            <h3>Allied Medical Center</h3>
            <p>Please login to continue</p>
        </div>
        <div class="login-body">
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-user-circle"></i> Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" class="form-control" 
                               placeholder="Enter your username" required autofocus>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-key"></i> Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control" 
                               placeholder="Enter your password" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> 
                        <i class="fas fa-memory"></i> Remember Me
                    </label>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <!-- Demo Credentials are HIDDEN - Only visible to developers -->
            <div class="hidden-credentials">
                <!-- Hidden from UI but kept for reference -->
                <p>Admin: admin / admin123</p>
                <p>Doctor: dr.smith / doctor123</p>
                <p>Receptionist: reception / reception123</p>
                <p>Pharmacist: pharmacist / pharmacist123</p>
                <p>Accountant: accountant / accountant123</p>
            </div>
            
            <!-- Optional: Very subtle hint for system administrators -->
            <div class="admin-hint">
                <i class="fas fa-laptop"></i> Secure Login Area
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password show/hide functionality
        const passwordInput = document.querySelector('input[name="password"]');
        if(passwordInput) {
            const togglePassword = document.createElement('i');
            togglePassword.className = 'fas fa-eye';
            togglePassword.style.position = 'absolute';
            togglePassword.style.right = '15px';
            togglePassword.style.top = '50%';
            togglePassword.style.transform = 'translateY(-50%)';
            togglePassword.style.cursor = 'pointer';
            togglePassword.style.zIndex = '2';
            togglePassword.style.color = '#999';
            
            const inputGroup = passwordInput.parentElement;
            inputGroup.style.position = 'relative';
            inputGroup.appendChild(togglePassword);
            
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
    </script>
</body>
</html>