<?php
session_start();
include 'config.php';

if(!isset($_SESSION['email']) || $_SESSION['role'] != 'Student'){
    echo "Unauthorized access!";
    exit();
}

$email = $_SESSION['email'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
$student = mysqli_fetch_assoc($res);
$student_id = $student['id'];

if(isset($_POST['internship_id'])){
    $internship_id = intval($_POST['internship_id']);
    $deleteQuery = "DELETE FROM internship_applications WHERE student_id='$student_id' AND internship_id='$internship_id' AND status='Pending'";

    if(mysqli_query($conn, $deleteQuery)){
        if(mysqli_affected_rows($conn) > 0)
            echo "✅ Application withdrawn successfully!";
        else
            echo "❌ Cannot withdraw! Only pending applications can be withdrawn.";
    } else {
        echo "❌ Failed to withdraw application!";
    }
}
?>
