<?php
require('fpdf/fpdf.php');

$user_name = $_GET['name'];
$course_title = $_GET['course'];

$pdf = new FPDF('L', 'mm', 'A4'); // Landscape
$pdf->AddPage();

// Title
$pdf->SetFont('Arial', 'B', 28);
$pdf->Cell(0, 20, 'Certificate of Completion', 0, 1, 'C');

// Name
$pdf->SetFont('Arial', '', 20);
$pdf->Ln(10);
$pdf->Cell(0, 10, 'This is to certify that', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 24);
$pdf->Cell(0, 15, $user_name, 0, 1, 'C');

// Course
$pdf->SetFont('Arial', '', 18);
$pdf->Cell(0, 10, 'has successfully completed the course', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 15, $course_title, 0, 1, 'C');

// Date
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 14);
$pdf->Cell(0, 10, 'Date: ' . date('F d, Y'), 0, 1, 'C');

$pdf->Output();
?>