<?php
session_start();
if ($_SESSION['role'] != 'Admin') {
    header("Location: login.php"); // Arahkan ke login jika bukan Admin
    exit();
}

include('../db_connection.php'); // Jika db_connection.php berada di folder utama (root)

// Dapatkan bilangan aduan berdasarkan status
$sql_status = "SELECT status, COUNT(*) as count FROM complaints GROUP BY status";
$result_status = $conn->query($sql_status);

// Dapatkan bilangan aduan untuk setiap Support Agent
$sql_agent = "SELECT assigned_to, COUNT(*) as count FROM complaints GROUP BY assigned_to";
$result_agent = $conn->query($sql_agent);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Analytics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js library -->
    <link rel="stylesheet" href="../styles.css">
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
        <h1>Admin Dashboard - Analytics</h1>

        <h2>Complaint Status Overview</h2>
        <!-- Grafik status aduan -->
        <canvas id="statusChart" width="400" height="200"></canvas>

        <h2>Complaint Count by Support Agent</h2>
        <!-- Grafik aduan mengikut agent -->
        <canvas id="agentChart" width="400" height="200"></canvas>
    </div>

    <script>
        // Ambil data dari PHP dan sediakan untuk grafik
        const statusData = <?php
            $status_data = [];
            while($row = $result_status->fetch_assoc()) {
                $status_data[] = $row;
            }
            echo json_encode($status_data);
        ?>;

        const agentData = <?php
            $agent_data = [];
            while($row = $result_agent->fetch_assoc()) {
                $agent_data[] = $row;
            }
            echo json_encode($agent_data);
        ?>;

        // Grafik Status Aduan (Pie Chart)
        const ctx1 = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(ctx1, {
            type: 'pie',
            data: {
                labels: statusData.map(data => data.status),
                datasets: [{
                    label: 'Complaint Status',
                    data: statusData.map(data => data.count),
                    backgroundColor: ['#007BFF', '#FFC107', '#28A745'], // Warna biru, kuning dan hijau
                }]
            }
        });

        // Grafik Aduan Mengikut Agent (Bar Chart)
        const ctx2 = document.getElementById('agentChart').getContext('2d');
        const agentChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: agentData.map(data => 'Agent ' + data.assigned_to),
                datasets: [{
                    label: 'Number of Complaints',
                    data: agentData.map(data => data.count),
                    backgroundColor: '#007BFF', // Biru untuk bar
                }]
            }
        });
    </script>
</body>
</html>
