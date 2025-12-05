<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role(['admin', 'tu']);

$nama_kategori = "";
$nama_kategori_err = "";
$success_msg = $error_msg = "";

// --- Logika Tambah Kategori ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_kategori'])) {
    $nama_kategori = sanitize_input($_POST["nama_kategori"]);

    if (empty($nama_kategori)) {
        $nama_kategori_err = "Nama kategori wajib diisi.";
    } else {
        // Cek apakah kategori sudah ada
        $sql_check = "SELECT id_kategori FROM kategori_surat WHERE nama_kategori = ?";
        if ($stmt_check = $conn->prepare($sql_check)) {
            $stmt_check->bind_param("s", $nama_kategori);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $nama_kategori_err = "Kategori dengan nama ini sudah ada.";
            }
            $stmt_check->close();
        }
    }

    if (empty($nama_kategori_err)) {
        $sql_insert = "INSERT INTO kategori_surat (nama_kategori) VALUES (?)";
        if ($stmt_insert = $conn->prepare($sql_insert)) {
            $stmt_insert->bind_param("s", $nama_kategori);
            if ($stmt_insert->execute()) {
                $success_msg = "Kategori '" . htmlspecialchars($nama_kategori) . "' berhasil ditambahkan.";
                log_activity($conn, $_SESSION['id_user'], "Menambah kategori surat: " . $nama_kategori, $stmt_insert->insert_id, 'kategori_surat');
                $nama_kategori = ""; // Bersihkan field
            } else {
                $error_msg = "Gagal menambahkan kategori: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        } else {
            $error_msg = "Gagal menyiapkan statement: " . $conn->error;
        }
    } else {
        $error_msg = "Terdapat kesalahan pada input Anda.";
    }
}

// --- Logika Edit Kategori ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_kategori'])) {
    $id_kategori_edit = sanitize_input($_POST['id_kategori_edit']);
    $nama_kategori_baru = sanitize_input($_POST['nama_kategori_baru']);

    if (empty($nama_kategori_baru)) {
        $error_msg = "Nama kategori baru wajib diisi.";
    } else {
        // Cek apakah nama kategori baru sudah ada (kecuali kategori yang sedang diedit)
        $sql_check = "SELECT id_kategori FROM kategori_surat WHERE nama_kategori = ? AND id_kategori != ?";
        if ($stmt_check = $conn->prepare($sql_check)) {
            $stmt_check->bind_param("si", $nama_kategori_baru, $id_kategori_edit);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $error_msg = "Kategori dengan nama ini sudah ada.";
            }
            $stmt_check->close();
        }

        if (empty($error_msg)) {
            $sql_update = "UPDATE kategori_surat SET nama_kategori = ? WHERE id_kategori = ?";
            if ($stmt_update = $conn->prepare($sql_update)) {
                $stmt_update->bind_param("si", $nama_kategori_baru, $id_kategori_edit);
                if ($stmt_update->execute()) {
                    $success_msg = "Kategori berhasil diperbarui menjadi '" . htmlspecialchars($nama_kategori_baru) . "'.";
                    log_activity($conn, $_SESSION['id_user'], "Mengubah kategori surat ID " . $id_kategori_edit . " menjadi: " . $nama_kategori_baru, $id_kategori_edit, 'kategori_surat');
                } else {
                    $error_msg = "Gagal memperbarui kategori: " . $stmt_update->error;
                }
                $stmt_update->close();
            } else {
                $error_msg = "Gagal menyiapkan statement: " . $conn->error;
            }
        }
    }
}

// --- Logika Hapus Kategori ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_kategori_delete = sanitize_input($_GET['id']);

    // Cek apakah kategori sedang digunakan oleh surat
    $sql_check_usage = "SELECT COUNT(*) AS total_surat FROM surat WHERE id_kategori = ?";
    if ($stmt_check_usage = $conn->prepare($sql_check_usage)) {
        $stmt_check_usage->bind_param("i", $id_kategori_delete);
        $stmt_check_usage->execute();
        $result_check_usage = $stmt_check_usage->get_result();
        $row_check_usage = $result_check_usage->fetch_assoc();
        $total_surat_usage = $row_check_usage['total_surat'];
        $stmt_check_usage->close();

        if ($total_surat_usage > 0) {
            $error_msg = "Tidak dapat menghapus kategori karena masih digunakan oleh " . $total_surat_usage . " surat. Mohon ubah kategori surat-surat tersebut terlebih dahulu.";
        } else {
            $sql_delete = "DELETE FROM kategori_surat WHERE id_kategori = ?";
            if ($stmt_delete = $conn->prepare($sql_delete)) {
                $stmt_delete->bind_param("i", $id_kategori_delete);
                if ($stmt_delete->execute()) {
                    $success_msg = "Kategori berhasil dihapus.";
                    log_activity($conn, $_SESSION['id_user'], "Menghapus kategori surat ID: " . $id_kategori_delete, $id_kategori_delete, 'kategori_surat');
                } else {
                    $error_msg = "Gagal menghapus kategori: " . $stmt_delete->error;
                }
                $stmt_delete->close();
            } else {
                $error_msg = "Gagal menyiapkan statement: " . $conn->error;
            }
        }
    }
}


// --- Logika Tampilkan Daftar Kategori ---
$kategori_data = [];
$sql_select = "SELECT id_kategori, nama_kategori FROM kategori_surat ORDER BY nama_kategori ASC";
$result_select = $conn->query($sql_select);
if ($result_select->num_rows > 0) {
    while($row = $result_select->fetch_assoc()) {
        $kategori_data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori Surat - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Manajemen Kategori Surat</h2>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if (!empty($error_msg)): ?>
                    <div class="alert danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <h3>Tambah Kategori Baru</h3>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="data-form">
                    <input type="hidden" name="add_kategori" value="1">
                    <div class="form-group">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control <?php echo (!empty($nama_kategori_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($nama_kategori); ?>">
                        <span class="invalid-feedback"><?php echo $nama_kategori_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Tambah Kategori">
                    </div>
                </form>

                <h3 style="margin-top: 40px;">Daftar Kategori</h3>
                <?php if (!empty($kategori_data)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($kategori_data as $kategori): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($kategori['nama_kategori']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-action open-edit-form"
                                            data-id="<?php echo $kategori['id_kategori']; ?>"
                                            data-name="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>">Edit</button>
                                    <a href="?action=delete&id=<?php echo $kategori['id_kategori']; ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Pastikan tidak ada surat yang menggunakannya!');">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div id="editKategoriFormContainer" class="form-container" style="display: none; margin-top: 40px;">
                    <h3>Edit Kategori: <span id="editKategoriNama"></span></h3>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="data-form">
                        <input type="hidden" name="edit_kategori" value="1">
                        <input type="hidden" name="id_kategori_edit" id="editKategoriId">
                        <div class="form-group">
                            <label for="nama_kategori_baru">Nama Kategori Baru</label>
                            <input type="text" name="nama_kategori_baru" id="nama_kategori_baru" class="form-control" value="">
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Update Kategori">
                            <button type="button" class="btn btn-danger" id="cancelEditKategoriForm">Batal</button>
                        </div>
                    </form>
                </div>

                <?php else: ?>
                <p>Belum ada kategori surat.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const openEditButtons = document.querySelectorAll('.open-edit-form');
            const editFormContainer = document.getElementById('editKategoriFormContainer');
            const editKategoriIdInput = document.getElementById('editKategoriId');
            const editKategoriNamaSpan = document.getElementById('editKategoriNama');
            const namaKategoriBaruInput = document.getElementById('nama_kategori_baru');
            const cancelEditButton = document.getElementById('cancelEditKategoriForm');

            openEditButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const kategoriId = this.dataset.id;
                    const kategoriName = this.dataset.name;

                    editKategoriIdInput.value = kategoriId;
                    editKategoriNamaSpan.textContent = kategoriName;
                    namaKategoriBaruInput.value = kategoriName; // Isi dengan nama kategori saat ini
                    editFormContainer.style.display = 'block';
                    editFormContainer.scrollIntoView({ behavior: 'smooth' });
                });
            });

            cancelEditButton.addEventListener('click', function() {
                editFormContainer.style.display = 'none';
                namaKategoriBaruInput.value = '';
            });
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>