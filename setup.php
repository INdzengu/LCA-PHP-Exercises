<?php
$host = "localhost";
$username = "root";
$password = "Ngaloiviwe041617!";
$port = 3307;

// Connect to MySQL server without specifying database first
$conn = new mysqli($host, $username, $password, "", $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Create database if it does not exist
$sqlDb = "CREATE DATABASE IF NOT EXISTS techvibe";
if ($conn->query($sqlDb) === TRUE) {
    echo "Database 'techvibe' verified or created successfully.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db("techvibe");

// 2. Create employees table
$sqlTable = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    department VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sqlTable) === TRUE) {
    echo "Table 'employees' verified or created successfully.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$conn->close();
?>