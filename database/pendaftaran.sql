-- ===================================================
-- DATABASE PORTAL PENDAFTARAN MAHASISWA BARU (PMB)
-- File: database/pendaftaran.sql
-- ===================================================

CREATE DATABASE IF NOT EXISTS `portal_pendaftaran` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portal_pendaftaran`;

-- ---------------------------------------------------
-- 1. Struktur Tabel `calon_mahasiswa`
-- ---------------------------------------------------
DROP TABLE IF EXISTS `calon_mahasiswa`;
CREATE TABLE `calon_mahasiswa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nomor_pendaftaran` VARCHAR(30) NOT NULL UNIQUE,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `nik` VARCHAR(20) NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
  `program_studi` VARCHAR(100) NOT NULL,
  `jalur_pendaftaran` VARCHAR(50) NOT NULL,
  `asal_sekolah` VARCHAR(150) NOT NULL,
  `status_pendaftaran` ENUM('Lulus Seleksi', 'Dalam Proses', 'Menunggu Pembayaran', 'Tidak Lulus') NOT NULL DEFAULT 'Dalam Proses',
  `tanggal_daftar` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- 2. Data Dummy `calon_mahasiswa`
-- ---------------------------------------------------
INSERT INTO `calon_mahasiswa` (`nomor_pendaftaran`, `nama_lengkap`, `nik`, `jenis_kelamin`, `program_studi`, `jalur_pendaftaran`, `asal_sekolah`, `status_pendaftaran`, `tanggal_daftar`) VALUES
('PMB-2026-001', 'Ahmad Rizky Pratama', '3201234567890001', 'Laki-laki', 'Teknik Informatika', 'Prestasi Akademik', 'SMA Negeri 1 Jakarta', 'Lulus Seleksi', '2026-01-10'),
('PMB-2026-002', 'Siti Nurhaliza', '3201234567890002', 'Perempuan', 'Sistem Informasi', 'Reguler Gelombang 1', 'SMA Negeri 3 Bandung', 'Lulus Seleksi', '2026-01-12'),
('PMB-2026-003', 'Budi Santoso', '3201234567890003', 'Laki-laki', 'Teknik Elektro', 'Reguler Gelombang 1', 'SMK Negeri 2 Surabaya', 'Menunggu Pembayaran', '2026-01-15'),
('PMB-2026-004', 'Dewi Lestari', '3201234567890004', 'Perempuan', 'Manajemen Bisnis', 'Prestasi Non-Akademik', 'SMA Negeri 5 Yogyakarta', 'Lulus Seleksi', '2026-01-18'),
('PMB-2026-005', 'Muhammad Fauzan', '3201234567890005', 'Laki-laki', 'Ilmu Komunikasi', 'Reguler Gelombang 1', 'SMA Negeri 8 Jakarta', 'Dalam Proses', '2026-01-20'),
('PMB-2026-006', 'Putri Ayu Wandira', '3201234567890006', 'Perempuan', 'Teknik Informatika', 'KIP-Kuliah', 'SMA Negeri 1 Semarang', 'Dalam Proses', '2026-01-22'),
('PMB-2026-007', 'Dimas Setiawan', '3201234567890007', 'Laki-laki', 'Akuntansi', 'Reguler Gelombang 1', 'SMA Negeri 2 Malang', 'Tidak Lulus', '2026-01-25'),
('PMB-2026-008', 'Anisa Rahmawati', '3201234567890008', 'Perempuan', 'Desain Komunikasi Visual', 'Prestasi Seni', 'SMK Negeri 4 Bandung', 'Lulus Seleksi', '2026-01-28');

-- ---------------------------------------------------
-- 3. Struktur Tabel `users` (Akun Login Petugas / Admin)
-- ---------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- 4. Data Dummy `users` (Default: admin / admin123)
-- Password hash menggunakan BCRYPT untuk string 'admin123'
-- ---------------------------------------------------
INSERT INTO `users` (`username`, `password`, `nama`, `role`) VALUES
('admin', '$2y$10$wE1KvhqHw8.s0g9B4K39s.4Qj7RqmzYt4F9sB.8xGg8v1c0/Vf6zG', 'Administrator PMB', 'admin'),
('panitia', '$2y$10$wE1KvhqHw8.s0g9B4K39s.4Qj7RqmzYt4F9sB.8xGg8v1c0/Vf6zG', 'Panitia Seleksi', 'panitia');
