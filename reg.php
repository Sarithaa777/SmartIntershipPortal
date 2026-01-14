<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role  = $_POST['role'];
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phno'];
    $pwd   = $_POST['pwd'];

    $servername = "sql207.infinityfree.com";
    $username   = "if0_39914405";
    $password   = "Dulquer123";
    $database   = "if0_39914405_internship";

    $con = new mysqli($servername, $username, $password, $database);

    if ($con->connect_error) {
        die("❌ Connection failed: " . $con->connect_error);
    }

    $sql = "INSERT INTO users (role, name, email, phone, pwd) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);

    if (!$stmt) {
        die("❌ SQL Prepare failed: " . $con->error);
    }

    $stmt->bind_param("sssss", $role, $name, $email, $phone, $pwd);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registration successful!'); window.location.href='login.php';</script>";
        exit;
    } else {
        echo "❌ Insert failed: " . $stmt->error;
    }

    $stmt->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - Smart Internship Portal</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 2rem;
    }

    .register-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        display: grid;
        grid-template-columns: 1fr 1fr;
        max-width: 1100px;
        width: 100%;
        animation: fadeIn 0.6s ease;
    }

    .register-left {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 4rem;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .register-left h1 { font-size: 2.5rem; margin-bottom: 1.5rem; }
    .register-left p { font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem; }

    .benefits li {
        list-style: none;
        padding: 0.8rem 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .benefits li::before { content: '✓'; font-size: 1.5rem; font-weight: bold; }

    .register-right {
        padding: 4rem;
        display: flex;
        flex-direction: column;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        margin-bottom: 1rem;
    }

    .register-right h2 {
        text-align: center;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .register-right p { text-align: center; color: #666; margin-bottom: 1.5rem; }

    .form-group { margin-bottom: 1.5rem; }
    label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: #333; }

    input, select {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        transition: 0.3s;
    }

    input:focus, select:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .terms-group {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .terms-group a {
        color: #667eea;
        cursor: pointer;
        text-decoration: underline;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        width: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .login-link {
        text-align: center;
        margin-top: 1rem;
        color: #666;
    }

    .login-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .policy-section {
        display: none;
        background: #f9f9f9;
        border-radius: 10px;
        padding: 1.5rem;
        margin-top: 1rem;
        color: #555;
        font-size: 0.95rem;
        line-height: 1.6;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    .policy-section h3 { color: #333; margin-bottom: 0.8rem; }

    @media (max-width: 968px) {
        .register-container { grid-template-columns: 1fr; }
        .register-left { padding: 2rem; text-align: center; }
        .register-right { padding: 2rem; }
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
</head>
<body>
    <div class="register-container">
        <div class="register-left">
            <h1>🚀 Join Us Today!</h1>
            <p>Create your account and unlock access to thousands of exciting internship opportunities.</p>
            <ul class="benefits">
                <li>Access to 10,000+ internship listings</li>
                <li>AI-powered job matching</li>
                <li>Connect with top companies</li>
                <li>Track your applications</li>
                <li>Get mentorship from professionals</li>
            </ul>
        </div>

        <div class="register-right">
            <div class="logo">Smart Internship</div>
            <h2>Create Account</h2>
            <p>Fill in your details to get started</p>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="userType">Register as</label>
                    <select id="userType" name="role" required>
                        <option value="">Select user type...</option>
                        <option value="Student">Student</option>
                        <option value="Company">Company</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="firstName">Full Name</label>
                    <input type="text" id="firstName" name="name" placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phno" placeholder="Enter phone number" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="pwd" placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="cpwd" placeholder="Re-enter your password" required>
                </div>

                <div class="terms-group">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">
                        I agree to the 
                        <a id="showTerms">Terms of Service</a> and 
                        <a id="showPrivacy">Privacy Policy</a>
                    </label>
                </div>

                <div class="policy-section" id="policyContent">
                    <h3>📜 Terms of Service</h3>
                    <p>By creating an account, you agree to use Smart Internship responsibly. You shall not share credentials, post misleading information, or misuse internship opportunities. Violation of these terms may result in account suspension or legal action.</p>

                    <h3>🔒 Privacy Policy</h3>
                    <p>Your personal information (name, email, phone, etc.) is securely stored and used only for internship-related activities. We never sell or share your data with third parties. You can request account deletion at any time by contacting support.</p>
                </div>

                <input type="submit" class="btn-primary" value="Create Account">
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </div>
    </div>

<script>
const showTerms = document.getElementById('showTerms');
const showPrivacy = document.getElementById('showPrivacy');
const policyContent = document.getElementById('policyContent');
const checkbox = document.getElementById('terms');

showTerms.addEventListener('click', () => {
    policyContent.style.display = 'block';
    policyContent.scrollIntoView({ behavior: "smooth" });
});

showPrivacy.addEventListener('click', () => {
    policyContent.style.display = 'block';
    policyContent.scrollIntoView({ behavior: "smooth" });
});

checkbox.addEventListener('change', () => {
    if (checkbox.checked) {
        policyContent.style.display = 'none';
    }
});
</script>
</body>
</html>
