-- LaporSekolah | Database setup untuk XAMPP / MariaDB
-- Database terpisah dari project lain: db_pengaduan_sekolah
CREATE DATABASE IF NOT EXISTS db_pengaduan_sekolah
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pengaduan_sekolah;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('Pelapor','Petugas','Admin') NOT NULL DEFAULT 'Pelapor'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_pengaduan VARCHAR(30) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  CONSTRAINT fk_complaints_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_complaints_category FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_complaints_status (status),
  INDEX idx_complaints_user (user_id),
  INDEX idx_complaints_date (tanggal)
) ENGINE=InnoDB;

-- Akun demo: password di bawah sudah di-hash dengan password_hash() PHP.
-- Username yang sudah ada tidak akan ditambahkan ulang.
INSERT INTO users (nama, username, password, role)
SELECT 'Administrator Demo', 'admin', '$2y$12$VlggfvolKh7epB1EmHnIruwjM5sykU0KuRsbf2Lv.BjdrnF69r25a', 'Admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO users (nama, username, password, role)
SELECT 'Petugas Demo', 'petugas1', '$2y$12$v9U5OGvoAFkOd8RtYKhEzO15Z1742PPzLBgZvvz/ihhsgSfFQQ3im', 'Petugas'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'petugas1');

INSERT INTO users (nama, username, password, role)
SELECT 'Pelapor Demo', 'pelapor1', '$2y$12$psEvq8Q5IUtpseD3mP1Ee.ncCN19DvOHh0MltJnUK60tTn1BzW2uu', 'Pelapor'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'pelapor1');

INSERT INTO categories (nama_kategori)
SELECT 'Kebersihan' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori = 'Kebersihan');
INSERT INTO categories (nama_kategori)
SELECT 'Sarana dan Prasarana' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori = 'Sarana dan Prasarana');
INSERT INTO categories (nama_kategori)
SELECT 'Pelayanan Sekolah' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori = 'Pelayanan Sekolah');
INSERT INTO categories (nama_kategori)
SELECT 'Keamanan dan Ketertiban' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori = 'Keamanan dan Ketertiban');

-- Verifikasi setelah impor:
-- SHOW TABLES;
-- SELECT id, nama, username, role FROM users;
-- SELECT * FROM categories;

-- Contoh laporan latihan agar dashboard akun demo dapat langsung dicoba.
INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status)
SELECT 'DEMO-LPS-001', u.id, c.id, 'Lampu ruang kelas perlu diperiksa',
       'Lampu di salah satu ruang kelas tidak menyala dengan baik. Mohon diperiksa saat jadwal pemeliharaan.',
       NOW(), 'Baru'
FROM users u JOIN categories c ON c.nama_kategori = 'Sarana dan Prasarana'
WHERE u.username = 'pelapor1'
  AND NOT EXISTS (SELECT 1 FROM complaints WHERE nomor_pengaduan = 'DEMO-LPS-001')
LIMIT 1;

INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status)
SELECT 'DEMO-LPS-002', u.id, c.id, 'Area taman perlu dibersihkan',
       'Beberapa bagian taman sekolah perlu dibersihkan agar tetap nyaman digunakan.',
       NOW() - INTERVAL 1 DAY, 'Diproses'
FROM users u JOIN categories c ON c.nama_kategori = 'Kebersihan'
WHERE u.username = 'pelapor1'
  AND NOT EXISTS (SELECT 1 FROM complaints WHERE nomor_pengaduan = 'DEMO-LPS-002')
LIMIT 1;

-- Samakan password akun demo bila username tersebut sudah pernah dibuat pada sesi latihan ini.
UPDATE users SET nama = 'Administrator Demo', password = '$2y$12$VlggfvolKh7epB1EmHnIruwjM5sykU0KuRsbf2Lv.BjdrnF69r25a', role = 'Admin' WHERE username = 'admin';
UPDATE users SET nama = 'Petugas Demo', password = '$2y$12$v9U5OGvoAFkOd8RtYKhEzO15Z1742PPzLBgZvvz/ihhsgSfFQQ3im', role = 'Petugas' WHERE username = 'petugas1';
UPDATE users SET nama = 'Pelapor Demo', password = '$2y$12$psEvq8Q5IUtpseD3mP1Ee.ncCN19DvOHh0MltJnUK60tTn1BzW2uu', role = 'Pelapor' WHERE username = 'pelapor1';
