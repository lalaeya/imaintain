<?php
session_start();
if ($_SESSION['role'] != 'Admin' && $_SESSION['role'] != 'Support Agent') {
    header("Location: login.php"); // Arahkan ke login jika bukan Admin atau Support Agent
    exit();
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Dapatkan semua aduan dari pangkalan data
$sql = "SELECT complaint_title, status, resolution_date, customer_id, assigned_to FROM complaints";
$result = $conn->query($sql);

// Tentukan nama fail CSV
$filename = "complaints_report_" . date('Y-m-d') . ".csv";

// Set header untuk memuat turun fail CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Buka fail CSV untuk output
$output = fopen('php://output', 'w');

// Tulis tajuk kolum dalam fail CSV
fputcsv($output, array('Complaint Title', 'Status', 'Resolution Date', 'Customer ID', 'Assigned To'));

// Tulis data aduan ke dalam fail CSV
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

// Tutup fail
fclose($output);
exit();
?>
