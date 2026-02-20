<?php
session_start();

// Pastikan hanya Admin atau Customer yang dibenarkan
if ($_SESSION['role'] != 'Admin' && $_SESSION['role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include('db_connection.php'); // Sambungan ke pangkalan data

// Jika borang dihantar (POST request)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $role = $_POST['role']; // Ambil role daripada dropdown
    $password = $_POST['password']; // Ambil password
    $confirm_password = $_POST['confirm_password']; // Ambil pengesahan password

    // Pastikan password dan pengesahan password sama
    if ($password !== $confirm_password) {
        echo "Passwords do not match!";
        exit;
    }

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Semak jika email sudah wujud
    $sql_check = "SELECT * FROM customers WHERE email = '$email'";
    $result_check = $conn->query($sql_check);
    if ($result_check->num_rows > 0) {
        echo "Email already exists!";
        exit;
    }

    // Logik untuk Customer
    if ($_SESSION['role'] == 'Customer') {
        // Hanya Customer boleh daftar sebagai Customer
        $role = 'Customer'; // Pastikan yang didaftarkan sebagai Customer sahaja
    } elseif ($_SESSION['role'] == 'Admin') {
        // Admin boleh mendaftar Support Agent atau Admin
        // Tidak perlu mengubah nilai role kerana Admin boleh memilih
    }

    // Query untuk memasukkan data pengguna baru
    $sql = "INSERT INTO customers (first_name, last_name, email, phone_number, address, role, password)
            VALUES ('$first_name', '$last_name', '$email', '$phone_number', '$address', '$role', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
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
    <title>User Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>User Registration</h1>
    <form method="POST">
        First Name: <input type="text" name="first_name" required><br>
        Last Name: <input type="text" name="last_name" required><br>
        Email: <input type="email" name="email" required><br>
        Phone Number: <input type="text" name="phone_number" required><br>
        Address: <textarea name="address" required></textarea><br>

        <!-- Dropdown untuk memilih role -->
        <?php if ($_SESSION['role'] == 'Admin'): ?>
            Role: 
            <select name="role" required>
                <option value="Customer">Customer</option>
                <option value="Support Agent">Support Agent</option>
                <option value="Admin">Admin</option>
            </select><br>
        <?php else: ?>
            <input type="hidden" name="role" value="Customer"> <!-- Default untuk Customer -->
        <?php endif; ?>

        Password: <input type="password" name="password" required><br>
        Confirm Password: <input type="password" name="confirm_password" required><br>
        <input type="submit" value="Register">
    </form>
</body>
</html>