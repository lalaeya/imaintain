<?php
session_start();
if ($_SESSION['role'] != 'Support Agent') {
    header("Location: login.php"); // Jika bukan Support Agent, arahkan ke login
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Agent Dashboard</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Pautkan ke CSS -->
</head>
<body>
    <!-- Menu Navigasi -->
    <div class="navbar">
        <ul>
              <li><a href="../support_agent/admin_dashboard.php">Dashboard</a></li>
            <li><a href="../support_agent/respond_complaint.php">Respond Complaints</a></li>
            <li><a href="../support_agent/track_complaints.php">Track Complaints</a></li>
            <li><a href="../update_profile.php">Update Profile</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <h1>Welcome Support Agent</h1>
        <p>This is the support agent dashboard where you can handle complaints.</p>

        <h2>Available Actions</h2>
        <ul>
            <li><a href="track_complaints.php">Track Complaints</a></li>
            <li><a href="respond_complaint.php">Respond to Complaints</a></li>
        </ul>
    </div>
</body>
</html>
