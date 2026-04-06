<?php
// 1. Include the database configuration to access the $pdo variable
require_once 'dbConfig.php';

// 2. Define the ID of the record you want to remove [cite: 21]
$id_to_delete = 3;

// 3. Prepare the SQL statement to delete a specific record [cite: 21]
// We use a placeholder (?) to prevent SQL injection for security
$stmt = $pdo->prepare("DELETE FROM concert_attendances WHERE id = ?");

// 4. Execute the query by passing the ID in an array [cite: 21]
$deleteQuery = $stmt->execute([$id_to_delete]);

// 5. Provide feedback to the user
if ($deleteQuery) {
    echo "Record with ID $id_to_delete was deleted successfully!";
} else {
    echo "An error occurred while trying to delete the record.";
}
?>
