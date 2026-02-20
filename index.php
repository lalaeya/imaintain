<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMAINTAIN - Customer Complaint System</title>
    <link rel="stylesheet" href="styles.css"> <!-- Pautkan ke CSS -->
</head>
<body>
    <h1>Welcome to IMAINTAIN</h1>
    <p>Customer Complaint Management System</p>

    <!-- Butang untuk tukar tema -->
    <button onclick="toggleTheme()">Switch to Dark Mode</button>

    <div class="links">
        <a href="register_user.php">Register Now</a> | 
        <a href="submit_complaint.php">Submit Complaint</a> | 
        <a href="track_complaint.php">Track Complaint Status</a>
    </div>

    <script>
        // Fungsi untuk menukar antara Light Mode dan Dark Mode
        function toggleTheme() {
            var body = document.body;
            var button = document.querySelector('button');
            var isDarkMode = body.classList.toggle('dark-mode'); // Tukar kelas "dark-mode"

            if (isDarkMode) {
                button.textContent = 'Switch to Light Mode'; // Teks butang berubah ke "Light Mode"
            } else {
                button.textContent = 'Switch to Dark Mode'; // Teks butang berubah ke "Dark Mode"
            }
        }
    </script>
</body>
</html>
