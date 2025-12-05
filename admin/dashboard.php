<?php
session_start();

// Periksa apakah pengguna sudah login, jika tidak, redirect ke halaman login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.php");
    exit;
}

// Pastikan hanya role admin atau TU yang bisa mengakses halaman ini
if ($_SESSION["role"] !== 'admin' && $_SESSION["role"] !== 'tu') {
    header("location: ../index.php"); // Redirect ke halaman yang sesuai atau error
    exit;
}

require_once '../includes/db_config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin/TU - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; // Header ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; // Sidebar navigasi ?>
            <div class="content-area">
                <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION["nama"]); ?>!</h2>
                <p>Anda login sebagai <?php echo htmlspecialchars($_SESSION["role"]); ?>.</p>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Jumlah Surat Masuk</h3>
                        <?php
                        $sql_masuk = "SELECT COUNT(*) AS total_masuk FROM surat WHERE jenis_surat = 'masuk'";
                        $result_masuk = $conn->query($sql_masuk);
                        $data_masuk = $result_masuk->fetch_assoc();
                        echo "<p>" . $data_masuk['total_masuk'] . "</p>";
                        ?>
                    </div>
                    <div class="stat-card">
                        <h3>Jumlah Surat Keluar</h3>
                        <?php
                        $sql_keluar = "SELECT COUNT(*) AS total_keluar FROM surat WHERE jenis_surat = 'keluar'";
                        $result_keluar = $conn->query($sql_keluar);
                        $data_keluar = $result_keluar->fetch_assoc();
                        echo "<p>" . $data_keluar['total_keluar'] . "</p>";
                        ?>
                    </div>
                    </div>

                <h3>Aksi Cepat</h3>
                <div class="quick-actions">
                    <a href="surat_masuk.php?action=add" class="btn btn-action">Tambah Surat Masuk</a>
                    <a href="surat_keluar.php?action=add" class="btn btn-action">Tambah Surat Keluar</a>
                    <a href="surat_masuk.php" class="btn btn-action">Kelola Surat Masuk</a>
                    <a href="surat_keluar.php" class="btn btn-action">Kelola Surat Keluar</a>
                    <a href="users.php" class="btn btn-action">Manajemen Pengguna</a>
                </div>
            </div>
        </div>
        <?php include '../views/footer.php'; // Footer ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>