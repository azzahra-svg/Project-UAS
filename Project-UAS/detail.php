<?php
require 'config.php';

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);
if (!$id) {
    http_response_code(400);
    die("Produk tidak valid.");
}
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM produk WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$p = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
);
if (!$p) {
    http_response_code(404);
    die("Produk tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($p['nama']) ?> | MatchaMood</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="site-header">
        <nav class="navbar container">
            <a class="logo" href="index.html">
                Matcha<span>Mood</span>
            </a>

            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a class="active" href="menu.php">Menu</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="section container">
        <div class="about-layout">
            <?php if (!empty($p['gambar'])): ?>
                <img
                    src="<?= e($p['gambar']) ?>"
                    alt="<?= e($p['nama']) ?>"
                >
            <?php endif; ?>
            <div class="about-text">
                <p class="eyebrow">MATCHAMOOD MENU</p>
                <h1><?= e($p['nama']) ?></h1>
                <p class="location">
                    Rp<?= number_format(
                        $p['harga'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </p>
                <p><?= e($p['deskripsi']) ?></p>
                <a href="menu.php" class="button">
                    Kembali ke Menu
                </a>
            </div>
        </div>
    </main>
    <footer class="site-footer">
        <div class="container">
            © 2026 <strong>MatchaMood</strong>.
        </div>
    </footer>

</body>
</html>
