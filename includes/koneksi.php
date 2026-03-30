<?php
$host = "localhost";   // Kalau pakai Docker ganti jadi "db"
$user = "root";
$pass = "";            // Kalau Docker isi "root"
$db   = "db_tokobaju";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
