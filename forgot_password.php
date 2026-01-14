<?php
require_once 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $token = bin2hex(random_bytes(16));
        $stmt2 = $conn->prepare("UPDATE users SET reset_token=? WHERE email=?");
        $stmt2->bind_param("ss", $token, $email);
        $stmt2->execute();

        $reset_link = "https://smartinternship.free.nf/reset_password.php?token=$token";
        // For testing, just display it:
        $message = "✅ Password reset link: <a href='$reset_link'>$reset_link</a>";
        // In production: mail($email, "Reset Password", "Click to reset: $reset_link");
    } else {
        $message = "❌ Email not found in the system.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<style>
body {
    background: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
    font-family: 'Segoe UI',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.container {
    background:white;
    padding:2rem 3rem;
    border-radius:15px;
    width:400px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
}
h2 {color:#333;margin-bottom:1rem;}
input {
    width:100%;padding:0.8rem;margin-bottom:1rem;
    border:2px solid #ccc;border-radius:8px;
}
button {
    width:100%;padding:0.8rem;
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;border:none;border-radius:8px;
    cursor:pointer;
}
button:hover {opacity:0.9;}
.message {margin-top:10px;color:#333;}
</style>
</head>
<body>
<div class="container">
    <h2>Forgot Password</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your registered email" required>
        <button type="submit">Send Reset Link</button>
    </form>
    <div class="message"><?= $message ?></div>
</div>
</body>
</html>
