<?php
require 'config.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM produk ORDER BY nama ASC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MatchaMood | Menu</title>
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

    <main>
        <section class="page-banner">
            <div class="container">
                <h1>Our Menu</h1>
                <p>Pilih Matcha Favoritmu</p>
            </div>
        </section>

        <section class="section container">
            <div class="section-heading">
                <h2>Menu MatchaMood</h2>
                <p>Semua pilihan minuman kami.</p>
            </div>

            <input
                type="search"
                id="cariMenu"
                class="menu-search"
                placeholder="Cari minuman matcha..."
                aria-label="Cari menu"
            >

            <div class="card-grid" id="daftarMenu">
                <?php while ($p = mysqli_fetch_assoc($result)): ?>
                    <article class="menu-card">
                        <?php if (!empty($p['gambar'])): ?>
                            <img
                                src="<?= e($p['gambar']) ?>"
                                alt="<?= e($p['nama']) ?>"
                            >
                        <?php endif; ?>
                        <div class="card-body">
                            <h3><?= e($p['nama']) ?></h3>
                            <p class="location">
                                Rp<?= number_format(
                                    $p['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </p>
                            <p><?= e($p['deskripsi']) ?></p>
                            <a
                                class="button"
                                href="detail.php?id=<?= (int)$p['id'] ?>"
                            >
                                Lihat Detail
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            © 2026 <strong>MatchaMood</strong>.
        </div>
    </footer>
    <script src="js/script.js"></script>

</body>
</html>
