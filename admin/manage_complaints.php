<?php
session_start();
if ($_SESSION['role'] != 'Admin') {
    header("Location: login.php"); // Jika bukan Admin, arahkan ke login
}
include('../db_connection.php'); // Sambungan ke pangkalan data

// Mengambil semua aduan
$sql = "SELECT * FROM complaints";
$result = $conn->query($sql);

// Memproses kemaskini status aduan
if (isset($_POST['update_complaint'])) {
    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];

    // Mengemas kini status aduan
    $update_sql = "UPDATE complaints SET status = '$status' WHERE complaint_id = '$complaint_id'";

    if ($conn->query($update_sql) === TRUE) {
        echo "Complaint status updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Memasukkan maklum balas aduan
if (isset($_POST['respond_complaint'])) {
    $complaint_id = $_POST['complaint_id'];
    $response = $_POST['response'];
    $admin_id = $_SESSION['user_id']; // Ambil ID Admin

    // Menambah maklum balas ke dalam sejarah aduan
    $response_sql = "INSERT INTO complaint_history (complaint_id, action_taken, updated_by)
                     VALUES ('$complaint_id', '$response', '$admin_id')";

    if ($conn->query($response_sql) === TRUE) {
        echo "Response submitted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints</title>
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
            <li><a href="view_complaint_history.php">Complaint History</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <h1>Manage Complaints</h1>
        <p>Below is the list of complaints that need your attention:</p>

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
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['complaint_title'] ?? ''); ?></td> <!-- Semak null -->
                        <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td> <!-- Semak null -->
                        <td><?php echo htmlspecialchars($row['resolution_date'] ?? ''); ?></td> <!-- Semak null -->
                        <td>
                            <!-- Butang untuk update status -->
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="complaint_id" value="<?php echo $row['complaint_id']; ?>">
                                <select name="status" required>
                                    <option value="Open" <?php if ($row['status'] == 'Open') echo 'selected'; ?>>Open</option>
                                    <option value="In Progress" <?php if ($row['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                    <option value="Resolved" <?php if ($row['status'] == 'Resolved') echo 'selected'; ?>>Resolved</option>
                                </select>
                                <input type="submit" name="update_complaint" value="Update Status">
                            </form>
                            
                            <!-- Butang untuk memberi maklum balas -->
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="complaint_id" value="<?php echo $row['complaint_id']; ?>">
                                <textarea name="response" placeholder="Enter response..." required></textarea><br>
                                <input type="submit" name="respond_complaint" value="Submit Response">
                            </form>
                            
                            <!-- Butang untuk eksport ke CSV -->
                            <a href="export_complaints_csv.php">
                                <button>Export to CSV</button>
                            </a>

                            <!-- Butang untuk eksport ke PDF -->
                            <a href="export_complaints_pdf.php">
                                <button>Export to PDF</button>
                            </a>


                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
