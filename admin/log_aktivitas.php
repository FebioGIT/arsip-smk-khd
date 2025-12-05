<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role(['admin', 'tu']);

// Logika untuk menampilkan Log Aktivitas
$log_data = [];
// Mengambil log aktivitas beserta nama pengguna yang melakukan aktivitas
$sql_select = "SELECT la.id_log, la.aktivitas, la.waktu_aktivitas, u.nama AS nama_pengguna
               FROM log_aktivitas la
               JOIN users u ON la.id_user = u.id_user
               ORDER BY la.waktu_aktivitas DESC LIMIT 200"; // Batasi untuk performa

$result_select = $conn->query($sql_select);
if ($result_select->num_rows > 0) {
    while($row = $result_select->fetch_assoc()) {
        $log_data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Log Aktivitas Sistem</h2>
                <p>Riwayat semua tindakan penting yang dilakukan pengguna dalam sistem.</p>

                <?php if (!empty($log_data)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($log_data as $log): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y H:i:s', strtotime($log['waktu_aktivitas']))); ?></td>
                                <td><?php echo htmlspecialchars($log['nama_pengguna']); ?></td>
                                <td><?php echo htmlspecialchars($log['aktivitas']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada log aktivitas yang tercatat.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>