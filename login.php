<?php
session_start();

// Jika sudah log masuk, arahkan pengguna berdasarkan peranan
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
        header("Location: admin/admin_dashboard.php");
        exit();
    } elseif ($_SESSION['role'] == 'Support Agent') {
        header("Location: support_agent/support_agent_dashboard.php");
        exit();
    } elseif ($_SESSION['role'] == 'Customer') {
        header("Location: customer/customer_dashboard.php");
        exit();
    }
}

include('db_connection.php'); // Sambungan ke pangkalan data

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password']; // Password yang dimasukkan oleh pengguna

    // Cari pengguna dalam pangkalan data berdasarkan email
    $sql = "SELECT * FROM customers WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Semak jika password yang dimasukkan sepadan dengan hash password di pangkalan data
        if (password_verify($password, $user['password'])) {
            // Jika password sah, simpan maklumat pengguna dalam sesi
            $_SESSION['user_id'] = $user['customer_id'];
            $_SESSION['role'] = $user['role']; // Simpan role pengguna

            // Arahkan pengguna ke halaman yang sesuai berdasarkan role
            if ($user['role'] == 'Admin') {
                header("Location: admin/admin_dashboard.php");
            } elseif ($user['role'] == 'Support Agent') {
                header("Location: support_agent/support_agent_dashboard.php");
            } else {
                header("Location: customer/customer_dashboard.php");
            }
        } else {
            // Jika password tidak sah
            echo "Invalid password!";
        }
    } else {
        echo "No user found with that email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css"> <!-- Pautkan CSS -->
</head>
<body>
    <h1>Login</h1>
    <form method="POST">
        Email: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" value="Login"><br><br>

        <!-- Butang Forgot Password -->
        <a href="forgot_password.php"><button type="button">Forgot Password</button></a><br><br>

        <!-- Butang Register User -->
        <a href="register_user.php"><button type="button">Register User</button></a><!-- Tambah Pautan Register -->
    </form>
</body>
</html>
