<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

// Pastikan pengguna sudah login dan memiliki peran Kepala Sekolah
// Atau, jika Kepala Sekolah juga punya akses baca ke semua surat, bisa pakai array ['kepala_sekolah', 'admin', 'tu']
check_login_and_role('kepala_sekolah');

// Logika untuk menampilkan Surat Masuk
$surat_masuk_data = [];
$sql_select = "SELECT s.id_surat, s.nomor_surat, s.tanggal_surat, s.perihal, s.pengirim, s.file_path, ks.nama_kategori 
               FROM surat s 
               JOIN kategori_surat ks ON s.id_kategori = ks.id_kategori 
               WHERE s.jenis_surat = 'masuk' 
               ORDER BY s.tanggal_surat DESC";
$result_select = $conn->query($sql_select);
if ($result_select->num_rows > 0) {
    while($row = $result_select->fetch_assoc()) {
        $surat_masuk_data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Surat Masuk - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; // Sidebar Kepala Sekolah ?>
            <div class="content-area">
                <h2>Daftar Surat Masuk</h2>
                <p>Berikut adalah seluruh surat masuk yang tercatat dalam sistem.</p>

                <?php if (!empty($surat_masuk_data)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nomor Surat</th>
                                <th>Tanggal</th>
                                <th>Pengirim</th>
                                <th>Perihal</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($surat_masuk_data as $surat): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($surat['nomor_surat']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($surat['tanggal_surat']))); ?></td>
                                <td><?php echo htmlspecialchars($surat['pengirim']); ?></td>
                                <td><?php echo htmlspecialchars($surat['perihal']); ?></td>
                                <td><?php echo htmlspecialchars($surat['nama_kategori']); ?></td>
                                <td>
                                    <a href="../<?php echo htmlspecialchars($surat['file_path']); ?>" target="_blank" class="btn btn-sm btn-primary">Lihat File</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Belum ada surat masuk yang tercatat.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>