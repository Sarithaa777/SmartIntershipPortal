<?php
require_once 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['token'];
    $newpwd = $_POST['newpwd'];

    $stmt = $conn->prepare("UPDATE users SET pwd=?, reset_token=NULL WHERE reset_token=?");
    $stmt->bind_param("ss", $newpwd, $token);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $message = "✅ Password reset successful! <a href='login.php'>Login now</a>";
    } else {
        $message = "❌ Invalid or expired token.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<style>
body {
    background: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
    font-family:'Segoe UI',sans-serif;
    display:flex;justify-content:center;align-items:center;height:100vh;
}
.container {
    background:white;padding:2rem 3rem;border-radius:15px;
    width:400px;box-shadow:0 15px 40px rgba(0,0,0,0.3);
}
input {
    width:100%;padding:0.8rem;margin-bottom:1rem;border:2px solid #ccc;border-radius:8px;
}
button {
    width:100%;padding:0.8rem;background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;border:none;border-radius:8px;cursor:pointer;
}
button:hover {opacity:0.9;}
.message {margin-top:10px;color:#333;}
</style>
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>
    <?php if(isset($_GET['token'])): ?>
        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token']) ?>">
            <input type="password" name="newpwd" placeholder="Enter new password" required>
            <button type="submit">Reset Password</button>
        </form>
    <?php endif; ?>
    <div class="message"><?= $message ?></div>
</div>
</body>
</html>
