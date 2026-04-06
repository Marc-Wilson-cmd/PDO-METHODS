<?php
require_once 'dbConfig.php';
// Updating the attendance count for ID 1
$new_count = 15000;
$id_to_update = 1;
$sql = "UPDATE concert_attendances SET attendance_count = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
$updateQuery = $stmt->execute([$new_count, $id_to_update]);
if ($updateQuery) {
    echo "Record updated successfully!";
}
?>
