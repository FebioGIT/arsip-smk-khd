<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

check_login_and_role(['admin', 'tu']);

$nomor_surat = $tanggal_surat = $perihal = $pengirim = $kategori = $keterangan = "";
$nomor_surat_err = $tanggal_surat_err = $perihal_err = $pengirim_err = $kategori_err = $file_err = "";
$success_msg = $error_msg = "";

// Mengambil daftar kategori untuk dropdown
$categories = [];
$sql_categories = "SELECT id_kategori, nama_kategori FROM kategori_surat ORDER BY nama_kategori ASC";
$result_categories = $conn->query($sql_categories);
if ($result_categories->num_rows > 0) {
    while($row = $result_categories->fetch_assoc()) {
        $categories[] = $row;
    }
}

// --- Logika Tambah Surat Masuk ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_surat_masuk'])) {
    // Validasi input
    $nomor_surat = sanitize_input($_POST["nomor_surat"]);
    $tanggal_surat = sanitize_input($_POST["tanggal_surat"]);
    $perihal = sanitize_input($_POST["perihal"]);
    $pengirim = sanitize_input($_POST["pengirim"]);
    $kategori = sanitize_input($_POST["kategori"]);
    $keterangan = sanitize_input($_POST["keterangan"]);

    if (empty($nomor_surat)) { $nomor_surat_err = "Nomor surat wajib diisi."; }
    if (empty($tanggal_surat)) { $tanggal_surat_err = "Tanggal surat wajib diisi."; }
    if (empty($perihal)) { $perihal_err = "Perihal wajib diisi."; }
    if (empty($pengirim)) { $pengirim_err = "Pengirim wajib diisi."; }
    if (empty($kategori)) { $kategori_err = "Kategori wajib diisi."; }

    // Validasi file upload
    $file_path = "";
    if (isset($_FILES["file_surat"]) && $_FILES["file_surat"]["error"] == 0) {
        $target_dir = "../uploads/surat_masuk/";
        // Buat folder jika belum ada
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES["file_surat"]["name"]);
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_file_name = uniqid('surat_masuk_') . '.' . $file_extension;
        $target_file = $target_dir . $unique_file_name;
        $uploadOk = 1;

        // Cek ukuran file
        if ($_FILES["file_surat"]["size"] > 5000000) { // 5MB
            $file_err = "Ukuran file terlalu besar. Maksimal 5MB.";
            $uploadOk = 0;
        }

        // Izinkan format file tertentu
        $allowed_types = ["pdf", "jpg", "jpeg", "png", "doc", "docx"];
        if (!in_array($file_extension, $allowed_types)) {
            $file_err = "Hanya file PDF, JPG, JPEG, PNG, DOC, DOCX yang diizinkan.";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["file_surat"]["tmp_name"], $target_file)) {
                $file_path = "uploads/surat_masuk/" . $unique_file_name;
            } else {
                $file_err = "Gagal mengunggah file.";
            }
        }
    } else {
        $file_err = "Mohon unggah file surat.";
    }

    // Jika tidak ada error validasi
    if (empty($nomor_surat_err) && empty($tanggal_surat_err) && empty($perihal_err) && empty($pengirim_err) && empty($kategori_err) && empty($file_err)) {
        $sql = "INSERT INTO surat (jenis_surat, nomor_surat, tanggal_surat, perihal, pengirim, file_path, id_kategori, keterangan, created_by) VALUES ('masuk', ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssssssi", $nomor_surat, $tanggal_surat, $perihal, $pengirim, $file_path, $kategori, $keterangan, $_SESSION['id_user']);
            if ($stmt->execute()) {
                $success_msg = "Surat masuk berhasil ditambahkan.";
                log_activity($conn, $_SESSION['id_user'], "Menambah surat masuk: " . $nomor_surat, $stmt->insert_id, 'surat');
                // Clear form
                $nomor_surat = $tanggal_surat = $perihal = $pengirim = $kategori = $keterangan = "";
            } else {
                $error_msg = "Gagal menambahkan surat masuk: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_msg = "Gagal menyiapkan statement: " . $conn->error;
        }
    } else {
        $error_msg = "Terdapat kesalahan pada input Anda. Silakan cek kembali.";
    }
}

// --- Logika Tampilkan Surat Masuk ---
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
    <title>Surat Masuk - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Manajemen Surat Masuk</h2>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if (!empty($error_msg)): ?>
                    <div class="alert danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <h3>Tambah Surat Masuk Baru</h3>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="data-form">
                    <input type="hidden" name="add_surat_masuk" value="1">
                    <div class="form-group">
                        <label for="nomor_surat">Nomor Surat</label>
                        <input type="text" name="nomor_surat" id="nomor_surat" class="form-control <?php echo (!empty($nomor_surat_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($nomor_surat); ?>">
                        <span class="invalid-feedback"><?php echo $nomor_surat_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_surat">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control <?php echo (!empty($tanggal_surat_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($tanggal_surat); ?>">
                        <span class="invalid-feedback"><?php echo $tanggal_surat_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="pengirim">Pengirim</label>
                        <input type="text" name="pengirim" id="pengirim" class="form-control <?php echo (!empty($pengirim_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($pengirim); ?>">
                        <span class="invalid-feedback"><?php echo $pengirim_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="perihal">Perihal</label>
                        <input type="text" name="perihal" id="perihal" class="form-control <?php echo (!empty($perihal_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($perihal); ?>">
                        <span class="invalid-feedback"><?php echo $perihal_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select name="kategori" id="kategori" class="form-control <?php echo (!empty($kategori_err)) ? 'is-invalid' : ''; ?>">
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id_kategori']; ?>" <?php echo ($kategori == $cat['id_kategori']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="invalid-feedback"><?php echo $kategori_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan (Opsional)</label>
                        <textarea name="keterangan" id="keterangan" class="form-control"><?php echo htmlspecialchars($keterangan); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="file_surat">Unggah File Surat (PDF/JPG/PNG/DOCX, max 5MB)</label>
                        <input type="file" name="file_surat" id="file_surat" class="form-control <?php echo (!empty($file_err)) ? 'is-invalid' : ''; ?>">
                        <span class="invalid-feedback"><?php echo $file_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Simpan Surat Masuk">
                    </div>
                </form>

                <h3 style="margin-top: 40px;">Daftar Surat Masuk</h3>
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
                                    <a href="../<?php echo htmlspecialchars($surat['file_path']); ?>" target="_blank" class="btn btn-sm btn-action">Lihat File</a>
                                    <a href="edit_surat.php?id=<?php echo $surat['id_surat']; ?>&type=masuk" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="delete_surat.php?id=<?php echo $surat['id_surat']; ?>&type=masuk" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Belum ada surat masuk.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>