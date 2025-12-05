<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role('guru');

// Ambil disposisi yang ditujukan kepada user guru yang sedang login atau role 'guru'
$disposisi_untuk_saya = [];
$sql_dispo = "SELECT d.id_disposisi, d.isi_disposisi, d.tanggal_disposisi, d.status_disposisi, 
                     s.nomor_surat, s.perihal, s.file_path, u_dispo.nama AS nama_pendisposisi
              FROM disposisi d
              JOIN surat s ON d.id_surat = s.id_surat
              JOIN users u_dispo ON d.disposisi_oleh = u_dispo.id_user
              WHERE (d.diteruskan_ke_user = ? OR d.diteruskan_ke_role = 'guru')
              ORDER BY d.tanggal_disposisi DESC";

if ($stmt = $conn->prepare($sql_dispo)) {
    $stmt->bind_param("i", $_SESSION['id_user']);
    $stmt->execute();
    $result_dispo = $stmt->get_result();
    while($row = $result_dispo->fetch_assoc()) {
        $disposisi_untuk_saya[] = $row;
    }
    $stmt->close();
}

// Logika untuk mengubah status disposisi (misal: menjadi 'selesai')
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mark_as_done'])) {
    $disposisi_id = sanitize_input($_POST['disposisi_id']);

    $sql_update = "UPDATE disposisi SET status_disposisi = 'selesai' WHERE id_disposisi = ? 
                   AND (diteruskan_ke_user = ? OR diteruskan_ke_role = 'guru')";
    if ($stmt_update = $conn->prepare($sql_update)) {
        $stmt_update->bind_param("ii", $disposisi_id, $_SESSION['id_user']);
        if ($stmt_update->execute()) {
            $success_msg = "Disposisi berhasil ditandai sebagai selesai.";
            log_activity($conn, $_SESSION['id_user'], "Menyelesaikan disposisi ID: " . $disposisi_id, $disposisi_id, 'disposisi');
            // Redirect untuk merefresh data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $error_msg = "Gagal memperbarui status disposisi.";
        }
        $stmt_update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disposisi Untuk Saya - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Disposisi Surat Untuk Anda</h2>
                <p>Daftar disposisi surat yang perlu Anda tindak lanjuti atau sudah selesai.</p>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if (!empty($error_msg)): ?>
                    <div class="alert danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <?php if (!empty($disposisi_untuk_saya)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nomor Surat</th>
                                <th>Isi Disposisi</th>
                                <th>Dari</th>
                                <th>Tanggal Disposisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($disposisi_untuk_saya as $dispo): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($dispo['nomor_surat']); ?></td>
                                <td><?php echo htmlspecialchars(substr($dispo['isi_disposisi'], 0, 70)) . (strlen($dispo['isi_disposisi']) > 70 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($dispo['nama_pendisposisi']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($dispo['tanggal_disposisi']))); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($dispo['status_disposisi']); ?>">
                                        <?php echo htmlspecialchars(ucfirst($dispo['status_disposisi'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="../<?php echo htmlspecialchars($dispo['file_path']); ?>" target="_blank" class="btn btn-sm btn-action">Lihat Surat</a>
                                    <?php if ($dispo['status_disposisi'] == 'pending'): ?>
                                        <form method="post" style="display:inline-block;" onsubmit="return confirm('Tandai disposisi ini sebagai selesai?');">
                                            <input type="hidden" name="disposisi_id" value="<?php echo $dispo['id_disposisi']; ?>">
                                            <input type="hidden" name="mark_as_done" value="1">
                                            <button type="submit" class="btn btn-sm btn-success">Selesai</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada disposisi surat untuk Anda.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
    <style>
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
            color: white;
        }
        .status-pending { background-color: #f39c12; } /* Orange */
        .status-selesai { background-color: #27ae60; } /* Green */
        .status-ditindaklanjuti { background-color: #3498db; } /* Blue */
    </style>
</body>
</html>
<?php $conn->close(); ?>