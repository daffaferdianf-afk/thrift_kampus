<?php
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Silakan login atau daftar terlebih dahulu untuk melihat dan menyimpan Wishlist.";
    $_SESSION['open_modal'] = "login";
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if (isset($_GET['tambah'])) {
    $id = (int)$_GET['tambah'];
    if (!in_array($id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $id;
    }
    header("Location: wishlist.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$id]);
    header("Location: wishlist.php");
    exit;
}

$items = [];
$total = 0;
if (!empty($_SESSION['wishlist'])) {
    $ids = implode(",", array_map('intval', $_SESSION['wishlist']));
    $res = mysqli_query($conn, "SELECT * FROM produk WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $items[] = $row;
        $total += $row['harga'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist & Keranjang - ThriftKampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <h2 style="margin-bottom:1rem;">❤️ Wishlist / Keranjang Barang Impian</h2>

    <?php if(empty($items)): ?>
        <div class="form-card" style="text-align:center;">
            <p>Wishlist kamu masih kosong.</p><br>
            <a href="katalog.php" class="btn btn-primary">Jelajahi Katalog Kampus</a>
        </div>
    <?php else: ?>
        <div class="produk-grid">
            <?php foreach($items as $item): ?>
            <div class="card">
                <img src="<?= gambar_produk($item['foto']) ?>" alt="<?= htmlspecialchars($item['nama_barang']) ?>" class="card-img">
                <div class="card-body">
                    <div class="card-title"><?= htmlspecialchars($item['nama_barang']) ?></div>
                    <div class="card-price"><?= rupiah($item['harga']) ?></div>
                    <div class="card-meta">🏛️ <?= htmlspecialchars($item['kampus']) ?></div>
                    <div class="card-actions">
                        <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-primary" style="flex:1;">Beli / Chat</a>
                        <a href="wishlist.php?hapus=<?= $item['id'] ?>" class="btn btn-outline">Hapus</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="margin-top:1.5rem; background:#fff; padding:1.2rem; border-radius:12px; border:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <span>Estimasi Total Barang di Wishlist:</span>
            <strong style="font-size:1.3rem; color:#0d9488;"><?= rupiah($total) ?></strong>
        </div>
    <?php endif; ?>
</div>

<footer>
    &copy; 2026 ThriftKampus Indonesia — Marketplace Khusus Mahasiswa & Anak Kos.
</footer>
</body>
</html>
