<?php
session_start();
include('db_connection.php'); // Sambung ke pangkalan data
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // Pautkan ke PHPMailer

// Mengemas kini status aduan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status']; // Status yang dipilih

    // Kemas kini status aduan
    $sql_update = "UPDATE complaints SET status = '$status' WHERE complaint_id = '$complaint_id'";
    if ($conn->query($sql_update) === TRUE) {
        echo "Complaint status updated successfully!";
        
        // Dapatkan e-mel pengguna yang terlibat
        $sql_complaint = "SELECT c.email, c.first_name, c.last_name FROM customers c
                          JOIN complaints cp ON c.customer_id = cp.customer_id
                          WHERE cp.complaint_id = '$complaint_id'";
        $result = $conn->query($sql_complaint);
        $user = $result->fetch_assoc();

        // Hantar e-mel notifikasi kepada pelanggan
        $mail = new PHPMailer(true); // Membolehkan pengecualian

        try {
            // Set e-mel
            $mail->isSMTP();
            $mail->Host = 'smtp.example.com'; // Gantikan dengan SMTP anda
            $mail->SMTPAuth = true;
            $mail->Username = 'your_email@example.com'; // Gantikan dengan alamat e-mel anda
            $mail->Password = 'your_password'; // Gantikan dengan kata laluan e-mel anda
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Penerima dan pengirim
            $mail->setFrom('your_email@example.com', 'IMAINTAIN');
            $mail->addAddress($user['email'], $user['first_name'] . ' ' . $user['last_name']); // E-mel pengguna

            // Subjek dan kandungan e-mel
            $mail->Subject = 'Complaint Status Update';
            $mail->Body    = "Hello " . $user['first_name'] . ",\n\nYour complaint status has been updated to: $status.\n\nRegards,\nIMAINTAIN Team";

            $mail->send();
            echo 'Notification email has been sent to the customer.';
        } catch (Exception $e) {
            echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!-- HTML Form untuk mengubah status aduan -->
<form method="POST">
    Complaint ID: <input type="text" name="complaint_id" required><br>
    Status: 
    <select name="status" required>
        <option value="Open">Open</option>
        <option value="In Progress">In Progress</option>
        <option value="Resolved">Resolved</option>
    </select><br>
    <input type="submit" name="update_status" value="Update Status">
</form>
