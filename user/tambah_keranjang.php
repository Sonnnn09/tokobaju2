<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data produk
$hasil  = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id' AND stok > 0");
$produk = mysqli_fetch_assoc($hasil);

if (!$produk) {
    // Produk tidak ada atau stok habis
    header("Location: dashboard.php");
    exit();
}

// Inisialisasi keranjang kalau belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = array();
}

$key = "p" . $id;

// Kalau produk sudah ada di keranjang, tambah qty
if (isset($_SESSION['keranjang'][$key])) {
    $qty_baru = $_SESSION['keranjang'][$key]['qty'] + 1;

    // Jangan melebihi stok
    if ($qty_baru <= $produk['stok']) {
        $_SESSION['keranjang'][$key]['qty'] = $qty_baru;
    }
} else {
    // Tambahkan produk baru ke keranjang
    $_SESSION['keranjang'][$key] = array(
        'id'    => $produk['id'],
        'nama'  => $produk['nama'],
        'harga' => $produk['harga'],
        'gambar'=> $produk['gambar'],
        'stok'  => $produk['stok'],
        'qty'   => 1
    );
}

header("Location: keranjang.php");
exit();
?>
