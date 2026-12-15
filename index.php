<?php
require 'config/koneksi.php';
$produk_terbaru = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftKampus - Jual Beli Barang Bekas Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <!-- Hero Section -->
    <section class="hero">
        <h1>Jual Beli Barang Bekas Sesama Mahasiswa</h1>
        <p>Pindahan kos lebih praktis! Jual barang yang sudah tidak terpakai atau temukan buku kuliah, laptop, dan perlengkapan kos berkualitas langsung dari teman satu kampus.</p>
        <form action="katalog.php" method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari buku algoritma, laptop, kipas angin kos...">
            <button type="submit" class="btn btn-primary">Cari Barang</button>
        </form>
    </section>

    <!-- Kategori -->
    <h2>Kategori Pilihan Mahasiswa</h2>
    <div class="kategori-grid">
        <a href="katalog.php?kategori=Buku" class="kategori-card"><span class="kategori-icon">📚</span>Buku Kuliah</a>
        <a href="katalog.php?kategori=Elektronik" class="kategori-card"><span class="kategori-icon">💻</span>Elektronik</a>
        <a href="katalog.php?kategori=Fashion" class="kategori-card"><span class="kategori-icon">🧥</span>Fashion & Almet</a>
        <a href="katalog.php?kategori=Peralatan+Kos" class="kategori-card"><span class="kategori-icon">🏠</span>Peralatan Kos</a>
        <a href="katalog.php?kategori=Lainnya" class="kategori-card"><span class="kategori-icon">🎒</span>Lainnya</a>
    </div>

    <!-- Produk Terbaru -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h2>Baru Diupload di Kampus</h2>
        <a href="katalog.php" style="color:#0d9488; font-weight:600;">Lihat Semua →</a>
    </div>

    <div class="produk-grid">
        <?php while($row = mysqli_fetch_assoc($produk_terbaru)): 
            $badgeClass = $row['kondisi'] == 'Baru' ? 'badge-baru' : ($row['kondisi'] == 'Bekas 90%' ? 'badge-90' : 'badge-70');
        ?>
        <div class="card">
            <img src="<?= gambar_produk($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama_barang']) ?>" class="card-img">
            <div class="card-body">
                <span class="badge <?= $badgeClass ?>"><?= $row['kondisi'] ?></span>
                <div class="card-title"><?= htmlspecialchars($row['nama_barang']) ?></div>
                <div class="card-price"><?= rupiah($row['harga']) ?></div>
                <div class="card-meta">
                    🏛️ <?= htmlspecialchars($row['kampus']) ?><br>
                    ⭐ <?= $row['rating'] ?> (<?= $row['jumlah_ulasan'] ?> ulasan)
                </div>
                <div class="card-actions">
                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-primary" style="flex:1;">Lihat Detail</a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="wishlist.php?tambah=<?= $row['id'] ?>" class="btn btn-outline" title="Simpan ke Wishlist">❤️</a>
                    <?php else: ?>
                        <button type="button" onclick="bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu untuk menyimpan ke Wishlist.')" class="btn btn-outline" title="Simpan ke Wishlist">❤️</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer>
    &copy; 2026 ThriftKampus Indonesia — Marketplace Khusus Mahasiswa & Anak Kos.
</footer>
</body>
</html>
