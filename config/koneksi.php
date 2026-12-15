<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_thrift_kampus";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function gambar_produk($foto) {
    if (filter_var($foto, FILTER_VALIDATE_URL)) {
        return $foto;
    }
    return "assets/uploads/" . $foto;
}
?>
