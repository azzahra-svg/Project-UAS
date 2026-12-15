<header class="admin-top">

    <div class="admin-nav">
        <a class="logo" href="dashboard.php">
            Matcha<span>Mood</span>
            <small>ADMIN</small>
        </a>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="produk.php">Kelola Produk</a>
            <a href="index.html" target="_blank">
                Lihat Website
            </a>

            <form
                action="logout.php"
                method="POST"
                class="logout-form"
            >
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(token_csrf()) ?>"
                >

                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        </nav>
    </div>

</header>