<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

// Ambil data statistik
$total_produk  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$total_user    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];
$total_pesanan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$total_income  = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM orders WHERE status='selesai'"))[0];

// Pesanan terbaru
$pesanan = mysqli_query($conn,
    "SELECT o.id, u.username, o.total, o.status, o.tanggal
     FROM orders o
     JOIN users u ON o.user_id = u.id
     ORDER BY o.tanggal DESC
     LIMIT 8"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Toko Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo"> Admin Panel</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="produk.php">Produk</a>
        <a href="pesanan.php">Pesanan</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">Dashboard</div>

    <!-- Statistik -->
    <div class="grid-stat">
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_produk; ?></div>
            <div class="label">Total Produk</div>
        </div>
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_user; ?></div>
            <div class="label">Total User</div>
        </div>
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_pesanan; ?></div>
            <div class="label">Total Pesanan</div>
        </div>
        <div class="kartu-stat">
            <div class="angka" style="font-size:1.2rem;">
                Rp <?php echo number_format($total_income, 0, ',', '.'); ?>
            </div>
            <div class="label">Pendapatan (Selesai)</div>
        </div>
    </div>

    <!-- Pesanan Terbaru -->
    <div class="kotak-tabel">
        <div class="judul-halaman" style="font-size:1.1rem;">Pesanan Terbaru</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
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
