-- E-Agenda SMK Inovasi Mandiri — DATA DUMMY untuk pengujian
-- Semua akun berpassword: test1234
-- (turunan dari phpMyAdmin SQL Dump)
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2026 at 07:29 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `db_agenda_sekolah` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_agenda_sekolah`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `agenda`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `guru`;
DROP TABLE IF EXISTS `jadwal_pelajaran`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `kehadiran_guru`;
DROP TABLE IF EXISTS `kelas`;
DROP TABLE IF EXISTS `ketidakhadiran_guru`;
DROP TABLE IF EXISTS `konfirmasi_agenda`;
DROP TABLE IF EXISTS `kurikulum`;
DROP TABLE IF EXISTS `lampiran_agenda`;
DROP TABLE IF EXISTS `login_logs`;
DROP TABLE IF EXISTS `log_aktivitas`;
DROP TABLE IF EXISTS `mata_pelajaran`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `pengguna`;
DROP TABLE IF EXISTS `pengguna_peran`;
DROP TABLE IF EXISTS `penugasan_perwakilan_kelas`;
DROP TABLE IF EXISTS `peran`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `presensi_siswa`;
DROP TABLE IF EXISTS `riwayat_impor_ekspor`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `staf`;
DROP TABLE IF EXISTS `tahun_ajaran`;
DROP TABLE IF EXISTS `token_reset_password`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `otp_reset_password`;


--
-- Database: `db_agenda_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `agenda`
--

CREATE TABLE `agenda` (
  `id_agenda` bigint UNSIGNED NOT NULL,
  `id_jadwal` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `id_guru_pengisi` bigint UNSIGNED NOT NULL,
  `jenis_materi` enum('Teori','Praktik','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Teori',
  `materi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Draf','Sudah Diisi','Perlu Perbaikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sudah Diisi',
  `catatan_perbaikan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--


-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` bigint UNSIGNED NOT NULL,
  `id_pengguna` bigint UNSIGNED DEFAULT NULL,
  `nip` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_guru` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--


-- --------------------------------------------------------

--
-- Table structure for table `jadwal_pelajaran`
--

CREATE TABLE `jadwal_pelajaran` (
  `id_jadwal` bigint UNSIGNED NOT NULL,
  `id_tahun_ajaran` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `id_mapel` bigint UNSIGNED NOT NULL,
  `id_guru` bigint UNSIGNED NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_ke_mulai` tinyint UNSIGNED NOT NULL,
  `jam_ke_selesai` tinyint UNSIGNED NOT NULL,
  `waktu_mulai` time DEFAULT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `berlaku_mulai` date NOT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran_guru`
--

CREATE TABLE `kehadiran_guru` (
  `id_kehadiran` bigint UNSIGNED NOT NULL,
  `id_jadwal` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `id_guru_terjadwal` bigint UNSIGNED NOT NULL,
  `id_guru_aktual` bigint UNSIGNED DEFAULT NULL,
  `status` enum('Hadir','Izin','Sakit','Dinas/Tugas','Tidak Hadir') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `dicatat_oleh` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` bigint UNSIGNED NOT NULL,
  `kode_kelas` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--


-- --------------------------------------------------------

--
-- Table structure for table `ketidakhadiran_guru`
--

CREATE TABLE `ketidakhadiran_guru` (
  `id_ketidakhadiran` bigint UNSIGNED NOT NULL,
  `id_guru` bigint UNSIGNED NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `waktu_mulai` time DEFAULT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `jenis` enum('Izin','Sakit','Dinas/Tugas') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bukti_berkas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dicatat_oleh` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `konfirmasi_agenda`
--

CREATE TABLE `konfirmasi_agenda` (
  `id_konfirmasi` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `id_pengguna` bigint UNSIGNED NOT NULL,
  `status` enum('Dikonfirmasi','Perlu Perbaikan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `waktu_konfirmasi` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kurikulum`
--

CREATE TABLE `kurikulum` (
  `id_kurikulum` bigint UNSIGNED NOT NULL,
  `kode_kurikulum` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kurikulum` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kurikulum`
--


-- --------------------------------------------------------

--
-- Table structure for table `lampiran_agenda`
--

CREATE TABLE `lampiran_agenda` (
  `id_lampiran` bigint UNSIGNED NOT NULL,
  `id_agenda` bigint UNSIGNED NOT NULL,
  `nama_berkas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path_berkas` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran_byte` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `id_pengguna` bigint UNSIGNED DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_logs`
--


-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` bigint UNSIGNED NOT NULL,
  `id_pengguna` bigint UNSIGNED DEFAULT NULL,
  `modul` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tabel_terkait` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_data_terkait` bigint UNSIGNED DEFAULT NULL,
  `data_lama` longtext COLLATE utf8mb4_unicode_ci,
  `data_baru` longtext COLLATE utf8mb4_unicode_ci,
  `alasan` text COLLATE utf8mb4_unicode_ci,
  `alamat_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_aktivitas`
--


-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id_mapel` bigint UNSIGNED NOT NULL,
  `id_kurikulum` bigint UNSIGNED DEFAULT NULL,
  `kode_mapel` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mapel` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_pelajaran`
--


-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--


-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna`
--


-- --------------------------------------------------------

--
-- Table structure for table `pengguna_peran`
--

CREATE TABLE `pengguna_peran` (
  `id_pengguna` bigint UNSIGNED NOT NULL,
  `id_peran` smallint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna_peran`
--


-- --------------------------------------------------------

--
-- Table structure for table `penugasan_perwakilan_kelas`
--

CREATE TABLE `penugasan_perwakilan_kelas` (
  `id_penugasan` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `berlaku_mulai` date NOT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `peran`
--

CREATE TABLE `peran` (
  `id_peran` smallint UNSIGNED NOT NULL,
  `nama_peran` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peran`
--


-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--


-- --------------------------------------------------------

--
-- Table structure for table `presensi_siswa`
--

CREATE TABLE `presensi_siswa` (
  `id_presensi` bigint UNSIGNED NOT NULL,
  `id_agenda` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `status` enum('Hadir','Sakit','Izin','Alpa','Dispen') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Hadir',
  `keterangan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_impor_ekspor`
--

CREATE TABLE `riwayat_impor_ekspor` (
  `id_riwayat` bigint UNSIGNED NOT NULL,
  `id_pengguna` bigint UNSIGNED DEFAULT NULL,
  `jenis_aksi` enum('Impor','Ekspor') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_modul` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `format_berkas` enum('xlsx','csv','pdf') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_berkas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_data` int UNSIGNED DEFAULT NULL,
  `status` enum('Berhasil','Sebagian','Gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Berhasil',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_impor_ekspor`
--


-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--


-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` bigint UNSIGNED NOT NULL,
  `id_pengguna` bigint UNSIGNED DEFAULT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `nis` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nisn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_siswa` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--


-- --------------------------------------------------------

--
-- Table structure for table `staf`
--

CREATE TABLE `staf` (
  `id_staf` bigint UNSIGNED NOT NULL,
  `id_pengguna` bigint UNSIGNED DEFAULT NULL,
  `nomor_identitas` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_staf` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id_tahun_ajaran` bigint UNSIGNED NOT NULL,
  `nama_tahun_ajaran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` enum('Ganjil','Genap') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `tahun_ajaran`
--


-- --------------------------------------------------------

--
-- Table structure for table `token_reset_password`
--

CREATE TABLE `token_reset_password` (
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id_agenda`),
  ADD UNIQUE KEY `uq_agenda_jadwal_tanggal` (`id_jadwal`,`tanggal`),
  ADD KEY `idx_agenda_tanggal_status` (`tanggal`,`status`),
  ADD KEY `idx_agenda_pengisi` (`id_guru_pengisi`,`tanggal`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `jadwal_pelajaran`
--
ALTER TABLE `jadwal_pelajaran`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `idx_jadwal_kelas` (`id_kelas`,`hari`,`status_aktif`),
  ADD KEY `idx_jadwal_guru` (`id_guru`,`hari`,`status_aktif`),
  ADD KEY `idx_jadwal_periode` (`berlaku_mulai`,`berlaku_sampai`),
  ADD KEY `fk_jadwal_tahun` (`id_tahun_ajaran`),
  ADD KEY `fk_jadwal_mapel` (`id_mapel`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kehadiran_guru`
--
ALTER TABLE `kehadiran_guru`
  ADD PRIMARY KEY (`id_kehadiran`),
  ADD UNIQUE KEY `uq_kehadiran_sesi` (`id_jadwal`,`tanggal`),
  ADD KEY `idx_kehadiran_guru_tanggal` (`id_guru_terjadwal`,`tanggal`,`status`),
  ADD KEY `fk_kehadiran_aktual` (`id_guru_aktual`),
  ADD KEY `fk_kehadiran_pencatat` (`dicatat_oleh`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD UNIQUE KEY `kode_kelas` (`kode_kelas`);

--
-- Indexes for table `ketidakhadiran_guru`
--
ALTER TABLE `ketidakhadiran_guru`
  ADD PRIMARY KEY (`id_ketidakhadiran`),
  ADD KEY `idx_ketidakhadiran_guru_tanggal` (`id_guru`,`tanggal_mulai`,`tanggal_selesai`),
  ADD KEY `fk_ketidakhadiran_pencatat` (`dicatat_oleh`);

--
-- Indexes for table `konfirmasi_agenda`
--
ALTER TABLE `konfirmasi_agenda`
  ADD PRIMARY KEY (`id_konfirmasi`),
  ADD UNIQUE KEY `uq_konfirmasi_kelas_tanggal` (`id_kelas`,`tanggal`),
  ADD KEY `fk_konfirmasi_pengguna` (`id_pengguna`);

--
-- Indexes for table `kurikulum`
--
ALTER TABLE `kurikulum`
  ADD PRIMARY KEY (`id_kurikulum`),
  ADD UNIQUE KEY `kode_kurikulum` (`kode_kurikulum`);

--
-- Indexes for table `lampiran_agenda`
--
ALTER TABLE `lampiran_agenda`
  ADD PRIMARY KEY (`id_lampiran`),
  ADD KEY `fk_lampiran_agenda` (`id_agenda`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_logs_id_pengguna_created_at_index` (`id_pengguna`,`created_at`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `idx_log_pengguna_waktu` (`id_pengguna`,`created_at`),
  ADD KEY `idx_log_data` (`tabel_terkait`,`id_data_terkait`);

--
-- Indexes for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id_mapel`),
  ADD UNIQUE KEY `kode_mapel` (`kode_mapel`),
  ADD KEY `fk_mapel_kurikulum` (`id_kurikulum`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pengguna_peran`
--
ALTER TABLE `pengguna_peran`
  ADD PRIMARY KEY (`id_pengguna`,`id_peran`),
  ADD KEY `fk_pengguna_peran_role` (`id_peran`);

--
-- Indexes for table `penugasan_perwakilan_kelas`
--
ALTER TABLE `penugasan_perwakilan_kelas`
  ADD PRIMARY KEY (`id_penugasan`),
  ADD KEY `idx_perwakilan_periode` (`id_kelas`,`berlaku_mulai`,`berlaku_sampai`),
  ADD KEY `fk_perwakilan_siswa` (`id_siswa`);

--
-- Indexes for table `peran`
--
ALTER TABLE `peran`
  ADD PRIMARY KEY (`id_peran`),
  ADD UNIQUE KEY `nama_peran` (`nama_peran`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  ADD PRIMARY KEY (`id_presensi`),
  ADD UNIQUE KEY `uq_presensi_agenda_siswa` (`id_agenda`,`id_siswa`),
  ADD KEY `fk_presensi_siswa` (`id_siswa`);

--
-- Indexes for table `riwayat_impor_ekspor`
--
ALTER TABLE `riwayat_impor_ekspor`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `idx_riwayat_pengguna` (`id_pengguna`,`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `idx_siswa_kelas` (`id_kelas`,`status_aktif`);

--
-- Indexes for table `staf`
--
ALTER TABLE `staf`
  ADD PRIMARY KEY (`id_staf`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`),
  ADD UNIQUE KEY `nomor_identitas` (`nomor_identitas`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`id_tahun_ajaran`),
  ADD UNIQUE KEY `uq_tahun_semester` (`nama_tahun_ajaran`,`semester`);

--
-- Indexes for table `token_reset_password`
--
ALTER TABLE `token_reset_password`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id_agenda` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_pelajaran`
--
ALTER TABLE `jadwal_pelajaran`
  MODIFY `id_jadwal` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kehadiran_guru`
--
ALTER TABLE `kehadiran_guru`
  MODIFY `id_kehadiran` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ketidakhadiran_guru`
--
ALTER TABLE `ketidakhadiran_guru`
  MODIFY `id_ketidakhadiran` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `konfirmasi_agenda`
--
ALTER TABLE `konfirmasi_agenda`
  MODIFY `id_konfirmasi` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kurikulum`
--
ALTER TABLE `kurikulum`
  MODIFY `id_kurikulum` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lampiran_agenda`
--
ALTER TABLE `lampiran_agenda`
  MODIFY `id_lampiran` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id_mapel` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penugasan_perwakilan_kelas`
--
ALTER TABLE `penugasan_perwakilan_kelas`
  MODIFY `id_penugasan` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `peran`
--
ALTER TABLE `peran`
  MODIFY `id_peran` smallint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  MODIFY `id_presensi` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_impor_ekspor`
--
ALTER TABLE `riwayat_impor_ekspor`
  MODIFY `id_riwayat` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staf`
--
ALTER TABLE `staf`
  MODIFY `id_staf` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `id_tahun_ajaran` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `agenda`
--
ALTER TABLE `agenda`
  ADD CONSTRAINT `fk_agenda_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_pelajaran` (`id_jadwal`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_agenda_pengisi` FOREIGN KEY (`id_guru_pengisi`) REFERENCES `guru` (`id_guru`) ON DELETE RESTRICT;

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `fk_guru_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `jadwal_pelajaran`
--
ALTER TABLE `jadwal_pelajaran`
  ADD CONSTRAINT `fk_jadwal_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_jadwal_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_jadwal_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_jadwal_tahun` FOREIGN KEY (`id_tahun_ajaran`) REFERENCES `tahun_ajaran` (`id_tahun_ajaran`) ON DELETE RESTRICT;

--
-- Constraints for table `kehadiran_guru`
--
ALTER TABLE `kehadiran_guru`
  ADD CONSTRAINT `fk_kehadiran_aktual` FOREIGN KEY (`id_guru_aktual`) REFERENCES `guru` (`id_guru`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_kehadiran_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_pelajaran` (`id_jadwal`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_kehadiran_pencatat` FOREIGN KEY (`dicatat_oleh`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_kehadiran_terjadwal` FOREIGN KEY (`id_guru_terjadwal`) REFERENCES `guru` (`id_guru`) ON DELETE RESTRICT;

--
-- Constraints for table `ketidakhadiran_guru`
--
ALTER TABLE `ketidakhadiran_guru`
  ADD CONSTRAINT `fk_ketidakhadiran_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_ketidakhadiran_pencatat` FOREIGN KEY (`dicatat_oleh`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `konfirmasi_agenda`
--
ALTER TABLE `konfirmasi_agenda`
  ADD CONSTRAINT `fk_konfirmasi_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_konfirmasi_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT;

--
-- Constraints for table `lampiran_agenda`
--
ALTER TABLE `lampiran_agenda`
  ADD CONSTRAINT `fk_lampiran_agenda` FOREIGN KEY (`id_agenda`) REFERENCES `agenda` (`id_agenda`) ON DELETE RESTRICT;

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `fk_log_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD CONSTRAINT `fk_mapel_kurikulum` FOREIGN KEY (`id_kurikulum`) REFERENCES `kurikulum` (`id_kurikulum`) ON DELETE SET NULL;

--
-- Constraints for table `pengguna_peran`
--
ALTER TABLE `pengguna_peran`
  ADD CONSTRAINT `fk_pengguna_peran_role` FOREIGN KEY (`id_peran`) REFERENCES `peran` (`id_peran`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pengguna_peran_user` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `penugasan_perwakilan_kelas`
--
ALTER TABLE `penugasan_perwakilan_kelas`
  ADD CONSTRAINT `fk_perwakilan_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_perwakilan_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE RESTRICT;

--
-- Constraints for table `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  ADD CONSTRAINT `fk_presensi_agenda` FOREIGN KEY (`id_agenda`) REFERENCES `agenda` (`id_agenda`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_presensi_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE RESTRICT;

--
-- Constraints for table `riwayat_impor_ekspor`
--
ALTER TABLE `riwayat_impor_ekspor`
  ADD CONSTRAINT `fk_riwayat_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_siswa_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `staf`
--
ALTER TABLE `staf`
  ADD CONSTRAINT `fk_staf_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;
--
-- Table structure for table `otp_reset_password`
-- (OTP lupa password; kode dikirim ke email Super Admin)
--

CREATE TABLE `otp_reset_password` (
  `id_otp` bigint UNSIGNED NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `percobaan` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `kedaluwarsa_pada` timestamp NOT NULL,
  `digunakan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `otp_reset_password`
  ADD PRIMARY KEY (`id_otp`),
  ADD KEY `otp_reset_password_email_index` (`email`);

ALTER TABLE `otp_reset_password`
  MODIFY `id_otp` bigint UNSIGNED NOT NULL AUTO_INCREMENT;


-- ============================================================
-- DATA DUMMY
-- ============================================================

INSERT INTO `peran` (`id_peran`, `nama_peran`, `keterangan`) VALUES
(1, 'Super Admin', 'Mengelola konfigurasi sistem dan hak akses tertinggi'),
(2, 'Admin', 'Mengelola data operasional dan koreksi data sesuai kewenangan'),
(3, 'Guru Pengajar', 'Mengisi agenda dan presensi siswa'),
(5, 'Perwakilan Kelas', 'Memeriksa dan mengonfirmasi agenda kelas'),
(6, 'Kepala Sekolah', 'Melihat rekap dan laporan sekolah');

INSERT INTO `tahun_ajaran` (`id_tahun_ajaran`, `nama_tahun_ajaran`, `semester`, `tanggal_mulai`, `tanggal_selesai`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, '2026/2027', 'Ganjil', '2026-07-13', '2026-12-19', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, '2026/2027', 'Genap', '2027-01-04', '2027-06-26', 0, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `kurikulum` (`id_kurikulum`, `kode_kurikulum`, `nama_kurikulum`, `keterangan`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'KM', 'Kurikulum Merdeka', 'Kurikulum yang dipakai kelas X–XII', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, 'K13', 'Kurikulum 2013', 'Arsip', 0, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `kelas` (`id_kelas`, `kode_kelas`, `nama_kelas`, `tingkat`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'X-RPL-1', 'X RPL 1', 'X', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, 'X-RPL-2', 'X RPL 2', 'X', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(3, 'XI-RPL-1', 'XI RPL 1', 'XI', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(4, 'XI-TKJ-1', 'XI TKJ 1', 'XI', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(5, 'XII-RPL-1', 'XII RPL 1', 'XII', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `mata_pelajaran` (`id_mapel`, `id_kurikulum`, `kode_mapel`, `nama_mapel`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 'MTK', 'Matematika', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, 1, 'BIN', 'Bahasa Indonesia', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(3, 1, 'BIG', 'Bahasa Inggris', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(4, 1, 'PJOK', 'Pendidikan Jasmani', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(5, 1, 'PPKN', 'Pendidikan Pancasila', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(6, 1, 'PBO', 'Pemrograman Berorientasi Objek', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(7, 1, 'BDW', 'Basis Data', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(8, 1, 'PWB', 'Pemrograman Web', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(9, 1, 'JKD', 'Jaringan Komputer Dasar', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `pengguna` (`id_pengguna`, `nama_lengkap`, `nip`, `email`, `password`, `status_aktif`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', NULL, 'superadmin@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, 'Admin Sekolah', NULL, 'admin@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(3, 'Drs. Hendra Wijaya, M.Pd', '196805201994031004', 'kepsek@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(4, 'Siti Rahmawati, S.Pd', '198601152010012001', 'siti.rahmawati@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(5, 'Maya Putri, S.Pd', '198703152011012002', 'maya.putri@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(6, 'Ahmad Fauzi, S.Pd', '198502152009011003', 'ahmad.fauzi@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(7, 'Agus Hidayat, S.Pd', '198806152012011004', 'agus.hidayat@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(8, 'Dedi Kurniawan, S.Kom', '199004152014011005', 'dedi.kurniawan@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(9, 'Lestari, S.Kom', '199105152015012006', 'lestari@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(10, 'Rina Marlina, S.T', '198901122013012007', 'rina.marlina@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(11, 'Novi Anggraini, S.Kom', '199203182016012008', 'novi.anggraini@sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(12, 'Andi Pratama', NULL, 'andi.pratama@siswa.sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(13, 'Farel Alfiansyah', NULL, 'farel.alfiansyah@siswa.sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(14, 'Gilang Ramadhan', NULL, 'gilang.ramadhan@siswa.sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(15, 'Hafizh Alwi', NULL, 'hafizh.alwi@siswa.sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(16, 'Surya Darma', NULL, 'surya.darma@siswa.sekolah.test', '$2y$12$dd/j5ljQHJ3A64eEyYvoJ.V5nPSKlSJ4Kkat9GKXJl6n7dNOIoJXG', 1, NULL, NULL, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `pengguna_peran` (`id_pengguna`, `id_peran`) VALUES
(1, 1),
(2, 2),
(3, 6),
(4, 3),
(5, 3),
(6, 3),
(7, 3),
(8, 3),
(9, 3),
(10, 3),
(11, 3),
(12, 5),
(13, 5),
(14, 5),
(15, 5),
(16, 5);

INSERT INTO `guru` (`id_guru`, `id_pengguna`, `nip`, `nama_guru`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 4, '198601152010012001', 'Siti Rahmawati, S.Pd', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, 5, '198703152011012002', 'Maya Putri, S.Pd', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(3, 6, '198502152009011003', 'Ahmad Fauzi, S.Pd', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(4, 7, '198806152012011004', 'Agus Hidayat, S.Pd', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(5, 8, '199004152014011005', 'Dedi Kurniawan, S.Kom', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(6, 9, '199105152015012006', 'Lestari, S.Kom', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(7, 10, '198901122013012007', 'Rina Marlina, S.T', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(8, 11, '199203182016012008', 'Novi Anggraini, S.Kom', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `staf` (`id_staf`, `id_pengguna`, `nomor_identitas`, `nama_staf`, `jabatan`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 2, '198001012005011001', 'Admin Sekolah', 'Staf Tata Usaha', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00'),
(2, NULL, '198205102008011002', 'Budi Santoso', 'Staf Perpustakaan', 1, '2026-07-01 08:00:00', '2026-07-01 08:00:00');

INSERT INTO `siswa` (`id_siswa`, `id_pengguna`, `id_kelas`, `nis`, `nisn`, `nama_siswa`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 12, 1, '2026001', '0102456301', 'Andi Pratama', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(2, NULL, 1, '2026002', '0102456302', 'Nabila Putri', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(3, NULL, 1, '2026003', '0102456303', 'Rizky Ramadhan', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(4, NULL, 1, '2026004', '0102456304', 'Salsabila Zahra', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(5, NULL, 1, '2026005', '0102456305', 'Dimas Saputra', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(6, NULL, 1, '2026006', '0102456306', 'Aulia Rahma', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(7, 13, 2, '2026007', '0102456307', 'Farel Alfiansyah', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(8, NULL, 2, '2026008', '0102456308', 'Citra Lestari', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(9, NULL, 2, '2026009', '0102456309', 'Bagas Prakoso', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(10, NULL, 2, '2026010', '0102456310', 'Intan Permata', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(11, NULL, 2, '2026011', '0102456311', 'Fajar Nugroho', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(12, NULL, 2, '2026012', '0102456312', 'Putri Amelia', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(13, 14, 3, '2026013', '0102456313', 'Gilang Ramadhan', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(14, NULL, 3, '2026014', '0102456314', 'Zahra Aulia', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(15, NULL, 3, '2026015', '0102456315', 'Raka Mahendra', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(16, NULL, 3, '2026016', '0102456316', 'Sinta Dewi', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(17, NULL, 3, '2026017', '0102456317', 'Yoga Pratama', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(18, NULL, 3, '2026018', '0102456318', 'Mawar Sari', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(19, 15, 4, '2026019', '0102456319', 'Hafizh Alwi', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(20, NULL, 4, '2026020', '0102456320', 'Nadia Safitri', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(21, NULL, 4, '2026021', '0102456321', 'Rafli Hakim', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(22, NULL, 4, '2026022', '0102456322', 'Tiara Anjani', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(23, NULL, 4, '2026023', '0102456323', 'Wahyu Hidayat', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(24, NULL, 4, '2026024', '0102456324', 'Kirana Putri', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(25, 16, 5, '2026025', '0102456325', 'Surya Darma', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(26, NULL, 5, '2026026', '0102456326', 'Larasati', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(27, NULL, 5, '2026027', '0102456327', 'Bayu Aji', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(28, NULL, 5, '2026028', '0102456328', 'Dwi Rahayu', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(29, NULL, 5, '2026029', '0102456329', 'Eko Prasetyo', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(30, NULL, 5, '2026030', '0102456330', 'Fitri Handayani', 1, '2026-07-13 08:00:00', '2026-07-13 08:00:00');

INSERT INTO `penugasan_perwakilan_kelas` (`id_penugasan`, `id_kelas`, `id_siswa`, `berlaku_mulai`, `berlaku_sampai`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-07-13', NULL, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(2, 2, 7, '2026-07-13', NULL, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(3, 3, 13, '2026-07-13', NULL, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(4, 4, 19, '2026-07-13', NULL, '2026-07-13 08:00:00', '2026-07-13 08:00:00'),
(5, 5, 25, '2026-07-13', NULL, '2026-07-13 08:00:00', '2026-07-13 08:00:00');

INSERT INTO `jadwal_pelajaran` (`id_jadwal`, `id_tahun_ajaran`, `id_kelas`, `id_mapel`, `id_guru`, `hari`, `jam_ke_mulai`, `jam_ke_selesai`, `waktu_mulai`, `waktu_selesai`, `berlaku_mulai`, `berlaku_sampai`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 'Senin', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(2, 1, 2, 2, 2, 'Senin', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(3, 1, 3, 3, 3, 'Senin', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(4, 1, 4, 7, 6, 'Senin', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(5, 1, 5, 6, 5, 'Senin', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(6, 1, 1, 2, 2, 'Senin', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(7, 1, 2, 3, 3, 'Senin', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(8, 1, 3, 6, 5, 'Senin', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(9, 1, 4, 8, 8, 'Senin', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(10, 1, 5, 7, 6, 'Senin', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(11, 1, 3, 7, 6, 'Senin', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(12, 1, 4, 9, 7, 'Senin', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(13, 1, 5, 8, 5, 'Senin', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(14, 1, 1, 3, 3, 'Selasa', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(15, 1, 2, 4, 4, 'Selasa', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(16, 1, 3, 8, 5, 'Selasa', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(17, 1, 4, 5, 2, 'Selasa', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(18, 1, 5, 1, 1, 'Selasa', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(19, 1, 1, 4, 4, 'Selasa', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(20, 1, 2, 5, 2, 'Selasa', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(21, 1, 3, 9, 7, 'Selasa', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(22, 1, 4, 1, 1, 'Selasa', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(23, 1, 5, 3, 3, 'Selasa', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(24, 1, 3, 1, 1, 'Selasa', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(25, 1, 4, 2, 2, 'Selasa', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(26, 1, 5, 6, 5, 'Selasa', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(27, 1, 1, 5, 2, 'Rabu', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(28, 1, 2, 6, 5, 'Rabu', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(29, 1, 3, 3, 3, 'Rabu', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(30, 1, 4, 7, 6, 'Rabu', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(31, 1, 5, 8, 8, 'Rabu', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(32, 1, 1, 6, 5, 'Rabu', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(33, 1, 2, 9, 7, 'Rabu', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(34, 1, 3, 6, 8, 'Rabu', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(35, 1, 4, 5, 2, 'Rabu', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(36, 1, 5, 1, 1, 'Rabu', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(37, 1, 3, 7, 6, 'Rabu', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(38, 1, 4, 1, 1, 'Rabu', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(39, 1, 5, 2, 2, 'Rabu', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(40, 1, 1, 9, 7, 'Kamis', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(41, 1, 2, 1, 1, 'Kamis', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(42, 1, 3, 8, 5, 'Kamis', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(43, 1, 4, 2, 2, 'Kamis', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(44, 1, 5, 3, 3, 'Kamis', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(45, 1, 1, 1, 1, 'Kamis', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(46, 1, 2, 2, 2, 'Kamis', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(47, 1, 3, 9, 7, 'Kamis', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(48, 1, 4, 3, 3, 'Kamis', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(49, 1, 5, 6, 5, 'Kamis', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(50, 1, 3, 1, 1, 'Kamis', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(51, 1, 4, 7, 6, 'Kamis', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(52, 1, 5, 8, 5, 'Kamis', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(53, 1, 1, 2, 2, 'Jumat', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(54, 1, 2, 3, 3, 'Jumat', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(55, 1, 3, 6, 5, 'Jumat', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(56, 1, 4, 8, 8, 'Jumat', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(57, 1, 5, 1, 1, 'Jumat', 1, 2, '07:00:00', '08:30:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(58, 1, 1, 3, 3, 'Jumat', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(59, 1, 2, 4, 4, 'Jumat', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(60, 1, 3, 7, 6, 'Jumat', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(61, 1, 4, 9, 7, 'Jumat', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(62, 1, 5, 2, 2, 'Jumat', 3, 4, '08:30:00', '10:00:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(63, 1, 3, 8, 5, 'Jumat', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(64, 1, 4, 5, 2, 'Jumat', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00'),
(65, 1, 5, 3, 3, 'Jumat', 5, 6, '10:15:00', '11:45:00', '2026-07-13', NULL, 1, '2026-07-10 08:00:00', '2026-07-10 08:00:00');

INSERT INTO `agenda` (`id_agenda`, `id_jadwal`, `tanggal`, `id_guru_pengisi`, `jenis_materi`, `materi`, `catatan`, `status`, `catatan_perbaikan`, `created_at`, `updated_at`) VALUES
(1, 27, '2026-12-09', 2, 'Teori', 'Nilai-nilai Pancasila', NULL, 'Sudah Diisi', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(2, 28, '2026-12-09', 5, 'Praktik', 'Inheritance', NULL, 'Sudah Diisi', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(3, 29, '2026-12-09', 3, 'Teori', 'Descriptive text', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(4, 30, '2026-12-09', 6, 'Praktik', 'Stored procedure', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(5, 31, '2026-12-09', 8, 'Praktik', 'HTML dan CSS dasar', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(6, 34, '2026-12-09', 8, 'Praktik', 'Class dan object', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(7, 36, '2026-12-09', 1, 'Teori', 'Barisan aritmetika', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(8, 37, '2026-12-09', 6, 'Praktik', 'Query JOIN', NULL, 'Sudah Diisi', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(9, 39, '2026-12-09', 2, 'Teori', 'Teks argumentasi', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(10, 40, '2026-12-10', 7, 'Praktik', 'Konfigurasi router', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(11, 41, '2026-12-10', 1, 'Teori', 'Persamaan linear', NULL, 'Sudah Diisi', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(12, 43, '2026-12-10', 2, 'Teori', 'Teks eksposisi', NULL, 'Sudah Diisi', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(13, 44, '2026-12-10', 3, 'Teori', 'Descriptive text', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(14, 45, '2026-12-10', 1, 'Teori', 'Fungsi kuadrat', NULL, 'Sudah Diisi', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(15, 46, '2026-12-10', 2, 'Teori', 'Teks eksposisi', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(16, 47, '2026-12-10', 7, 'Praktik', 'Pengalamatan IP', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(17, 48, '2026-12-10', 3, 'Teori', 'Descriptive text', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(18, 49, '2026-12-10', 5, 'Praktik', 'Class dan object', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(19, 50, '2026-12-10', 1, 'Teori', 'Fungsi kuadrat', NULL, 'Perlu Perbaikan', 'Materi belum sesuai modul ajar, mohon dilengkapi.', '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(20, 51, '2026-12-10', 6, 'Praktik', 'Query JOIN', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(21, 52, '2026-12-10', 5, 'Praktik', 'Blade template', NULL, 'Sudah Diisi', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(22, 53, '2026-12-11', 2, 'Teori', 'Teks argumentasi', NULL, 'Sudah Diisi', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(23, 54, '2026-12-11', 3, 'Teori', 'Job application letter', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(24, 55, '2026-12-11', 5, 'Praktik', 'Class dan object', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(25, 56, '2026-12-11', 8, 'Praktik', 'Blade template', NULL, 'Sudah Diisi', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(26, 57, '2026-12-11', 1, 'Teori', 'Persamaan linear', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(27, 58, '2026-12-11', 3, 'Teori', 'Job application letter', NULL, 'Sudah Diisi', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(28, 59, '2026-12-11', 4, 'Praktik', 'Senam lantai', 'Siswa aktif berdiskusi.', 'Perlu Perbaikan', 'Materi belum sesuai modul ajar, mohon dilengkapi.', '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(29, 60, '2026-12-11', 6, 'Praktik', 'Normalisasi data', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(30, 61, '2026-12-11', 7, 'Praktik', 'Konfigurasi router', NULL, 'Sudah Diisi', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(31, 62, '2026-12-11', 2, 'Teori', 'Menulis laporan', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(32, 64, '2026-12-11', 2, 'Teori', 'Hak dan kewajiban warga negara', NULL, 'Sudah Diisi', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(33, 65, '2026-12-11', 3, 'Teori', 'Simple past tense', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(34, 1, '2026-12-14', 1, 'Teori', 'Persamaan linear', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(35, 3, '2026-12-14', 3, 'Teori', 'Simple past tense', 'Tugas dikumpulkan minggu depan.', 'Draf', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(36, 5, '2026-12-14', 5, 'Praktik', 'Inheritance', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(37, 6, '2026-12-14', 2, 'Teori', 'Menulis laporan', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(38, 7, '2026-12-14', 3, 'Teori', 'Simple past tense', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(39, 9, '2026-12-14', 8, 'Praktik', 'Laravel routing', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(40, 10, '2026-12-14', 6, 'Praktik', 'Query JOIN', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(41, 11, '2026-12-14', 6, 'Praktik', 'Query JOIN', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(42, 12, '2026-12-14', 7, 'Praktik', 'Topologi jaringan', NULL, 'Sudah Diisi', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(43, 13, '2026-12-14', 5, 'Praktik', 'Laravel routing', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(44, 14, '2026-12-15', 3, 'Teori', 'Job application letter', NULL, 'Sudah Diisi', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(45, 15, '2026-12-15', 4, 'Praktik', 'Bola voli: passing', NULL, 'Sudah Diisi', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(46, 16, '2026-12-15', 5, 'Praktik', 'Blade template', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(47, 17, '2026-12-15', 2, 'Teori', 'Hak dan kewajiban warga negara', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(48, 18, '2026-12-15', 1, 'Teori', 'Persamaan linear', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(49, 19, '2026-12-15', 4, 'Praktik', 'Kebugaran jasmani', 'Siswa aktif berdiskusi.', 'Sudah Diisi', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(50, 20, '2026-12-15', 2, 'Teori', 'Hak dan kewajiban warga negara', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(51, 21, '2026-12-15', 7, 'Praktik', 'Konfigurasi router', NULL, 'Draf', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(52, 22, '2026-12-15', 1, 'Teori', 'Barisan aritmetika', NULL, 'Sudah Diisi', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(53, 23, '2026-12-15', 3, 'Teori', 'Simple past tense', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(54, 24, '2026-12-15', 1, 'Teori', 'Persamaan linear', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(55, 25, '2026-12-15', 2, 'Teori', 'Teks eksposisi', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(56, 26, '2026-12-15', 5, 'Praktik', 'Class dan object', 'Tugas dikumpulkan minggu depan.', 'Sudah Diisi', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00');

INSERT INTO `presensi_siswa` (`id_presensi`, `id_agenda`, `id_siswa`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Sakit', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(2, 1, 2, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(3, 1, 3, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(4, 1, 4, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(5, 1, 5, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(6, 1, 6, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(7, 2, 7, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(8, 2, 8, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(9, 2, 9, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(10, 2, 10, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(11, 2, 11, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(12, 2, 12, 'Sakit', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(13, 3, 13, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(14, 3, 14, 'Dispen', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(15, 3, 15, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(16, 3, 16, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(17, 3, 17, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(18, 3, 18, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(19, 4, 19, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(20, 4, 20, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(21, 4, 21, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(22, 4, 22, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(23, 4, 23, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(24, 4, 24, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(25, 5, 25, 'Sakit', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(26, 5, 26, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(27, 5, 27, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(28, 5, 28, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(29, 5, 29, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(30, 5, 30, 'Hadir', NULL, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(31, 6, 13, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(32, 6, 14, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(33, 6, 15, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(34, 6, 16, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(35, 6, 17, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(36, 6, 18, 'Sakit', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(37, 7, 25, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(38, 7, 26, 'Dispen', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(39, 7, 27, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(40, 7, 28, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(41, 7, 29, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(42, 7, 30, 'Hadir', NULL, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(43, 8, 13, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(44, 8, 14, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(45, 8, 15, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(46, 8, 16, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(47, 8, 17, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(48, 8, 18, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(49, 9, 25, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(50, 9, 26, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(51, 9, 27, 'Sakit', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(52, 9, 28, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(53, 9, 29, 'Hadir', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(54, 9, 30, 'Sakit', NULL, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(55, 10, 1, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(56, 10, 2, 'Alpa', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(57, 10, 3, 'Alpa', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(58, 10, 4, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(59, 10, 5, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(60, 10, 6, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(61, 11, 7, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(62, 11, 8, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(63, 11, 9, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(64, 11, 10, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(65, 11, 11, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(66, 11, 12, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(67, 12, 19, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(68, 12, 20, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(69, 12, 21, 'Izin', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(70, 12, 22, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(71, 12, 23, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(72, 12, 24, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(73, 13, 25, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(74, 13, 26, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(75, 13, 27, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(76, 13, 28, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(77, 13, 29, 'Izin', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(78, 13, 30, 'Hadir', NULL, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(79, 14, 1, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(80, 14, 2, 'Sakit', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(81, 14, 3, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(82, 14, 4, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(83, 14, 5, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(84, 14, 6, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(85, 15, 7, 'Sakit', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(86, 15, 8, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(87, 15, 9, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(88, 15, 10, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(89, 15, 11, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(90, 15, 12, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(91, 16, 13, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(92, 16, 14, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(93, 16, 15, 'Izin', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(94, 16, 16, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(95, 16, 17, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(96, 16, 18, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(97, 17, 19, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(98, 17, 20, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(99, 17, 21, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(100, 17, 22, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(101, 17, 23, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(102, 17, 24, 'Izin', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(103, 18, 25, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(104, 18, 26, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(105, 18, 27, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(106, 18, 28, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(107, 18, 29, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(108, 18, 30, 'Hadir', NULL, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(109, 19, 13, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(110, 19, 14, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(111, 19, 15, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(112, 19, 16, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(113, 19, 17, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(114, 19, 18, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(115, 20, 19, 'Dispen', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(116, 20, 20, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(117, 20, 21, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(118, 20, 22, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(119, 20, 23, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(120, 20, 24, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(121, 21, 25, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(122, 21, 26, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(123, 21, 27, 'Izin', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(124, 21, 28, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(125, 21, 29, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(126, 21, 30, 'Hadir', NULL, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(127, 22, 1, 'Alpa', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(128, 22, 2, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(129, 22, 3, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(130, 22, 4, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(131, 22, 5, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(132, 22, 6, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(133, 23, 7, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(134, 23, 8, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(135, 23, 9, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(136, 23, 10, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(137, 23, 11, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(138, 23, 12, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(139, 24, 13, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(140, 24, 14, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(141, 24, 15, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(142, 24, 16, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(143, 24, 17, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(144, 24, 18, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(145, 25, 19, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(146, 25, 20, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(147, 25, 21, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(148, 25, 22, 'Sakit', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(149, 25, 23, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(150, 25, 24, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(151, 26, 25, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(152, 26, 26, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(153, 26, 27, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(154, 26, 28, 'Izin', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(155, 26, 29, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(156, 26, 30, 'Hadir', NULL, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(157, 27, 1, 'Izin', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(158, 27, 2, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(159, 27, 3, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(160, 27, 4, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(161, 27, 5, 'Alpa', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(162, 27, 6, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(163, 28, 7, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(164, 28, 8, 'Izin', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(165, 28, 9, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(166, 28, 10, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(167, 28, 11, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(168, 28, 12, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(169, 29, 13, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(170, 29, 14, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(171, 29, 15, 'Sakit', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(172, 29, 16, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(173, 29, 17, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(174, 29, 18, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(175, 30, 19, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(176, 30, 20, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(177, 30, 21, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(178, 30, 22, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(179, 30, 23, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(180, 30, 24, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(181, 31, 25, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(182, 31, 26, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(183, 31, 27, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(184, 31, 28, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(185, 31, 29, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(186, 31, 30, 'Hadir', NULL, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(187, 32, 19, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(188, 32, 20, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(189, 32, 21, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(190, 32, 22, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(191, 32, 23, 'Izin', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(192, 32, 24, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(193, 33, 25, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(194, 33, 26, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(195, 33, 27, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(196, 33, 28, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(197, 33, 29, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(198, 33, 30, 'Hadir', NULL, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(199, 34, 1, 'Alpa', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(200, 34, 2, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00');

INSERT INTO `presensi_siswa` (`id_presensi`, `id_agenda`, `id_siswa`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(201, 34, 3, 'Alpa', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(202, 34, 4, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(203, 34, 5, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(204, 34, 6, 'Izin', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(205, 36, 25, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(206, 36, 26, 'Sakit', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(207, 36, 27, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(208, 36, 28, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(209, 36, 29, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(210, 36, 30, 'Hadir', NULL, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(211, 37, 1, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(212, 37, 2, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(213, 37, 3, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(214, 37, 4, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(215, 37, 5, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(216, 37, 6, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(217, 38, 7, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(218, 38, 8, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(219, 38, 9, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(220, 38, 10, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(221, 38, 11, 'Izin', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(222, 38, 12, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(223, 39, 19, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(224, 39, 20, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(225, 39, 21, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(226, 39, 22, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(227, 39, 23, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(228, 39, 24, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(229, 40, 25, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(230, 40, 26, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(231, 40, 27, 'Alpa', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(232, 40, 28, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(233, 40, 29, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(234, 40, 30, 'Hadir', NULL, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(235, 41, 13, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(236, 41, 14, 'Sakit', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(237, 41, 15, 'Alpa', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(238, 41, 16, 'Dispen', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(239, 41, 17, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(240, 41, 18, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(241, 42, 19, 'Sakit', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(242, 42, 20, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(243, 42, 21, 'Sakit', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(244, 42, 22, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(245, 42, 23, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(246, 42, 24, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(247, 43, 25, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(248, 43, 26, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(249, 43, 27, 'Dispen', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(250, 43, 28, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(251, 43, 29, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(252, 43, 30, 'Hadir', NULL, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(253, 44, 1, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(254, 44, 2, 'Sakit', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(255, 44, 3, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(256, 44, 4, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(257, 44, 5, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(258, 44, 6, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(259, 45, 7, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(260, 45, 8, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(261, 45, 9, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(262, 45, 10, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(263, 45, 11, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(264, 45, 12, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(265, 46, 13, 'Sakit', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(266, 46, 14, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(267, 46, 15, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(268, 46, 16, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(269, 46, 17, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(270, 46, 18, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(271, 47, 19, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(272, 47, 20, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(273, 47, 21, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(274, 47, 22, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(275, 47, 23, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(276, 47, 24, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(277, 48, 25, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(278, 48, 26, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(279, 48, 27, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(280, 48, 28, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(281, 48, 29, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(282, 48, 30, 'Hadir', NULL, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(283, 49, 1, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(284, 49, 2, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(285, 49, 3, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(286, 49, 4, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(287, 49, 5, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(288, 49, 6, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(289, 50, 7, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(290, 50, 8, 'Izin', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(291, 50, 9, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(292, 50, 10, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(293, 50, 11, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(294, 50, 12, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(295, 52, 19, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(296, 52, 20, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(297, 52, 21, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(298, 52, 22, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(299, 52, 23, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(300, 52, 24, 'Sakit', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(301, 53, 25, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(302, 53, 26, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(303, 53, 27, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(304, 53, 28, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(305, 53, 29, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(306, 53, 30, 'Hadir', NULL, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(307, 54, 13, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(308, 54, 14, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(309, 54, 15, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(310, 54, 16, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(311, 54, 17, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(312, 54, 18, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(313, 55, 19, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(314, 55, 20, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(315, 55, 21, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(316, 55, 22, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(317, 55, 23, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(318, 55, 24, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(319, 56, 25, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(320, 56, 26, 'Dispen', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(321, 56, 27, 'Dispen', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(322, 56, 28, 'Sakit', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(323, 56, 29, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(324, 56, 30, 'Hadir', NULL, '2026-12-15 11:45:00', '2026-12-15 11:45:00');

INSERT INTO `kehadiran_guru` (`id_kehadiran`, `id_jadwal`, `tanggal`, `id_guru_terjadwal`, `id_guru_aktual`, `status`, `keterangan`, `dicatat_oleh`, `created_at`, `updated_at`) VALUES
(1, 27, '2026-12-09', 2, 2, 'Hadir', NULL, 2, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(2, 28, '2026-12-09', 5, 5, 'Hadir', NULL, 2, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(3, 29, '2026-12-09', 3, 3, 'Hadir', NULL, 2, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(4, 30, '2026-12-09', 6, 6, 'Hadir', NULL, 2, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(5, 31, '2026-12-09', 8, 8, 'Hadir', NULL, 2, '2026-12-09 08:30:00', '2026-12-09 08:30:00'),
(6, 32, '2026-12-09', 5, 6, 'Tidak Hadir', 'Dicatat admin piket.', 2, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(7, 33, '2026-12-09', 7, NULL, 'Tidak Hadir', 'Dicatat admin piket.', 2, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(8, 34, '2026-12-09', 8, 8, 'Hadir', NULL, 2, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(9, 35, '2026-12-09', 2, 3, 'Izin', 'Dicatat admin piket.', 2, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(10, 36, '2026-12-09', 1, 1, 'Hadir', NULL, 2, '2026-12-09 10:00:00', '2026-12-09 10:00:00'),
(11, 37, '2026-12-09', 6, 6, 'Hadir', NULL, 2, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(12, 39, '2026-12-09', 2, 2, 'Hadir', NULL, 2, '2026-12-09 11:45:00', '2026-12-09 11:45:00'),
(13, 40, '2026-12-10', 7, 7, 'Hadir', NULL, 2, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(14, 41, '2026-12-10', 1, 1, 'Hadir', NULL, 2, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(15, 43, '2026-12-10', 2, 2, 'Hadir', NULL, 2, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(16, 44, '2026-12-10', 3, 3, 'Hadir', NULL, 2, '2026-12-10 08:30:00', '2026-12-10 08:30:00'),
(17, 45, '2026-12-10', 1, 1, 'Hadir', NULL, 2, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(18, 46, '2026-12-10', 2, 2, 'Hadir', NULL, 2, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(19, 47, '2026-12-10', 7, 7, 'Hadir', NULL, 2, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(20, 48, '2026-12-10', 3, 3, 'Hadir', NULL, 2, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(21, 49, '2026-12-10', 5, 5, 'Hadir', NULL, 2, '2026-12-10 10:00:00', '2026-12-10 10:00:00'),
(22, 50, '2026-12-10', 1, 1, 'Hadir', NULL, 2, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(23, 51, '2026-12-10', 6, 6, 'Hadir', NULL, 2, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(24, 52, '2026-12-10', 5, 5, 'Hadir', NULL, 2, '2026-12-10 11:45:00', '2026-12-10 11:45:00'),
(25, 53, '2026-12-11', 2, 2, 'Hadir', NULL, 2, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(26, 54, '2026-12-11', 3, 3, 'Hadir', NULL, 2, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(27, 55, '2026-12-11', 5, 5, 'Hadir', NULL, 2, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(28, 56, '2026-12-11', 8, 8, 'Hadir', NULL, 2, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(29, 57, '2026-12-11', 1, 1, 'Hadir', NULL, 2, '2026-12-11 08:30:00', '2026-12-11 08:30:00'),
(30, 58, '2026-12-11', 3, 3, 'Hadir', NULL, 2, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(31, 59, '2026-12-11', 4, 4, 'Hadir', NULL, 2, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(32, 60, '2026-12-11', 6, 6, 'Hadir', NULL, 2, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(33, 61, '2026-12-11', 7, 7, 'Hadir', NULL, 2, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(34, 62, '2026-12-11', 2, 2, 'Hadir', NULL, 2, '2026-12-11 10:00:00', '2026-12-11 10:00:00'),
(35, 64, '2026-12-11', 2, 2, 'Hadir', NULL, 2, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(36, 65, '2026-12-11', 3, 3, 'Hadir', NULL, 2, '2026-12-11 11:45:00', '2026-12-11 11:45:00'),
(37, 1, '2026-12-14', 1, 1, 'Hadir', NULL, 2, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(38, 3, '2026-12-14', 3, 3, 'Hadir', NULL, 2, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(39, 4, '2026-12-14', 6, NULL, 'Dinas/Tugas', 'Dicatat admin piket.', 2, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(40, 5, '2026-12-14', 5, 5, 'Hadir', NULL, 2, '2026-12-14 08:30:00', '2026-12-14 08:30:00'),
(41, 6, '2026-12-14', 2, 2, 'Hadir', NULL, 2, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(42, 7, '2026-12-14', 3, 3, 'Hadir', NULL, 2, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(43, 9, '2026-12-14', 8, 8, 'Hadir', NULL, 2, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(44, 10, '2026-12-14', 6, 6, 'Hadir', NULL, 2, '2026-12-14 10:00:00', '2026-12-14 10:00:00'),
(45, 11, '2026-12-14', 6, 6, 'Hadir', NULL, 2, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(46, 12, '2026-12-14', 7, 7, 'Hadir', NULL, 2, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(47, 13, '2026-12-14', 5, 5, 'Hadir', NULL, 2, '2026-12-14 11:45:00', '2026-12-14 11:45:00'),
(48, 14, '2026-12-15', 3, 3, 'Hadir', NULL, 2, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(49, 15, '2026-12-15', 4, 4, 'Hadir', NULL, 2, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(50, 16, '2026-12-15', 5, 5, 'Hadir', NULL, 2, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(51, 17, '2026-12-15', 2, 2, 'Hadir', NULL, 2, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(52, 18, '2026-12-15', 1, 1, 'Hadir', NULL, 2, '2026-12-15 08:30:00', '2026-12-15 08:30:00'),
(53, 19, '2026-12-15', 4, 4, 'Hadir', NULL, 2, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(54, 20, '2026-12-15', 2, 2, 'Hadir', NULL, 2, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(55, 21, '2026-12-15', 7, 7, 'Hadir', NULL, 2, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(56, 22, '2026-12-15', 1, 1, 'Hadir', NULL, 2, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(57, 23, '2026-12-15', 3, 3, 'Hadir', NULL, 2, '2026-12-15 10:00:00', '2026-12-15 10:00:00'),
(58, 24, '2026-12-15', 1, 1, 'Hadir', NULL, 2, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(59, 25, '2026-12-15', 2, 2, 'Hadir', NULL, 2, '2026-12-15 11:45:00', '2026-12-15 11:45:00'),
(60, 26, '2026-12-15', 5, 5, 'Hadir', NULL, 2, '2026-12-15 11:45:00', '2026-12-15 11:45:00');

INSERT INTO `ketidakhadiran_guru` (`id_ketidakhadiran`, `id_guru`, `tanggal_mulai`, `tanggal_selesai`, `waktu_mulai`, `waktu_selesai`, `jenis`, `keterangan`, `bukti_berkas`, `dicatat_oleh`, `created_at`, `updated_at`) VALUES
(1, 3, '2026-12-10', '2026-12-11', NULL, NULL, 'Sakit', 'Demam, surat dokter menyusul.', NULL, 2, '2026-12-10 06:30:00', '2026-12-10 06:30:00'),
(2, 4, '2026-12-14', '2026-12-14', NULL, NULL, 'Dinas/Tugas', 'Pelatihan guru PJOK tingkat kota.', NULL, 2, '2026-12-12 10:00:00', '2026-12-12 10:00:00'),
(3, 1, '2026-12-08', '2026-12-08', '07:00:00', '10:00:00', 'Izin', 'Keperluan keluarga.', NULL, 2, '2026-12-07 15:00:00', '2026-12-07 15:00:00');

INSERT INTO `konfirmasi_agenda` (`id_konfirmasi`, `id_kelas`, `tanggal`, `id_pengguna`, `status`, `catatan`, `waktu_konfirmasi`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-09', 12, 'Dikonfirmasi', NULL, '2026-12-09 13:30:00', '2026-12-09 13:30:00', '2026-12-09 13:30:00'),
(2, 2, '2026-12-09', 13, 'Dikonfirmasi', NULL, '2026-12-09 13:30:00', '2026-12-09 13:30:00', '2026-12-09 13:30:00'),
(3, 3, '2026-12-09', 14, 'Dikonfirmasi', NULL, '2026-12-09 13:30:00', '2026-12-09 13:30:00', '2026-12-09 13:30:00'),
(4, 4, '2026-12-09', 15, 'Perlu Perbaikan', 'Agenda jam ke-3 belum sesuai.', '2026-12-09 13:30:00', '2026-12-09 13:30:00', '2026-12-09 13:30:00'),
(5, 5, '2026-12-09', 16, 'Dikonfirmasi', NULL, '2026-12-09 13:30:00', '2026-12-09 13:30:00', '2026-12-09 13:30:00'),
(6, 1, '2026-12-10', 12, 'Dikonfirmasi', NULL, '2026-12-10 13:30:00', '2026-12-10 13:30:00', '2026-12-10 13:30:00'),
(7, 2, '2026-12-10', 13, 'Dikonfirmasi', NULL, '2026-12-10 13:30:00', '2026-12-10 13:30:00', '2026-12-10 13:30:00'),
(8, 3, '2026-12-10', 14, 'Dikonfirmasi', NULL, '2026-12-10 13:30:00', '2026-12-10 13:30:00', '2026-12-10 13:30:00'),
(9, 4, '2026-12-10', 15, 'Dikonfirmasi', NULL, '2026-12-10 13:30:00', '2026-12-10 13:30:00', '2026-12-10 13:30:00'),
(10, 5, '2026-12-10', 16, 'Dikonfirmasi', NULL, '2026-12-10 13:30:00', '2026-12-10 13:30:00', '2026-12-10 13:30:00'),
(11, 1, '2026-12-11', 12, 'Dikonfirmasi', NULL, '2026-12-11 13:30:00', '2026-12-11 13:30:00', '2026-12-11 13:30:00'),
(12, 2, '2026-12-11', 13, 'Dikonfirmasi', NULL, '2026-12-11 13:30:00', '2026-12-11 13:30:00', '2026-12-11 13:30:00'),
(13, 3, '2026-12-11', 14, 'Dikonfirmasi', NULL, '2026-12-11 13:30:00', '2026-12-11 13:30:00', '2026-12-11 13:30:00'),
(14, 4, '2026-12-11', 15, 'Dikonfirmasi', NULL, '2026-12-11 13:30:00', '2026-12-11 13:30:00', '2026-12-11 13:30:00'),
(15, 5, '2026-12-11', 16, 'Dikonfirmasi', NULL, '2026-12-11 13:30:00', '2026-12-11 13:30:00', '2026-12-11 13:30:00');

INSERT INTO `lampiran_agenda` (`id_lampiran`, `id_agenda`, `nama_berkas`, `path_berkas`, `mime_type`, `ukuran_byte`, `created_at`) VALUES
(1, 1, 'modul-ajar.pdf', 'lampiran/modul-ajar.pdf', 'application/pdf', 182340, '2026-12-09 08:00:00'),
(2, 2, 'latihan-soal.docx', 'lampiran/latihan-soal.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 45210, '2026-12-09 09:30:00'),
(3, 3, 'foto-praktik.jpg', 'lampiran/foto-praktik.jpg', 'image/jpeg', 512000, '2026-12-09 10:00:00');

INSERT INTO `login_logs` (`id`, `id_pengguna`, `email`, `event`, `guard`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, NULL, 'tidak.dikenal@mail.test', 'failed', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 07:55:10', '2026-12-15 07:55:10'),
(2, 1, 'superadmin@sekolah.test', 'login', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 08:00:02', '2026-12-15 08:00:02'),
(3, 2, 'admin@sekolah.test', 'login', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 08:10:44', '2026-12-15 08:10:44'),
(4, 4, 'siti.rahmawati@sekolah.test', 'login', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 08:15:31', '2026-12-15 08:15:31'),
(5, 4, 'siti.rahmawati@sekolah.test', 'logout', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 09:40:00', '2026-12-15 09:40:00'),
(6, 3, 'kepsek@sekolah.test', 'login', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 10:05:12', '2026-12-15 10:05:12'),
(7, 12, 'andi.pratama@siswa.sekolah.test', 'login', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 13:30:00', '2026-12-15 13:30:00'),
(8, 1, 'superadmin@sekolah.test', 'logout', 'web', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-15 15:00:00', '2026-12-15 15:00:00');

INSERT INTO `riwayat_impor_ekspor` (`id_riwayat`, `id_pengguna`, `jenis_aksi`, `nama_modul`, `format_berkas`, `nama_berkas`, `jumlah_data`, `status`, `keterangan`, `created_at`) VALUES
(1, 2, 'Impor', 'Siswa', 'xlsx', 'data-siswa.xlsx', 30, 'Berhasil', 'Baru: 30, diperbarui: 0, gagal: 0.', '2026-07-13 08:30:00'),
(2, 2, 'Impor', 'Guru', 'xlsx', 'data-guru.xlsx', 8, 'Berhasil', 'Baru: 8, diperbarui: 0, gagal: 0.', '2026-07-12 09:00:00'),
(3, 1, 'Ekspor', 'Siswa', 'pdf', 'siswa-20261215-101500.pdf', 30, 'Berhasil', NULL, '2026-12-15 10:15:00'),
(4, 2, 'Impor', 'Siswa', 'xlsx', 'siswa-xi-tkj.xlsx', 0, 'Gagal', 'Kolom wajib tidak ditemukan di baris pertama: Kode Kelas.', '2026-12-14 11:00:00');

INSERT INTO `log_aktivitas` (`id_log`, `id_pengguna`, `modul`, `aksi`, `tabel_terkait`, `id_data_terkait`, `data_lama`, `data_baru`, `alasan`, `alamat_ip`, `user_agent`, `created_at`) VALUES
(1, 2, 'Data Guru', 'Tambah', 'guru', 1, NULL, '{"nama_guru":"Siti Rahmawati, S.Pd"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-07-12 09:05:00'),
(2, 2, 'Jadwal Pelajaran', 'Ubah', 'jadwal_pelajaran', 5, '{"hari":"Senin"}', '{"hari":"Selasa"}', 'Penyesuaian jam piket', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-12-08 09:00:00'),
(3, 1, 'Pengguna', 'Tambah', 'pengguna', 12, NULL, '{"nama_lengkap":"Andi Pratama"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/150.0 Safari/537.36', '2026-07-13 08:00:00');

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_07_014800_create_personal_access_tokens_table', 1),
(5, '2026_12_09_000000_create_login_logs_table', 1),
(6, '2026_12_13_000000_tambah_status_draf_agenda', 1),
(7, '2026_12_14_000000_tambah_status_dispen_presensi_siswa', 1),
(8, '2026_12_15_000000_hapus_peran_guru_piket', 1),
(9, '2026_12_15_000100_geser_waktu_log_ke_wib', 1),
(10, '2026_12_16_000000_login_email_nip_nisn_otp', 1);

SET FOREIGN_KEY_CHECKS = 1;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
