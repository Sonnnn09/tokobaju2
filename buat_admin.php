<?php
// FILE INI HANYA DIJALANKAN SEKALI untuk membuat akun admin
// Setelah selesai, HAPUS file ini dari server!

include "includes/koneksi.php";

$username = "admin";
$password = "admin123";
$hash     = password_hash($password, PASSWORD_BCRYPT);

// Hapus admin lama kalau ada
mysqli_query($conn, "DELETE FROM users WHERE username = 'admin'");

// Buat admin baru
$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hash', 'admin')";

if (mysqli_query($conn, $sql)) {
    echo "Akun admin berhasil dibuat!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<br><strong>SEGERA HAPUS file buat_admin.php ini dari server!</strong>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>
