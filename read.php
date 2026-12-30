<?php

require_once 'db.php';

$id = 3;

$sql = "SELECT id, name, email, course
        FROM students
        ORDER BY created_at DESC";


try {
    $stmt = $pdo->query($sql);

    // Fetch all records
    $students = $stmt->fetchAll();

    foreach ($students as $student) {

        echo "<li>"
            . htmlspecialchars($student['name'])
            . " — "
            . htmlspecialchars($student['course'])
            . "</li>";
    }
} catch (PDOException $e) {

    error_log("Query error: " . $e->getMessage());
    echo "Unable to retrieve student information.";
}
