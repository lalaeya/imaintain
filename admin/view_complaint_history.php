<?php
session_start();
if ($_SESSION['role'] != 'Admin') {
    header("Location: login.php"); // Jika bukan Admin, arahkan ke login
    exit(); // Pastikan tiada kod lain yang dijalankan selepas pengalihan
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Periksa jika `complaint_id` ada dalam URL
if (isset($_GET['complaint_id'])) {
    $complaint_id = $_GET['complaint_id']; // Ambil complaint_id dari URL
} else {
    echo "Complaint ID is missing!";
    exit(); // Jika tiada complaint_id, hentikan eksekusi
}

// Ambil sejarah tindakan bagi aduan tersebut
$sql = "SELECT * FROM complaint_history WHERE complaint_id = '$complaint_id'";
$result = $conn->query($sql);

// Dapatkan maklumat aduan
$sql_complaint = "SELECT * FROM complaints WHERE complaint_id = '$complaint_id'";
$complaint_result = $conn->query($sql_complaint);
$complaint = $complaint_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint History</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Pautkan ke CSS -->
</head>
<body>
    <!-- Menu Navigasi -->
    <div class="navbar">
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="manage_complaints.php">Manage Complaints</a></li>
            <li><a href="track_complaints.php">Track Complaints</a></li>
            <li><a href="respond_complaint.php">Respond Complaints</a></li>
            <li><a href="view_complaint_history.php?complaint_id=<?php echo $row['complaint_id']; ?>">View History</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <h1>Complaint History for: <?php echo htmlspecialchars($complaint['complaint_title']); ?></h1>
        <p>Status: <?php echo htmlspecialchars($complaint['status']); ?></p>

        <h2>History of Actions Taken:</h2>

        <!-- Sejarah Tindakan -->
        <table class="complaint-history-table">
            <thead>
                <tr>
                    <th>Action Taken</th>
                    <th>Updated By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['action_taken']); ?></td>
                            <td><?php echo htmlspecialchars($row['updated_by']); ?></td>
                            <td><?php echo htmlspecialchars($row['date_updated']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">No actions found for this complaint.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
