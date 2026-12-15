CREATE DATABASE IF NOT EXISTS db_thrift_kampus;
USE db_thrift_kampus;

-- Tabel Pengguna
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    kampus VARCHAR(100) NOT NULL,
    no_wa VARCHAR(20) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    nama_barang VARCHAR(150) NOT NULL,
    kategori ENUM('Buku', 'Elektronik', 'Fashion', 'Peralatan Kos', 'Lainnya') NOT NULL,
    harga INT NOT NULL,
    kondisi ENUM('Baru', 'Bekas 90%', 'Bekas 70%') NOT NULL,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255) NOT NULL,
    nama_penjual VARCHAR(100) NOT NULL,
    no_wa VARCHAR(20) NOT NULL,
    kampus VARCHAR(100) NOT NULL,
    rating DECIMAL(2,1) DEFAULT 5.0,
    jumlah_ulasan INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Wishlist / Keranjang
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Tabel Rating / Ulasan Penjual
CREATE TABLE ulasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    nama_pembeli VARCHAR(100) NOT NULL,
    bintang INT NOT NULL,
    komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Akun Dummy untuk Demo (Email: rizky@mahasiswa.ac.id | Password: 123456)
INSERT INTO users (nama, email, password, kampus, no_wa) VALUES
('Rizky Pratama', 'rizky@mahasiswa.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fakultas Teknik - Teknik Informatika', '6281234567890');

-- Akun ADMIN (Email: admin@thriftkampus.id | Password: admin123)
INSERT INTO users (nama, email, password, kampus, no_wa, role) VALUES
('Admin ThriftKampus', 'admin@thriftkampus.id', '$2y$10$7hIXBqurBk.kj8NG3MdcmepNxKOZoqoEaWypND4ZOoXABnxdpwxia', 'Admin Pusat', '6280000000000', 'admin');

-- 12 Data Produk Dummy Realistis Mahasiswa Indonesia
INSERT INTO produk (nama_barang, kategori, harga, kondisi, deskripsi, foto, nama_penjual, no_wa, kampus, rating, jumlah_ulasan) VALUES
('Buku Algoritma & Pemrograman (Rinaldi Munir)', 'Buku', 45000, 'Bekas 90%', 'Buku wajib semester 1-2 Teknik Informatika. Kondisi masih mulus, tidak ada halaman robek, hanya stabilo tipis di bab 1-3. Siap COD di gerbang kampus.', 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=600', 'Dimas Anggara', '6281234567801', 'Fakultas Teknik - Teknik Informatika', 4.9, 12),
('Laptop Second Lenovo ThinkPad X260 Core i5', 'Elektronik', 2500000, 'Bekas 90%', 'RAM 8GB, SSD 256GB. Cocok banget buat ngoding, skripsi, dan desain ringan. Baterai tahan 3-4 jam. Kelengkapan unit + charger ori. Dijual karena baru upgrade.', 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600', 'Fajar Nugroho', '6281234567802', 'Fakultas Teknik - Teknik Elektro', 5.0, 8),
('Jaket Almamater Ukuran L (Bahan Tebal)', 'Fashion', 80000, 'Bekas 90%', 'Baru dipakai 3 kali waktu ospek dan acara himpunan. Sudah laundry wangi, warna tidak pudar, kancing lengkap.', 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600', 'Siti Nurhaliza', '6281234567803', 'Fakultas Ekonomi - Manajemen', 4.8, 5),
('Kipas Angin Berdiri Cosmos 16 Inch', 'Peralatan Kos', 60000, 'Bekas 70%', 'Angin masih kencang nomor 1-3 normal semua. Minus lecet pemakaian wajar dan tombol swing agak seret. Dijual karena mau pindahan kos pulang kampung.', 'https://images.unsplash.com/photo-1618941716939-553df3c6c278?w=600', 'Budi Santoso', '6281234567804', 'Fakultas Teknik - Teknik Informatika', 4.7, 9),
('Kalkulator Scientific Casio fx-991EX ClassWiz', 'Elektronik', 165000, 'Bekas 90%', 'Sangat membantu untuk mata kuliah Kalkulus, Fisika Dasar, dan Statistika. Layar jernih, tombol empuk, tutup masih ada.', 'https://images.unsplash.com/photo-1574607383476-f517f260d30b?w=600', 'Nadia Putri', '6281234567805', 'Fakultas Hukum - Ilmu Hukum', 5.0, 15),
('Meja Lipat Belajar Kayu Portable', 'Peralatan Kos', 35000, 'Bekas 90%', 'Ada slot tempat taruh HP/tablet dan cup holder minuman. Kaki karet anti slip masih lengkap. Ringan dibawa naik motor.', 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=600', 'Andi Wijaya', '6281234567806', 'Fakultas Ilmu Komputer - Sistem Informasi', 4.8, 7),
('Kemeja Putih & Celana Bahan Hitam Sidang Skripsi', 'Fashion', 95000, 'Bekas 90%', 'Satu set pakaian sidang/magang pria ukuran L. Bahan adem tidak mudah kusut, cuma dipakai 1x pas sidang akhir.', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=600', 'Reza Mahendra', '6281234567807', 'Fakultas Teknik - Teknik Elektro', 4.9, 6),
('Rice Cooker Mini Miyako 0.6 Liter', 'Peralatan Kos', 85000, 'Bekas 90%', 'Pas banget buat anak kos 1-2 orang, hemat listrik cuma 300 watt. Panci teflon tidak lengket, bonus centong nasi.', 'https://images.unsplash.com/photo-1585515320310-259814833e62?w=600', 'Ayu Lestari', '6281234567808', 'Fakultas Ekonomi - Manajemen', 4.9, 11),
('Modul & Buku Kalkulus Purcell Edisi 9 Jilid 1', 'Buku', 55000, 'Bekas 70%', 'Buku pegangan wajib anak teknik & MIPA. Cover sedikit terlipat tapi isi lengkap dan jelas terbaca.', 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=600', 'Kevin Pratama', '6281234567809', 'Fakultas Hukum - Ilmu Hukum', 4.6, 4),
('Mouse Wireless Logitech M331 Silent Click', 'Elektronik', 110000, 'Baru', 'Hadiah lomba kampus belum pernah dipakai, segel dus masih utuh. Klik senyap cocok buat nugas di perpustakaan atau kafe.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600', 'Tari Maharani', '6281234567810', 'Fakultas Ilmu Komputer - Sistem Informasi', 5.0, 14),
('Rak Sepatu Susun 4 Tingkat Portable', 'Peralatan Kos', 30000, 'Bekas 90%', 'Bisa dibongkar pasang jadi gampang dibawa pindahan kos. Muat sampai 8 pasang sepatu/sandal.', 'https://images.unsplash.com/photo-1595341888016-a392ef81b7de?w=600', 'Hendra Kusuma', '6281234567811', 'Fakultas Teknik - Teknik Informatika', 4.7, 3),
('Tas Ransel Laptop Eiger 22L Anti Air', 'Lainnya', 190000, 'Bekas 90%', 'Muat laptop 15.6 inch, busa punggung tebal, resleting YKK lancar semua. Bonus raincover asli.', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600', 'Gilang Ramadhan', '6281234567812', 'Fakultas Teknik - Teknik Elektro', 4.9, 10);
