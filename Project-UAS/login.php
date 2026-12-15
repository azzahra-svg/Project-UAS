<?php
require 'config.php';

if (!empty($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    cek_csrf();

    $username = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, username, password, nama
         FROM admin
         WHERE username = ?
         LIMIT 1"
    );
    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    if (
        $admin &&
        password_verify($password_input, $admin['password'])
    ) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];

        unset($_SESSION['csrf_token']);

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | MatchaMood</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<main class="auth-wrap">

    <section class="auth-card">
        <a class="logo" href="index.html">
            Matcha<span>Mood</span>
        </a>
        <h1>Login Admin</h1>

        <p class="muted">
            Masuk untuk mengelola menu MatchaMood.
        </p>

        <!-- Pesan Kesalahan -->
        <?php if (!empty($error)): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" action="" autocomplete="off">

            <!-- CSRF Token -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(token_csrf()) ?>"
            >

            <!-- Username -->
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Masukkan username"
                maxlength="50"
                required
            >
            <!-- Password -->
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
            <!-- Tombol Login -->
            <button
                class="admin-btn full"
                type="submit"
            >
                Login
            </button>
        </form>
        <a class="back-link" href="index.html">
            ← Kembali ke Website
        </a>
    </section>
</main>

</body>
</html>
