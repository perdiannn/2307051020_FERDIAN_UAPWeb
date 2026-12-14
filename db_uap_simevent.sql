-- ============================================================================
-- File        : database.sql
-- Deskripsi   : Struktur dan data awal database db_uap_simevent untuk
--               aplikasi SIM-EVENT (Sistem Manajemen Event & Pendaftaran Peserta)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_uap_simevent`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_uap_simevent`;

-- ----------------------------------------------------------------------------
-- Tabel users: menyimpan data akun panitia yang berhak mengelola sistem
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel peserta_event: menyimpan data pendaftaran peserta seminar & workshop
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `peserta_event` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kode_tiket` VARCHAR(20) NOT NULL,
  `nama_peserta` VARCHAR(100) NOT NULL,
  `instansi` VARCHAR(100) NOT NULL,
  `jumlah_tiket` INT NOT NULL,
  `jenis_peserta` VARCHAR(30) NOT NULL,
  `fasilitas` VARCHAR(150) NOT NULL,
  `tanggal_daftar` DATE NOT NULL,
  `jam_sesi` TIME NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Data awal contoh peserta_event (opsional untuk pengujian fitur Read/Search/Filter)
-- ----------------------------------------------------------------------------
INSERT INTO `peserta_event`
  (`kode_tiket`, `nama_peserta`, `instansi`, `jumlah_tiket`, `jenis_peserta`, `fasilitas`, `tanggal_daftar`, `jam_sesi`)
VALUES
  ('EVT-VIP-01', 'Ferdian', 'Universitas Lampung', 1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-16', '08:30:00'),
  ('EVT-REG-02', 'Zara', 'Institut Teknologi Sumatera', 2, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop', '2026-12-17', '09:00:00'),
  ('EVT-UMM-03', 'Vahry', 'Universitas Teknokrat Indonesia', 1, 'Umum', 'Sertifikat Cetak, Makan Siang', '2026-12-17', '13:00:00'),
  ('EVT-VIP-04', 'Radit', 'Institut Informatika dan Bisnis Darmajaya', 3, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-15', '08:00:00');
