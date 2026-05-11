<?php
// complete_test.php - Complete database test
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Complete Database Test</h1>";

// Test 1: Direct PDO connection
echo "<h2>Test 1: Direct PDO Connection</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=hospital_management_system", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>✅ Direct PDO connection successful!</p>";
    
    // Count doctors
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM doctors");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>📊 Doctors in database: <strong>" . $result['count'] . "</strong></p>";
    
    // Show all doctors
    $doctors = $pdo->query("SELECT * FROM doctors")->fetchAll(PDO::FETCH_ASSOC);
    echo "<h3>All Doctors in Database:</h3>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Doctor Number</th><th>Specialization</th><th>Fee</th></tr>";
    foreach($doctors as $doctor) {
        echo "<tr>";
        echo "<td>" . $doctor['doctor_id'] . "</td>";
        echo "<td>" . $doctor['doctor_number'] . "</td>";
        echo "<td>" . ($doctor['specialization'] ?? 'N/A') . "</td>";
        echo "<td>$" . ($doctor['consultation_fee'] ?? 0) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(PDOException $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 2: Using your Database class
echo "<h2>Test 2: Using Your Database Class</h2>";
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if($db) {
    echo "<p style='color:green'>✅ Database class connection successful!</p>";
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM doctors");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>📊 Doctors via Database class: <strong>" . $result['count'] . "</strong></p>";
    
    // Try to insert a test doctor
    echo "<h2>Test 3: Insert Test Doctor</h2>";
    try {
        $test_number = 'TEST_' . time();
        $insert = $db->prepare("INSERT INTO doctors (doctor_number, specialization, consultation_fee, joining_date, is_available) 
                                VALUES (?, 'Test Specialty', 100, CURDATE(), 1)");
        $insert->execute([$test_number]);
        echo "<p style='color:green'>✅ Test doctor inserted! ID: $test_number</p>";
        
        // Verify it was inserted
        $verify = $db->query("SELECT COUNT(*) FROM doctors WHERE doctor_number = '$test_number'")->fetchColumn();
        echo "<p>Verification: " . ($verify > 0 ? "✅ Doctor exists in database" : "❌ Doctor not found") . "</p>";
        
        // Clean up - delete test doctor
        $db->exec("DELETE FROM doctors WHERE doctor_number = '$test_number'");
        echo "<p>🧹 Test doctor removed.</p>";
        
    } catch(Exception $e) {
        echo "<p style='color:red'>❌ Insert failed: " . $e->getMessage() . "</p>";
    }
}

// Test 4: Check if there are multiple databases
echo "<h2>Test 4: Check All Databases</h2>";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Available databases:</p>";
    echo "<ul>";
    foreach($databases as $db_name) {
        echo "<li>$db_name</li>";
    }
    echo "</ul>";
} catch(Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>