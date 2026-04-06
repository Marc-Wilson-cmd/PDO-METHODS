<?php
require_once 'dbConfig.php';
$stmt = $pdo->prepare("SELECT * FROM concert_attendances");
$stmt->execute();
$all_concerts = $stmt->fetchAll();
echo "<pre>";
print_r($all_concerts);
echo "</pre>";
?>
