<?php
session_start();

// Semak jika pengguna adalah Support Agent atau Admin
if ($_SESSION['role'] != 'Support Agent' && $_SESSION['role'] != 'Admin') {
    header("Location: login.php"); // Jika bukan Support Agent atau Admin, arahkan ke login
    exit();
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Proses respons aduan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $complaint_id = $_POST['complaint_id'];
    $response = $_POST['response'];
    $agent_id = $_POST['agent_id']; // Ambil ID ejen sokongan

    // Pastikan respons tidak kosong
    if (empty($response)) {
        echo "Response cannot be empty!";
        exit;
    }

    // Masukkan respons ke dalam sejarah aduan menggunakan prepared statement
    $sql = "INSERT INTO complaint_history (complaint_id, action_taken, updated_by)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $complaint_id, $response, $agent_id); // Bind parameters: i = integer, s = string
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Response submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Kemas kini status aduan menggunakan prepared statement
    $sql_update = "UPDATE complaints SET status = 'In Progress' WHERE complaint_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("i", $complaint_id); // Bind parameter untuk complaint_id
    $stmt_update->execute();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Response Form</title>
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

    <!-- Formulir Respons Aduan -->
    <div class="dashboard-content">
        <h1>Provide Response for the Complaint</h1>
        <p>Provide a response for the complaint:</p>

        <form method="POST">
            Complaint ID: <input type="text" name="complaint_id" required><br>
            Response: <textarea name="response" required></textarea><br>
            Agent ID: <input type="text" name="agent_id" value="<?php echo $_SESSION['user_id']; ?>" readonly><br>
            <input type="submit" value="Submit Response">
        </form>

        <!-- Butang Kembali -->
        <a href="../admin/support_agent_dashboard.php"><button type="button">Back to Dashboard</button></a>
    </div>
</body>
</html>
