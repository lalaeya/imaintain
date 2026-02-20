<?php
session_start();

// Pastikan hanya Customer yang boleh akses
if ($_SESSION['role'] != 'Customer') {
    header("Location: login.php"); // Jika bukan Customer, arahkan ke login
    exit();
}

include('../db_connection.php'); // Sambungkan ke pangkalan data

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data daripada borang
    $complaint_title = $_POST['title'];
    $complaint_description = $_POST['description'];
    $priority = $_POST['priority'];
    $complaint_type = $_POST['complaint_type'];
    $customer_id = $_SESSION['user_id']; // Ambil ID pelanggan dari session

    // SQL untuk memasukkan aduan ke dalam pangkalan data
    $sql = "INSERT INTO complaints (complaint_title, complaint_description, priority, complaint_type, customer_id)
            VALUES ('$complaint_title', '$complaint_description', '$priority', '$complaint_type', '$customer_id')";

    // Debugging - Cetak SQL untuk pemeriksaan
    echo "SQL: " . $sql . "<br>"; // Debug: lihat query yang akan dijalankan

    // Semak jika query berjaya
    if ($conn->query($sql) === TRUE) {
        echo "Complaint submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error; // Error message jika gagal
    }
}
?>