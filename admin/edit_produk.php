<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$id    = $_GET['id'];
$pesan = "";

// Ambil data produk
$hasil  = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$produk = mysqli_fetch_assoc($hasil);

if (!$produk) {
    echo "Produk tidak ditemukan. <a href='produk.php'>Kembali</a>";
    exit();
}

// ======= PROSES UPDATE =======
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar    = $produk['gambar']; // tetap gambar lama dulu

    // Kalau ada gambar baru diupload
    if ($_FILES['gambar']['name'] != "") {
        $nama_file = time() . "_" . $_FILES['gambar']['name'];
        $tempat    = "../uploads/" . $nama_file;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tempat)) {
            // Hapus gambar lama
            if ($gambar != "default.jpg" && file_exists("../uploads/" . $gambar)) {
                unlink("../uploads/" . $gambar);
            }
            $gambar = $nama_file;
        } else {
            $pesan = "error|Gagal upload gambar baru.";
        }
    }

    if ($pesan == "") {
        $sql = "UPDATE products SET
                    nama      = '$nama',
                    harga     = '$harga',
                    stok      = '$stok',
                    deskripsi = '$deskripsi',
                    gambar    = '$gambar'
                WHERE id = '$id'";

        if (mysqli_query($conn, $sql)) {
            $pesan = "sukses|Produk berhasil diperbarui!";
            // Refresh data produk
            $hasil  = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
            $produk = mysqli_fetch_assoc($hasil);
        } else {
            $pesan = "error|Gagal memperbarui produk.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">👗 Admin Panel</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="produk.php">Produk</a>
        <a href="pesanan.php">Pesanan</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">Edit Produk</div>

    <?php
    if ($pesan != "") {
        $bagian = explode("|", $pesan);
        if ($bagian[0] == "sukses") {
            echo '<div class="notif-sukses">' . $bagian[1] . '</div>';
        } else {
            echo '<div class="notif-error">' . $bagian[1] . '</div>';
        }
    }
    ?>

    <div class="kotak-form">
        <form method="POST" action="edit_produk.php?id=<?php echo $id; ?>"
              enctype="multipart/form-data">

            <label>Nama Produk</label>
            <input type="text" name="nama"
                   value="<?php echo $produk['nama']; ?>" required>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga"
                           value="<?php echo $produk['harga']; ?>" min="0" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok"
                           value="<?php echo $produk['stok']; ?>" min="0" required>
                </div>
            </div>

            <label>Deskripsi</label>
            <textarea name="deskripsi"><?php echo $produk['deskripsi']; ?></textarea>

            <label>Gambar Saat Ini</label><br>
            <img id="preview-img"
                 src="../uploads/<?php echo $produk['gambar']; ?>"
                 style="width:100px; height:100px; object-fit:cover;
                        border-radius:6px; margin-bottom:10px;">

            <label>Ganti Gambar (kosongkan jika tidak diganti)</label>
            <input type="file" name="gambar" accept="image/*"
                   onchange="previewGambar(this)">

            <br>
            <div style="display:flex; gap:10px; margin-top:6px;">
                <button type="submit" class="btn btn-kuning">Update Produk</button>
                <a href="produk.php" class="btn btn-abu">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>
