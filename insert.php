<?php
require_once 'dbConfig.php';
// SQL query to insert a new concert record
$sql = "INSERT INTO concert_attendances (concert_name, artist, venue, attendance_count, concert_date)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$executeQuery = $stmt->execute([
    'Neon Nightmare', 'Cyber Punk 77', 'Main Stage', 12000, '2026-08-12'
]);
if ($executeQuery) {
    echo "Record inserted successfully!";
}
?>
