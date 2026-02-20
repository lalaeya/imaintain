<?php
$host = "localhost";
$user = "root"; // User for the database
$password = ""; // Password for the database (if empty, default for XAMPP)
$dbname = "imaintain"; // Database name

$conn = new mysqli($host, $user, $password, $dbname);

// Semak jika sambungan gagal
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connection successful!";  // Optional to show successful connection
}
?>