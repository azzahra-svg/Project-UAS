<?php
require 'config.php';

wajib_admin();

$result = mysqli_query(
    $conn,
    "SELECT * FROM produk ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | MatchaMood</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">

</head>
<body>

<?php include 'admin_nav.php'; ?>

<main class="admin-container">

    <div class="admin-heading">
        <div>
            <p class="eyebrow">MANAJEMEN MENU</p>
            <h1>Data Produk</h1>
            <p>Daftar minuman MatchaMood.</p>
        </div>

        <a href="tambah.php" class="admin-btn">
            + Tambah Produk
        </a>

    </div>

    <div class="admin-panel">
        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (mysqli_num_rows($result) === 0): ?>
                        <tr>
                            <td colspan="6">Belum ada produk.</td>
                        </tr>
                    <?php else: ?>

                        <?php $no = 1; ?>
                        <?php while ($p = mysqli_fetch_assoc($result)): ?>
                        <tr>

                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= e($p['nama']) ?></strong>
                            </td>
                            <td>
                                Rp<?= number_format(
                                    $p['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td><?= e($p['deskripsi']) ?></td>
                            <td><?= e($p['gambar']) ?></td>
                            <td class="actions">

                                <a
                                    class="edit-link"
                                    href="edit.php?id=<?= (int)$p['id'] ?>"
                                >
                                    Edit
                                </a>
                                <form
                                    action="hapus.php"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(token_csrf()) ?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$p['id'] ?>"
                                    >
                                    <button
                                        class="delete-link"
                                        type="submit"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>
