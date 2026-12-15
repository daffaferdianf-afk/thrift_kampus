USE db_thrift_kampus;

-- Ubah data lama (nama universitas) menjadi Fakultas dan Jurusan.
-- Kolom tetap bernama 'kampus' di database, hanya tampilan yang berubah.
UPDATE users SET kampus='Fakultas Teknik - Teknik Informatika' WHERE kampus='Universitas Pamulang';
UPDATE users SET kampus='Fakultas Teknik - Teknik Elektro' WHERE kampus='Politeknik Negeri Jakarta';
UPDATE users SET kampus='Fakultas Ekonomi - Manajemen' WHERE kampus='Universitas Bekasi';
UPDATE users SET kampus='Fakultas Hukum - Ilmu Hukum' WHERE kampus='Universitas Indonesia';
UPDATE users SET kampus='Fakultas Ilmu Komputer - Sistem Informasi' WHERE kampus='Universitas Bina Nusantara';
UPDATE users SET kampus='Admin Pusat' WHERE kampus='ThriftKampus Pusat';
UPDATE produk SET kampus='Fakultas Teknik - Teknik Informatika' WHERE kampus='Universitas Pamulang';
UPDATE produk SET kampus='Fakultas Teknik - Teknik Elektro' WHERE kampus='Politeknik Negeri Jakarta';
UPDATE produk SET kampus='Fakultas Ekonomi - Manajemen' WHERE kampus='Universitas Bekasi';
UPDATE produk SET kampus='Fakultas Hukum - Ilmu Hukum' WHERE kampus='Universitas Indonesia';
UPDATE produk SET kampus='Fakultas Ilmu Komputer - Sistem Informasi' WHERE kampus='Universitas Bina Nusantara';
UPDATE produk SET kampus='Admin Pusat' WHERE kampus='ThriftKampus Pusat';

-- Akun asli yang sudah mendaftar: ubah manual lewat menu Edit Profil di website.
