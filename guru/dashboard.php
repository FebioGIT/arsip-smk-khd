<?php
session_start();

// Periksa apakah pengguna sudah login dan memiliki peran yang benar
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'guru') {
    header("location: ../login.php");
    exit;
}

require_once '../includes/db_config.php';

// Ambil beberapa surat edaran/pengumuman terbaru untuk guru
$surat_edaran_terbaru = [];
// Asumsi 'Edaran' atau 'Pengumuman' adalah kategori yang relevan untuk guru
$sql_edaran = "SELECT s.id_surat, s.nomor_surat, s.tanggal_surat, s.perihal, s.pengirim, ks.nama_kategori
               FROM surat s
               JOIN kategori_surat ks ON s.id_kategori = ks.id_kategori
               WHERE s.jenis_surat = 'masuk' AND (ks.nama_kategori = 'Edaran' OR ks.nama_kategori = 'Pengumuman' OR ks.nama_kategori = 'Akademik' OR ks.nama_kategori = 'Kesiswaan')
               ORDER BY s.tanggal_surat DESC LIMIT 10";
$result_edaran = $conn->query($sql_edaran);
if ($result_edaran->num_rows > 0) {
    while($row = $result_edaran->fetch_assoc()) {
        $surat_edaran_terbaru[] = $row;
    }
}

// Hitung total surat yang bisa diakses guru (misal semua surat masuk)
$total_surat_akses_guru = 0;
$sql_total_guru = "SELECT COUNT(*) AS total FROM surat WHERE jenis_surat = 'masuk'"; // Atau bisa dibatasi lebih lanjut
$result_total_guru = $conn->query($sql_total_guru);
$data_total_guru = $result_total_guru->fetch_assoc();
$total_surat_akses_guru = $data_total_guru['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; // Header ?>
        <div class="main-content">
            <aside class="main-sidebar">
                <nav>
                    <ul>
                        <li><a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''); ?>">Dashboard</a></li>
                        <li><a href="view_surat_edaran.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'view_surat_edaran.php' ? 'active' : ''); ?>">Surat Edaran & Pengumuman</a></li>
                        <li><a href="disposisi_saya.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'disposisi_saya.php' ? 'active' : ''); ?>">Disposisi Untuk Saya</a></li>
                        </ul>
                </nav>
            </aside>
            <div class="content-area">
                <h2>Selamat Datang, Bapak/Ibu Guru <?php echo htmlspecialchars($_SESSION["nama"]); ?>!</h2>
                <p>Berikut adalah informasi dan surat-surat terbaru untuk Anda.</p>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Surat Edaran Terbaru</h3>
                        <p><?php echo count($surat_edaran_terbaru); ?></p>
                        <a href="view_surat_edaran.php" class="btn btn-action">Lihat Semua</a>
                    </div>
                    <div class="stat-card">
                        <h3>Total Surat Dapat Diakses</h3>
                        <p><?php echo $total_surat_akses_guru; ?></p>
                        <a href="view_surat_edaran.php" class="btn btn-action">Telusuri Arsip</a>
                    </div>
                    </div>

                <h3>Surat Edaran & Pengumuman Penting Terbaru</h3>
                <?php if (!empty($surat_edaran_terbaru)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Surat</th>
                                <th>Tanggal</th>
                                <th>Perihal</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($surat_edaran_terbaru as $surat): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($surat['nomor_surat']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($surat['tanggal_surat']))); ?></td>
                                <td><?php echo htmlspecialchars($surat['perihal']); ?></td>
                                <td><?php echo htmlspecialchars($surat['nama_kategori']); ?></td>
                                <td>
                                    <a href="../admin/view_surat.php?id=<?php echo $surat['id_surat']; ?>" class="btn btn-primary btn-sm">Lihat</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada surat edaran atau pengumuman terbaru.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; // Footer ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>