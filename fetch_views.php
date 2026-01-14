<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
header('Content-Type: application/json');

include 'config.php'; // DB connection

// Only company can access
if(!isset($_SESSION['name']) || strtolower($_SESSION['role']) != 'company'){
    echo json_encode([]);
    exit();
}

if(!isset($_GET['internship_id']) || !is_numeric($_GET['internship_id'])){
    echo json_encode([]);
    exit();
}

$internshipId = intval($_GET['internship_id']);

// Fetch students who viewed this internship
$stmt = $conn->prepare("
    SELECT u.name, u.email
    FROM internship_views v
    JOIN users u ON v.student_id = u.id
    WHERE v.internship_id = ?
    ORDER BY v.viewed_on DESC
");
$stmt->bind_param("i", $internshipId);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while($row = $result->fetch_assoc()){
    $students[] = [
        'name' => $row['name'] ?? '',
        'email' => $row['email'] ?? ''
    ];
}

echo json_encode($students);
$stmt->close();
$conn->close();
