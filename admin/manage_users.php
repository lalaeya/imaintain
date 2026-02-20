<?php
session_start();
if ($_SESSION['role'] != 'Admin') {
    header("Location: login.php"); // Jika bukan Admin, arahkan ke login
}
include('../db_connection.php'); // Sambungan ke pangkalan data

// Memadam pengguna
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM customers WHERE customer_id = $delete_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "User deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Menambah pengguna
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    $sql = "INSERT INTO customers (first_name, last_name, email, phone_number, address, role, password)
            VALUES ('$first_name', '$last_name', '$email', '$phone_number', '$address', '$role', '$password')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New user added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Mengambil senarai pengguna
$sql = "SELECT * FROM customers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
        <h1>Manage Users</h1>

        <!-- Borang untuk menambah pengguna baru -->
        <h2>Add New User</h2>
        <form method="POST">
            First Name: <input type="text" name="first_name" required><br>
            Last Name: <input type="text" name="last_name" required><br>
            Email: <input type="email" name="email" required><br>
            Phone Number: <input type="text" name="phone_number" required><br>
            Address: <textarea name="address" required></textarea><br>
            Role: 
            <select name="role" required>
                <option value="Admin">Admin</option>
                <option value="Support Agent">Support Agent</option>
                <option value="Customer">Customer</option>
            </select><br>
            Password: <input type="password" name="password" required><br>
            <input type="submit" name="add_user" value="Add User">
        </form>

        <h2>Existing Users</h2>

        <!-- Senarai pengguna -->
        <table class="user-table">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $user['customer_id']; ?>">Edit</a> | 
                            <a href="manage_users.php?delete_id=<?php echo $user['customer_id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
