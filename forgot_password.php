<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    include('db_connection.php');
    $sql = "SELECT * FROM customers WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $reset_link = "http://localhost/imaintain/reset_password.php?email=" . $email;
        // Hantar e-mel pautan reset password (gunakan PHPMailer atau fungsi mail PHP)
        echo "Password reset link has been sent to your email!";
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
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Forgot Password</h1>
    <form method="POST">
        Email: <input type="email" name="email" required><br>
        <input type="submit" value="Send Reset Link">
    </form>
</body>
</html>
