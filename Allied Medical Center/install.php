<?php
// install.php - Complete automatic setup script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Hospital Management System - Installer</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background: #f5f5f5; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .success { color: green; padding: 10px; background: #dff0d8; border: 1px solid #d6e9c6; border-radius: 5px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f2dede; border: 1px solid #ebccd1; border-radius: 5px; margin: 10px 0; }
        .info { color: blue; padding: 10px; background: #d9edf7; border: 1px solid #bce8f1; border-radius: 5px; margin: 10px 0; }
        h1 { color: #333; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
        button { background: #5cb85c; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #4cae4c; }
    </style>
</head>
<body>
<div class='container'>";

try {
    // Step 1: Connect to MySQL
    echo "<h1>🏥 Hospital Management System Installer</h1>";
    echo "<div class='info'>🔌 Connecting to MySQL...</div>";
    
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='success'>✅ Connected to MySQL successfully!</div>";
    
    // Step 2: Create Database
    echo "<div class='info'>📁 Creating database...</div>";
    $pdo->exec("DROP DATABASE IF EXISTS hospital_management_system");
    $pdo->exec("CREATE DATABASE hospital_management_system");
    $pdo->exec("USE hospital_management_system");
    echo "<div class='success'>✅ Database 'hospital_management_system' created!</div>";
    
    // Step 3: Create all tables
    echo "<div class='info'>📋 Creating tables...</div>";
    
    // Create roles table
    $pdo->exec("CREATE TABLE roles (
        role_id INT PRIMARY KEY AUTO_INCREMENT,
        role_name VARCHAR(50) UNIQUE NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create users table
    $pdo->exec("CREATE TABLE users (
        user_id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        full_name VARCHAR(100) NOT NULL,
        role_id INT NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (role_id) REFERENCES roles(role_id)
    )");
    
    // Create departments table
    $pdo->exec("CREATE TABLE departments (
        dept_id INT PRIMARY KEY AUTO_INCREMENT,
        dept_name VARCHAR(100) UNIQUE NOT NULL,
        description TEXT,
        location VARCHAR(200),
        contact_phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create doctors table
    $pdo->exec("CREATE TABLE doctors (
        doctor_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT UNIQUE,
        doctor_number VARCHAR(20) UNIQUE NOT NULL,
        specialization VARCHAR(100),
        qualification VARCHAR(200),
        experience_years INT DEFAULT 0,
        consultation_fee DECIMAL(10,2),
        dept_id INT,
        available_days VARCHAR(100),
        available_time VARCHAR(100),
        is_available BOOLEAN DEFAULT TRUE,
        joining_date DATE,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (dept_id) REFERENCES departments(dept_id)
    )");
    
    // Create patients table
    $pdo->exec("CREATE TABLE patients (
        patient_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT UNIQUE,
        patient_number VARCHAR(20) UNIQUE NOT NULL,
        date_of_birth DATE,
        gender ENUM('Male', 'Female', 'Other'),
        blood_group VARCHAR(5),
        address TEXT,
        emergency_contact_name VARCHAR(100),
        emergency_contact_phone VARCHAR(20),
        medical_history TEXT,
        allergies TEXT,
        insurance_provider VARCHAR(100),
        insurance_number VARCHAR(50),
        registered_date DATE,
        FOREIGN KEY (user_id) REFERENCES users(user_id)
    )");
    
    // Create rooms table
    $pdo->exec("CREATE TABLE rooms (
        room_id INT PRIMARY KEY AUTO_INCREMENT,
        room_number VARCHAR(20) UNIQUE NOT NULL,
        room_type ENUM('General', 'Private', 'ICU', 'Emergency', 'Operation') NOT NULL,
        floor_number INT,
        daily_rate DECIMAL(10,2),
        is_available BOOLEAN DEFAULT TRUE,
        is_active BOOLEAN DEFAULT TRUE
    )");
    
    // Create beds table
    $pdo->exec("CREATE TABLE beds (
        bed_id INT PRIMARY KEY AUTO_INCREMENT,
        bed_number VARCHAR(20) UNIQUE NOT NULL,
        room_id INT NOT NULL,
        bed_type ENUM('General', 'ICU', 'Ward') NOT NULL,
        is_occupied BOOLEAN DEFAULT FALSE,
        is_active BOOLEAN DEFAULT TRUE,
        FOREIGN KEY (room_id) REFERENCES rooms(room_id)
    )");
    
    // Create appointments table
    $pdo->exec("CREATE TABLE appointments (
        appointment_id INT PRIMARY KEY AUTO_INCREMENT,
        appointment_number VARCHAR(20) UNIQUE NOT NULL,
        patient_id INT NOT NULL,
        doctor_id INT NOT NULL,
        appointment_date DATE NOT NULL,
        appointment_time TIME NOT NULL,
        status ENUM('Scheduled', 'Completed', 'Cancelled', 'No-Show') DEFAULT 'Scheduled',
        symptoms TEXT,
        diagnosis TEXT,
        prescription TEXT,
        notes TEXT,
        token_number INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_id) REFERENCES patients(patient_id),
        FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id)
    )");
    
    // Create bills table
    $pdo->exec("CREATE TABLE bills (
        bill_id INT PRIMARY KEY AUTO_INCREMENT,
        bill_number VARCHAR(20) UNIQUE NOT NULL,
        patient_id INT NOT NULL,
        admission_id INT,
        bill_date DATE NOT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        tax_amount DECIMAL(10,2) NOT NULL,
        discount_amount DECIMAL(10,2) DEFAULT 0,
        total_amount DECIMAL(10,2) NOT NULL,
        payment_status ENUM('Pending', 'Partial', 'Paid') DEFAULT 'Pending',
        payment_method VARCHAR(50),
        payment_date DATETIME,
        notes TEXT,
        created_by INT,
        FOREIGN KEY (patient_id) REFERENCES patients(patient_id),
        FOREIGN KEY (created_by) REFERENCES users(user_id)
    )");
    
    // Create medicines table
    $pdo->exec("CREATE TABLE medicines (
        medicine_id INT PRIMARY KEY AUTO_INCREMENT,
        medicine_code VARCHAR(50) UNIQUE NOT NULL,
        medicine_name VARCHAR(100) NOT NULL,
        generic_name VARCHAR(100),
        category VARCHAR(50),
        manufacturer VARCHAR(100),
        unit VARCHAR(20),
        purchase_price DECIMAL(10,2),
        selling_price DECIMAL(10,2),
        current_stock INT DEFAULT 0,
        reorder_level INT DEFAULT 0,
        expiry_date DATE,
        requires_prescription BOOLEAN DEFAULT TRUE,
        is_active BOOLEAN DEFAULT TRUE
    )");
    
    // Create admissions table
    $pdo->exec("CREATE TABLE admissions (
        admission_id INT PRIMARY KEY AUTO_INCREMENT,
        admission_number VARCHAR(20) UNIQUE NOT NULL,
        patient_id INT NOT NULL,
        doctor_id INT NOT NULL,
        bed_id INT NOT NULL,
        admission_date DATETIME NOT NULL,
        discharge_date DATETIME NULL,
        admission_type ENUM('Emergency', 'Scheduled', 'Walk-in') NOT NULL,
        diagnosis TEXT,
        status ENUM('Active', 'Discharged', 'Transferred') DEFAULT 'Active',
        notes TEXT,
        FOREIGN KEY (patient_id) REFERENCES patients(patient_id),
        FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id),
        FOREIGN KEY (bed_id) REFERENCES beds(bed_id)
    )");
    
    // Create staff table
    $pdo->exec("CREATE TABLE staff (
        staff_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT UNIQUE,
        staff_number VARCHAR(20) UNIQUE NOT NULL,
        position VARCHAR(100),
        salary DECIMAL(10,2),
        hire_date DATE,
        shift VARCHAR(20),
        supervisor_id INT,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (supervisor_id) REFERENCES staff(staff_id)
    )");
    
    // Create audit_logs table
    $pdo->exec("CREATE TABLE audit_logs (
        log_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT,
        action VARCHAR(100) NOT NULL,
        entity_type VARCHAR(50),
        entity_id INT,
        old_value TEXT,
        new_value TEXT,
        ip_address VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id)
    )");
    
    echo "<div class='success'>✅ All 14 tables created successfully!</div>";
    
    // Step 4: Insert default data
    echo "<div class='info'>📊 Inserting default data...</div>";
    
    // Insert roles
    $pdo->exec("INSERT INTO roles (role_id, role_name, description) VALUES 
        (1, 'Admin', 'Full system access'),
        (2, 'Doctor', 'Medical staff access'),
        (3, 'Receptionist', 'Front desk operations'),
        (4, 'Pharmacist', 'Pharmacy management'),
        (5, 'Accountant', 'Financial operations')");
    
    // Insert departments
    $pdo->exec("INSERT INTO departments (dept_id, dept_name, description, location) VALUES 
        (1, 'Cardiology', 'Heart specialist department', 'Floor 2'),
        (2, 'Neurology', 'Brain and nervous system', 'Floor 3'),
        (3, 'Pediatrics', 'Child healthcare', 'Floor 1'),
        (4, 'Orthopedics', 'Bone and joint specialist', 'Floor 2')");
    
    // Insert admin user (password: admin123)
    $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (user_id, username, password_hash, email, phone, full_name, role_id) VALUES 
        (1, 'admin', :hash, 'admin@hospital.com', '1234567890', 'System Administrator', 1)");
    $stmt->bindParam(':hash', $admin_hash);
    $stmt->execute();
    
    // Insert sample doctor user
    $doctor_hash = password_hash('doctor123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (user_id, username, password_hash, email, phone, full_name, role_id) VALUES 
        (2, 'dr.smith', :hash, 'smith@hospital.com', '9876543210', 'Dr. John Smith', 2)");
    $stmt->bindParam(':hash', $doctor_hash);
    $stmt->execute();
    
    // Insert doctor details
    $pdo->exec("INSERT INTO doctors (doctor_id, user_id, doctor_number, specialization, qualification, experience_years, consultation_fee, dept_id, is_available, joining_date) VALUES 
        (1, 2, 'DOC001', 'Cardiologist', 'MD, Cardiology', 10, 500.00, 1, TRUE, '2020-01-15')");
    
    // Insert rooms
    $pdo->exec("INSERT INTO rooms (room_id, room_number, room_type, floor_number, daily_rate, is_available) VALUES 
        (1, 'R101', 'General', 1, 1000.00, TRUE),
        (2, 'R102', 'Private', 1, 2000.00, TRUE),
        (3, 'ICU01', 'ICU', 2, 5000.00, TRUE)");
    
    // Insert beds
    $pdo->exec("INSERT INTO beds (bed_id, bed_number, room_id, bed_type, is_occupied) VALUES 
        (1, 'B101-1', 1, 'General', FALSE),
        (2, 'B102-1', 2, 'General', FALSE),
        (3, 'ICU01-1', 3, 'ICU', FALSE)");
    
    // Insert sample patient
    $patient_hash = password_hash('patient123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (user_id, username, password_hash, email, phone, full_name, role_id) VALUES 
        (3, 'john_doe', :hash, 'john@example.com', '5550100', 'John Doe', 3)");
    $stmt->bindParam(':hash', $patient_hash);
    $stmt->execute();
    
    $pdo->exec("INSERT INTO patients (patient_id, user_id, patient_number, gender, blood_group, address, emergency_contact_name, emergency_contact_phone, registered_date) VALUES 
        (1, 3, 'PAT001', 'Male', 'A+', '123 Main St, City', 'Jane Doe', '5550101', CURDATE())");
    
    echo "<div class='success'>✅ Default data inserted successfully!</div>";
    
    // Step 5: Verification
    echo "<div class='info'>🔍 Verifying installation...</div>";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<div class='success'>✅ Tables found: " . implode(", ", $tables) . "</div>";
    
    $user_check = $pdo->query("SELECT COUNT(*) FROM users WHERE username='admin'")->fetchColumn();
    if($user_check > 0) {
        echo "<div class='success'>✅ Admin user exists!</div>";
    }
    
    echo "<div class='success' style='background: #5cb85c; color: white;'>
            <h2>🎉 Installation Complete!</h2>
            <p>Your Hospital Management System is ready to use!</p>
            <p><strong>Login Credentials:</strong></p>
            <ul>
                <li><strong>Username:</strong> <code>admin</code></li>
                <li><strong>Password:</strong> <code>admin123</code></li>
            </ul>
            <br>
            <button onclick=\"window.location.href='login.php'\">Go to Login Page →</button>
          </div>";
    
} catch(PDOException $e) {
    echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
    echo "<div class='info'>💡 Troubleshooting Tips:<br>
    - Make sure XAMPP is running (Apache and MySQL)<br>
    - Check if MySQL is running on port 3306<br>
    - Try restarting XAMPP<br>
    - Make sure no other program is using MySQL</div>";
}

echo "</div></body></html>";
?>