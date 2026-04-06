<?php
// 1. Double check the file name! Is it dbConfig.php or dbconfig.php?
require_once 'dbConfig.php';

// 2. Add this temporary line to test if $pdo exists
if (!isset($pdo)) {
    die("Error: The variable \$pdo is not defined. Check dbConfig.php!");
}

// 3. This is line 6 (or close to it) where your error was happening
$stmt = $pdo->prepare("SELECT * FROM concert_attendances");
$stmt->execute();
$all_concerts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($all_concerts);
echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rock Concert Attendances</title>
</head>
<body>
    <h2>Concert Records</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Concert Name</th>
            <th>Artist</th>
            <th>Venue</th>
            <th>Attendance</th>
            <th>Date</th>
        </tr>
        <?php foreach ($all_concerts as $row): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['concert_name']; ?></td>
            <td><?php echo $row['artist']; ?></td>
            <td><?php echo $row['venue']; ?></td>
            <td><?php echo $row['attendance_count']; ?></td>
            <td><?php echo $row['concert_date']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
