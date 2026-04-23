-- ============================================
-- DATABASE PPDB SEKOLAH
-- ============================================
CREATE DATABASE IF NOT EXISTS ppdb_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ppdb_sekolah;

-- Tabel Users (Admin & Calon Siswa)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'siswa') DEFAULT 'siswa',
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Pendaftaran
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NULL DEFAULT NULL,              -- NULL = pendaftar tanpa akun
    nama_lengkap VARCHAR(100) NOT NULL,
    nis VARCHAR(20),
    nisn VARCHAR(20),
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tempat_lahir VARCHAR(50) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    agama VARCHAR(20) NOT NULL,
    kewarganegaraan VARCHAR(30) DEFAULT 'Indonesia',
    anak_ke INT DEFAULT 1,
    jml_saudara INT DEFAULT 0,
    alamat TEXT NOT NULL,
    rt VARCHAR(5),
    rw VARCHAR(5),
    kelurahan VARCHAR(50),
    kecamatan VARCHAR(50),
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    jarak_rumah VARCHAR(20),
    transportasi VARCHAR(50),
    no_hp_siswa VARCHAR(20),
    email_siswa VARCHAR(100),
    -- Data Orang Tua
    nama_ayah VARCHAR(100),
    pekerjaan_ayah VARCHAR(50),
    no_hp_ayah VARCHAR(20),
    nama_ibu VARCHAR(100),
    pekerjaan_ibu VARCHAR(50),
    no_hp_ibu VARCHAR(20),
    penghasilan_ortu VARCHAR(50),
    -- Asal Sekolah
    asal_sekolah VARCHAR(100),
    alamat_asal_sekolah TEXT,
    nilai_rata_rata DECIMAL(4,2),
    -- Pilihan Jurusan
    pilihan_jurusan VARCHAR(50),
    -- Status
    status ENUM('pending', 'review', 'accepted', 'rejected') DEFAULT 'pending',
    catatan_admin TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Jurusan
CREATE TABLE IF NOT EXISTS jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(10) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    kuota INT DEFAULT 36,
    is_active TINYINT(1) DEFAULT 1
);

-- Tabel Pengumuman
CREATE TABLE IF NOT EXISTS pengumuman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Jadwal PPDB
CREATE TABLE IF NOT EXISTS jadwal_ppdb (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_tahap VARCHAR(100) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    keterangan TEXT,
    is_active TINYINT(1) DEFAULT 1
);

-- ============================================
-- MIGRATION: Jika database sudah ada sebelumnya
-- Jalankan perintah ini untuk update schema
-- ============================================
-- ALTER TABLE pendaftaran
--     MODIFY COLUMN user_id INT NULL DEFAULT NULL,
--     DROP FOREIGN KEY pendaftaran_ibfk_1;  -- (nama FK mungkin berbeda, cek dulu)

-- ============================================
-- DATA AWAL
-- ============================================

-- Admin default (password: password)
INSERT INTO users (nama, email, password, role, no_hp) VALUES
('Administrator', 'admin@ppdb.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081234567890');

-- Jurusan
INSERT INTO jurusan (kode, nama, deskripsi, kuota) VALUES
('RPL', 'Rekayasa Perangkat Lunak', 'Mempelajari pemrograman, pengembangan aplikasi, dan sistem informasi berbasis teknologi modern.', 72),
('DKV', 'Desain Komunikasi Visual', 'Mempelajari desain grafis, ilustrasi, tipografi, dan media komunikasi visual digital maupun cetak.', 36);

-- Jadwal PPDB
INSERT INTO jadwal_ppdb (nama_tahap, tanggal_mulai, tanggal_selesai, keterangan) VALUES
('Pendaftaran Online', '2025-06-01', '2025-06-30', 'Pendaftaran dilakukan secara online melalui website PPDB'),
('Seleksi Berkas', '2025-07-01', '2025-07-10', 'Verifikasi dan seleksi berkas pendaftaran'),
('Pengumuman Hasil Seleksi', '2025-07-15', '2025-07-15', 'Pengumuman kelulusan seleksi tahap pertama'),
('Daftar Ulang', '2025-07-16', '2025-07-25', 'Daftar ulang bagi siswa yang dinyatakan diterima'),
('Awal Tahun Ajaran Baru', '2025-07-28', '2025-07-28', 'Hari pertama masuk sekolah tahun ajaran 2025/2026');

-- Pengumuman
INSERT INTO pengumuman (judul, isi, status, created_by) VALUES
('Selamat Datang di PPDB Online 2025/2026',
'Penerimaan Peserta Didik Baru (PPDB) SMK IT Amal Islami Tahun Ajaran 2025/2026 resmi dibuka. Pendaftaran dilakukan secara online melalui website ini. Isi formulir pendaftaran dengan lengkap dan benar.',
'published', 1),
('Informasi Program Keahlian yang Tersedia',
'SMK IT Amal Islami membuka 2 Program Keahlian:\n\n1. RPL (Rekayasa Perangkat Lunak)\nKuota: 72 siswa\nFokus pada pemrograman, pengembangan aplikasi, dan sistem informasi.\n\n2. DKV (Desain Komunikasi Visual)\nKuota: 36 siswa\nFokus pada desain grafis, ilustrasi, dan media komunikasi visual.',
'published', 1);
