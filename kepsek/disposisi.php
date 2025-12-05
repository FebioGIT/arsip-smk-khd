<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role('kepala_sekolah');

$success_msg = $error_msg = "";
$isi_disposisi = $diteruskan_ke = "";
$isi_disposisi_err = $diteruskan_ke_err = "";

// Mengambil daftar user untuk opsi "Diteruskan Ke"
$users_for_disposition = [];
$sql_users_dispo = "SELECT id_user, nama, role FROM users WHERE role IN ('tu', 'guru') ORDER BY role, nama ASC";
$result_users_dispo = $conn->query($sql_users_dispo);
if ($result_users_dispo->num_rows > 0) {
    while($row = $result_users_dispo->fetch_assoc()) {
        $users_for_disposition[] = $row;
    }
}

// Logika Tambah Disposisi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_disposisi'])) {
    $id_surat = sanitize_input($_POST['id_surat']);
    $isi_disposisi = sanitize_input($_POST['isi_disposisi']);
    $diteruskan_ke = sanitize_input($_POST['diteruskan_ke']); // Bisa ID user atau role

    if (empty($isi_disposisi)) { $isi_disposisi_err = "Isi disposisi wajib diisi."; }
    if (empty($diteruskan_ke)) { $diteruskan_ke_err = "Mohon tentukan siapa yang akan menindaklanjuti."; }

    if (empty($isi_disposisi_err) && empty($diteruskan_ke_err)) {
        $diteruskan_ke_user_id = null;
        $diteruskan_ke_role_name = null;

        // Cek apakah diteruskan_ke adalah ID user atau role
        if (is_numeric($diteruskan_ke)) {
            $diteruskan_ke_user_id = (int)$diteruskan_ke;
        } else {
            $diteruskan_ke_role_name = $diteruskan_ke;
        }

        $sql = "INSERT INTO disposisi (id_surat, isi_disposisi, disposisi_oleh, diteruskan_ke_user, diteruskan_ke_role) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("isiss", $id_surat, $isi_disposisi, $_SESSION['id_user'], $diteruskan_ke_user_id, $diteruskan_ke_role_name);
            if ($stmt->execute()) {
                $success_msg = "Disposisi berhasil dibuat.";
                log_activity($conn, $_SESSION['id_user'], "Membuat disposisi untuk surat ID: " . $id_surat, $stmt->insert_id, 'disposisi');
                // Clear form
                $isi_disposisi = $diteruskan_ke = "";
            } else {
                $error_msg = "Gagal membuat disposisi: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_msg = "Gagal menyiapkan statement: " . $conn->error;
        }
    } else {
        $error_msg = "Terdapat kesalahan pada input Anda. Silakan cek kembali.";
    }
}

// Logika Ambil Daftar Surat yang Perlu Didisposisi (Status Pending)
$surat_untuk_disposisi = [];
$sql_disposisi_pending = "SELECT s.id_surat, s.nomor_surat, s.tanggal_surat, s.perihal, s.pengirim 
                          FROM surat s 
                          LEFT JOIN disposisi d ON s.id_surat = d.id_surat AND d.disposisi_oleh = ? 
                          WHERE s.jenis_surat = 'masuk' AND d.id_disposisi IS NULL 
                          ORDER BY s.tanggal_surat DESC";
// Ambil surat masuk yang BELUM pernah didisposisi oleh kepsek ini
if ($stmt = $conn->prepare($sql_disposisi_pending)) {
    $stmt->bind_param("i", $_SESSION['id_user']);
    $stmt->execute();
    $result_disposisi_pending = $stmt->get_result();
    while($row = $result_disposisi_pending->fetch_assoc()) {
        $surat_untuk_disposisi[] = $row;
    }
    $stmt->close();
}

// Logika Ambil Daftar Disposisi Yang Sudah Dibuat
$disposisi_saya = [];
$sql_disposisi_saya = "SELECT d.id_disposisi, d.isi_disposisi, d.tanggal_disposisi, d.status_disposisi, 
                              s.nomor_surat, s.perihal, u.nama AS penerima_nama, u.role AS penerima_role, d.diteruskan_ke_role
                       FROM disposisi d
                       JOIN surat s ON d.id_surat = s.id_surat
                       LEFT JOIN users u ON d.diteruskan_ke_user = u.id_user
                       WHERE d.disposisi_oleh = ?
                       ORDER BY d.tanggal_disposisi DESC";
if ($stmt = $conn->prepare($sql_disposisi_saya)) {
    $stmt->bind_param("i", $_SESSION['id_user']);
    $stmt->execute();
    $result_disposisi_saya = $stmt->get_result();
    while($row = $result_disposisi_saya->fetch_assoc()) {
        $disposisi_saya[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Disposisi - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Kelola Disposisi Surat</h2>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if (!empty($error_msg)): ?>
                    <div class="alert danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <h3>Surat Masuk yang Perlu Didisposisi</h3>
                <?php if (!empty($surat_untuk_disposisi)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nomor Surat</th>
                                <th>Tanggal</th>
                                <th>Perihal</th>
                                <th>Pengirim</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($surat_untuk_disposisi as $surat): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($surat['nomor_surat']); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($surat['tanggal_surat']))); ?></td>
                                <td><?php echo htmlspecialchars($surat['perihal']); ?></td>
                                <td><?php echo htmlspecialchars($surat['pengirim']); ?></td>
                                <td>
                                    <a href="../admin/view_surat.php?id=<?php echo $surat['id_surat']; ?>" target="_blank" class="btn btn-sm btn-action">Lihat Surat</a>
                                    <button class="btn btn-sm btn-primary open-disposisi-form" data-id="<?php echo $surat['id_surat']; ?>" data-nomor="<?php echo htmlspecialchars($surat['nomor_surat']); ?>">Buat Disposisi</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada surat masuk yang menunggu disposisi.</p>
                <?php endif; ?>

                <div id="disposisiFormContainer" class="form-container" style="display: none; margin-top: 40px;">
                    <h3>Buat Disposisi untuk Surat: <span id="disposisiSuratNomor"></span></h3>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="data-form">
                        <input type="hidden" name="add_disposisi" value="1">
                        <input type="hidden" name="id_surat" id="disposisiSuratId">
                        <div class="form-group">
                            <label for="isi_disposisi">Isi Disposisi</label>
                            <textarea name="isi_disposisi" id="isi_disposisi" class="form-control <?php echo (!empty($isi_disposisi_err)) ? 'is-invalid' : ''; ?>" rows="4"><?php echo htmlspecialchars($isi_disposisi); ?></textarea>
                            <span class="invalid-feedback"><?php echo $isi_disposisi_err; ?></span>
                        </div>
                        <div class="form-group">
                            <label for="diteruskan_ke">Diteruskan Kepada</label>
                            <select name="diteruskan_ke" id="diteruskan_ke" class="form-control <?php echo (!empty($diteruskan_ke_err)) ? 'is-invalid' : ''; ?>">
                                <option value="">Pilih Penerima Disposisi</option>
                                <optgroup label="Berdasarkan Peran">
                                    <option value="tu" <?php echo ($diteruskan_ke == 'tu') ? 'selected' : ''; ?>>Tata Usaha</option>
                                    <option value="guru" <?php echo ($diteruskan_ke == 'guru') ? 'selected' : ''; ?>>Semua Guru</option>
                                    </optgroup>
                                <optgroup label="Berdasarkan Nama Pengguna">
                                    <?php foreach ($users_for_disposition as $user): ?>
                                        <option value="<?php echo $user['id_user']; ?>" <?php echo ($diteruskan_ke == $user['id_user']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($user['nama']) . ' (' . ucfirst($user['role']) . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                            <span class="invalid-feedback"><?php echo $diteruskan_ke_err; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Simpan Disposisi">
                            <button type="button" class="btn btn-danger" id="cancelDisposisiForm">Batal</button>
                        </div>
                    </form>
                </div>

                <h3 style="margin-top: 40px;">Riwayat Disposisi yang Saya Buat</h3>
                <?php if (!empty($disposisi_saya)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nomor Surat</th>
                                <th>Isi Disposisi</th>
                                <th>Tanggal Disposisi</th>
                                <th>Diteruskan Ke</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($disposisi_saya as $dispo): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($dispo['nomor_surat']); ?></td>
                                <td><?php echo htmlspecialchars(substr($dispo['isi_disposisi'], 0, 50)) . (strlen($dispo['isi_disposisi']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($dispo['tanggal_disposisi']))); ?></td>
                                <td>
                                    <?php 
                                        if (!empty($dispo['penerima_nama'])) {
                                            echo htmlspecialchars($dispo['penerima_nama'] . ' (' . ucfirst($dispo['penerima_role']) . ')');
                                        } elseif (!empty($dispo['diteruskan_ke_role'])) {
                                            echo htmlspecialchars(ucfirst($dispo['diteruskan_ke_role']));
                                        } else {
                                            echo "N/A";
                                        }
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars(ucfirst($dispo['status_disposisi'])); ?></td>
                                <td>
                                    <a href="detail_disposisi.php?id=<?php echo $dispo['id_disposisi']; ?>" class="btn btn-sm btn-primary">Detail</a>
                                    </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Belum ada disposisi yang Anda buat.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const openDisposisiButtons = document.querySelectorAll('.open-disposisi-form');
            const disposisiFormContainer = document.getElementById('disposisiFormContainer');
            const disposisiSuratIdInput = document.getElementById('disposisiSuratId');
            const disposisiSuratNomorSpan = document.getElementById('disposisiSuratNomor');
            const cancelDisposisiButton = document.getElementById('cancelDisposisiForm');

            openDisposisiButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const suratId = this.dataset.id;
                    const suratNomor = this.dataset.nomor;

                    disposisiSuratIdInput.value = suratId;
                    disposisiSuratNomorSpan.textContent = suratNomor;
                    disposisiFormContainer.style.display = 'block';
                    disposisiFormContainer.scrollIntoView({ behavior: 'smooth' }); // Scroll ke form
                });
            });

            cancelDisposisiButton.addEventListener('click', function() {
                disposisiFormContainer.style.display = 'none';
                // Reset form fields
                document.getElementById('isi_disposisi').value = '';
                document.getElementById('diteruskan_ke').value = '';
            });
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>