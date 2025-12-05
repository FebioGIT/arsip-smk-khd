<?php
// Konfigurasi Database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Ganti dengan username database kamu
define('DB_PASSWORD', '');     // Ganti dengan password database kamu
define('DB_NAME', 'arsip_smk_kihajar_dewantara');

// Membuat koneksi ke database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
// Set character set untuk menghindari masalah encoding
$conn->set_charset("utf8mb4");
?>