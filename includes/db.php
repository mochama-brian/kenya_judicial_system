<?php
// ======================================================
// Database Connection File
// Kenya Judicial Filing System
// Offline XAMPP Setup
// ======================================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kenya_judicial_db";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

// Optional: uncomment for debugging
// echo "Database connected successfully!";
?>
