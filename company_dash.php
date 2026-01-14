<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php'; // DB connection

// Only company can access
if(!isset($_SESSION['name']) || strtolower($_SESSION['role']) != 'company'){
    header("Location: login.php");
    exit();
}

// Fetch company info from session
$companyName = $_SESSION['name'];

// Handle internship posting
if(isset($_POST['post'])){
    $title = $_POST['title'];
    $location = $_POST['location'];
    $stipend = $_POST['stipend'];
    $desc = $_POST['description'];
    $deadline = $_POST['deadline'];

$stmt = $conn->prepare("INSERT INTO internships (company, title, location, stipend, description, deadline) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("ssssss", $companyName, $title, $location, $stipend, $desc, $deadline);


    if($stmt->execute()){ 
        echo "<script>alert('✅ Internship posted successfully!'); window.location='" . $_SERVER['PHP_SELF'] . "';</script>"; 
    } else { 
        echo "<script>alert('❌ Failed to post internship.');</script>"; 
    } 
    $stmt->close(); 
}

// Fetch Posted Internships
$postedInternships = $conn->query("SELECT * FROM internships WHERE company='$companyName' ORDER BY id DESC");

// Fetch Internship Insights (views + status)
$insightsQuery = "
    SELECT i.id, i.title, i.location, i.stipend, i.deadline,
           COUNT(v.view_id) AS total_views,
           CASE 
               WHEN i.deadline < CURDATE() THEN 'Closed'
               ELSE 'Active'
           END AS status
    FROM internships i
    LEFT JOIN internship_views v ON i.id = v.internship_id
    WHERE i.company = '$companyName'
    GROUP BY i.id
    ORDER BY i.id DESC";
$insights = $conn->query($insightsQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Company Dashboard - Smart Internship Portal</title>
<style>
/* CSS is unchanged */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height:100vh; padding:20px; }
nav { background: rgba(255,255,255,0.95); padding:20px 30px; border-radius:15px; margin-bottom:25px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 10px 40px rgba(0,0,0,0.2); }
nav .logo { font-size:28px; font-weight:bold; color:#667eea; }
nav .user-info { display:flex; align-items:center; gap:20px; }
.profile { display:flex; align-items:center; gap:12px; }
.profile-img { width:45px; height:45px; border-radius:50%; background: linear-gradient(135deg,#764ba2,#667eea); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:18px; }
nav .user-info button { padding:10px 20px; border:none; border-radius:10px; cursor:pointer; background: linear-gradient(135deg,#667eea,#764ba2); color:white; font-weight:600; transition:0.3s; }
nav .user-info button:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(102,126,234,0.4); }
.container { max-width:1400px; margin:0 auto; }
.tabs { display:flex; gap:15px; margin-bottom:25px; flex-wrap:wrap; }
.tab { padding:12px 24px; background: rgba(255,255,255,0.9); border-radius:12px; cursor:pointer; font-weight:600; transition:all 0.3s; box-shadow:0 4px 15px rgba(0,0,0,0.1); color:#333; }
.tab:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,0.15); }
.tab.active { background: linear-gradient(135deg,#667eea,#764ba2); color:white; }
.section { display:none; background: rgba(255,255,255,0.95); padding:30px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.2); margin-bottom:2rem; }
.section.active { display:block; }
h2 { color:#667eea; font-size:28px; margin-bottom:20px; }
form { background:white; padding:20px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.2); margin-bottom:30px; }
form input, form textarea, form button { width:100%; padding:12px; margin-bottom:12px; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { background:linear-gradient(135deg,#667eea,#764ba2); color:white; border:none; cursor:pointer; font-weight:600; }
form button:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(102,126,234,0.4); }
table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.2); }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; word-wrap: break-word; }
th { background:linear-gradient(135deg,#667eea,#764ba2); color:white; font-weight:600; }
tr:hover { background:#f3f3ff; }
.status-active { color:green; font-weight:bold; }
.status-closed { color:red; font-weight:bold; }
button.view-students-btn { padding:5px 10px; border:none; border-radius:5px; background:#667eea; color:white; cursor:pointer; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>
</head>
<body>
<div class="container">
    <nav>
        <div class="logo">🚀 Company Dashboard</div>
        <div class="user-info">
            <div class="profile">
                <div class="profile-img"><?php echo strtoupper(substr($companyName,0,1)); ?></div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($companyName); ?></h3>
                    <p>Company Dashboard</p>
                </div>
            </div>
            <form method="POST" action="logout.php">
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

<div class="tabs">
    <div class="tab active" onclick="openTab('post')">📢 Post Internship</div>
    <div class="tab" onclick="openTab('posted')">📄 Posted Internships</div>
    <div class="tab" onclick="openTab('applied')">👨‍🎓 Applied Students</div>
</div>

    <div class="section active" id="post">
        <h2>📢 Post New Internship</h2>
        <form method="POST" action="">
            <input type="text" name="title" placeholder="Internship Title" required>
            <input type="text" name="location" placeholder="Location" required>
            <input type="text" name="stipend" placeholder="Stipend" required>
            <input type="date" name="deadline" placeholder="Application Deadline" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <button type="submit" name="post">Post Internship</button>
        </form>
    </div>

    <div class="section" id="posted">
        <h2>📄 Your Posted Internships</h2>
        <table>
            <thead>
                <tr><th>Title</th><th>Location</th><th>Stipend</th><th>Deadline</th><th>Description</th></tr>
            </thead>
            <tbody>
            <?php
            if($postedInternships->num_rows > 0){
                while($row = $postedInternships->fetch_assoc()){
                    echo "<tr>
                        <td>".htmlspecialchars($row['title'] ?? '')."</td>
                        <td>".htmlspecialchars($row['location'] ?? '')."</td>
                        <td>".htmlspecialchars($row['stipend'] ?? '')."</td>
                        <td>".htmlspecialchars($row['deadline'] ?? '')."</td>
                        <td>".htmlspecialchars($row['description'] ?? '')."</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No internships posted yet.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

<div class="section" id="applied">
    <h2>👨‍🎓 Students Applied</h2>
    <table>
        <thead>
            <tr>
                <th>Internship</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Update Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $applicationsQuery = "
            SELECT a.id AS app_id, i.title AS internship_title, s.name AS student_name, s.email AS student_email, a.status
            FROM internship_applications a
            JOIN internships i ON a.internship_id = i.id
            JOIN students s ON a.student_id = s.id
            WHERE i.company = '$companyName'
            ORDER BY i.id DESC, a.id DESC
        ";
        $applications = $conn->query($applicationsQuery);

        if($applications->num_rows > 0){
            while($row = $applications->fetch_assoc()){
                echo "<tr>
                    <td>".htmlspecialchars($row['internship_title'])."</td>
                    <td>".htmlspecialchars($row['student_name'])."</td>
                    <td>".htmlspecialchars($row['student_email'])."</td>
                    <td id='status-{$row['app_id']}'>".htmlspecialchars($row['status'])."</td>
                    <td style='display:flex; gap:5px;'>
                        <select id='select-{$row['app_id']}'>
                            <option value='Pending' ".($row['status']=='Pending'?'selected':'').">Pending</option>
                            <option value='Accepted' ".($row['status']=='Accepted'?'selected':'').">Accepted</option>
                            <option value='In Progress' ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                            <option value='Completed' ".($row['status']=='Completed'?'selected':'').">Completed</option>
                            <option value='Rejected' ".($row['status']=='Rejected'?'selected':'').">Rejected</option>
                        </select>
                        <button onclick='updateStatus({$row['app_id']})'>Update</button>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No applications yet.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>


</div>

<div id="viewsModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
    <div style="background:white; padding:20px; border-radius:12px; max-width:600px; width:90%; position:relative;">
        <h3>Students who viewed this internship</h3>
        <div id="spinner" style="display:none; text-align:center; margin:20px 0;">
            <div style="border:4px solid #f3f3f3; border-top:4px solid #667eea; border-radius:50%; width:40px; height:40px; margin:0 auto; animation: spin 1s linear infinite;"></div>
        </div>
        <ul id="viewsList" style="list-style:none; padding-left:0;"></ul>
        <button onclick="closeModal()" style="margin-top:10px; padding:10px 20px; cursor:pointer; background:#667eea; color:white; border:none; border-radius:8px;">Close</button>
    </div>
</div>

<script>
// Tab switching
function openTab(tabName){
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    document.getElementById(tabName).classList.add('active');
    document.querySelectorAll('.tab').forEach(t=>{
        if(t.getAttribute('onclick').includes(tabName)){
            t.classList.add('active');
        }
    });
}

// Show students who viewed internship
function showViews(internshipId) {
    const modal = document.getElementById('viewsModal');
    const list = document.getElementById('viewsList');
    const spinner = document.getElementById('spinner');

    list.innerHTML = '';
    spinner.style.display = "block"; // show spinner
    modal.style.display = "flex";

    fetch('fetch_views.php?internship_id=' + internshipId)
        .then(response => response.json())
        .then(data => {
            spinner.style.display = "none"; // hide spinner
            if(data.length === 0){
                list.innerHTML = "<li>No students have viewed this internship yet.</li>";
            } else {
                data.forEach(student => {
                    const li = document.createElement('li');
                    li.textContent = student.name + " (" + student.email + ")";
                    list.appendChild(li);
                });
            }
        })
        .catch(err => {
            spinner.style.display = "none";
            list.innerHTML = "<li>Error fetching data.</li>";
            console.error(err);
        });
}
    
// Update status via button click
function updateStatus(appId){
    const select = document.getElementById('select-' + appId);
    const newStatus = select.value;

    fetch('update_application_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + appId + '&status=' + encodeURIComponent(newStatus)
    })
    .then(res => res.text())
    .then(response => {
        document.getElementById('status-' + appId).textContent = newStatus;
        alert('Status updated successfully!');
        console.log('Status updated:', response);
    })
    .catch(err => {
        console.error(err);
        alert('Failed to update status.');
    });
}


function closeModal(){
    document.getElementById('viewsModal').style.display = 'none';
}
</script>

</body>
</html>