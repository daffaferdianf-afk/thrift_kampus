<?php
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Silakan login terlebih dahulu.";
    $_SESSION['open_modal'] = "login";
    header("Location: index.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
    header("Location: profil.php");
    exit;
}

// Cek role langsung dari database (bukan hanya session)
$cek_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id = $uid"));
$is_admin = ($cek_user && $cek_user['role'] === 'admin');

if ($is_admin) {
    $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, foto FROM produk WHERE id = $id"));
} else {
    $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, foto FROM produk WHERE id = $id AND user_id = $uid"));
}

if ($produk) {
    mysqli_query($conn, "DELETE FROM produk WHERE id = $id");

    // Hapus file foto lokal (bukan URL)
    if (!filter_var($produk['foto'], FILTER_VALIDATE_URL)) {
        $path = __DIR__ . "/assets/uploads/" . basename($produk['foto']);
        if (is_file($path)) {
            @unlink($path);
        }
    }
    $_SESSION['pesan_hapus'] = "Barang berhasil dihapus.";
} else {
    $_SESSION['pesan_hapus'] = "Gagal: barang tidak ditemukan atau bukan milikmu.";
}

header("Location: " . ($is_admin ? "admin.php" : "profil.php"));
exit;
