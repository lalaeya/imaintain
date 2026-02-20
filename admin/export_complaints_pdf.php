<?php
session_start();
if ($_SESSION['role'] != 'Admin' && $_SESSION['role'] != 'Support Agent') {
    header("Location: login.php"); // Arahkan ke login jika bukan Admin atau Support Agent
    exit();
}

require('../fpdf186/fpdf.php'); // Pastikan anda telah memuat turun FPDF dan letakkannya dalam projek anda
include('../db_connection.php'); // Sambungan ke pangkalan data

// Dapatkan semua aduan dari pangkalan data
$sql = "SELECT complaint_title, status, resolution_date, customer_id, assigned_to FROM complaints";
$result = $conn->query($sql);

// Buat objek FPDF
$pdf = new FPDF();
$pdf->AddPage();

// Set tajuk
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(200, 10, 'Complaints Report', 0, 1, 'C');

// Set header untuk jadual
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Complaint Title', 1);
$pdf->Cell(40, 10, 'Status', 1);
$pdf->Cell(40, 10, 'Resolution Date', 1);
$pdf->Cell(40, 10, 'Customer ID', 1);
$pdf->Cell(40, 10, 'Assigned To', 1);
$pdf->Ln();

// Set data untuk jadual
$pdf->SetFont('Arial', '', 12);
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(40, 10, $row['complaint_title'], 1);
    $pdf->Cell(40, 10, $row['status'], 1);
    $pdf->Cell(40, 10, $row['resolution_date'], 1);
    $pdf->Cell(40, 10, $row['customer_id'], 1);
    $pdf->Cell(40, 10, $row['assigned_to'], 1);
    $pdf->Ln();
}

// Output fail PDF
$pdf->Output('D', 'complaints_report_' . date('Y-m-d') . '.pdf');
exit();
?>
