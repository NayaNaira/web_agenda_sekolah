-- ============================================================
-- DATABASE E-AGENDA SEKOLAH
-- Target: MariaDB 10.4+ / MySQL 8.0+
-- Backend: Laravel / PHP
-- Import ke database kosong.
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_agenda_sekolah
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_agenda_sekolah;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS token_reset_password;
DROP TABLE IF EXISTS riwayat_impor_ekspor;
DROP TABLE IF EXISTS log_aktivitas;
DROP TABLE IF EXISTS konfirmasi_agenda;
DROP TABLE IF EXISTS lampiran_agenda;
DROP TABLE IF EXISTS presensi_siswa;
DROP TABLE IF EXISTS agenda;
DROP TABLE IF EXISTS kehadiran_guru;
DROP TABLE IF EXISTS ketidakhadiran_guru;
DROP TABLE IF EXISTS penugasan_perwakilan_kelas;
DROP TABLE IF EXISTS jadwal_pelajaran;
DROP TABLE IF EXISTS siswa;
DROP TABLE IF EXISTS kelas;
DROP TABLE IF EXISTS mata_pelajaran;
DROP TABLE IF EXISTS kurikulum;
DROP TABLE IF EXISTS tahun_ajaran;
DROP TABLE IF EXISTS staf;
DROP TABLE IF EXISTS guru;
DROP TABLE IF EXISTS pengguna_peran;
DROP TABLE IF EXISTS peran;
DROP TABLE IF EXISTS pengguna;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. AKUN DAN HAK AKSES
CREATE TABLE pengguna (
  id_pengguna BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(120) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(150) NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  email_verified_at TIMESTAMP NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE peran (
  id_peran SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_peran VARCHAR(50) NOT NULL UNIQUE,
  keterangan VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE pengguna_peran (
  id_pengguna BIGINT UNSIGNED NOT NULL,
  id_peran SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (id_pengguna, id_peran),
  CONSTRAINT fk_pengguna_peran_user FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
  CONSTRAINT fk_pengguna_peran_role FOREIGN KEY (id_peran)
    REFERENCES peran(id_peran) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO peran (nama_peran, keterangan) VALUES
('Super Admin','Mengelola konfigurasi sistem dan hak akses tertinggi'),
('Admin','Mengelola data operasional dan koreksi data sesuai kewenangan'),
('Guru Pengajar','Mengisi agenda dan presensi siswa'),
('Guru Piket','Memantau kehadiran guru dan agenda harian serta mencatat penggantian'),
('Perwakilan Kelas','Memeriksa dan mengonfirmasi agenda kelas'),
('Kepala Sekolah','Melihat rekap dan laporan sekolah');

-- 2. DATA MASTER
CREATE TABLE guru (
  id_guru BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna BIGINT UNSIGNED NULL UNIQUE,
  nip VARCHAR(40) NULL UNIQUE,
  nama_guru VARCHAR(120) NOT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_guru_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE staf (
  id_staf BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna BIGINT UNSIGNED NULL UNIQUE,
  nomor_identitas VARCHAR(40) NULL UNIQUE,
  nama_staf VARCHAR(120) NOT NULL,
  jabatan VARCHAR(100) NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_staf_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE kurikulum (
  id_kurikulum BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_kurikulum VARCHAR(30) NOT NULL UNIQUE,
  nama_kurikulum VARCHAR(120) NOT NULL,
  keterangan TEXT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE tahun_ajaran (
  id_tahun_ajaran BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_tahun_ajaran VARCHAR(20) NOT NULL,
  semester ENUM('Ganjil','Genap') NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  UNIQUE KEY uq_tahun_semester (nama_tahun_ajaran, semester),
  CHECK (tanggal_selesai >= tanggal_mulai)
) ENGINE=InnoDB;

CREATE TABLE kelas (
  id_kelas BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_kelas VARCHAR(30) NOT NULL UNIQUE,
  nama_kelas VARCHAR(80) NOT NULL,
  tingkat VARCHAR(20) NOT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE siswa (
  id_siswa BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna BIGINT UNSIGNED NULL UNIQUE,
  id_kelas BIGINT UNSIGNED NOT NULL,
  nis VARCHAR(40) NOT NULL UNIQUE,
  nama_siswa VARCHAR(120) NOT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  KEY idx_siswa_kelas (id_kelas, status_aktif),
  CONSTRAINT fk_siswa_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
  CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas)
    REFERENCES kelas(id_kelas) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE penugasan_perwakilan_kelas (
  id_penugasan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_kelas BIGINT UNSIGNED NOT NULL,
  id_siswa BIGINT UNSIGNED NOT NULL,
  berlaku_mulai DATE NOT NULL,
  berlaku_sampai DATE NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  KEY idx_perwakilan_periode (id_kelas, berlaku_mulai, berlaku_sampai),
  CONSTRAINT fk_perwakilan_kelas FOREIGN KEY (id_kelas)
    REFERENCES kelas(id_kelas) ON DELETE RESTRICT,
  CONSTRAINT fk_perwakilan_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE RESTRICT,
  CHECK (berlaku_sampai IS NULL OR berlaku_sampai >= berlaku_mulai)
) ENGINE=InnoDB;

CREATE TABLE mata_pelajaran (
  id_mapel BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_kurikulum BIGINT UNSIGNED NULL,
  kode_mapel VARCHAR(30) NOT NULL UNIQUE,
  nama_mapel VARCHAR(120) NOT NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_mapel_kurikulum FOREIGN KEY (id_kurikulum)
    REFERENCES kurikulum(id_kurikulum) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. JADWAL
-- Satu baris mewakili satu sesi belajar; rentang JP dapat lebih dari satu.
-- Perubahan guru jangka panjang dibuat sebagai baris jadwal baru dengan
-- periode berlaku, bukan mengubah catatan jadwal yang sudah berlalu.
CREATE TABLE jadwal_pelajaran (
  id_jadwal BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_tahun_ajaran BIGINT UNSIGNED NOT NULL,
  id_kelas BIGINT UNSIGNED NOT NULL,
  id_mapel BIGINT UNSIGNED NOT NULL,
  id_guru BIGINT UNSIGNED NOT NULL,
  hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  jam_ke_mulai TINYINT UNSIGNED NOT NULL,
  jam_ke_selesai TINYINT UNSIGNED NOT NULL,
  waktu_mulai TIME NULL,
  waktu_selesai TIME NULL,
  berlaku_mulai DATE NOT NULL,
  berlaku_sampai DATE NULL,
  status_aktif BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  KEY idx_jadwal_kelas (id_kelas, hari, status_aktif),
  KEY idx_jadwal_guru (id_guru, hari, status_aktif),
  KEY idx_jadwal_periode (berlaku_mulai, berlaku_sampai),
  CONSTRAINT fk_jadwal_tahun FOREIGN KEY (id_tahun_ajaran)
    REFERENCES tahun_ajaran(id_tahun_ajaran) ON DELETE RESTRICT,
  CONSTRAINT fk_jadwal_kelas FOREIGN KEY (id_kelas)
    REFERENCES kelas(id_kelas) ON DELETE RESTRICT,
  CONSTRAINT fk_jadwal_mapel FOREIGN KEY (id_mapel)
    REFERENCES mata_pelajaran(id_mapel) ON DELETE RESTRICT,
  CONSTRAINT fk_jadwal_guru FOREIGN KEY (id_guru)
    REFERENCES guru(id_guru) ON DELETE RESTRICT,
  CHECK (jam_ke_selesai >= jam_ke_mulai),
  CHECK (berlaku_sampai IS NULL OR berlaku_sampai >= berlaku_mulai)
) ENGINE=InnoDB;

-- 4. KETIDAKHADIRAN GURU
-- Rentang waktu memungkinkan izin satu hari atau sebagian hari.
-- Pencatatan ini tidak otomatis menyimpulkan status hadir pada sesi lain.
CREATE TABLE ketidakhadiran_guru (
  id_ketidakhadiran BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_guru BIGINT UNSIGNED NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  waktu_mulai TIME NULL,
  waktu_selesai TIME NULL,
  jenis ENUM('Izin','Sakit','Dinas/Tugas') NOT NULL,
  keterangan TEXT NULL,
  bukti_berkas VARCHAR(255) NULL,
  dicatat_oleh BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  KEY idx_ketidakhadiran_guru_tanggal (id_guru, tanggal_mulai, tanggal_selesai),
  CONSTRAINT fk_ketidakhadiran_guru FOREIGN KEY (id_guru)
    REFERENCES guru(id_guru) ON DELETE RESTRICT,
  CONSTRAINT fk_ketidakhadiran_pencatat FOREIGN KEY (dicatat_oleh)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
  CHECK (tanggal_selesai >= tanggal_mulai)
) ENGINE=InnoDB;

-- 5. KEHADIRAN GURU, AGENDA, DAN PRESENSI SISWA
-- Belum Diisi/Belum Diketahui adalah kondisi yang ditampilkan aplikasi
-- ketika belum ada catatan, bukan baris presensi otomatis.
CREATE TABLE kehadiran_guru (
  id_kehadiran BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_jadwal BIGINT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  id_guru_terjadwal BIGINT UNSIGNED NOT NULL,
  id_guru_aktual BIGINT UNSIGNED NULL,
  status ENUM('Hadir','Izin','Sakit','Dinas/Tugas','Tidak Hadir') NOT NULL,
  keterangan TEXT NULL,
  dicatat_oleh BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  UNIQUE KEY uq_kehadiran_sesi (id_jadwal, tanggal),
  KEY idx_kehadiran_guru_tanggal (id_guru_terjadwal, tanggal, status),
  CONSTRAINT fk_kehadiran_jadwal FOREIGN KEY (id_jadwal)
    REFERENCES jadwal_pelajaran(id_jadwal) ON DELETE RESTRICT,
  CONSTRAINT fk_kehadiran_terjadwal FOREIGN KEY (id_guru_terjadwal)
    REFERENCES guru(id_guru) ON DELETE RESTRICT,
  CONSTRAINT fk_kehadiran_aktual FOREIGN KEY (id_guru_aktual)
    REFERENCES guru(id_guru) ON DELETE RESTRICT,
  CONSTRAINT fk_kehadiran_pencatat FOREIGN KEY (dicatat_oleh)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE agenda (
  id_agenda BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_jadwal BIGINT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  id_guru_pengisi BIGINT UNSIGNED NOT NULL,
  jenis_materi ENUM('Teori','Praktik','Lainnya') NOT NULL DEFAULT 'Teori',
  materi TEXT NOT NULL,
  catatan TEXT NULL,
  status ENUM('Sudah Diisi','Perlu Perbaikan') NOT NULL DEFAULT 'Sudah Diisi',
  catatan_perbaikan TEXT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  UNIQUE KEY uq_agenda_jadwal_tanggal (id_jadwal, tanggal),
  KEY idx_agenda_tanggal_status (tanggal, status),
  KEY idx_agenda_pengisi (id_guru_pengisi, tanggal),
  CONSTRAINT fk_agenda_jadwal FOREIGN KEY (id_jadwal)
    REFERENCES jadwal_pelajaran(id_jadwal) ON DELETE RESTRICT,
  CONSTRAINT fk_agenda_pengisi FOREIGN KEY (id_guru_pengisi)
    REFERENCES guru(id_guru) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE presensi_siswa (
  id_presensi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_agenda BIGINT UNSIGNED NOT NULL,
  id_siswa BIGINT UNSIGNED NOT NULL,
  status ENUM('Hadir','Sakit','Izin','Alpa') NOT NULL DEFAULT 'Hadir',
  keterangan VARCHAR(500) NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  UNIQUE KEY uq_presensi_agenda_siswa (id_agenda, id_siswa),
  CONSTRAINT fk_presensi_agenda FOREIGN KEY (id_agenda)
    REFERENCES agenda(id_agenda) ON DELETE RESTRICT,
  CONSTRAINT fk_presensi_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE lampiran_agenda (
  id_lampiran BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_agenda BIGINT UNSIGNED NOT NULL,
  nama_berkas VARCHAR(255) NOT NULL,
  path_berkas VARCHAR(500) NOT NULL,
  mime_type VARCHAR(100) NULL,
  ukuran_byte BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_lampiran_agenda FOREIGN KEY (id_agenda)
    REFERENCES agenda(id_agenda) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Konfirmasi dilakukan satu kali per kelas per tanggal,
-- dengan rincian agenda yang diperiksa tetap dapat dilihat melalui tanggal/kelas.
CREATE TABLE konfirmasi_agenda (
  id_konfirmasi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_kelas BIGINT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  id_pengguna BIGINT UNSIGNED NOT NULL,
  status ENUM('Dikonfirmasi','Perlu Perbaikan') NOT NULL,
  catatan TEXT NULL,
  waktu_konfirmasi DATETIME NOT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  UNIQUE KEY uq_konfirmasi_kelas_tanggal (id_kelas, tanggal),
  CONSTRAINT fk_konfirmasi_kelas FOREIGN KEY (id_kelas)
    REFERENCES kelas(id_kelas) ON DELETE RESTRICT,
  CONSTRAINT fk_konfirmasi_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 6. AUDIT, IMPOR/EKSPOR, RESET PASSWORD
CREATE TABLE log_aktivitas (
  id_log BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna BIGINT UNSIGNED NULL,
  modul VARCHAR(80) NOT NULL,
  aksi VARCHAR(80) NOT NULL,
  tabel_terkait VARCHAR(80) NULL,
  id_data_terkait BIGINT UNSIGNED NULL,
  data_lama LONGTEXT NULL,
  data_baru LONGTEXT NULL,
  alasan TEXT NULL,
  alamat_ip VARCHAR(45) NULL,
  user_agent VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_log_pengguna_waktu (id_pengguna, created_at),
  KEY idx_log_data (tabel_terkait, id_data_terkait),
  CONSTRAINT fk_log_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE riwayat_impor_ekspor (
  id_riwayat BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna BIGINT UNSIGNED NULL,
  jenis_aksi ENUM('Impor','Ekspor') NOT NULL,
  nama_modul VARCHAR(100) NOT NULL,
  format_berkas ENUM('xlsx','csv','pdf') NOT NULL,
  nama_berkas VARCHAR(255) NOT NULL,
  jumlah_data INT UNSIGNED NULL,
  status ENUM('Berhasil','Sebagian','Gagal') NOT NULL DEFAULT 'Berhasil',
  keterangan TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_riwayat_pengguna (id_pengguna, created_at),
  CONSTRAINT fk_riwayat_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Laravel umumnya menggunakan tabel password_reset_tokens.
-- Tabel ini disediakan bila tim memilih alur reset token khusus.
CREATE TABLE token_reset_password (
  email VARCHAR(150) PRIMARY KEY,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

-- Catatan implementasi:
-- 1. Password disimpan melalui Laravel Hash::make(), bukan teks biasa.
-- 2. Status agenda yang belum ada barisnya ditampilkan sebagai "Belum Diisi".
-- 3. Status kehadiran yang belum ada barisnya ditampilkan sebagai "Belum Diketahui".
-- 4. Validasi bentrok jadwal, rentang waktu izin, dan kesesuaian siswa-kelas
--    perlu diterapkan pada service/request Laravel dalam transaksi.
-- 5. Jangan hapus jadwal/guru/siswa yang sudah punya riwayat; nonaktifkan.
-- 6. Konfirmasi KM per kelas/tanggal; jangan mengubahnya menjadi presensi guru.
-- 7. Kehadiran guru, agenda, dan konfirmasi agenda adalah tiga data berbeda.
