<?php
session_start();
if ($_SESSION['role'] != 'Support Agent') {
    header("Location: login.php"); // Jika bukan Support Agent, arahkan ke login
}
include('../db_connection.php'); // Sambungan ke pangkalan data

// Mengambil aduan yang ditugaskan kepada Support Agent
$sql = "SELECT * FROM complaints WHERE assigned_to = '$_SESSION[user_id]'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Complaints - Support Agent</title>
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
        <h1>Track Your Complaints</h1>
        <p>Below is the list of complaints assigned to you:</p>

        <!-- Senarai Aduan -->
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
                                <a href="../view_complaint_history.php?complaint_id=<?php echo $row['complaint_id']; ?>">View History</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No complaints assigned to you.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
