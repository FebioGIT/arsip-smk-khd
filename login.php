<?php
session_start();
require_once 'includes/db_config.php';

$username = $password = "";
$username_err = $password_err = "";

// Aktifkan error reporting untuk debugging (opsional, tapi disarankan selama dev)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input username
    if (empty(trim($_POST["username"]))) {
        $username_err = "Mohon masukkan username.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Validasi input password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Mohon masukkan password.";
    } else {
        $password = trim($_POST["password"]); // Ambil password plaintext
    }

    // Cek kredensial
    if (empty($username_err) && empty($password_err)) {
        $sql = "SELECT id_user, nama, username, password, role FROM users WHERE username = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = $username;

            if ($stmt->execute()) {
                $stmt->store_result();

                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id_user, $nama, $username, $plain_password_from_db, $role); // Ubah nama variabel
                    if ($stmt->fetch()) {
                        // --- PERUBAHAN DI SINI: Verifikasi Password Plaintext ---
                        if ($password === $plain_password_from_db) {
                            // Password benar, mulai sesi
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id_user"] = $id_user;
                            $_SESSION["username"] = $username;
                            $_SESSION["nama"] = $nama;
                            $_SESSION["role"] = $role;

                            // Redirect ke dashboard sesuai peran
                            switch ($role) {
                                case 'admin':
                                case 'tu':
                                    header("location: admin/dashboard.php");
                                    break;
                                case 'kepala_sekolah':
                                    header("location: kepsek/dashboard.php");
                                    break;
                                case 'guru':
                                    header("location: guru/dashboard.php");
                                    break;
                                default:
                                    header("location: login.php"); // Atau halaman error
                                    break;
                            }
                            exit();
                        } else {
                            $password_err = "Password yang Anda masukkan salah.";
                        }
                    }
                } else {
                    $username_err = "Tidak ditemukan akun dengan username tersebut.";
                }
            } else {
                echo "Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Arsip Surat SMK Ki Hajar Dewantara</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/logo_smk.jpg" type="image/x-icon">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-header">
            <img src="assets/images/logo_smk.jpg" alt="Logo SMK" class="login-logo">
            <h2>Sistem Arsip Surat</h2>
            <h3>SMK Ki Hajar Dewantara</h3>
        </div>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                <span class="invalid-feedback"><?php echo $username_err; ?></span>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Login">
            </div>
        </form>
    </div>
</body>
</html>