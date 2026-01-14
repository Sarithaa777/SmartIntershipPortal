<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';
require('fpdf/fpdf.php');

if(!isset($_SESSION['email'])){
    die("<p style='color:red;'>Access Denied!</p>");
}

$email = $_SESSION['email'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if(!$res || mysqli_num_rows($res) == 0){
    die("<p style='color:red;'>Student not found!</p>");
}
$student = mysqli_fetch_assoc($res);
$studentId = $student['id'];
$studentName = strtoupper($student['name']);

$internshipId = isset($_POST['internship_id']) ? intval($_POST['internship_id']) : 0;
if($internshipId == 0){
    die("<p style='color:red;'>Internship ID missing!</p>");
}

// Check if certificate already exists
$check = mysqli_query($conn, "SELECT certificate_path FROM internship_applications 
                              WHERE student_id='$studentId' AND internship_id='$internshipId'");
$row = mysqli_fetch_assoc($check);

if($row && !empty($row['certificate_path'])){
    $fileName = $row['certificate_path'];
    echo "<p>✅ Certificate already generated!</p>
          <a href='$fileName' target='_blank' style='padding:10px 20px; background:linear-gradient(135deg,#667eea,#764ba2); color:white; border-radius:5px; text-decoration:none;'>Download Certificate</a>";
    exit;
}

// Create certificates folder
$certDir = __DIR__ . '/certificates/';
if (!file_exists($certDir)) mkdir($certDir, 0777, true);

$fileName = 'certificates/' . strtolower(str_replace(' ', '_', $student['name'])) . '_' . time() . '.pdf';

// PDF Generation
class PDF extends FPDF {
    function Header() {
        $logoPath = __DIR__ . '/logo.png';
        if(file_exists($logoPath)){
            $this->Image($logoPath, 85, 12, 40);
        }
        $this->Ln(30);
    }
    function Footer() {
        $this->SetY(-20);
        $this->SetFont('Times','I',10);
        $this->SetTextColor(150,150,150);
        $this->Cell(0,10,'"Empowering innovation through experience"',0,0,'C');
    }
}

$pdf = new PDF('P','mm','A4');
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();
$pdf->SetDrawColor(218,165,32);
$pdf->SetLineWidth(2);
$pdf->Rect(10, 10, 190, 277, 'D');

$pdf->SetFont('Times','B',28);
$pdf->SetTextColor(102,126,234);
$pdf->Cell(0,20,'CERTIFICATE OF COMPLETION',0,1,'C');
$pdf->Ln(10);

$pdf->SetFont('Times','',18);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,12,'This is to certify that',0,1,'C');

$pdf->SetFont('Times','B',26);
$pdf->SetTextColor(102,126,234);
$pdf->Cell(0,20,$studentName,0,1,'C');

$pdf->SetFont('Times','',16);
$pdf->SetTextColor(0,0,0);
$pdf->MultiCell(0,10,
    "has successfully completed the internship program through the Smart Internship Portal.\nWe commend their dedication, skill, and consistent efforts throughout the duration of the internship.",
    0,'C');
$pdf->Ln(15);

$pdf->SetFont('Times','I',16);
$pdf->Cell(0,10,'Duration: 3 Months   |   Internship Track: Software Development',0,1,'C');
$pdf->Ln(25);

$pdf->SetFont('Times','B',16);
$pdf->SetTextColor(80,80,80);
$pdf->Cell(90,10,'____________________',0,0,'C');
$pdf->Cell(10,10,'',0,0);
$pdf->Cell(90,10,'____________________',0,1,'C');

$pdf->SetFont('Times','',14);
$pdf->Cell(90,10,'Authorized Signature',0,0,'C');
$pdf->Cell(10,10,'',0,0);
$pdf->Cell(90,10,'Date: '.date('d M Y'),0,1,'C');

$signPath = __DIR__ . '/signature.png';
if(file_exists($signPath)){
    $pdf->Image($signPath, 120, 220, 50);
}

// Save PDF
$pdf->Output('F', $fileName);

// Update DB
$updateSql = "UPDATE internship_applications 
              SET certificate_path='$fileName' 
              WHERE student_id='$studentId' AND internship_id='$internshipId'";
mysqli_query($conn, $updateSql);

// Send snippet response
echo "<p>✅ Certificate generated successfully!</p>
      <a href='$fileName' target='_blank' style='display:inline-block; margin-top:15px; padding:10px 20px; background:linear-gradient(135deg,#667eea,#764ba2); color:white; border-radius:5px; text-decoration:none;'>Download Certificate</a>";
?>
