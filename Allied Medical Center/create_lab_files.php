<?php
// create_lab_files.php - Run this to create all laboratory files
$base_path = 'C:/xampp/htdocs/Hospital_Management_System/modules/laboratory/';

// Create folder if not exists
if(!is_dir($base_path)) {
    mkdir($base_path, 0777, true);
}

// Files to create with basic content
$files = [
    'view_test.php',
    'update_test.php', 
    'add_test.php',
    'delete_test.php'
];

foreach($files as $file) {
    $full_path = $base_path . $file;
    if(!file_exists($full_path)) {
        $content = "<?php\n// " . $file . "\n// Laboratory Module File\n// Please copy the complete code from the response above\n?>";
        file_put_contents($full_path, $content);
        echo "Created: $file<br>";
    }
}

echo "<h3>✅ Files created! Now copy the complete code from above into each file.</h3>";
echo "<p>Then go to: <a href='modules/laboratory/manage_tests.php'>Laboratory Management</a></p>";
?>