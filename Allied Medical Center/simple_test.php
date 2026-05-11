<?php
// simple_test.php - Very simple insert test
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'hospital_management_system';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Try to insert a test record
    $sql = "INSERT INTO users (username, password_hash, email, phone, full_name, role_id) 
            VALUES ('test123', 'hash123', 'test@test.com', '12345', 'Test User', 1)";
    
    if($pdo->exec($sql)) {
        echo "✅ SUCCESS! Record inserted!";
    } else {
        echo "❌ Failed to insert";
    }
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>