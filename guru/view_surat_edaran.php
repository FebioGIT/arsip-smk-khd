<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role('guru');

// Ambil surat edaran/pengumuman/akademik yang bisa diakses guru
$surat_edaran = [];
// Asumsi 'Edaran', 'Pengumuman', 'Akademik', 'Kesiswaan' adalah kategori yang relevan untuk guru
$sql_edaran = "SELECT s.id_surat, s.nomor_surat, s.tanggal_surat, s.perihal, s.pengirim, s.file_path, ks.nama_kategori
               FROM surat s
               JOIN kategori_surat ks ON s.id_kategori = ks.id_kategori
               WHERE s.jenis_surat = 'masuk' AND (ks.nama_kategori IN ('Edaran', 'Pengumuman', 'Akademik', 'Kesiswaan'))
               ORDER BY s.tanggal_surat DESC";
$result_edaran = $conn->query($sql_edaran);
if ($result_edaran->num_rows > 0) {
    while($row = $result_edaran->fetch_assoc()) {
        $surat_edaran[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Edaran & Pengumuman - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Surat Edaran & Pengumuman Penting</h2>
                <p>Daftar surat-surat yang relevan untuk Bapak/Ibu Guru.</p>

                <?php if (!empty($surat_edaran)): ?>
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
                            <?php $no = 1; foreach ($surat_edaran as $surat): ?>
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
                <p>Tidak ada surat edaran atau pengumuman yang tersedia saat ini.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>