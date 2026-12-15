<?php
require 'config.php';

wajib_admin();

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id) {
    http_response_code(400);
    die("ID produk tidak valid.");
}
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM produk WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$data = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
);
if (!$data) {
    http_response_code(404);
    die("Produk tidak ditemukan.");
}
$error = "";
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

        $up = mysqli_prepare(
            $conn,
            "UPDATE produk
             SET nama=?, harga=?, deskripsi=?, gambar=?
             WHERE id=?"
        );
        mysqli_stmt_bind_param(
            $up,
            "sissi",
            $nama,
            $harga,
            $deskripsi,
            $gambar,
            $id
        );

        if (mysqli_stmt_execute($up)) {

            header("Location: produk.php");
            exit;
        } else {
            $error = "Perubahan produk gagal disimpan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Produk</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">

</head>

<body>

<?php include 'admin_nav.php'; ?>

<main class="admin-container narrow">
    <div class="admin-heading">

        <div>
            <p class="eyebrow">MANAJEMEN MENU</p>
            <h1>Edit Produk</h1>
            <p>Perbarui informasi produk yang dipilih.</p>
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
                value="<?= e($_POST['nama'] ?? $data['nama']) ?>"
                required
            >

            <label>Harga (Rupiah)</label>

            <input
                type="number"
                name="harga"
                min="1"
                value="<?= e($_POST['harga'] ?? $data['harga']) ?>"
                required
            >

            <label>Deskripsi</label>

            <textarea
                name="deskripsi"
                rows="4"
                required
            ><?= e($_POST['deskripsi'] ?? $data['deskripsi']) ?></textarea>

            <label>Path Gambar</label>

            <input
                type="text"
                name="gambar"
                value="<?= e($_POST['gambar'] ?? $data['gambar']) ?>"
            >
            <small>
                Contoh: images/matchalatte.jpg
            </small>

            <div class="form-actions">

                <button class="admin-btn" type="submit">
                    Simpan Perubahan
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
