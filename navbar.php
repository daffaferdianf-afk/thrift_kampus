<?php
$is_logged_in = isset($_SESSION['user_id']);
$current_url  = $_SERVER['REQUEST_URI'];
$auth_error   = $_SESSION['auth_error'] ?? '';
$open_modal   = $_SESSION['open_modal'] ?? '';
unset($_SESSION['auth_error'], $_SESSION['open_modal']);
?>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="brand">🎓 ThriftKampus</a>
        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="katalog.php">Katalog & Filter</a>
            <a href="tentang.php">Cara Kerja & COD</a>
            
            <!-- Proteksi Wishlist -->
            <a href="<?= $is_logged_in ? 'wishlist.php' : '#' ?>" 
               onclick="<?= $is_logged_in ? '' : "bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu untuk membuka Wishlist.'); return false;" ?>">
               ❤️ Wishlist
            </a>

            <!-- Proteksi Tombol Jual Barang -->
            <a href="<?= $is_logged_in ? 'jual.php' : '#' ?>" 
               class="btn btn-primary"
               onclick="<?= $is_logged_in ? '' : "bukaModalAuth('login', 'Silakan login atau daftar terlebih dahulu sebelum menjual barang.'); return false;" ?>">
               + Jual Barang
            </a>

            <?php if($is_logged_in && ($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="admin.php" style="font-size:0.88rem; color:#fff; font-weight:700; background:#dc2626; padding:0.45rem 0.85rem; border-radius:8px;">🛡️ Panel Admin</a>
            <?php endif; ?>

            <?php if($is_logged_in): ?>
                <a href="profil.php" title="Edit Profil Akun" style="font-size:0.88rem; color:#0f766e; font-weight:700; background:#f0fdfa; padding:0.45rem 0.85rem; border-radius:8px; border:1px solid #99f6e4;">
                    👤 <?= htmlspecialchars($_SESSION['nama']) ?> ✏️
                </a>
                <a href="logout.php" class="btn btn-outline">Keluar</a>
            <?php else: ?>
                <button type="button" onclick="bukaModalAuth('login')" class="btn btn-outline">Masuk / Daftar</button>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- POPUP MODAL LOGIN & DAFTAR -->
<div id="authModal" class="modal-overlay <?= $open_modal ? 'active' : '' ?>">
    <div class="modal-box">
        <button type="button" class="modal-close" onclick="tutupModalAuth()">&times;</button>
        <h2 style="font-size:1.35rem; color:#0f172a;">🎓 Akun ThriftKampus</h2>
        
        <p id="modalPesan" style="font-size:0.88rem; color:#0f766e; background:#f0fdfa; padding:0.6rem 0.8rem; border-radius:8px; margin-top:0.6rem; border:1px solid #99f6e4; <?= $auth_error ? '' : 'display:none;' ?>">
            <?= htmlspecialchars($auth_error) ?>
        </p>

        <div class="modal-tabs">
            <button type="button" id="tabLogin" class="modal-tab <?= $open_modal != 'register' ? 'active' : '' ?>" onclick="gantiTabAuth('login')">Masuk</button>
            <button type="button" id="tabRegister" class="modal-tab <?= $open_modal == 'register' ? 'active' : '' ?>" onclick="gantiTabAuth('register')">Daftar Akun</button>
        </div>

        <!-- FORM MASUK -->
        <form id="formLoginPopup" action="auth_proses.php" method="POST" style="<?= $open_modal == 'register' ? 'display:none;' : '' ?>">
            <input type="hidden" name="redirect_url" value="<?= htmlspecialchars($current_url) ?>">
            <div class="form-group">
                <label>Email Mahasiswa</label>
                <input type="email" name="email" class="form-control" placeholder="rizky@mahasiswa.ac.id" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login_popup" class="btn btn-primary" style="width:100%;">Masuk Sekarang</button>
            <p style="margin-top:0.8rem; font-size:0.85rem; text-align:center; color:#64748b;">
                Belum punya akun? <a href="#" onclick="gantiTabAuth('register'); return false;" style="color:#0d9488; font-weight:700;">Daftar di sini</a>
            </p>
        </form>

        <!-- FORM DAFTAR AKUN -->
        <form id="formRegisterPopup" action="auth_proses.php" method="POST" style="<?= $open_modal == 'register' ? '' : 'display:none;' ?>">
            <input type="hidden" name="redirect_url" value="<?= htmlspecialchars($current_url) ?>">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Christian Jonathan" required>
            </div>
            <div class="form-group">
                <label>Email Kampus / Pribadi</label>
                <input type="email" name="email" class="form-control" placeholder="nama@mahasiswa.ac.id" required>
            </div>
            <div class="form-group">
                <label>Fakultas dan Jurusan</label>
                <input type="text" name="kampus" class="form-control" placeholder="Contoh: Fakultas Teknik - Teknik Informatika" required>
            </div>
            <div class="form-group">
                <label>Nomor WhatsApp Aktif</label>
                <input type="text" name="no_wa" class="form-control" placeholder="Contoh: 081234567890" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
            <button type="submit" name="daftar_popup" class="btn btn-primary" style="width:100%;">Daftar & Masuk</button>
            <p style="margin-top:0.8rem; font-size:0.85rem; text-align:center; color:#64748b;">
                Sudah punya akun? <a href="#" onclick="gantiTabAuth('login'); return false;" style="color:#0d9488; font-weight:700;">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>

<script>
function bukaModalAuth(tab = 'login', pesan = '') {
    const modal = document.getElementById('authModal');
    const boxPesan = document.getElementById('modalPesan');
    modal.classList.add('active');
    gantiTabAuth(tab);

    if (pesan !== '') {
        boxPesan.textContent = pesan;
        boxPesan.style.display = 'block';
    } else if (boxPesan.textContent.trim() === '') {
        boxPesan.style.display = 'none';
    }
}

function tutupModalAuth() {
    document.getElementById('authModal').classList.remove('active');
}

function gantiTabAuth(tab) {
    const formLogin = document.getElementById('formLoginPopup');
    const formReg   = document.getElementById('formRegisterPopup');
    const tabLogin  = document.getElementById('tabLogin');
    const tabReg    = document.getElementById('tabRegister');

    if (tab === 'login') {
        formLogin.style.display = 'block';
        formReg.style.display = 'none';
        tabLogin.classList.add('active');
        tabReg.classList.remove('active');
    } else {
        formLogin.style.display = 'none';
        formReg.style.display = 'block';
        tabLogin.classList.remove('active');
        tabReg.classList.add('active');
    }
}

window.addEventListener('click', function(e) {
    const modal = document.getElementById('authModal');
    if (e.target === modal) {
        tutupModalAuth();
    }
});
</script>
