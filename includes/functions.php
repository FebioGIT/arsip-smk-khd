<?php
// Fungsi untuk redirect jika belum login atau role tidak sesuai
function check_login_and_role($required_role) {
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: ../login.php");
        exit;
    }
    if (!in_array($_SESSION["role"], (array)$required_role)) {
        // Jika peran tidak sesuai, redirect ke dashboard umum atau halaman error
        header("location: ../index.php"); 
        exit;
    }
}

// Fungsi untuk sanitasi input (mencegah XSS)
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk log aktivitas
function log_activity($conn, $id_user, $activity, $id_reference = NULL, $table_reference = NULL) {
    $sql = "INSERT INTO log_aktivitas (id_user, aktivitas, id_referensi, tabel_referensi) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("isss", $id_user, $activity, $id_reference, $table_reference);
        $stmt->execute();
        $stmt->close();
    }
}
?>