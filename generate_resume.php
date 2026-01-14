<?php
session_start();
include 'config.php';

// Session validation
if(!isset($_SESSION['email']) || $_SESSION['role'] != 'Student'){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user + student details
$query = "
    SELECT u.name, u.email, s.education, s.skills, s.projects
    FROM users u
    LEFT JOIN students s ON u.id = s.id
    WHERE u.email = '$email'
";
$res = mysqli_query($conn, $query);
if(mysqli_num_rows($res) == 0){
    die("No student data found!");
}
$student = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($student['name']); ?> - Resume</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        color: #333;
        margin: 0;
        padding: 0;
    }
    .resume-container {
        max-width: 800px;
        margin: 2rem auto;
        background: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        border-radius: 10px;
        padding: 2.5rem;
    }
    .header {
        text-align: center;
        border-bottom: 2px solid #1a73e8;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
    }
    .header h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
        color: #1a73e8;
    }
    .header p {
        font-size: 1rem;
        color: #555;
        margin-top: 0.3rem;
    }
    section {
        margin-bottom: 1.5rem;
    }
    h2 {
        font-size: 1.3rem;
        color: #1a73e8;
        border-bottom: 1px solid #ccc;
        padding-bottom: 0.3rem;
        margin-bottom: 0.7rem;
    }
    ul {
        list-style-type: disc;
        margin-left: 1.5rem;
    }
    li {
        margin-bottom: 0.4rem;
    }
    .btn-container {
        text-align: center;
        margin-top: 2rem;
    }
    .btn {
        background: #1a73e8;
        color: #fff;
        border: none;
        padding: 0.7rem 1.5rem;
        font-size: 1rem;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn:hover {
        background: #0c5ed9;
    }
    @media print {
        .btn-container {
            display: none;
        }
        body {
            background: white;
        }
        .resume-container {
            box-shadow: none;
            border: none;
        }
    }
</style>
</head>
<body>

<div class="resume-container">
    <div class="header">
        <h1><?php echo htmlspecialchars($student['name']); ?></h1>
        <p><?php echo htmlspecialchars($student['email']); ?></p>
    </div>

    <section>
        <h2>🎯 Objective</h2>
        <p>To leverage my skills and passion for learning to contribute effectively to an innovative and growth-oriented organization.</p>
    </section>

    <section>
        <h2>🎓 Education</h2>
        <ul>
            <?php
            if(!empty($student['education'])){
                $edu_lines = explode("\n", $student['education']);
                foreach($edu_lines as $line){
                    echo "<li>" . htmlspecialchars(trim($line)) . "</li>";
                }
            } else {
                echo "<li>No education details available.</li>";
            }
            ?>
        </ul>
    </section>

    <section>
        <h2>💻 Skills</h2>
        <ul>
            <?php
            if(!empty($student['skills'])){
                $skills = explode(",", $student['skills']);
                foreach($skills as $skill){
                    echo "<li>" . htmlspecialchars(trim($skill)) . "</li>";
                }
            } else {
                echo "<li>No skills listed.</li>";
            }
            ?>
        </ul>
    </section>

    <section>
        <h2>🚀 Projects</h2>
        <ul>
            <?php
            if(!empty($student['projects'])){
                $projects = explode("\n", $student['projects']);
                foreach($projects as $proj){
                    echo "<li>" . htmlspecialchars(trim($proj)) . "</li>";
                }
            } else {
                echo "<li>No projects added yet.</li>";
            }
            ?>
        </ul>
    </section>

    <section>
        <h2>🌍 Languages Known</h2>
        <ul>
            <li>English</li>
            <li>Hindi</li>
            <li>Telugu</li>
        </ul>
    </section>

    <div class="btn-container">
        <button class="btn" onclick="window.print()">Download PDF</button>
    </div>
</div>

</body>
</html>
