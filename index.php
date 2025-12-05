<?php
session_start();

// Jika sudah login, arahkan ke dashboard sesuai role
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    switch ($_SESSION["role"]) {
        case 'admin':
        case 'tu':
            header("location: admin/dashboard.php");
            break;
        case 'kepala_sekolah':
            header("location: kepsek/dashboard.php");
            break;
        case 'guru':
            header("location: guru/dashboard.php");
            break;
        default:
            // Role tidak dikenal, mungkin arahkan ke halaman error atau logout
            session_destroy();
            header("location: login.php");
            break;
    }
    exit;
} else {
    // Jika belum login, arahkan ke halaman login
    header("location: login.php");
    exit;
}
?>