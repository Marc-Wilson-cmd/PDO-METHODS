<?php
require_once 'dbConfig.php';
// Fetching a single record where the ID is 2
$stmt = $pdo->prepare("SELECT * FROM concert_attendances WHERE id = 1");
$stmt->execute();
$single_concert = $stmt->fetch();


// Visual demonstration using pre tags and print_r
echo "<pre>";
print_r($single_concert);
echo "</pre>";
?>
