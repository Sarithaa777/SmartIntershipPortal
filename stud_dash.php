<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();
include 'config.php'; // DB connection

// ---------------- Session Check ----------------
if(!isset($_SESSION['email']) || $_SESSION['role'] != 'Student'){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// ---------------- Fetch Student Info (JOIN users + students) ----------------
$query = "
    SELECT u.id, u.name, u.email, u.role, 
           s.education, s.skills, s.projects
    FROM users u
    LEFT JOIN students s ON u.id = s.id
    WHERE u.email = '$email'
";
$res = mysqli_query($conn, $query);

if(mysqli_num_rows($res) == 0){
    die("Student not found!");
}

$student = mysqli_fetch_assoc($res);
$student_id = $student['id'];

// 🩹 Handle null values (avoid htmlspecialchars() deprecation warnings)
foreach (['education', 'skills', 'projects'] as $field) {
    if (!isset($student[$field]) || $student[$field] === null) {
        $student[$field] = '';
    }
}


// ---------------- Handle Profile Update ----------------
$updateMessage = '';
if (isset($_POST['update'])) {
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $skills    = mysqli_real_escape_string($conn, $_POST['skills']);
    $projects  = mysqli_real_escape_string($conn, $_POST['projects']);

    // 🔍 Ensure student record exists (create if missing)
    $check = mysqli_query($conn, "SELECT id FROM students WHERE id = '$student_id'");
    if (mysqli_num_rows($check) == 0) {
        // Insert new row for this user
        $insert = "INSERT INTO students (id, name, email, password, role, created_at)
                   SELECT id, name, email, pwd, role, created_at FROM users WHERE id = '$student_id'";
        mysqli_query($conn, $insert);
    }

    // ✅ Update education, skills, and projects
    $updateQuery = "
        UPDATE students 
        SET education='$education', skills='$skills', projects='$projects', updated_at=NOW() 
        WHERE id='$student_id'
    ";

    if (mysqli_query($conn, $updateQuery)) {
        $updateMessage = "✅ Profile updated successfully!";

        // 🔄 Re-fetch latest data to display immediately
        $refreshQuery = "
            SELECT u.id, u.name, u.email, u.role, 
                   s.education, s.skills, s.projects
            FROM users u
            LEFT JOIN students s ON u.id = s.id
            WHERE u.email = '$email'
        ";
        $res = mysqli_query($conn, $refreshQuery);
        $student = mysqli_fetch_assoc($res);

        foreach (['education', 'skills', 'projects'] as $field) {
            if (!isset($student[$field]) || $student[$field] === null) {
                $student[$field] = '';
            }
        }

    } else {
        $updateMessage = "❌ Database error: " . mysqli_error($conn);
    }
}



// ---------------- Basic Info ----------------
$studentName  = $student['name'];
$studentEmail = $student['email'];
$studentRole  = $student['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard - Smart Internship Portal</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height:100vh; padding:20px;}
nav { background: rgba(255,255,255,0.95); padding:20px 30px; border-radius:15px; margin-bottom:25px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 10px 40px rgba(0,0,0,0.2);}
nav .logo { font-size:28px; font-weight:bold; color:#667eea;}
nav .user-info { display:flex; align-items:center; gap:20px;}
.profile { display:flex; align-items:center; gap:12px;}
.profile-img { width:45px; height:45px; border-radius:50%; background: linear-gradient(135deg,#667eea,#764ba2); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:18px;}
.profile-info h3 { color:#333; font-size:16px;}
.profile-info p { color:#999; font-size:12px;}
nav .user-info button { padding:10px 20px; border:none; border-radius:10px; cursor:pointer; background: linear-gradient(135deg,#667eea,#764ba2); color:white; font-weight:600; transition:0.3s;}
nav .user-info button:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(102,126,234,0.4);}
.container { max-width:1400px; margin:0 auto;}
.tabs { display:flex; gap:15px; margin-bottom:25px; flex-wrap:wrap;}
.tab { padding:12px 24px; background: rgba(255,255,255,0.9); border-radius:12px; cursor:pointer; font-weight:600; transition:all 0.3s; box-shadow:0 4px 15px rgba(0,0,0,0.1); color:#333;}
.tab:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,0.15);}
.tab.active { background: linear-gradient(135deg,#667eea,#764ba2); color:white;}
.section { display:none; background: rgba(255,255,255,0.95); padding:30px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.2); margin-bottom:2rem;}
.section.active { display:block;}
.section h2 { color:#667eea; font-size:28px; margin-bottom:20px;}
.info-card { background:#f8f9fa; padding:15px; border-radius:10px; margin-bottom:10px; border-left:4px solid #667eea;}
textarea, input { width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc;}
button.action-btn { padding:10px 20px; border:none; border-radius:10px; cursor:pointer; font-weight:600; transition:all 0.3s; margin-right:10px; margin-bottom:10px;}
button.apply-btn, button.resume-btn { background: linear-gradient(135deg,#667eea,#764ba2); color:white;}
button.apply-btn:hover, button.resume-btn:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(102,126,234,0.4);}
</style>
</head>
<body>

<div class="container">
<nav>
    <div class="logo">🚀 Smart Internship Portal</div>
    <div class="user-info">
        <div class="profile">
            <div class="profile-img" id="profileInitials"><?php echo strtoupper(substr($studentName,0,1) . (strpos($studentName," ") ? substr(strstr($studentName," "),1,1) : '')); ?></div>
            <div class="profile-info">
                <h3><?php echo $studentName; ?></h3>
                <p>Student Dashboard</p>
            </div>
        </div>
        <form method="POST" action="logout.php">
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>

<?php if($updateMessage != '') echo "<p style='color:white; margin-bottom:15px;'>$updateMessage</p>"; ?>

<div class="tabs">
    <div class="tab active" onclick="openTab('profile')">👤 Profile</div>
    <div class="tab" onclick="openTab('resume')">📄 Resume Generation</div>
    <div class="tab" onclick="openTab('search')">🔍 Search Internships</div>
    <div class="tab" onclick="openTab('applied')">📬 Applied Internships</div>
</div>


<div class="tab-content">

<!-- Profile Section -->
<div class="section active" id="profile">
    <h2>My Profile</h2>
    <div class="info-card"><strong>Name:</strong> <?php echo $studentName; ?></div>
    <div class="info-card"><strong>Email:</strong> <?php echo $studentEmail; ?></div>
    <div class="info-card"><strong>Role:</strong> <?php echo $studentRole; ?></div>

    <div id="profileReadOnly">
        <h3>🎓 Education</h3>
        <div class="info-card"><?php echo nl2br(htmlspecialchars($student['education'] ?? '')); ?></div>
        <h3>🛠️ Skills</h3>
        <div class="info-card"><?php echo nl2br(htmlspecialchars($student['skills'] ?? '')); ?></div>
        <h3>💡 Projects</h3>
        <div class="info-card"><?php echo nl2br(htmlspecialchars($student['projects'] ?? '')); ?></div>
    </div>

    <div id="profileEditable" style="display:none;">
        <form method="POST" id="updateForm">
            <label>Education</label>
            <textarea name="education"><?php echo htmlspecialchars($student['education'] ?? ''); ?></textarea>

            <label>Skills</label>
            <textarea name="skills"><?php echo htmlspecialchars($student['skills'] ?? ''); ?></textarea>

            <label>Projects</label>
            <textarea name="projects"><?php echo htmlspecialchars($student['projects'] ?? ''); ?></textarea>

            <button type="submit" name="update" class="resume-btn action-btn">Save Changes</button>
        </form>
    </div>

    <button onclick="enableEdit()" class="resume-btn action-btn" id="updateBtn">Update Profile</button>
</div>

<!-- Resume Section -->
<div class="section" id="resume">
    <h2>📄 Resume Generation</h2>
    <p>Fill out the details below to generate your professional AI-based resume.</p>

    <form id="resumeForm">
        <label>Contact Number</label>
        <input type="text" id="resumeContact" placeholder="Enter contact number" required>

        <label>Hobbies</label>
        <textarea id="resumeHobbies" placeholder="E.g., Reading, Coding"></textarea>

        <label>Languages Known</label>
        <textarea id="resumeLanguages" placeholder="E.g., English, Hindi"></textarea>

        <label>Job Description / Objective</label>
        <textarea id="resumeJobdesc" placeholder="E.g., Seeking a frontend developer internship"></textarea>

        <button type="button" class="resume-btn action-btn" onclick="generateResume()">Generate Resume</button>
    </form>

    <div id="resumeOutput" style="margin-top:20px; padding:15px; background:#f8f9fa; border-radius:10px; display:none;">
        <h3>Your Resume Preview:</h3>
        <div id="resumeContent"></div>
        <button onclick="downloadResume()" style="margin-top:10px; padding:10px 20px; border:none; border-radius:10px; background:linear-gradient(135deg,#667eea,#764ba2); color:white;">Download PDF</button>
    </div>
</div>

<!-- Search Internships Section -->
<div class="section" id="search">
    <h2>🔍 Search Internships</h2>

    <div style="margin-bottom:20px;">
        <input type="text" id="searchInput" placeholder="Search by title, company..." 
               style="padding:10px; width:30%; border-radius:8px; border:1px solid #ccc; margin-right:10px;">
        <select id="filterLocation" style="padding:10px; border-radius:8px; border:1px solid #ccc;">
            <option value="">All Locations</option>
            <?php
            $locRes = mysqli_query($conn, "SELECT DISTINCT location FROM internships");
            while($loc = mysqli_fetch_assoc($locRes)){
                echo "<option value='{$loc['location']}'>{$loc['location']}</option>";
            }
            ?>
        </select>
        <button onclick="filterInternships()" class="apply-btn action-btn">Filter</button>
    </div>

    <div id="internshipList">a
        <?php
        $internRes = mysqli_query($conn, "SELECT * FROM internships ORDER BY posted_on DESC");
        if(mysqli_num_rows($internRes) > 0){
            while($intern = mysqli_fetch_assoc($internRes)){
                $internshipId = $intern['id'];
                $checkApply = mysqli_query($conn, "SELECT * FROM internship_applications WHERE student_id='$student_id' AND internship_id='$internshipId'");
                $alreadyApplied = mysqli_num_rows($checkApply) > 0;

                $applyButton = $alreadyApplied 
                    ? "<button disabled class='action-btn' style='background:#ccc;'>✅ Already Applied</button>"
                    : "<button class='apply-btn action-btn' onclick='applyInternship($internshipId)'>Apply Now</button>";

                echo "
                <div class='internship-card' data-title='{$intern['title']}' data-company='{$intern['company']}' data-location='{$intern['location']}'
                    style='background:#f8f9fa; border-left:5px solid #667eea; padding:20px; border-radius:10px; margin-bottom:15px;'>
                    <h3 style='color:#667eea;'>{$intern['title']} - {$intern['company']}</h3>
                    <p><strong>📍 Location:</strong> {$intern['location']}</p>
                    <p><strong>💰 Stipend:</strong> {$intern['stipend']}</p>
                    <p><strong>🗓️ Deadline:</strong> {$intern['deadline']}</p>
                    <p>{$intern['description']}</p>
                    $applyButton
                </div>";
            }
        } else {
            echo "<p>No internships available right now. Check back soon!</p>";
        }
        ?>
    </div>
</div>

    
<!-- Applied Internships Section -->
<div class="section" id="applied">
    <h2>📬 My Applied Internships</h2>

    <div id="appliedList">
        <?php
        $appliedQuery = "
            SELECT i.title, i.company, i.location, i.stipend, i.deadline, i.description, 
                   a.applied_on, a.status, a.certificate_path, i.id as internship_id
            FROM internship_applications a
            INNER JOIN internships i ON a.internship_id = i.id
            WHERE a.student_id = '$student_id'
            ORDER BY a.applied_on DESC
        ";
        $appliedRes = mysqli_query($conn, $appliedQuery);

        if(mysqli_num_rows($appliedRes) > 0){
            while($row = mysqli_fetch_assoc($appliedRes)){
                echo "
                <div style='background:#f8f9fa; border-left:5px solid #764ba2; padding:20px; border-radius:10px; margin-bottom:15px;'>
                    <h3 style='color:#764ba2;'>{$row['title']} - {$row['company']}</h3>
                    <p><strong>📍 Location:</strong> {$row['location']}</p>
                    <p><strong>💰 Stipend:</strong> {$row['stipend']}</p>
                    <p><strong>🗓️ Deadline:</strong> {$row['deadline']}</p>
                    <p><strong>🕒 Applied On:</strong> {$row['applied_on']}</p>
                    <p><strong>📊 Status:</strong> 
                        <span style='color:";
                switch($row['status']){
                    case 'Pending': echo "#f39c12;'>🕓 Pending"; break;
                    case 'Accepted': echo "#27ae60;'>✅ Accepted"; break;
                    case 'In Progress': echo "#2980b9;'>🚀 In Progress"; break;
                    case 'Completed': echo "#8e44ad;'>🏁 Completed"; break;
                    case 'Rejected': echo "#e74c3c;'>❌ Rejected"; break;
                }
                echo "</span></p>";

                // Certificate handling
                if($row['status'] == 'Completed'){
                    echo "<div id='certMessage_{$row['internship_id']}'>";
                    if(!empty($row['certificate_path'])){
                        echo "<br><a href='{$row['certificate_path']}' download style='background:#27ae60; color:#fff; padding:8px 12px; border-radius:5px; text-decoration:none;'>📜 Download Certificate</a>";
                    } else {
                        echo "
                        <form class='generateCertForm' data-internship='{$row['internship_id']}' style='margin-top:10px;'>
                            <button type='button' class='generateCertBtn' style='background:#764ba2; color:#fff; padding:8px 12px; border:none; border-radius:5px; cursor:pointer;'>🪶 Generate Certificate</button>
                        </form>
                        ";
                    }
                    echo "</div>";
                }

                echo "</div>";
            }
        } else {
            echo "<p style='background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);'>You haven’t applied for any internships yet. Go explore the <strong>Search Internships</strong> tab and start applying! 🚀</p>";
        }
        ?>
    </div>
</div>



    
    
    
    
    
    


</div>

<script>
// Tabs
function openTab(tabName){
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    document.querySelector(`[onclick="openTab('${tabName}')"]`).classList.add('active');
    document.getElementById(tabName).classList.add('active');
}

// Enable edit on profile
function enableEdit(){
    document.getElementById('profileReadOnly').style.display='none';
    document.getElementById('profileEditable').style.display='block';
    document.getElementById('updateBtn').style.display='none';
}

// Resume generator
function generateResume(){
    const name = "<?php echo addslashes($studentName); ?>";
    const email = "<?php echo addslashes($studentEmail); ?>";
    const contact = document.getElementById('resumeContact').value;
    const education = "<?php echo addslashes($student['education']); ?>";
    const skills = "<?php echo addslashes($student['skills']); ?>";
    const projects = "<?php echo addslashes($student['projects']); ?>";
    const hobbies = document.getElementById('resumeHobbies').value;
    const languages = document.getElementById('resumeLanguages').value;
    const jobdesc = document.getElementById('resumeJobdesc').value;

    function bullets(str){
        if(!str) return '<li>Not provided</li>';
        return str.split(/\r?\n|,/).map(item=>item.trim()).filter(item=>item!=='').map(item=>`<li>${item}</li>`).join('');
    }

    let resumeHTML = `
        <div style="text-align:center; margin-bottom:20px;">
            <h1 style="font-weight:bold; font-size:32px;">${name}</h1>
            <p style="font-size:16px;">${email} | ${contact}</p>
        </div>

        <h3 style="color:#667eea; border-bottom:1px solid #667eea; padding-bottom:5px;">Objective</h3>
        <ul>${bullets(jobdesc)}</ul>

        <h3 style="color:#667eea; border-bottom:1px solid #667eea; padding-bottom:5px;">Education</h3>
        <ul>${bullets(education)}</ul>

        <h3 style="color:#667eea; border-bottom:1px solid #667eea; padding-bottom:5px;">Skills</h3>
        <ul>${bullets(skills)}</ul>

        <h3 style="color:#667eea; border-bottom:1px solid #667eea; padding-bottom:5px;">Projects</h3>
        <ul>${bullets(projects)}</ul>

        <h3 style="color:#667eea; border-bottom:1px solid #667eea; padding-bottom:5px;">Hobbies</h3>
        <ul>${bullets(hobbies)}</ul>

        <h3 style="color:#667eea; border-bottom:1px solid #667eea; padding-bottom:5px;">Languages Known</h3>
        <ul>${bullets(languages)}</ul>
    `;

    document.getElementById('resumeContent').innerHTML = resumeHTML;
    document.getElementById('resumeOutput').style.display = 'block';
}

// Download resume
function downloadResume(){
    let content = document.getElementById('resumeContent').innerHTML;
    let win = window.open('','_blank');
    win.document.write('<html><head><title>Resume</title></head><body>'+content+'</body></html>');
    win.document.close();
    win.print();
}
    
//apply internship
function applyInternship(internshipId){
    if(!confirm("Apply for this internship?")) return;
    fetch('apply_internship.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'internship_id=' + internshipId
    })
    .then(res => res.text())
    .then(msg => { alert(msg); location.reload(); })
    .catch(err => console.error(err));
}

function withdrawApplication(internshipId){
    if(!confirm("Are you sure you want to withdraw this application?")) return;
    fetch('withdraw_application.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'internship_id=' + internshipId
    })
    .then(res => res.text())
    .then(msg => { alert(msg); location.reload(); })
    .catch(err => console.error(err));
}

// 🔍 Filter internships
function filterInternships(){
    const search = document.getElementById('searchInput').value.toLowerCase();
    const location = document.getElementById('filterLocation').value.toLowerCase();
    const cards = document.querySelectorAll('.internship-card');

    cards.forEach(card => {
        const title = card.dataset.title.toLowerCase();
        const company = card.dataset.company.toLowerCase();
        const loc = card.dataset.location.toLowerCase();

        const matchSearch = title.includes(search) || company.includes(search);
        const matchLocation = location === '' || loc === location;
        
        card.style.display = (matchSearch && matchLocation) ? 'block' : 'none';
    });
}

    
    // ---------------- Generate Certificate AJAX ----------------
document.querySelectorAll('.generateCertBtn').forEach(btn => {
    btn.addEventListener('click', function(){
        const form = this.closest('form');
        const internshipId = form.dataset.internship;
        const messageDiv = document.getElementById('certMessage_' + internshipId);

        this.disabled = true;
        this.innerText = "Generating...";

        fetch('generate_certificate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'internship_id=' + internshipId
        })
        .then(res => res.text())
        .then(data => {
            messageDiv.innerHTML = data;
        })
        .catch(err => {
            console.error(err);
            messageDiv.innerHTML = "<p style='color:red;'>Error generating certificate!</p>";
        })
        .finally(() => {
            this.disabled = false;
            this.innerText = "🪶 Generate Certificate";
        });
    });
});



</script>
</body>
</html> 
