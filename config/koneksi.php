<?php
session_start();

// Di Railway pakai variable MYSQL*, di XAMPP lokal pakai nilai default setelah ?:
$host = getenv('MYSQLHOST')     ?: "localhost";
$port = getenv('MYSQLPORT')     ?: 3306;
$user = getenv('MYSQLUSER')     ?: "root";
$pass = getenv('MYSQLPASSWORD') ?: "";
$db   = getenv('MYSQLDATABASE') ?: "db_thrift_kampus";

$conn = mysqli_connect($host, $user, $pass, $db, (int)$port);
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
