<?php
session_start();
if ($_SESSION['role'] != 'Customer') {
    header("Location: login.php"); // Jika bukan Customer, arahkan ke login
}

include('../db_connection.php'); // Sambungan ke pangkalan data

// Proses kemas kini maklumat profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    // Query untuk mengemas kini maklumat profil
    $sql = "UPDATE customers SET first_name = '$first_name', last_name = '$last_name', 
            email = '$email', phone_number = '$phone_number', address = '$address' 
            WHERE customer_id = " . $_SESSION['user_id'];

    if ($conn->query($sql) === TRUE) {
        echo "<p>Profile updated successfully!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Dapatkan data pengguna untuk paparan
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
    <title>Update Profile</title>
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
