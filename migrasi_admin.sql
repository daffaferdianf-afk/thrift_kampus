USE db_thrift_kampus;

-- 1. Tambah kolom role
ALTER TABLE users ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user';

-- 2. Buat akun admin (Email: admin@thriftkampus.id | Password: admin123)
INSERT INTO users (nama, email, password, kampus, no_wa, role) VALUES
('Admin ThriftKampus', 'admin@thriftkampus.id', '$2y$10$7hIXBqurBk.kj8NG3MdcmepNxKOZoqoEaWypND4ZOoXABnxdpwxia', 'ThriftKampus Pusat', '6280000000000', 'admin');
