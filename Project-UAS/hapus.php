<?php
require 'config.php';

wajib_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);
    die("Metode tidak diizinkan.");

}
cek_csrf();

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);
if (!$id) {

    http_response_code(400);
    die("ID produk tidak valid.");

}
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM produk WHERE id = ?"
);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);
mysqli_stmt_execute($stmt);

header("Location: produk.php");
exit;
?>
