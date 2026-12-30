<?php

// Database configuration
$host = 'localhost';
$db = 'academy_app';
$user = 'root';
$password = '';
$charset = 'utf8mb4';

// Data Source Name (DSN)
$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

// PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Establish connection
try {

    $pdo = new PDO($dsn, $user, $password, $options);

    echo "Database connected successfully!";
} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    die("Database connection failed. Please try again later.");
}
