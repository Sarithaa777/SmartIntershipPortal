<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
include 'config.php';
session_start();

if(!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'company'){
    exit('Unauthorized');
}

if(isset($_POST['id'], $_POST['status'])){
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE internship_applications SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    if($stmt->execute()){
        echo "Success";
    } else {
        echo "Failed";
    }
    $stmt->close();
} else {
    echo "Invalid data";
}