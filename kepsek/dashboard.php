<?php
session_start();

// Periksa apakah pengguna sudah login dan memiliki peran yang benar
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'kepala_sekolah') {
    header("location: ../login.php");
    exit;
}

require_once '../includes/db_config.php';

// Ambil data statistik disposisi untuk Kepala Sekolah
$total_disposisi_pending = 0;
$total_disposisi_selesai = 0;

// Disposisi yang ditujukan langsung ke Kepala Sekolah dan statusnya 'pending'
$sql_pending = "SELECT COUNT(*) AS total FROM disposisi 
                WHERE (diteruskan_ke_user = ? OR diteruskan_ke_role = 'kepala_sekolah') 
                AND status_disposisi = 'pending'";
if ($stmt = $conn->prepare($sql_pending)) {
    $stmt->bind_param("i", $_SESSION['id_user']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total_disposisi_pending = $row['total'];
    $stmt->close();
}

// Disposisi yang sudah selesai
$sql_selesai = "SELECT COUNT(*) AS total FROM disposisi 
                WHERE (diteruskan_ke_user = ? OR diteruskan_ke_role = 'kepala_sekolah') 
                AND status_disposisi = 'selesai'";
if ($stmt = $conn->prepare($sql_selesai)) {
    $stmt->bind_param("i", $_SESSION['id_user']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total_disposisi_selesai = $row['total'];
    $stmt->close();
}

// Ambil beberapa surat penting terbaru (contoh: surat masuk terbaru yang mungkin perlu perhatian)
$surat_penting_terbaru = [];
$sql_surat_penting = "SELECT id_surat, nomor_surat, tanggal_surat, perihal, pengirim 
                      FROM surat WHERE jenis_surat = 'masuk' 
                      ORDER BY tanggal_surat DESC LIMIT 5";
$result_surat_penting = $conn->query($sql_surat_penting);
if ($result_surat_penting->num_rows > 0) {
    while($row = $result_surat_penting->fetch_assoc()) {
        $surat_penting_terbaru[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - Sistem Arsip Surat</title>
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
                        <li><a href="disposisi.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'disposisi.php' ? 'active' : ''); ?>">Kelola Disposisi</a></li>
                        <li><a href="laporan.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''); ?>">Lihat Laporan</a></li>
                        <li><a href="../admin/surat_masuk.php">Lihat Surat Masuk</a></li> <li><a href="../admin/surat_keluar.php">Lihat Surat Keluar</a></li> </ul>
                </nav>
            </aside>
            <div class="content-area">
                <h2>Selamat Datang, Bapak/Ibu Kepala Sekolah <?php echo htmlspecialchars($_SESSION["nama"]); ?>!</h2>
                <p>Ringkasan Informasi Penting untuk Anda.</p>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Disposisi Menunggu</h3>
                        <p><?php echo $total_disposisi_pending; ?></p>
                        <a href="disposisi.php?status=pending" class="btn btn-action">Lihat Disposisi</a>
                    </div>
                    <div class="stat-card">
                        <h3>Disposisi Selesai</h3>
                        <p><?php echo $total_disposisi_selesai; ?></p>
                        <a href="disposisi.php?status=selesai" class="btn btn-action">Lihat Disposisi</a>
                    </div>
                    <div class="stat-card">
                        <h3>Total Surat Masuk</h3>
                        <?php
                        $sql_total_sm = "SELECT COUNT(*) AS total_sm FROM surat WHERE jenis_surat = 'masuk'";
                        $result_total_sm = $conn->query($sql_total_sm);
                        $data_total_sm = $result_total_sm->fetch_assoc();
                        echo "<p>" . $data_total_sm['total_sm'] . "</p>";
                        ?>
                        <a href="../admin/surat_masuk.php" class="btn btn-action">Lihat Surat</a>
                    </div>
                </div>

                <h3>Surat Masuk Terbaru</h3>
                <?php if (!empty($surat_penting_terbaru)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Surat</th>
                                <th>Tanggal Surat</th>
                                <th>Perihal</th>
                                <th>Pengirim</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($surat_penting_terbaru as $surat): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($surat['nomor_surat']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($surat['tanggal_surat']))); ?></td>
                                <td><?php echo htmlspecialchars($surat['perihal']); ?></td>
                                <td><?php echo htmlspecialchars($surat['pengirim']); ?></td>
                                <td>
                                    <a href="../admin/view_surat.php?id=<?php echo $surat['id_surat']; ?>" class="btn btn-primary btn-sm">Lihat</a>
                                    <a href="disposisi.php?id_surat=<?php echo $surat['id_surat']; ?>" class="btn btn-action btn-sm">Disposisi</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada surat masuk terbaru yang perlu perhatian.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; // Footer ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>