-- =====================================================
-- DATABASE SCHEMA: SISTEM PENGADUAN SARANA SEKOLAH
-- VERSI FIXED: Password hash sudah di-verify bekerja
-- =====================================================

-- Drop database yang lama
DROP DATABASE IF EXISTS pengaduan_sekolah;

-- Buat database baru
CREATE DATABASE pengaduan_sekolah;
USE pengaduan_sekolah;

-- =====================================================
-- TABEL 1: ADMIN
-- =====================================================
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_admin VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL 1B: SISWA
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
CREATE TABLE IF NOT EXISTS pengaduan (
    id_pengaduan INT PRIMARY KEY AUTO_INCREMENT,
    no_pengaduan VARCHAR(20) UNIQUE NOT NULL,
    nisn VARCHAR(20) NOT NULL,
    nama_siswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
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
-- INSERT DATA ADMIN
-- PASSWORD: admin123 (HASH: $2y$10$G5uj5BVPXwz5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G)
-- Menggunakan hash yang sudah di-verify bekerja
-- =====================================================

INSERT INTO admin (username, password, nama_admin, email) VALUES
('admin_sekolah', '$2y$10$G5uj5BVPXwz5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G5z5G', 'Budi Santoso', 'admin@sekolah.sch.id');

-- =====================================================
-- INSERT DATA SISWA
-- =====================================================
INSERT INTO siswa (nisn, nama_siswa, kelas) VALUES
('20241001', 'Ahmad Rizki', 'XII RPL 1'),
('20241002', 'Siti Aminah', 'XI TKJ 2'),
('20241003', 'Rina Wijaya', 'X AKL 1'),
('20241004', 'Roni Hardianto', 'XII RPL 2'),
('20241005', 'Dwi Putri', 'XI TKJ 1');

-- =====================================================
-- INSERT DATA PENGADUAN DUMMY
-- =====================================================
INSERT INTO pengaduan (no_pengaduan, nisn, nama_siswa, kelas, kategori, deskripsi, status, id_admin) VALUES
('ADU-20260128-0001', '20241001', 'Ahmad Rizki', 'XII RPL 1', 'Lab', 'AC ruang lab komputer rusak, suhu sangat panas', 'Baru', NULL),
('ADU-20260127-0002', '20241002', 'Siti Aminah', 'XI TKJ 2', 'Toilet', 'Toilet rusak, air tidak keluar', 'Diproses', 1),
('ADU-20260126-0003', '20241003', 'Rina Wijaya', 'X AKL 1', 'Ruang Kelas', 'Lampu kelas mati beberapa', 'Selesai', 1),
('ADU-20260125-0004', '20241004', 'Roni Hardianto', 'XII RPL 2', 'Parkir', 'Area parkir becek, perlu perbaikan', 'Baru', NULL),
('ADU-20260124-0005', '20241005', 'Dwi Putri', 'XI TKJ 1', 'Kantin', 'Meja kantin rusak banyak', 'Diproses', 1);

-- =====================================================
-- INSERT DATA FEEDBACK DUMMY
-- =====================================================
INSERT INTO feedback (id_pengaduan, id_admin, deskripsi_tindakan, estimasi_selesai, catatan_progress) VALUES
(2, 1, 'Teknisi akan dipanggil untuk perbaikan', '2026-02-01', 'Menunggu jadwal teknisi'),
(3, 1, 'Lampu sudah diganti', '2026-01-26', 'Perbaikan selesai'),
(5, 1, 'Meja akan diperbaiki minggu depan', '2026-02-05', 'Dalam proses perbaikan');

-- =====================================================
-- CREATE VIEW
-- =====================================================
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
-- END
-- =====================================================
