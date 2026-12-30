<?php
require_once 'db.php';

// Student information
$name = 'Rajat Sharma';
$email = 'rajat@example.com';
$course = 'Full Stack AI Development';

// SQL query
$sql = "INSERT INTO students (name, email, course, created_at)
        VALUES (:name, :email, :course, NOW())";

try {

    // Prepare the SQL query
    $stmt = $pdo->prepare($sql);

    // Execute the query with actual values
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':course' => $course
    ]);

    // Get inserted student ID
    $studentId = $pdo->lastInsertId();

    echo "Student enrolled successfully with ID: " . $studentId;
} catch (PDOException $e) {

    echo "Error inserting record: " . $e->getMessage();
}
