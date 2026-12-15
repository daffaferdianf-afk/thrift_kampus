<?php
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Silakan login atau daftar terlebih dahulu untuk mengatur profil akun.";
    $_SESSION['open_modal'] = "login";
    header("Location: index.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$pesan_sukses = "";
$pesan_error  = "";
if (isset($_SESSION['pesan_hapus'])) { $pesan_sukses = $_SESSION['pesan_hapus']; unset($_SESSION['pesan_hapus']); }

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $uid"));
$nama_lama = mysqli_real_escape_string($conn, $user['nama']);

$barang_saya = mysqli_query($conn, "SELECT * FROM produk WHERE user_id = $uid ORDER BY id DESC");

if (isset($_POST['simpan_profil'])) {
    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $kampus = mysqli_real_escape_string($conn, trim($_POST['kampus']));
    $no_wa  = preg_replace('/[^0-9]/', '', $_POST['no_wa']);
    if (substr($no_wa, 0, 1) == '0') {
        $no_wa = '62' . substr($no_wa, 1);
    }

    if ($nama == '' || $kampus == '' || $no_wa == '') {
        $pesan_error = "Nama, Fakultas dan Jurusan, dan Nomor WhatsApp tidak boleh kosong!";
    } else {
        $password_baru = $_POST['password_baru'] ?? '';
        if (!empty($password_baru)) {
            if (strlen($password_baru) < 6) {
                $pesan_error = "Password baru minimal 6 karakter!";
            } else {
                $hash_pass = password_hash($password_baru, PASSWORD_DEFAULT);
                $sql_update = "UPDATE users SET nama='$nama', kampus='$kampus', no_wa='$no_wa', password='$hash_pass' WHERE id=$uid";
            }
        } else {
            $sql_update = "UPDATE users SET nama='$nama', kampus='$kampus', no_wa='$no_wa' WHERE id=$uid";
        }

        if ($pesan_error == "") {
            if (mysqli_query($conn, $sql_update)) {
                mysqli_query($conn, "UPDATE produk SET nama_penjual='$nama', kampus='$kampus', no_wa='$no_wa' WHERE nama_penjual='$nama_lama'");

                $_SESSION['nama']   = $_POST['nama'];
                $_SESSION['kampus'] = $_POST['kampus'];
                $_SESSION['no_wa']  = $no_wa;

                $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $uid"));
                $pesan_sukses = "Data profil berhasil diperbarui! Perubahan otomatis diterapkan saat kamu menjual barang.";
            } else {
                $pesan_error = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Akun - ThriftKampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="form-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
            <h2>⚙️ Edit Profil Akun</h2>
            <span class="badge badge-90">Mahasiswa Aktif</span>
        </div>
        <p style="color:#64748b; font-size:0.9rem; margin-bottom:1.2rem;">
            Perbarui identitasmu. Nama, fakultas dan jurusan, dan nomor WhatsApp ini akan otomatis digunakan saat kamu memasang iklan barang.
        </p>

        <?php if($pesan_sukses): ?>
            <div class="alert"><?= htmlspecialchars($pesan_sukses) ?></div>
        <?php endif; ?>

        <?php if($pesan_error): ?>
            <div class="alert" style="background:#fee2e2; color:#991b1b;"><?= htmlspecialchars($pesan_error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Akun (Tidak dapat diubah)</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f1f5f9; color:#64748b; cursor:not-allowed;">
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label>Fakultas dan Jurusan</label>
                <input type="text" name="kampus" class="form-control" value="<?= htmlspecialchars($user['kampus']) ?>" placeholder="Contoh: Fakultas Teknik - Teknik Informatika" required>
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp Aktif (Format 628xxx atau 08xxx)</label>
                <input type="text" name="no_wa" class="form-control" value="<?= htmlspecialchars($user['no_wa']) ?>" placeholder="Contoh: 081234567890" required>
            </div>

            <hr style="border:none; border-top:1px solid #e2e8f0; margin:1.3rem 0;">

            <div class="form-group">
                <label>Ganti Password Baru <span style="font-weight:400; color:#64748b;">(Kosongkan jika tidak ingin mengganti)</span></label>
                <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter">
            </div>

            <div style="display:flex; gap:0.8rem; margin-top:1.2rem;">
                <button type="submit" name="simpan_profil" class="btn btn-primary" style="flex:1;">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </div>
    <div class="form-card" style="margin-top:1.5rem;">
        <h2>📦 Barang Saya</h2>
        <?php if(mysqli_num_rows($barang_saya) == 0): ?>
            <p style="color:#64748b; margin-top:0.6rem;">Kamu belum menjual barang apa pun.</p>
        <?php endif; ?>
        <?php while($b = mysqli_fetch_assoc($barang_saya)): ?>
            <div style="display:flex; gap:0.8rem; align-items:center; border-top:1px solid #e2e8f0; padding:0.8rem 0;">
                <img src="<?= htmlspecialchars(gambar_produk($b['foto'])) ?>" alt="" style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
                <div style="flex:1;">
                    <a href="detail.php?id=<?= $b['id'] ?>" style="font-weight:600; color:#0f172a; text-decoration:none;"><?= htmlspecialchars($b['nama_barang']) ?></a><br>
                    <span style="color:#0d9488; font-weight:700;"><?= rupiah($b['harga']) ?></span>
                </div>
                <form method="POST" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                    <button type="submit" class="btn" style="background:#dc2626; color:#fff;">🗑️ Hapus</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<footer>
    &copy; 2026 ThriftKampus Indonesia — Marketplace Khusus Mahasiswa & Anak Kos.
</footer>
</body>
</html>
