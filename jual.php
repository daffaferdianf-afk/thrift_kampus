<?php
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Silakan login atau daftar terlebih dahulu untuk menjual barang.";
    $_SESSION['open_modal'] = "login";
    header("Location: index.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $uid"));

$pesan = "";
if (isset($_POST['submit'])) {
    $nama_barang  = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori     = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga        = (int)$_POST['harga'];
    $kondisi      = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $deskripsi    = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Otomatis mengikuti data akun yang sedang login
    $nama_penjual = mysqli_real_escape_string($conn, $user_data['nama']);
    $kampus       = mysqli_real_escape_string($conn, $user_data['kampus']);
    $no_wa        = preg_replace('/[^0-9]/', '', $user_data['no_wa']);
    if (substr($no_wa, 0, 1) == '0') $no_wa = '62' . substr($no_wa, 1);

    // Upload Foto
    $nama_file = time() . "_" . basename($_FILES['foto']['name']);
    $target    = "assets/uploads/" . $nama_file;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
        $sql = "INSERT INTO produk (user_id, nama_barang, kategori, harga, kondisi, deskripsi, foto, nama_penjual, no_wa, kampus)
                VALUES ($uid, '$nama_barang', '$kategori', $harga, '$kondisi', '$deskripsi', '$nama_file', '$nama_penjual', '$no_wa', '$kampus')";
        if (mysqli_query($conn, $sql)) {
            $pesan = "Berhasil! Barang kamu sudah tayang di katalog ThriftKampus atas nama {$user_data['nama']}.";
        }
    } else {
        $pesan = "Gagal mengupload foto. Pastikan folder assets/uploads/ tersedia.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jual Barang Bekas - ThriftKampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="form-card">
        <h2 style="margin-bottom:0.4rem;">Pasang Iklan Barang Bekas</h2>
        <p style="color:#64748b; margin-bottom:1rem; font-size:0.9rem;">Gratis tanpa potongan biaya admin khusus sesama mahasiswa.</p>

        <!-- Info Akun Penjual Otomatis + Link Edit Profil -->
        <div style="background:#f0fdfa; border:1px solid #99f6e4; padding:0.85rem 1rem; border-radius:10px; margin-bottom:1.2rem; font-size:0.88rem; color:#0f766e;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.3rem;">
                <strong>Identitas Penjual (Otomatis dari Akunmu):</strong>
                <a href="profil.php" style="text-decoration:underline; font-weight:700;">Edit Profil ✏️</a>
            </div>
            👤 <?= htmlspecialchars($user_data['nama']) ?> • 🏛️ <?= htmlspecialchars($user_data['kampus']) ?> • 📱 <?= htmlspecialchars($user_data['no_wa']) ?>
        </div>

        <?php if($pesan): ?>
            <div class="alert"><?= $pesan ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kipas Angin Miyako / Buku Kalkulus" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="Buku">Buku</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Fashion">Fashion</option>
                    <option value="Peralatan Kos">Peralatan Kos</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" placeholder="Contoh: 50000" required>
            </div>

            <div class="form-group">
                <label>Kondisi Barang</label>
                <select name="kondisi" class="form-control" required>
                    <option value="Bekas 90%">Bekas 90% (Mulus terawat)</option>
                    <option value="Bekas 70%">Bekas 70% (Layak pakai, ada minus wajar)</option>
                    <option value="Baru">Baru (Belum pernah dipakai)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Foto Barang</label>
                <input type="file" name="foto" class="form-control" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Lengkap & Minus (jika ada)</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan kondisi barang, kelengkapan, dan lokasi COD kampus..." required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary" style="width:100%;">Tayangkan Barang Sekarang</button>
        </form>
    </div>
</div>

<footer>
    &copy; 2026 ThriftKampus Indonesia — Marketplace Khusus Mahasiswa & Anak Kos.
</footer>
</body>
</html>
