<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$pesan = "";

// ======= UPDATE STATUS PESANAN =======
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    $sql = "UPDATE orders SET status = '$status' WHERE id = '$order_id'";
    if (mysqli_query($conn, $sql)) {
        $pesan = "sukses|Status pesanan berhasil diperbarui!";
    } else {
        $pesan = "error|Gagal memperbarui status.";
    }
}

// ======= DETAIL PESANAN =======
$detail_pesanan = null;
$detail_item    = null;

if (isset($_GET['detail'])) {
    $did = $_GET['detail'];

    $detail_pesanan = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT o.*, u.username
         FROM orders o
         JOIN users u ON o.user_id = u.id
         WHERE o.id = '$did'"
    ));

    $detail_item = mysqli_query($conn,
        "SELECT * FROM order_items WHERE order_id = '$did'"
    );
}

// Ambil semua pesanan
$pesanan = mysqli_query($conn,
    "SELECT o.*, u.username
     FROM orders o
     JOIN users u ON o.user_id = u.id
     ORDER BY o.tanggal DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pesanan - Admin</title>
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
    <div class="judul-halaman">Manajemen Pesanan</div>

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

    <!-- Detail Pesanan -->
    <?php if ($detail_pesanan) { ?>
    <div class="kotak-form" style="max-width:100%; margin-bottom:24px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
            📋 Detail Pesanan #<?php echo $detail_pesanan['id']; ?>
            — <?php echo $detail_pesanan['username']; ?>
        </div>

        <p><strong>Alamat:</strong> <?php echo nl2br($detail_pesanan['alamat']); ?></p>
        <p><strong>Tanggal:</strong>
            <?php echo date('d/m/Y H:i', strtotime($detail_pesanan['tanggal'])); ?>
        </p>
        <p><strong>Status:</strong>
            <span class="status status-<?php echo $detail_pesanan['status']; ?>">
                <?php echo ucfirst($detail_pesanan['status']); ?>
            </span>
        </p>
        <p><strong>Total:</strong>
            Rp <?php echo number_format($detail_pesanan['total'], 0, ',', '.'); ?>
        </p>

        <table style="margin-top:14px;">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = mysqli_fetch_assoc($detail_item)) { ?>
                <tr>
                    <td><?php echo $item['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Form Update Status -->
        <form method="POST" action="pesanan.php?detail=<?php echo $detail_pesanan['id']; ?>"
              style="margin-top:18px; display:flex; gap:12px; align-items:center;">
            <input type="hidden" name="order_id" value="<?php echo $detail_pesanan['id']; ?>">
            <select name="status" style="padding:9px 12px; border:1px solid #ccc;
                    border-radius:6px; font-size:0.9rem;">
                <option value="pending"
                    <?php if ($detail_pesanan['status'] == 'pending') echo 'selected'; ?>>
                    Pending
                </option>
                <option value="dikirim"
                    <?php if ($detail_pesanan['status'] == 'dikirim') echo 'selected'; ?>>
                    Dikirim
                </option>
                <option value="selesai"
                    <?php if ($detail_pesanan['status'] == 'selesai') echo 'selected'; ?>>
                    Selesai
                </option>
                <option value="dibatalkan"
                    <?php if ($detail_pesanan['status'] == 'dibatalkan') echo 'selected'; ?>>
                    Dibatalkan
                </option>
            </select>
            <button type="submit" class="btn btn-hijau">Update Status</button>
            <a href="pesanan.php" class="btn btn-merah">Tutup</a>
        </form>
    </div>
    <?php } ?>

    <!-- Tabel Semua Pesanan -->
    <div class="kotak-tabel">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($pesanan)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="status status-<?php echo $row['status']; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                    <td>
                        <a href="pesanan.php?detail=<?php echo $row['id']; ?>"
                           class="btn btn-kecil btn-hijau">Detail</a>
                    </td>
                </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($pesanan) == 0) { ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#999;">
                        Belum ada pesanan.
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
