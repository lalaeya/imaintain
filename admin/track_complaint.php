<?php
session_start();
if ($_SESSION['role'] != 'Customer') {
    header("Location: login.php"); // Redirect to login if the user is not a Customer
    exit();
}

include('../db_connection.php'); // Include database connection file

// Retrieve customer complaints using prepared statements to prevent SQL injection
$customer_id = $_SESSION['user_id'];
$sql = "SELECT * FROM complaints WHERE customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id); // Bind customer ID as integer
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Complaints</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Link to the CSS file -->
</head>
<body>
    <!-- Navigation Menu -->
    <div class="navbar">
        <ul>
            <li><a href="customer_dashboard.php">Dashboard</a></li>
            <li><a href="submit_complaint.php">Submit Complaint</a></li>
            <li><a href="track_complaint.php">Track Complaint</a></li>
            <li><a href="update_profile.php">Update Profile</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Dashboard Content -->
    <div class="dashboard-content">
        <h1>Your Complaints</h1>
        <p>Below is the list of complaints you have submitted and their status:</p>

        <!-- Display Complaints -->
        <table class="complaint-table">
            <thead>
                <tr>
                    <th>Complaint Title</th>
                    <th>Status</th>
                    <th>Resolution Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['complaint_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo htmlspecialchars($row['resolution_date']); ?></td>
                            <td>
                                <a href="view_complaint_history.php?complaint_id=<?php echo $row['complaint_id']; ?>">View History</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No complaints found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>