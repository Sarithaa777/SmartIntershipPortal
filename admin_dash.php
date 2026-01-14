<?php
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ Restrict access
if (!isset($_SESSION['email']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['name'];
$adminEmail = $_SESSION['email'];
$adminRole = $_SESSION['role'];

// ✅ Include DB connection
include 'config.php'; // <-- your config.php should define $conn (MySQLi connection)

// --- 1. Fetch Summary Stats ---
$studentCount = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='Student'")->fetch_assoc()['total'];
$companyCount = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='Company'")->fetch_assoc()['total'];
$internshipCount = $conn->query("SELECT COUNT(*) AS total FROM internships")->fetch_assoc()['total'];

// Views column does not exist — set to 0
$viewCount = 0;

// --- 2. Fetch Students and their Applied Internships ---
// Fetch all students
$studentUsersQuery = "SELECT id, name, email FROM users WHERE role='Student' ORDER BY name";
$studentUserResult = $conn->query($studentUsersQuery);

$students = [];
if ($studentUserResult) {
    while ($row = $studentUserResult->fetch_assoc()) {
        $students[] = $row;
    }
}

// Fetch applied internships and status for each student
$studentsWithApplications = [];
foreach ($students as $student) {
    $studentId = (int)$student['id'];

    $applicationsQuery = "
        SELECT i.title, ia.status
        FROM internships i
        JOIN internship_applications ia ON ia.internship_id = i.id
        WHERE ia.student_id = {$studentId}
        ORDER BY i.title
    ";
    $applicationResult = $conn->query($applicationsQuery);

    $appliedInternships = [];
    if ($applicationResult) {
        while ($appRow = $applicationResult->fetch_assoc()) {
            $status = $appRow['status'] ?? 'Pending';

            // Color-code status
            if ($status === 'Completed') $color = 'green';
            elseif ($status === 'Rejected') $color = 'red';
            else $color = 'orange';

            $appliedInternships[] = htmlspecialchars($appRow['title']) . 
                " <span style='color:{$color}; font-weight:600;'>({$status})</span>";
        }
    }

    $student['applied_internships'] = !empty($appliedInternships)
        ? implode('<br>', $appliedInternships)
        : '<span style="color:#dc3545; font-weight:600;">None Applied</span>';

    $studentsWithApplications[] = $student;
}
$students = $studentsWithApplications;



// --- 3. Fetch Companies and Internship Counts ---
$companiesQuery = "SELECT DISTINCT company AS name FROM internships ORDER BY company";
$companiesResult = $conn->query($companiesQuery);

$companies = [];
if ($companiesResult) {
    while ($row = $companiesResult->fetch_assoc()) {
        $companyName = $conn->real_escape_string($row['name']);
        $countQuery = "SELECT COUNT(*) AS count FROM internships WHERE company = '{$companyName}'";
        $countResult = $conn->query($countQuery);
        $count = $countResult ? $countResult->fetch_assoc()['count'] : 0;

        $companies[] = [
            'name' => $row['name'],
            'email' => '-', // No email in internships table
            'internship_count' => $count
        ];
    }
}

// --- 4. Fetch All Internships ---
$internshipQuery = "SELECT id, title, company, location, stipend, deadline, posted_on FROM internships ORDER BY id DESC";
$internshipResult = $conn->query($internshipQuery);

$internships = [];
if ($internshipResult) {
    while ($row = $internshipResult->fetch_assoc()) {
        $internships[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Smart Internship Portal</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px;}
nav { background: rgba(255,255,255,0.95); padding: 20px 30px; border-radius:15px; margin-bottom:25px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 10px 40px rgba(0,0,0,0.2); max-width:1400px; margin:0 auto 25px;}
nav .logo { font-size:28px; font-weight:bold; color:#667eea;}
nav .user-info { display:flex; align-items:center; gap:20px;}
.profile { display:flex; align-items:center; gap:12px;}
.profile-img { width:45px; height:45px; border-radius:50%; background: linear-gradient(135deg,#764ba2,#667eea); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:18px;}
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
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;}
.stat-card { background: rgba(255,255,255,0.95); padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s; border-bottom: 5px solid #667eea;}
.stat-card h3 { font-size: 3rem; font-weight: 700; background: linear-gradient(45deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 5px;}
.stat-card p { font-size: 1.1rem; color: #555; font-weight: 500;}
table{width:100%;border-collapse:collapse;background:white;border-radius:10px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.2);}
th, td{padding:12px;text-align:left;border-bottom:1px solid #ddd; word-wrap: break-word;}
th{background:linear-gradient(135deg,#667eea,#764ba2);color:white; font-weight: 600;}
tr:hover{background:#f3f3ff;}
.internship-count-link { background: transparent; border: none; padding: 0; font-size: 1rem; font-weight: bold; color: #667eea; cursor: pointer; text-decoration: underline; transition: color 0.2s;}
.internship-count-link:hover { color: #764ba2;}
.filter-message { margin-bottom: 15px; padding: 10px; background-color: #e6e6ff; border: 1px solid #667eea; border-radius: 8px; color: #333; font-weight: 500; display: flex; align-items: center; gap: 15px;}
</style>
</head>
<body>

<div class="container">
    <nav>
        <div class="logo">👑 Admin Portal</div>
        <div class="user-info">
            <div class="profile">
                <div class="profile-img"><?php echo strtoupper(substr($adminName,0,1)); ?></div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($adminName); ?></h3>
                    <p><?php echo htmlspecialchars($adminRole); ?> Dashboard</p>
                </div>
            </div>
            <form method="POST" action="logout.php"><button type="submit">Logout</button></form>
        </div>
    </nav>

    <div class="tabs">
        <div class="tab active" onclick="openTab('dashboard')">📊 Overview</div>
        <div class="tab" onclick="openTab('students')">🎓 Students</div>
        <div class="tab" onclick="openTab('companies')">🏢 Companies</div>
        <div class="tab" onclick="openTab('internships')">💼 Internships</div>
    </div>

    <!-- DASHBOARD -->
    <div class="section active" id="dashboard">
        <h2>System Statistics</h2>
        <div class="stats-grid">
            <div class="stat-card"><h3><?php echo $studentCount; ?></h3><p>Total Students</p></div>
            <div class="stat-card"><h3><?php echo $companyCount; ?></h3><p>Total Companies</p></div>
            <div class="stat-card"><h3><?php echo $internshipCount; ?></h3><p>Total Internships</p></div>
            <div class="stat-card"><h3><?php echo $viewCount; ?></h3><p>Total Views</p></div>
        </div>
    </div>

    <!-- STUDENTS -->
   <div class="section" id="students">
    <h2>Registered Students (Total: <?php echo count($students); ?>)</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Applied Internships & Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($students): foreach($students as $s): ?>
                <tr>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td><?php echo htmlspecialchars($s['email']); ?></td>
                    <td><?php echo $s['applied_internships']; ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="3">No students found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


    <!-- COMPANIES -->
    <div class="section" id="companies">
        <h2>Registered Companies (Total: <?php echo count($companies); ?>)</h2>
        <table>
            <thead><tr><th>Company Name</th><th>Internships Posted</th></tr></thead>
            <tbody>
            <?php if ($companies): foreach($companies as $c): ?>
                <tr>
                    <td><?php echo $c['name']; ?></td>
                    <td><button class="internship-count-link" onclick="viewCompanyInternships('<?php echo htmlspecialchars($c['name'], ENT_QUOTES); ?>')"><?php echo $c['internship_count']; ?></button></td>
                </tr>
            <?php endforeach; else: ?><tr><td colspan='2'>No companies found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- INTERNSHIPS -->
    <div class="section" id="internships">
        <h2>All Posted Internships (Total: <?php echo count($internships); ?>)</h2>
        <div id="internship-filter-status"></div>
        <table>
            <thead><tr><th>ID</th><th>Title</th><th>Company</th><th>Location</th><th>Stipend</th><th>Deadline</th><th>Posted On</th></tr></thead>
            <tbody>
            <?php if ($internships): foreach($internships as $i): ?>
                <tr data-company="<?php echo htmlspecialchars($i['company'], ENT_QUOTES); ?>">
                    <td><?php echo $i['id']; ?></td>
                    <td><?php echo htmlspecialchars($i['title'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($i['company'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($i['location'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($i['stipend'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($i['deadline'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($i['posted_on'] ?? ''); ?></td>

                </tr>
            <?php endforeach; else: ?><tr><td colspan='7'>No internships found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
let currentFilter = '';
function openTab(tab){document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));document.querySelector(`.tab[onclick*='${tab}']`).classList.add('active');document.getElementById(tab).classList.add('active');if(tab==='internships') filterInternships(currentFilter);}
function viewCompanyInternships(company){currentFilter=company;openTab('internships');filterInternships(company);}
function filterInternships(company=''){const rows=document.querySelectorAll('#internships tbody tr');let count=0;rows.forEach(r=>{if(!company||r.dataset.company===company){r.style.display='';count++;}else r.style.display='none';});const msg=document.getElementById('internship-filter-status');if(company){msg.innerHTML=`<div class='filter-message'>Showing ${count} internship(s) by <strong>${company}</strong>. <button class='internship-count-link' onclick='clearFilter()'>View All</button> <button class='internship-count-link' onclick='openTab("companies")'>Return</button></div>`;}else msg.innerHTML='';}
function clearFilter(){currentFilter='';filterInternships();}
document.addEventListener('DOMContentLoaded',()=>openTab('dashboard'));
</script>
</body>
</html>
