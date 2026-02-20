<?php
session_start();

// Semak jika pengguna adalah Support Agent
if ($_SESSION['role'] != 'Support Agent') {
    header("Location: login.php"); // Jika bukan Support Agent, arahkan ke login
    exit(); // Pastikan tiada kod lain yang dijalankan selepas pengalihan
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Memproses kemas kini maklumat profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    // Prepared statement untuk mengemas kini maklumat profil
    $sql = "UPDATE customers SET first_name = ?, last_name = ?, email = ?, phone_number = ?, address = ? WHERE customer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone_number, $address, $_SESSION['user_id']); // Bind parameter yang selamat

    if ($stmt->execute()) {
        echo "<p>Profile updated successfully!</p>";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Dapatkan data pengguna untuk paparan
$customer_id = $_SESSION['user_id'];
$sql = "SELECT * FROM customers WHERE customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile - Support Agent</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Pautkan ke CSS -->
</head>
<body>
    <!-- Menu Navigasi -->
    <div class="navbar">
        <ul>
            <li><a href="customer_dashboard.php">Dashboard</a></li>
            <li><a href="submit_complaints.php">Submit Complaints</a></li>
            <li><a href="track_complaint.php">Track Complaints</a></li>
            <li><a href="../update_profile.php">Update Profile</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <h1>Update Your Profile</h1>
        <form method="POST">
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required><br>

            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required><br>

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br>

            <label for="phone_number">Phone Number:</label>
            <input type="text" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>" required><br>

            <label for="address">Address:</label>
            <textarea name="address" required><?php echo htmlspecialchars($user['address']); ?></textarea><br>

            <input type="submit" value="Update Profile">
        </form>
    </div>
</body>
</html>
