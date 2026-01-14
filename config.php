<?php
// Database connection configuration for Smart Internship Portal

$servername = "sql207.infinityfree.com";   
$username   = "if0_39914405";        
$password   = "Dulquer123";           
$database   = "if0_39914405_internship"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Optional: you can uncomment this line during testing
// echo "✅ Connected successfully";
?>