<?php
/**
 * Database Connection Test Script
 * This script tests the connection to vaarahi_matrimony database
 */

echo "<h2>Database Connection Test</h2>";

// Test connection parameters
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'vaarahi_matrimony';

// Test MySQLi connection
echo "<h3>Testing MySQLi Connection:</h3>";
$conn = new mysqli($hostname, $username, $password, $database);

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
    echo "<p><strong>Possible issues:</strong></p>";
    echo "<ul>";
    echo "<li>MySQL service is not running. Please start XAMPP MySQL service.</li>";
    echo "<li>Database '{$database}' does not exist. Creating it now...</li>";
    echo "</ul>";
    
    // Try to create database
    $conn_temp = new mysqli($hostname, $username, $password);
    if ($conn_temp->connect_error) {
        echo "<p style='color: red;'>❌ Cannot connect to MySQL server: " . $conn_temp->connect_error . "</p>";
        echo "<p><strong>Action Required:</strong> Please start MySQL service from XAMPP Control Panel.</p>";
    } else {
        $sql = "CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8 COLLATE utf8_general_ci";
        if ($conn_temp->query($sql)) {
            echo "<p style='color: green;'>✅ Database '{$database}' created successfully!</p>";
            // Try connecting again
            $conn = new mysqli($hostname, $username, $password, $database);
            if (!$conn->connect_error) {
                echo "<p style='color: green;'>✅ Now connected to database '{$database}'!</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Error creating database: " . $conn_temp->error . "</p>";
        }
        $conn_temp->close();
    }
} else {
    echo "<p style='color: green;'>✅ Successfully connected to database '{$database}'!</p>";
    
    // Show database info
    $result = $conn->query("SELECT DATABASE() as db");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p><strong>Current Database:</strong> " . $row['db'] . "</p>";
    }
    
    // Show tables
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        $table_count = $result->num_rows;
        echo "<p><strong>Number of tables:</strong> {$table_count}</p>";
        if ($table_count > 0) {
            echo "<p><strong>Tables:</strong></p><ul>";
            while ($row = $result->fetch_array()) {
                echo "<li>" . $row[0] . "</li>";
            }
            echo "</ul>";
        }
    }
    
    $conn->close();
}

// Test CodeIgniter database config
echo "<hr>";
echo "<h3>CodeIgniter Database Configuration Check:</h3>";

$config_files = [
    'matrimony/application/config/database.php',
    'adminPanel/application/config/database.php',
    'matrimony/adminPanel/application/config/database.php',
    'adminPanel/adminPanel/application/config/database.php'
];

foreach ($config_files as $config_file) {
    $full_path = __DIR__ . '/' . $config_file;
    if (file_exists($full_path)) {
        $content = file_get_contents($full_path);
        if (strpos($content, "'database' => 'vaarahi_matrimony'") !== false) {
            echo "<p style='color: green;'>✅ {$config_file} - Configured correctly</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ {$config_file} - May need configuration update</p>";
        }
    } else {
        echo "<p style='color: gray;'>⚪ {$config_file} - Not found</p>";
    }
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Make sure XAMPP MySQL and Apache services are running</li>";
echo "<li>Access the main application at: <a href='http://localhost/VaarahiMatrimony/matrimony/'>http://localhost/VaarahiMatrimony/matrimony/</a></li>";
echo "<li>Access the admin panel at: <a href='http://localhost/VaarahiMatrimony/adminPanel/'>http://localhost/VaarahiMatrimony/adminPanel/</a></li>";
echo "</ol>";
?>
