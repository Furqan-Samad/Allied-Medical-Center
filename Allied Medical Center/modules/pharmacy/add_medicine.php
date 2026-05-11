<?php
// modules/pharmacy/add_medicine.php - COMPLETE WORKING
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Function to generate medicine code
function generateMedicineCode($db) {
    $query = "SELECT MAX(medicine_id) as max_id FROM medicines";
    $stmt = $db->query($query);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $next_id = ($result['max_id'] ?? 0) + 1;
    return 'MD' . str_pad($next_id, 5, '0', STR_PAD_LEFT);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $medicine_name = trim($_POST['medicine_name']);
    $generic_name = trim($_POST['generic_name']);
    $category = $_POST['category'];
    $manufacturer = trim($_POST['manufacturer']);
    $purchase_price = !empty($_POST['purchase_price']) ? floatval($_POST['purchase_price']) : 0;
    $selling_price = floatval($_POST['selling_price']);
    $current_stock = intval($_POST['current_stock']);
    $reorder_level = intval($_POST['reorder_level']);
    $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
    $unit = $_POST['unit'];
    
    // Validate required fields
    if(empty($medicine_name) || empty($category) || empty($selling_price) || empty($current_stock)) {
        $_SESSION['error'] = "Please fill all required fields";
        header('Location: manage_medicines.php');
        exit();
    }
    
    try {
        // Generate medicine code
        $medicine_code = generateMedicineCode($db);
        
        // Insert into medicines table
        $sql = "INSERT INTO medicines (medicine_code, medicine_name, generic_name, category, manufacturer, 
                purchase_price, selling_price, current_stock, reorder_level, expiry_date, unit, is_active) 
                VALUES (:code, :name, :generic, :category, :manufacturer, :purchase, :selling, :stock, :reorder, :expiry, :unit, 1)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':code' => $medicine_code,
            ':name' => $medicine_name,
            ':generic' => $generic_name,
            ':category' => $category,
            ':manufacturer' => $manufacturer,
            ':purchase' => $purchase_price,
            ':selling' => $selling_price,
            ':stock' => $current_stock,
            ':reorder' => $reorder_level,
            ':expiry' => $expiry_date,
            ':unit' => $unit
        ]);
        
        $_SESSION['success'] = "✅ Medicine added successfully!<br>
                                📋 Code: $medicine_code<br>
                                💊 Name: $medicine_name<br>
                                📦 Stock: $current_stock units";
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "Database Error: " . $e->getMessage();
    } catch(Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    header('Location: manage_medicines.php');
    exit();
} else {
    header('Location: manage_medicines.php');
    exit();
}
?>