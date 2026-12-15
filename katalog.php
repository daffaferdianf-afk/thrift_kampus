<?php
require 'config/koneksi.php';

$where = ["1=1"];
$cari     = $_GET['cari'] ?? '';
$kampus   = $_GET['kampus'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$kondisi  = $_GET['kondisi'] ?? '';
$urut     = $_GET['urut'] ?? 'terbaru';

if ($cari != '') {
    $safe = mysqli_real_escape_string($conn, $cari);
    $where[] = "(nama_barang LIKE '%$safe%' OR deskripsi LIKE '%$safe%')";
}
if ($kampus != '') {
    $safe = mysqli_real_escape_string($conn, $kampus);
    $where[] = "kampus = '$safe'";
}
if ($kategori != '') {
    $safe = mysqli_real_escape_string($conn, $kategori);
    $where[] = "kategori = '$safe'";
}
if ($kondisi != '') {
    $safe = mysqli_real_escape_string($conn, $kondisi);
    $where[] = "kondisi = '$safe'";
}

$orderBy = "id DESC";
if ($urut == 'termurah') $orderBy = "harga ASC";
if ($urut == 'termahal') $orderBy = "harga DESC";

$sql = "SELECT * FROM produk WHERE " . implode(" AND ", $where) . " ORDER BY $orderBy";
$result = mysqli_query($conn, $sql);
$list_kampus = mysqli_query($conn, "SELECT DISTINCT kampus FROM produk ORDER BY kampus ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Barang - ThriftKampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <h2 style="margin-bottom:1rem;">Katalog Barang Mahasiswa</h2>

    <!-- Form Filter -->
    <form method="GET" class="filter-box">
        <input type="text" name="cari" class="form-control" placeholder="Kata kunci barang..." value="<?= htmlspecialchars($cari) ?>">
        
        <select name="kampus" class="form-control">
            <option value="">Semua Fakultas & Jurusan</option>
            <?php while($k = mysqli_fetch_assoc($list_kampus)): ?>
                <option value="<?= htmlspecialchars($k['kampus']) ?>" <?= $kampus == $k['kampus'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['kampus']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <select name="kategori" class="form-control">
            <option value="">Semua Kategori</option>
            <?php foreach(['Buku', 'Elektronik', 'Fashion', 'Peralatan Kos', 'Lainnya'] as $kat): ?>
                <option value="<?= $kat ?>" <?= $kategori == $kat ? 'selected' : '' ?>><?= $kat ?></option>
            <?php endforeach; ?>
        </select>

        <select name="kondisi" class="form-control">
            <option value="">Semua Kondisi</option>
            <?php foreach(['Baru', 'Bekas 90%', 'Bekas 70%'] as $kon): ?>
                <option value="<?= $kon ?>" <?= $kondisi == $kon ? 'selected' : '' ?>><?= $kon ?></option>
            <?php endforeach; ?>
        </select>

        <select name="urut" class="form-control">
            <option value="terbaru" <?= $urut == 'terbaru' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
            <option value="termurah" <?= $urut == 'termurah' ? 'selected' : '' ?>>Harga: Terendah - Tertinggi</option>
            <option value="termahal" <?= $urut == 'termahal' ? 'selected' : '' ?>>Harga: Tertinggi - Terendah</option>
        </select>

        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
    </form>

    <!-- Hasil Produk -->
    <div class="produk-grid">
        <?php if(mysqli_num_rows($result) == 0): ?>
            <p>Belum ada barang yang sesuai filter pencarianmu.</p>
        <?php endif; ?>

        <?php while($row = mysqli_fetch_assoc($result)): 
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
                    📂 <?= $row['kategori'] ?> • ⭐ <?= $row['rating'] ?>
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
