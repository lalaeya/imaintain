<?php
session_start();

// Hapuskan semua sesi
session_unset();

// Hancurkan sesi
session_destroy();

// Alihkan ke halaman login
header("Location: login.php");
exit(); // Pastikan tiada kod lanjut dieksekusi selepas ini
?>
