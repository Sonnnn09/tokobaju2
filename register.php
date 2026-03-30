<?php
session_start();
include "includes/koneksi.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error   = "";
$sukses  = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirm  = $_POST['konfirm_password'];

    // Validasi sederhana
    if ($username == "" || $password == "") {
        $error = "Username dan password tidak boleh kosong!";

    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";

    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";

    } elseif ($password != $konfirm) {
        $error = "Konfirmasi password tidak cocok!";

    } else {
        // Cek apakah username sudah ada
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah dipakai, coba yang lain!";
        } else {
            // Hash password lalu simpan ke database
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $sql  = "INSERT INTO users (username, password, role) VALUES ('$username', '$hash', 'user')";

            if (mysqli_query($conn, $sql)) {
                $sukses = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar, coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Toko Baju</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>👗 Daftar Akun</h2>

        <?php if ($error != "") { ?>
            <div class="notif-error"><?php echo $error; ?></div>
        <?php } ?>

        <?php if ($sukses != "") { ?>
            <div class="notif-sukses">
                <?php echo $sukses; ?>
                <br><a href="index.php">Klik di sini untuk login</a>
            </div>
        <?php } ?>

        <form method="POST" action="register.php">
            <input type="text" name="username" placeholder="Username (min. 3 karakter)" required
                   value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>">
            <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
            <input type="password" name="konfirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit" class="btn btn-merah">Daftar</button>
        </form>

        <div class="link">
            Sudah punya akun? <a href="index.php">Login di sini</a>
        </div>
    </div>
</div>

</body>
</html>
