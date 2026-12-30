<?php

require_once 'db.php';

// Student ID
$id = 1;

// New course
$newCourse = 'Advanced Full-Stack Engineering';

// SQL query
$sql = "UPDATE students
        SET course = :course, updated_at = NOW()
        WHERE id = :id";

try {

    // Prepare query
    $stmt = $pdo->prepare($sql);

    // Execute query
    $stmt->execute([
        ':course' => $newCourse,
        ':id' => $id
    ]);

    // Check affected rows
    $affectedRows = $stmt->rowCount();

    if ($affectedRows > 0) {

        echo "Successfully updated {$affectedRows} record(s).";
    } else {

        echo "No records were updated (either ID was not found or course was already {$newCourse}).";
    }
} catch (PDOException $e) {

    error_log("Update error: " . $e->getMessage());
    echo "Unable to update the student record.";
}
