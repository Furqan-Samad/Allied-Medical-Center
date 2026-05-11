<?php
// fix_database.php - Run this to fix all missing tables
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'hospital_management_system';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create/Select database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");
    
    echo "<h2>Creating missing tables...</h2>";
    
    // Create laboratory_tests table
    $pdo->exec("CREATE TABLE IF NOT EXISTS laboratory_tests (
        test_id INT PRIMARY KEY AUTO_INCREMENT,
        test_number VARCHAR(20) UNIQUE NOT NULL,
        patient_id INT NOT NULL,
        doctor_id INT NOT NULL,
        test_name VARCHAR(100) NOT NULL,
        test_type VARCHAR(50),
        test_date DATE NOT NULL,
        result_date DATE,
        result TEXT,
        normal_range VARCHAR(100),
        findings TEXT,
        status ENUM('Requested', 'In Progress', 'Completed', 'Cancelled') DEFAULT 'Requested',
        fee DECIMAL(10,2),
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p style='color:green'>✓ laboratory_tests table created</p>";
    
    // Create bill_items table if missing
    $pdo->exec("CREATE TABLE IF NOT EXISTS bill_items (
        bill_item_id INT PRIMARY KEY AUTO_INCREMENT,
        bill_id INT NOT NULL,
        item_description VARCHAR(200) NOT NULL,
        quantity INT NOT NULL,
        unit_price DECIMAL(10,2) NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        item_type VARCHAR(50) DEFAULT 'Other'
    )");
    echo "<p style='color:green'>✓ bill_items table created</p>";
    
    // Create payments table if missing
    $pdo->exec("CREATE TABLE IF NOT EXISTS payments (
        payment_id INT PRIMARY KEY AUTO_INCREMENT,
        payment_number VARCHAR(20) UNIQUE NOT NULL,
        bill_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_method ENUM('Cash', 'Credit Card', 'Debit Card', 'Online') NOT NULL,
        payment_date DATETIME NOT NULL,
        transaction_id VARCHAR(100),
        notes TEXT,
        received_by INT
    )");
    echo "<p style='color:green'>✓ payments table created</p>";
    
    // Create medicines table if missing
    $pdo->exec("CREATE TABLE IF NOT EXISTS medicines (
        medicine_id INT PRIMARY KEY AUTO_INCREMENT,
        medicine_code VARCHAR(50) UNIQUE NOT NULL,
        medicine_name VARCHAR(100) NOT NULL,
        generic_name VARCHAR(100),
        category VARCHAR(50),
        manufacturer VARCHAR(100),
        selling_price DECIMAL(10,2),
        current_stock INT DEFAULT 0,
        reorder_level INT DEFAULT 0,
        expiry_date DATE,
        is_active BOOLEAN DEFAULT TRUE
    )");
    echo "<p style='color:green'>✓ medicines table created</p>";
    
    // Insert sample data if needed
    $check = $pdo->query("SELECT COUNT(*) FROM laboratory_tests")->fetchColumn();
    if($check == 0) {
        $pdo->exec("INSERT INTO laboratory_tests (test_number, patient_id, doctor_id, test_name, test_date, status, fee) 
                    VALUES ('LAB001', 1, 1, 'Complete Blood Count', CURDATE(), 'Requested', 50.00)");
        echo "<p style='color:green'>✓ Sample test data inserted</p>";
    }
    
    echo "<h3 style='color:green'>✅ All tables created successfully!</h3>";
    echo "<p>You can now access:</p>";
    echo "<ul>";
    echo "<li><a href='modules/laboratory/manage_tests.php'>Laboratory Module</a></li>";
    echo "<li><a href='modules/billing/manage_bills.php'>Billing Module</a></li>";
    echo "<li><a href='modules/pharmacy/manage_medicines.php'>Pharmacy Module</a></li>";
    echo "<li><a href='dashboard.php'>Dashboard</a></li>";
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
    echo "<p>Please make sure XAMPP is running with MySQL started.</p>";
}
?>