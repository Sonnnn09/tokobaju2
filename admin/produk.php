<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$pesan = "";

// ======= HAPUS PRODUK =======
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Ambil nama gambar dulu
    $data   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM products WHERE id = '$id'"));
    $gambar = $data['gambar'];

    // Hapus file gambar dari server
    if ($gambar != "default.jpg" && file_exists("../uploads/" . $gambar)) {
        unlink("../uploads/" . $gambar);
    }

    mysqli_query($conn, "DELETE FROM products WHERE id = '$id'");
    $pesan = "sukses|Produk berhasil dihapus.";
}

// ======= TAMBAH PRODUK =======
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['aksi'] == 'tambah') {
    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar    = "default.jpg";

    // Proses upload gambar
    if ($_FILES['gambar']['name'] != "") {
        $nama_file  = time() . "_" . $_FILES['gambar']['name'];
        $tempat     = "../uploads/" . $nama_file;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tempat)) {
            $gambar = $nama_file;
        } else {
            $pesan = "error|Gagal upload gambar!";
        }
    }

    if ($pesan == "") {
        $sql = "INSERT INTO products (nama, harga, stok, deskripsi, gambar)
                VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')";

        if (mysqli_query($conn, $sql)) {
            $pesan = "sukses|Produk berhasil ditambahkan!";
        } else {
            $pesan = "error|Gagal menambahkan produk.";
        }
    }
}

// Ambil semua produk
$produk = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Produk - Admin</title>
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
    <div class="judul-halaman">Manajemen Produk</div>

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

    <!-- Form Tambah Produk -->
    <div class="kotak-form" style="margin-bottom: 28px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:18px;">
            ➕ Tambah Produk Baru
        </div>
        <form method="POST" action="produk.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="tambah">

            <label>Nama Produk</label>
            <input type="text" name="nama" placeholder="Nama produk" required>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" placeholder="50000" min="0" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" placeholder="10" min="0" required>
                </div>
            </div>

            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Deskripsi produk..."></textarea>

            <label>Gambar Produk</label>
            <input type="file" name="gambar" accept="image/*"
                   onchange="previewGambar(this)"><br><br>
            <img id="preview-img" src="" alt="" style="display:none; width:100px; height:100px;
                 object-fit:cover; border-radius:6px; margin-bottom:12px;">

            <button type="submit" class="btn btn-hijau">Simpan Produk</button>
        </form>
    </div>

    <!-- Tabel Produk -->
    <div class="kotak-tabel">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:16px;">
            📦 Daftar Produk
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td>
                        <img src="../uploads/<?php echo $p['gambar']; ?>"
                             alt="<?php echo $p['nama']; ?>">
                    </td>
                    <td><?php echo $p['nama']; ?></td>
                    <td>Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $p['stok']; ?> pcs</td>
                    <td>
                        <a href="edit_produk.php?id=<?php echo $p['id']; ?>"
                           class="btn btn-kecil btn-kuning">Edit</a>
                        <button onclick="konfirmasiHapus('produk.php?hapus=<?php echo $p['id']; ?>')"
                                class="btn btn-kecil btn-merah">Hapus</button>
                    </td>
                </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($produk) == 0) { ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#999;">
                        Belum ada produk.
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>
