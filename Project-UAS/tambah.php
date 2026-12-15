<?php
require 'config.php';

wajib_admin();

$error = "";

$nama = "";
$harga = "";
$deskripsi = "";
$gambar = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    cek_csrf();

    $nama = trim($_POST['nama'] ?? '');
    $harga = filter_var(
        $_POST['harga'] ?? '',
        FILTER_VALIDATE_INT
    );

    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambar = trim($_POST['gambar'] ?? '');

    if (
        $nama === '' ||
        strlen($nama) > 100 ||
        !$harga ||
        $harga < 1 ||
        $deskripsi === ''
    ) {

        $error = "Nama, harga, dan deskripsi wajib diisi dengan benar.";

    } elseif (
        strlen($gambar) > 255 ||
        (
            $gambar !== '' &&
            !preg_match(
                '/^[a-zA-Z0-9_\/-]+\.(jpg|jpeg|png|webp)$/i',
                $gambar
            )
        )
    ) {

        $error = "Format gambar tidak valid.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO produk
            (nama, harga, deskripsi, gambar)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "siss",
            $nama,
            $harga,
            $deskripsi,
            $gambar
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: produk.php");
            exit;

        } else {

            $error = "Produk gagal disimpan.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">

</head>

<body>

<?php include 'admin_nav.php'; ?>

<main class="admin-container narrow">
    <div class="admin-heading">
        <div>
            <p class="eyebrow">MANAJEMEN MENU</p>
            <h1>Tambah Produk</h1>
            <p>Masukkan informasi minuman baru.</p>
        </div>

    </div>

    <section class="admin-panel">
        <?php if ($error): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="admin-form">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(token_csrf()) ?>"
            >
            <label>Nama Produk</label>

            <input
                type="text"
                name="nama"
                maxlength="100"
                value="<?= e($nama) ?>"
                required
            >
            <label>Harga (Rupiah)</label>
            <input
                type="number"
                name="harga"
                min="1"
                value="<?= e($harga) ?>"
                required
            >
            <label>Deskripsi</label>

            <textarea
                name="deskripsi"
                rows="4"
                required
            ><?= e($deskripsi) ?></textarea>

            <label>Path Gambar</label>
            <input
                type="text"
                name="gambar"
                placeholder="images/matchalatte.jpg"
                value="<?= e($gambar) ?>"
            >

            <small>
                Gunakan gambar yang sudah tersedia di folder images.
            </small>

            <div class="form-actions">

                <button class="admin-btn" type="submit">
                    Simpan Produk
                </button>

                <a href="produk.php" class="cancel-btn">
                    Batal
                </a>
            </div>
        </form>
    </section>
</main>

</body>
</html>
