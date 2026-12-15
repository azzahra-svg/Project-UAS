<?php
require 'config.php';

wajib_admin();

$query_total = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS jumlah FROM produk"
);
$total = mysqli_fetch_assoc($query_total)['jumlah'];

$terbaru = mysqli_query(
    $conn,
    "SELECT id, nama, harga
     FROM produk
     ORDER BY id DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">

</head>
<body>

<?php include 'admin_nav.php'; ?>
<main class="admin-container">
    <div class="admin-heading">
        <div>
            <p class="eyebrow">AREA ADMIN</p>
            <h1>Dashboard</h1>
            <p>
                Selamat datang,
                <?= e($_SESSION['admin_nama']) ?>.
            </p>
        </div>

    </div>
    <div class="stat-grid">
        <div class="stat-card">
            <span>Total Produk</span>
            <strong><?= (int)$total ?></strong>
            <small>Menu tersimpan di database</small>
        </div>

        <div class="stat-card">
            <span>Pengelolaan</span>
            <strong>CRUD</strong>
            <small>
                Tambah, lihat, ubah, dan hapus produk
            </small>
        </div>
    </div>

    <section class="admin-panel">
        <div class="panel-title">
            <h2>Produk Terbaru</h2>
            <a href="produk.php" class="admin-btn">
                Kelola Produk
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = mysqli_fetch_assoc($terbaru)): ?>
                    <tr>
                        <td><?= e($p['nama']) ?></td>
                        <td>
                            Rp<?= number_format(
                                $p['harga'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>
</html>
