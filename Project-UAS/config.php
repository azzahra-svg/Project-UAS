<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "matchamood";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
function wajib_admin() {

    if (empty($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }

}
function token_csrf() {

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }
    return $_SESSION['csrf_token'];
}
function cek_csrf() {

    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        empty($_POST['csrf_token']) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {

        http_response_code(403);
        die("Permintaan tidak valid. Silakan kembali dan coba lagi.");
    }
}
?>
