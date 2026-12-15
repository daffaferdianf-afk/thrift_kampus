<?php
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Silakan login sebagai admin.";
    $_SESSION['open_modal'] = "login";
    header("Location: index.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id = $uid"));
if (!$cek || $cek['role'] !== 'admin') {
    http_response_code(403);
    die("<h2 style='font-family:sans-serif;padding:2rem;'>403 - Halaman ini khusus Admin. <a href='index.php'>Kembali</a></h2>");
}

$pesan = "";
if (isset($_SESSION['pesan_hapus'])) { $pesan = $_SESSION['pesan_hapus']; unset($_SESSION['pesan_hapus']); }

$q = trim($_GET['q'] ?? '');
$where = "";
if ($q !== '') {
    $qe = mysqli_real_escape_string($conn, $q);
    $where = "WHERE nama_barang LIKE '%$qe%' OR nama_penjual LIKE '%$qe%' OR kampus LIKE '%$qe%' OR kategori LIKE '%$qe%'";
}

$total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM produk"))['c'];
$total_user   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users WHERE role='user'"))['c'];
$daftar = mysqli_query($conn, "SELECT * FROM produk $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - ThriftKampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <h2>🛡️ Panel Admin - Pemantauan Postingan</h2>
    <p style="color:#64748b; margin:0.3rem 0 1rem;">Pantau semua barang yang dijual dan hapus barang ilegal atau melanggar aturan.</p>

    <?php if($pesan): ?><div class="alert"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>

    <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
        <div style="background:#f0fdfa; border:1px solid #99f6e4; padding:0.8rem 1.2rem; border-radius:10px;">📦 Total Postingan: <strong><?= $total_produk ?></strong></div>
        <div style="background:#f0fdfa; border:1px solid #99f6e4; padding:0.8rem 1.2rem; border-radius:10px;">👥 Total User: <strong><?= $total_user ?></strong></div>
    </div>

    <form method="GET" style="display:flex; gap:0.6rem; margin-bottom:1rem; max-width:520px;">
        <input type="text" name="q" class="form-control" placeholder="Cari nama barang / penjual / fakultas / kategori" value="<?= htmlspecialchars($q) ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if($q !== ''): ?><a href="admin.php" class="btn btn-outline">Reset</a><?php endif; ?>
    </form>

    <div style="overflow-x:auto; background:#fff; border:1px solid #e2e8f0; border-radius:12px;">
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="background:#f8fafc; text-align:left;">
                    <th style="padding:0.7rem;">Foto</th>
                    <th style="padding:0.7rem;">Barang</th>
                    <th style="padding:0.7rem;">Harga</th>
                    <th style="padding:0.7rem;">Penjual</th>
                    <th style="padding:0.7rem;">Tanggal</th>
                    <th style="padding:0.7rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if(mysqli_num_rows($daftar) == 0): ?>
                <tr><td colspan="6" style="padding:1rem; color:#64748b;">Tidak ada postingan.</td></tr>
            <?php endif; ?>
            <?php while($p = mysqli_fetch_assoc($daftar)): ?>
                <tr style="border-top:1px solid #e2e8f0;">
                    <td style="padding:0.7rem;"><img src="<?= htmlspecialchars(gambar_produk($p['foto'])) ?>" alt="" style="width:56px; height:56px; object-fit:cover; border-radius:8px;"></td>
                    <td style="padding:0.7rem;">
                        <a href="detail.php?id=<?= $p['id'] ?>" style="font-weight:600; color:#0f172a;"><?= htmlspecialchars($p['nama_barang']) ?></a><br>
                        <span style="color:#64748b; font-size:0.8rem;"><?= htmlspecialchars($p['kategori']) ?> • <?= htmlspecialchars($p['kondisi']) ?></span>
                    </td>
                    <td style="padding:0.7rem; white-space:nowrap;"><?= rupiah($p['harga']) ?></td>
                    <td style="padding:0.7rem;"><?= htmlspecialchars($p['nama_penjual']) ?><br><span style="color:#64748b; font-size:0.8rem;"><?= htmlspecialchars($p['kampus']) ?></span></td>
                    <td style="padding:0.7rem; white-space:nowrap;"><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                    <td style="padding:0.7rem;">
                        <form method="POST" action="hapus.php" onsubmit="return confirm('Hapus postingan ini sebagai Admin? Tindakan tidak bisa dibatalkan.');">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn" style="background:#dc2626; color:#fff;">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<footer>
    &copy; 2026 ThriftKampus Indonesia — Panel Admin.
</footer>
</body>
</html>
