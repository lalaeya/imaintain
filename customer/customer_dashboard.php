<?php
session_start();
if ($_SESSION['role'] != 'Customer') {
    header("Location: login.php"); // Arahkan ke login jika bukan Customer
    exit();
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Dapatkan data pengguna
$customer_id = $_SESSION['user_id'];
$sql = "SELECT * FROM customers WHERE customer_id = '$customer_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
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
        <h1>Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h1>

        <h2>Your Profile</h2>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($user['phone_number']); ?></p>
        <p><strong>Account Status:</strong> 
            <?php 
            // Semak jika 'status' ada dan paparkan nilai
            echo isset($user['status']) ? htmlspecialchars($user['status']) : 'Status not available'; 
            ?>
        </p>

        <a href="update_profile.php"><button>Update Profile</button></a>

        <h2>Your Complaints</h2>
        <!-- Paparkan Aduan -->
        <?php
        $sql_complaints = "SELECT * FROM complaints WHERE customer_id = '$customer_id'";
        $result_complaints = $conn->query($sql_complaints);

        if ($result_complaints->num_rows > 0) {
            echo "<table class='complaint-table'>
                    <tr>
                        <th>Complaint Title</th>
                        <th>Status</th>
                        <th>Resolution Date</th>
                        <th>Actions</th>
                    </tr>";

            while ($row = $result_complaints->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['complaint_title'] ?? 'No title') . "</td>
                        <td>" . htmlspecialchars($row['status'] ?? 'No status') . "</td>
                        <td>" . htmlspecialchars($row['resolution_date'] ?? 'No resolution date') . "</td>
                        <td><a href='view_complaint_history.php?complaint_id=" . $row['complaint_id'] . "'>View History</a></td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No complaints found.</p>";
        }
        ?>
    </div>
</body>
</html>