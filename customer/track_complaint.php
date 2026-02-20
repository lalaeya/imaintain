<?php
session_start();
if ($_SESSION['role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Definisi untuk carian aduan dan status
$search_query = '';
$status_filter = '';
if (isset($_POST['search'])) {
    $search_query = $_POST['search'];
}
if (isset($_POST['status'])) {
    $status_filter = $_POST['status'];
}

// Query untuk mendapatkan aduan berdasarkan carian dan status
$sql = "SELECT * FROM complaints WHERE customer_id = '" . $_SESSION['user_id'] . "' AND complaint_title LIKE '%$search_query%'";

// Tambahkan penapis status jika ada
if ($status_filter) {
    $sql .= " AND status = '$status_filter'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Complaints</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Pautkan CSS -->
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
        <h1>Your Complaints</h1>
        <p>Below is the list of complaints you have submitted and their status:</p>

        <!-- Borang Pencarian -->
        <form method="POST" id="search-form">
            <input type="text" name="search" placeholder="Search Complaints" value="<?php echo $search_query; ?>" required>
            <select name="status">
                <option value="">Select Status</option>
                <option value="Open" <?php echo ($status_filter == 'Open') ? 'selected' : ''; ?>>Open</option>
                <option value="In Progress" <?php echo ($status_filter == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                <option value="Resolved" <?php echo ($status_filter == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
            </select>
            <input type="submit" value="Search">
        </form>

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
                            <td><?php echo htmlspecialchars($row['complaint_title'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['resolution_date'] ?? ''); ?></td>
                            <td><a href="view_complaint_history.php?complaint_id=<?php echo $row['complaint_id']; ?>">View History</a></td>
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

    <script>
        // Fungsi untuk mengendalikan pencarian secara AJAX
        document.getElementById('search-form').addEventListener('submit', function(event) {
            event.preventDefault(); // Menghalang borang dari dihantar secara normal

            var formData = new FormData(this);

            // Hantar data ke server menggunakan AJAX
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'track_complaint.php', true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.querySelector('.dashboard-content').innerHTML = xhr.responseText; // Kemas kini paparan
                }
            };
            xhr.send(formData);
        });
    </script>
</body>
</html>