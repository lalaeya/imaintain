<?php
session_start();

// Pastikan hanya Customer yang boleh akses halaman ini
if ($_SESSION['role'] != 'Customer') {
    header("Location: login.php"); // Jika bukan Customer, arahkan ke login
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Pautkan ke CSS -->
</head>
<body>
    <!-- Menu Navigasi -->
    <div class="navbar">
        <ul>
            <li><a href="customer_dashboard.php">Dashboard</a></li>
            <li><a href="submit_complaint.php">Submit Complaint</a></li>
            <li><a href="track_complaint.php">Track Complaint</a></li>
            <li><a href="update_profile.php">Update Profile</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <h1>Submit Your Complaint</h1>
        <form method="POST" action="submit_complaint_handler.php">
            <label for="title">Complaint Title:</label>
            <input type="text" name="title" required><br>

            <label for="description">Description:</label>
            <textarea name="description" required></textarea><br>

            <label for="priority">Priority:</label>
            <select name="priority" required>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select><br>

            <label for="complaint_type">Complaint Type:</label>
            <select name="complaint_type" required>
                <option value="Service">Service</option>
                <option value="Product">Product</option>
                <option value="Delivery">Delivery</option>
            </select><br>

            <!-- ID Pelanggan disertakan secara tersembunyi -->
            <input type="hidden" name="customer_id" value="<?php echo $_SESSION['user_id']; ?>"> <!-- ID pelanggan -->

            <input type="submit" value="Submit Complaint">
        </form>
    </div>
</body>
</html>