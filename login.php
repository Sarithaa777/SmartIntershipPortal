<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php'; // DB connection

$login_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role  = trim($_POST['role']);
    $email = trim($_POST['email']);
    $pwd   = trim($_POST['pwd']);

    $sql = "SELECT * FROM users WHERE email=? AND role=?";
    $stmt = $conn->prepare($sql);

    if(!$stmt){
        $login_error = "❌ SQL Prepare Error: " . $conn->error;
    } else {
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if ($pwd === $row['pwd']) { // plain password check
                $_SESSION['role']  = $row['role'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['name']  = $row['name'];
                $_SESSION['id']    = $row['id'];

                // Redirect based on role
                if ($row['role'] === 'Student') {
                    header("Location: stud_dash.php");
                } elseif ($row['role'] === 'Company') {
                    header("Location: company_dash.php");
                } elseif ($row['role'] === 'Admin') {
                    header("Location: admin_dash.php");
                }
                exit();
            } else {
                $login_error = "❌ Invalid password.";
            }
        } else {
            $login_error = "❌ No user found with that email and role.";
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Internship Portal</title>
    <style>
        * {margin:0;padding:0;box-sizing:border-box;}
        body {
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
            background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:2rem;
        }
        .login-container {
            background:white;
            border-radius:20px;
            box-shadow:0 20px 60px rgba(0,0,0,0.3);
            display:grid;
            grid-template-columns:1fr 1fr;
            max-width:1000px;
            width:100%;
            animation:fadeIn 0.6s ease;
        }
        .login-left {
            background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
            padding:4rem;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .login-left h1 {font-size:2.5rem;margin-bottom:1.5rem;}
        .login-left p {font-size:1.1rem;opacity:0.95;line-height:1.6;}
        .login-right {padding:4rem;display:flex;flex-direction:column;justify-content:center;}
        .logo {
            font-size:1.8rem;font-weight:bold;
            background:linear-gradient(135deg,#667eea,#764ba2);
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;
            margin-bottom:2rem;text-align:center;
        }
        .login-right h2 {font-size:2rem;color:#333;margin-bottom:0.5rem;}
        .login-right p {color:#666;margin-bottom:2rem;}
        .form-group {margin-bottom:1.5rem;}
        .form-group label {display:block;color:#333;font-weight:500;margin-bottom:0.5rem;}
        .form-group input, #loginForm select {
            width:100%;padding:1rem;border:2px solid #e0e0e0;border-radius:10px;
            font-size:1rem;transition:all 0.3s;
        }
        .form-group input:focus, #loginForm select:focus {
            outline:none;border-color:#667eea;box-shadow:0 0 0 3px rgba(102,126,234,0.1);
        }
        .form-options {
            display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;
        }
        .remember-me {display:flex;align-items:center;gap:0.5rem;}
        .btn {
            width:100%;padding:1rem;border:none;border-radius:10px;
            font-size:1rem;font-weight:600;cursor:pointer;transition:all 0.3s;
        }
        .btn-primary {
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:white;margin-bottom:1rem;
        }
        .btn-primary:hover {
            transform:translateY(-2px);
            box-shadow:0 10px 25px rgba(102,126,234,0.4);
        }
        .signup-link {text-align:center;color:#666;}
        .signup-link a {color:#667eea;text-decoration:none;font-weight:600;}
        .signup-link a:hover {color:#764ba2;}
        .error-message {
            color:red;
            text-align:center;
            margin-bottom:10px;
        }
        @keyframes fadeIn {
            from{opacity:0;transform:translateY(20px);}
            to{opacity:1;transform:translateY(0);}
        }
        @media(max-width:768px){
            .login-container{grid-template-columns:1fr;}
            .login-left{padding:3rem 2rem;}
            .login-right{padding:3rem 2rem;}
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <h1>🚀 Welcome Back!</h1>
            <p>Log in to access thousands of internship opportunities and take the next step in your career journey.</p>
        </div>
        <div class="login-right">
            <div class="logo">Smart Internship</div>
            <h2>Login</h2>
            <p>Enter your credentials to access your account</p>

            <?php if($login_error): ?>
                <div class="error-message"><?= $login_error ?></div>
            <?php endif; ?>

            <form id="loginForm" action="" method="POST">
                <div class="form-group">
                    <label for="userType">Login as</label>
                    <select id="userType" name="role" required>
                        <option value="">Select user type...</option>
                        <option value="Student">Student</option>
                        <option value="Company">Company</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="pwd" placeholder="Enter your password" required>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
                </div>

                <input type="submit" class="btn btn-primary" value="Login">
            </form>

            <div class="signup-link">
                Don't have an account? <a href="reg.php">Sign Up</a>
            </div>
        </div>
    </div>
</body>
</html>