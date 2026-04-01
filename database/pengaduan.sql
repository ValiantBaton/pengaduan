-- =====================================================
-- DATABASE SCHEMA: SISTEM PENGADUAN SARANA SEKOLAH
-- =====================================================
-- Nama Database: pengaduan_sekolah
-- Tahun Pelajaran: 2025/2026
-- Deskripsi: Database untuk aplikasi pengaduan sarana sekolah
-- =====================================================

-- Buat database
CREATE DATABASE IF NOT EXISTS pengaduan_sekolah;
USE pengaduan_sekolah;

-- =====================================================
-- TABEL 1: ADMIN
-- =====================================================
-- Deskripsi: Menyimpan data administrator/pengguna yang dapat login
-- Relasi: FK ke tabel feedback dan pengaduan
-- =====================================================

CREATE TABLE IF NOT EXISTS admin (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL COMMENT 'Password di-hash dengan password_hash()',
    nama_admin VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL 1B: SISWA
-- =====================================================
-- Deskripsi: Menyimpan data siswa (NISN, nama, kelas)
-- Relasi: Digunakan untuk lookup data saat pengaduan diajukan
-- =====================================================

CREATE TABLE IF NOT EXISTS siswa (
    id_siswa INT PRIMARY KEY AUTO_INCREMENT,
    nisn VARCHAR(20) UNIQUE NOT NULL,
    nama_siswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_nisn (nisn),
    INDEX idx_nama (nama_siswa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL 2: PENGADUAN
-- =====================================================
-- Deskripsi: Menyimpan data pengaduan/aspirasi yang diajukan siswa
-- Relasi: FK ke tabel admin (id_admin), menjadi PK di tabel feedback
-- =====================================================

CREATE TABLE IF NOT EXISTS pengaduan (
    id_pengaduan INT PRIMARY KEY AUTO_INCREMENT,
    no_pengaduan VARCHAR(20) UNIQUE NOT NULL COMMENT 'Format: ADU-YYYYMMDD-XXXX',
    nisn VARCHAR(20) NOT NULL COMMENT 'NISN siswa yang mengajukan pengaduan',
    nama_siswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL COMMENT 'Contoh: XII RPL 1, X TKJ 2',
    kategori VARCHAR(50) NOT NULL COMMENT 'Ruang Kelas, Lab, Toilet, Kantin, Parkir, Lainnya',
    deskripsi TEXT NOT NULL,
    status ENUM('Baru', 'Diproses', 'Selesai') DEFAULT 'Baru',
    tanggal_pengaduan DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_diproses DATETIME DEFAULT NULL,
    tanggal_selesai DATETIME DEFAULT NULL,
    id_admin INT DEFAULT NULL,
    
    FOREIGN KEY (nisn) REFERENCES siswa(nisn) ON DELETE RESTRICT,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_pengaduan),
    INDEX idx_kategori (kategori),
    INDEX idx_nama_siswa (nama_siswa),
    INDEX idx_nisn (nisn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL 3: FEEDBACK
-- =====================================================
-- Deskripsi: Menyimpan feedback/respons admin terhadap pengaduan
-- Relasi: FK ke pengaduan (id_pengaduan), FK ke admin (id_admin)
-- =====================================================

CREATE TABLE IF NOT EXISTS feedback (
    id_feedback INT PRIMARY KEY AUTO_INCREMENT,
    id_pengaduan INT NOT NULL,
    id_admin INT NOT NULL,
    deskripsi_tindakan TEXT NOT NULL,
    estimasi_selesai DATE DEFAULT NULL,
    catatan_progress TEXT DEFAULT NULL,
    tanggal_feedback DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_pengaduan) REFERENCES pengaduan(id_pengaduan) ON DELETE CASCADE,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE RESTRICT,
    INDEX idx_pengaduan (id_pengaduan),
    INDEX idx_admin (id_admin),
    INDEX idx_tanggal (tanggal_feedback)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DATA DUMMY (UNTUK TESTING)
-- =====================================================

-- Insert admin (password: admin123)
INSERT INTO admin (username, password, nama_admin, email) VALUES
('admin_sekolah', '$2y$10$F5sBj1p.nKEm6qI.yGiUUeEJMl0ZNPVh5qKvFGJaZ5qxVgZr1.3ey', 'Budi Santoso', 'admin@sekolah.sch.id'),
('admin2', '$2y$10$F5sBj1p.nKEm6qI.yGiUUeEJMl0ZNPVh5qKvFGJaZ5qxVgZr1.3ey', 'Siti Nurhaliza', 'admin2@sekolah.sch.id');

-- Insert siswa
INSERT INTO siswa (nisn, nama_siswa, kelas) VALUES
('20241001', 'Ahmad Rizki', 'XII RPL 1'),
('20241002', 'Siti Aminah', 'XI TKJ 2'),
('20241003', 'Rina Wijaya', 'X AKL 1'),
('20241004', 'Roni Hardianto', 'XII RPL 2'),
('20241005', 'Dwi Putri', 'XI TKJ 1');

-- Insert pengaduan dummy
INSERT INTO pengaduan (no_pengaduan, nisn, nama_siswa, kelas, kategori, deskripsi, status, id_admin) VALUES
('ADU-20260128-0001', '20241001', 'Ahmad Rizki', 'XII RPL 1', 'Lab', 'AC ruang lab komputer rusak, suhu sangat panas', 'Baru', NULL),
('ADU-20260127-0002', '20241002', 'Siti Aminah', 'XI TKJ 2', 'Toilet', 'Toilet rusak, air tidak keluar', 'Diproses', 1),
('ADU-20260126-0003', '20241003', 'Rina Wijaya', 'X AKL 1', 'Ruang Kelas', 'Lampu kelas mati beberapa', 'Selesai', 1),
('ADU-20260125-0004', '20241004', 'Roni Hardianto', 'XII RPL 2', 'Parkir', 'Area parkir becek, perlu perbaikan', 'Baru', NULL),
('ADU-20260124-0005', '20241005', 'Dwi Putri', 'XI TKJ 1', 'Kantin', 'Meja kantin rusak banyak', 'Diproses', 2);

-- Insert feedback dummy
INSERT INTO feedback (id_pengaduan, id_admin, deskripsi_tindakan, estimasi_selesai, catatan_progress) VALUES
(2, 1, 'Teknisi akan dipanggil untuk perbaikan', '2026-02-01', 'Menunggu jadwal teknisi'),
(3, 1, 'Lampu sudah diganti', '2026-01-26', 'Perbaikan selesai'),
(5, 2, 'Meja akan diperbaiki minggu depan', '2026-02-05', 'Dalam proses perbaikan');

-- =====================================================
-- VIEW (Optional - untuk memudahkan query reporting)
-- =====================================================

-- View: Pengaduan dengan info Admin
CREATE VIEW IF NOT EXISTS v_pengaduan_detail AS
SELECT 
    p.id_pengaduan,
    p.no_pengaduan,
    p.nama_siswa,
    p.kelas,
    p.kategori,
    p.deskripsi,
    p.status,
    p.tanggal_pengaduan,
    p.tanggal_diproses,
    p.tanggal_selesai,
    a.nama_admin,
    a.email
FROM pengaduan p
LEFT JOIN admin a ON p.id_admin = a.id_admin;

-- =====================================================
-- END OF DATABASE SCHEMA
-- =====================================================
-- Catatan:
-- 1. Password admin di-hash menggunakan password_hash() PHP
--    Password: admin123 (sudah di-hash)
-- 2. COLLATE utf8mb4_unicode_ci untuk support karakter Indonesia
-- 3. ENGINE InnoDB untuk support Foreign Key
-- 4. Indexes dibuat untuk performa query filter
-- =====================================================
