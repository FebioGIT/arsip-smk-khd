<?php
session_start();
require_once '../includes/db_config.php';
require_once '../includes/functions.php';

// Periksa login dan peran
check_login_and_role(['admin', 'tu']);

$name = $username = $password = $role = "";
$name_err = $username_err = $password_err = $role_err = "";
$success_msg = "";

// Proses form saat data disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi Nama
    if (empty(trim($_POST["name"]))) {
        $name_err = "Mohon masukkan nama.";
    } else {
        $name = sanitize_input($_POST["name"]);
    }

    // Validasi Username
    if (empty(trim($_POST["username"]))) {
        $username_err = "Mohon masukkan username.";
    } else {
        // Cek apakah username sudah ada
        $sql = "SELECT id_user FROM users WHERE username = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = trim($_POST["username"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $username_err = "Username ini sudah terdaftar.";
                } else {
                    $username = sanitize_input($_POST["username"]);
                }
            } else {
                echo "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }

    // Validasi Password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Mohon masukkan password.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Password harus memiliki setidaknya 6 karakter.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validasi Role
    $allowed_roles = ['admin', 'kepala_sekolah', 'guru', 'tu'];
    if (empty(trim($_POST["role"]))) {
        $role_err = "Mohon pilih peran.";
    } elseif (!in_array(trim($_POST["role"]), $allowed_roles)) {
        $role_err = "Peran tidak valid.";
    } else {
        $role = sanitize_input($_POST["role"]);
    }

    // Jika tidak ada error, masukkan user ke database
    if (empty($name_err) && empty($username_err) && empty($password_err) && empty($role_err)) {
        $sql = "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $param_name, $param_username, $param_password, $param_role);

            $param_name = $name;
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // HASH PASSWORD DENGAN AMAN!
            $param_role = $role;

            if ($stmt->execute()) {
                $success_msg = "Pengguna baru berhasil ditambahkan.";
                log_activity($conn, $_SESSION['id_user'], "Menambah pengguna baru: " . $username, $stmt->insert_id, 'users');
                // Reset form setelah sukses
                $name = $username = $password = $role = "";
            } else {
                echo "Terjadi kesalahan saat menambahkan pengguna. Silakan coba lagi.";
            }
            $stmt->close();
        }
    }
}

// Ambil daftar pengguna untuk ditampilkan
$users = [];
$sql_users = "SELECT id_user, nama, username, role FROM users ORDER BY role, nama ASC";
$result_users = $conn->query($sql_users);
if ($result_users->num_rows > 0) {
    while($row = $result_users->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - Sistem Arsip Surat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/images/logo_smk.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <?php include '../views/header.php'; ?>
        <div class="main-content">
            <?php include '../views/sidebar.php'; ?>
            <div class="content-area">
                <h2>Manajemen Pengguna</h2>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert success"><?php echo $success_msg; ?></div>
                <?php endif; ?>

                <h3>Tambah Pengguna Baru</h3>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="data-form">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>">
                        <span class="invalid-feedback"><?php echo $name_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($username); ?>">
                        <span class="invalid-feedback"><?php echo $username_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                        <span class="invalid-feedback"><?php echo $password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="role">Peran</label>
                        <select name="role" id="role" class="form-control <?php echo (!empty($role_err)) ? 'is-invalid' : ''; ?>">
                            <option value="">Pilih Peran</option>
                            <option value="admin" <?php echo ($role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="kepala_sekolah" <?php echo ($role == 'kepala_sekolah') ? 'selected' : ''; ?>>Kepala Sekolah</option>
                            <option value="tu" <?php echo ($role == 'tu') ? 'selected' : ''; ?>>Tata Usaha</option>
                            <option value="guru" <?php echo ($role == 'guru') ? 'selected' : ''; ?>>Guru</option>
                        </select>
                        <span class="invalid-feedback"><?php echo $role_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Tambah Pengguna">
                    </div>
                </form>

                <h3 style="margin-top: 40px;">Daftar Pengguna</h3>
                <?php if (!empty($users)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Peran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($user['nama']); ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($user['role'])); ?></td>
                                <td>
                                    <a href="edit_user.php?id=<?php echo $user['id_user']; ?>" class="btn btn-sm btn-action">Edit</a>
                                    <a href="delete_user.php?id=<?php echo $user['id_user']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p>Tidak ada pengguna terdaftar.</p>
                <?php endif; ?>

            </div>
        </div>
        <?php include '../views/footer.php'; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>