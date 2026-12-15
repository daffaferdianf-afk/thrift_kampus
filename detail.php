<?php
require 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id = $id"));
if (!$produk) {
    header("Location: katalog.php");
    exit;
}

$pesan_sukses = "";
$sudah_login = isset($_SESSION['user_id']);

// Proses Kirim Ulasan / Rating (Wajib Login)
if (isset($_POST['kirim_ulasan'])) {
    if (!$sudah_login) {
        $_SESSION['auth_error'] = "Silakan login atau daftar terlebih dahulu untuk memberikan ulasan.";
        $_SESSION['open_modal'] = "login";
        header("Location: detail.php?id=$id");
        exit;
    }
    $nama_pembeli = mysqli_real_escape_string($conn, $_SESSION['nama'] . " (" . $_SESSION['kampus'] . ")");
    $bintang = (int)$_POST['bintang'];
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);

    mysqli_query($conn, "INSERT INTO ulasan (produk_id, nama_pembeli, bintang, komentar) VALUES ($id, '$nama_pembeli', $bintang, '$komentar')");
    
    $avg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(bintang) as rata, COUNT(*) as jml FROM ulasan WHERE produk_id = $id"));
    $rata_baru = round($avg['rata'], 1);
    $jml_baru = $avg['jml'] + 1;
    mysqli_query($conn, "UPDATE produk SET rating = $rata_baru, jumlah_ulasan = $jml_baru WHERE id = $id");
    
    $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id = $id"));
    $pesan_sukses = "Terima kasih! Ulasan & rating untuk penjual berhasil ditambahkan.";
}

// Simulasi Beli Sekarang (Wajib Login)
if (isset($_POST['beli_sekarang'])) {
    if (!$sudah_login) {
        $_SESSION['auth_error'] = "Silakan login atau daftar terlebih dahulu untuk membeli barang.";
        $_SESSION['open_modal'] = "login";
        header("Location: detail.php?id=$id");
        exit;
    }
    $pesan_sukses = "Pesanan COD atas nama {$_SESSION['nama']} ({$_SESSION['kampus']}) dicatat! Silakan lanjutkan konfirmasi jadwal & titik temu kampus melalui tombol WhatsApp penjual di bawah.";
}

$ulasan = mysqli_query($conn, "SELECT * FROM ulasan WHERE produk_id = $id ORDER BY id DESC");
$nama_pembeli_wa = $_SESSION['nama'] ?? 'Mahasiswa';
$teks_wa = urlencode("Halo Kak {$produk['nama_penjual']}, saya {$nama_pembeli_wa} tertarik dengan *{$produk['nama_barang']}* (" . rupiah($produk['harga']) . ") di ThriftKampus. Apakah masih tersedia untuk COD di area kampus? (Penjual dari {$produk['kampus']})");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['nama_barang']) ?> - ThriftKampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <?php if($pesan_sukses): ?>
        <div class="alert"><?= $pesan_sukses ?></div>
    <?php endif; ?>

    <div class="detail-wrapper">
        <div>
            <img src="<?= gambar_produk($produk['foto']) ?>" alt="<?= htmlspecialchars($produk['nama_barang']) ?>" class="detail-img">
        </div>
        <div>
            <span class="badge badge-90"><?= $produk['kondisi'] ?> • <?= $produk['kategori'] ?></span>
            <h1 style="font-size:1.7rem; margin:0.4rem 0;"><?= htmlspecialchars($produk['nama_barang']) ?></h1>
            <div style="font-size:1.8rem; font-weight:800; color:#0d9488; margin-bottom:1rem;">
                <?= rupiah($produk['harga']) ?>
            </div>

            <div style="background:#f0fdfa; padding:1rem; border-radius:10px; margin-bottom:1.2rem; border:1px solid #99f6e4;">
                <strong>Informasi Penjual Mahasiswa:</strong><br>
                👤 Nama: <?= htmlspecialchars($produk['nama_penjual']) ?><br>
                🏛️ Fakultas & Jurusan: <?= htmlspecialchars($produk['kampus']) ?><br>
                ⭐ Rating Penjual: <strong><?= $produk['rating'] ?> / 5.0</strong> (<?= $produk['jumlah_ulasan'] ?> ulasan)
            </div>

            <h3>Deskripsi Barang</h3>
            <p style="color:#334155; margin:0.5rem 0 1.5rem; white-space:pre-line;">
                <?= htmlspecialchars($produk['deskripsi']) ?>
            </p>

            <div style="display:flex; gap:0.8rem; flex-wrap:wrap;">
                <?php if($sudah_login): ?>
                    <a href="https://wa.me/<?= $produk['no_wa'] ?>?text=<?= $teks_wa ?>" target="_blank" class="btn btn-wa" style="flex:1;">
                        💬 Chat Penjual via WhatsApp
                    </a>
                    <form method="POST" style="flex:1;">
                        <button type="submit" name="beli_sekarang" class="btn btn-primary" style="width:100%;">
                            🤝 Beli Sekarang (COD Kampus)
                        </button>
                    </form>
                    <a href="wishlist.php?tambah=<?= $produk['id'] ?>" class="btn btn-outline">❤️ Simpan</a>
                <?php else: ?>
                    <button type="button" onclick="bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu untuk menghubungi penjual via WhatsApp.')" class="btn btn-wa" style="flex:1;">
                        💬 Chat Penjual via WhatsApp
                    </button>
                    <button type="button" onclick="bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu untuk membeli barang ini.')" class="btn btn-primary" style="flex:1;">
                        🤝 Beli Sekarang (COD Kampus)
                    </button>
                    <button type="button" onclick="bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu untuk menyimpan ke Wishlist.')" class="btn btn-outline">
                        ❤️ Simpan
                    </button>
                <?php endif; ?>
            </div>

            <?php $adalah_admin = ($_SESSION['role'] ?? '') === 'admin'; ?>
            <?php if($sudah_login && ($adalah_admin || (!empty($produk['user_id']) && (int)$produk['user_id'] === (int)$_SESSION['user_id']))): ?>
                <form method="POST" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus barang ini? Tindakan ini tidak bisa dibatalkan.');" style="margin-top:0.8rem;">
                    <input type="hidden" name="id" value="<?= $produk['id'] ?>">
                    <button type="submit" class="btn" style="width:100%; background:#dc2626; color:#fff;">🗑️ <?= $adalah_admin ? 'Hapus Barang (Admin)' : 'Hapus Barang Saya' ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bagian Rating & Ulasan Penjual -->
    <div style="margin-top:2rem; background:#fff; padding:1.5rem; border-radius:14px; border:1px solid #e2e8f0;">
        <h3>Rating & Ulasan Penjual</h3>
        
        <?php if($sudah_login): ?>
            <p style="font-size:0.88rem; color:#0f766e; margin-top:0.3rem;">
                Mengulas sebagai: <strong><?= htmlspecialchars($_SESSION['nama']) ?> (<?= htmlspecialchars($_SESSION['kampus']) ?>)</strong>
            </p>
            <form method="POST" style="margin:0.8rem 0 1.5rem; display:grid; gap:0.7rem; max-width:500px;">
                <select name="bintang" class="form-control">
                    <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Terpercaya & Ramah)</option>
                    <option value="4">⭐⭐⭐⭐ (4 - Barang Sesuai Deskripsi)</option>
                    <option value="3">⭐⭐⭐ (3 - Cukup Baik)</option>
                    <option value="2">⭐⭐ (2 - Kurang Sesuai)</option>
                    <option value="1">⭐ (1 - Mengecewakan)</option>
                </select>
                <textarea name="komentar" class="form-control" rows="2" placeholder="Tulis pengalaman COD dengan penjual ini..." required></textarea>
                <button type="submit" name="kirim_ulasan" class="btn btn-primary" style="width:fit-content;">Kirim Ulasan</button>
            </form>
        <?php else: ?>
            <div style="margin:0.8rem 0 1.5rem; padding:0.9rem 1rem; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; max-width:500px;">
                <p style="font-size:0.9rem; color:#475569; margin-bottom:0.6rem;">Ingin memberikan ulasan untuk penjual ini?</p>
                <button type="button" onclick="bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu untuk memberikan ulasan.')" class="btn btn-outline">
                    Masuk / Daftar untuk Mengulas
                </button>
            </div>
        <?php endif; ?>

        <?php while($u = mysqli_fetch_assoc($ulasan)): ?>
            <div style="border-top:1px solid #e2e8f0; padding:0.8rem 0;">
                <strong><?= htmlspecialchars($u['nama_pembeli']) ?></strong> — ⭐ <?= $u['bintang'] ?>/5
                <p style="color:#475569; font-size:0.92rem;"><?= htmlspecialchars($u['komentar']) ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<footer>
    &copy; 2026 ThriftKampus Indonesia — Marketplace Khusus Mahasiswa & Anak Kos.
</footer>
</body>
</html>
