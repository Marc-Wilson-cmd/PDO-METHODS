<?php
// Database credentials for XAMPP
$host = "localhost";
$dbname = "rock_concert_db";
$username = "root";
$password = "";

try {
    // Establishing the PDO connection to MySQL
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Enabling exception handling for better debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
} catch (PDOException $e) {
    // Output error message if connection fails
    echo "Connection failed: " . $e->getMessage();
}
?>
