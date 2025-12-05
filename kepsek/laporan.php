<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role('kepala_sekolah');

// Logika untuk mengambil data laporan (contoh: statistik sederhana)
$total_surat_masuk = 0;
$total_surat_keluar = 0;
$total_pengguna = 0;
$total_disposisi = 0;

$sql = "SELECT COUNT(*) AS total FROM surat WHERE jenis_surat = 'masuk'";
$result = $conn->query($sql);
if ($result) { $total_surat_masuk = $result->fetch_assoc()['total']; }

$sql = "SELECT COUNT(*) AS total FROM surat WHERE jenis_surat = 'keluar'";
$result = $conn->query($sql);
if ($result) { $total_surat_keluar = $result->fetch_assoc()['total']; }

$sql = "SELECT COUNT(*) AS total FROM users";
$result = $conn->query($sql);
if ($result) { $total_pengguna = $result->fetch_assoc()['total']; }

$sql = "SELECT COUNT(*) AS total FROM disposisi";
$result = $conn->query($sql);
if ($result) { $total_disposisi = $result->fetch_assoc()['total']; }

// Contoh: Laporan Surat Masuk per Kategori
$surat_masuk_per_kategori = [];
$sql_sm_kat = "SELECT ks.nama_kategori, COUNT(s.id_surat) AS jumlah 
               FROM surat s JOIN kategori_surat ks ON s.id_kategori = ks.id_kategori 
               WHERE s.jenis_surat = 'masuk' GROUP BY ks.nama_kategori ORDER BY jumlah DESC";
$result_sm_kat = $conn->query($sql_sm_kat);
if ($result_sm_kat->num_rows > 0) {
    while($row = $result_sm_kat->fetch_assoc()) {
        $surat_masuk_per_kategori[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sistem - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Laporan Sistem Arsip Surat</h2>
                <p>Ringkasan dan statistik penting terkait pengelolaan arsip surat.</p>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Total Surat Masuk</h3>
                        <p><?php echo $total_surat_masuk; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Surat Keluar</h3>
                        <p><?php echo $total_surat_keluar; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Pengguna</h3>
                        <p><?php echo $total_pengguna; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Disposisi</h3>
                        <p><?php echo $total_disposisi; ?></p>
                    </div>
                </div>

                <h3>Surat Masuk per Kategori</h3>
                <?php if (!empty($surat_masuk_per_kategori)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jumlah Surat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($surat_masuk_per_kategori as $data): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($data['nama_kategori']); ?></td>
                                <td><?php echo htmlspecialchars($data['jumlah']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada data surat masuk per kategori.</p>
                <?php endif; ?>

                </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>