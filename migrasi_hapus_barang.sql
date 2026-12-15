USE db_thrift_kampus;

-- Tambah kolom pemilik barang
ALTER TABLE produk ADD COLUMN user_id INT NULL AFTER id;
ALTER TABLE produk ADD CONSTRAINT fk_produk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Hubungkan barang lama ke penjualnya berdasarkan nama + nomor WA
UPDATE produk p JOIN users u ON u.nama = p.nama_penjual AND u.no_wa = p.no_wa
SET p.user_id = u.id WHERE p.user_id IS NULL;
