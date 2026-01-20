-- ============================================================
-- Database SIGMA PNP - Sistem Informasi Manajemen Magang Kampus
-- ============================================================
-- Nama: SIGMA PNP Magang
-- Deskripsi: Sistem manajemen pengajuan dan monitoring magang mahasiswa
-- ============================================================

CREATE DATABASE IF NOT EXISTS sigma_pnp;
USE sigma_pnp;

-- ============================================================
-- Tabel: users
-- Deskripsi: Tabel users untuk semua role (admin, jurusan, perusahaan, mahasiswa)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'jurusan', 'perusahaan', 'mahasiswa') NOT NULL,
    no_telepon VARCHAR(20),
    alamat TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- Tabel: jurusan
-- Deskripsi: Data jurusan di kampus
-- ============================================================
CREATE TABLE IF NOT EXISTS jurusan (
    id_jurusan INT PRIMARY KEY AUTO_INCREMENT,
    nama_jurusan VARCHAR(100) NOT NULL,
    kode_jurusan VARCHAR(10) UNIQUE NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- Tabel: mahasiswa
-- Deskripsi: Data detail mahasiswa
-- ============================================================
CREATE TABLE IF NOT EXISTS mahasiswa (
    id_mahasiswa INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT UNIQUE,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_telepon VARCHAR(20),
    jenis_kelamin ENUM('L', 'P'),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    alamat TEXT,
    id_jurusan INT NOT NULL,
    semester INT,
    cv_path VARCHAR(255),
    surat_pengantar_path VARCHAR(255),
    proposal_path VARCHAR(255),
    status_akademik ENUM('aktif', 'cuti', 'lulus', 'tidak_aktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan)
);

-- ============================================================
-- Tabel: perusahaan
-- Deskripsi: Data perusahaan tempat magang
-- ============================================================
CREATE TABLE IF NOT EXISTS perusahaan (
    id_perusahaan INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT UNIQUE,
    nama_perusahaan VARCHAR(150) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_telepon VARCHAR(20),
    alamat TEXT,
    bidang_usaha VARCHAR(100),
    kontak_person VARCHAR(100),
    posisi_kontak VARCHAR(50),
    persyaratan_magang TEXT,
    logo_path VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- ============================================================
-- Tabel: lowongan_magang
-- Deskripsi: Lowongan magang yang dibuka perusahaan
-- ============================================================
CREATE TABLE IF NOT EXISTS lowongan_magang (
    id_lowongan INT PRIMARY KEY AUTO_INCREMENT,
    id_perusahaan INT NOT NULL,
    posisi_magang VARCHAR(100) NOT NULL,
    deskripsi_pekerjaan TEXT,
    kuota INT,
    kuota_terisi INT DEFAULT 0,
    durasi_magang INT COMMENT 'dalam bulan',
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    persyaratan TEXT,
    status ENUM('aktif', 'tutup') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_perusahaan) REFERENCES perusahaan(id_perusahaan)
);

-- ============================================================
-- Tabel: pengajuan_magang
-- Deskripsi: Tracking status pengajuan magang dari awal hingga akhir
-- ============================================================
CREATE TABLE IF NOT EXISTS pengajuan_magang (
    id_pengajuan INT PRIMARY KEY AUTO_INCREMENT,
    id_mahasiswa INT NOT NULL,
    id_lowongan INT NOT NULL,
    id_jurusan INT NOT NULL,
    id_perusahaan INT NOT NULL,
    status ENUM('diajukan', 'verifikasi_jurusan', 'diajukan_ke_perusahaan', 'diterima', 'ditolak', 'dibatalkan') DEFAULT 'diajukan',
    catatan_jurusan TEXT,
    catatan_perusahaan TEXT,
    catatan_admin TEXT,
    surat_pengantar_path VARCHAR(255),
    file_cv VARCHAR(255),
    file_surat_permohonan VARCHAR(255),
    tgl_ajukan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tgl_terima TIMESTAMP NULL,
    tgl_tolak TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
    FOREIGN KEY (id_lowongan) REFERENCES lowongan_magang(id_lowongan),
    FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan),
    FOREIGN KEY (id_perusahaan) REFERENCES perusahaan(id_perusahaan)
);

-- ============================================================
-- Tabel: kegiatan_magang
-- Deskripsi: Update progres dan kegiatan selama magang berlangsung
-- ============================================================
CREATE TABLE IF NOT EXISTS kegiatan_magang (
    id_kegiatan INT PRIMARY KEY AUTO_INCREMENT,
    id_pengajuan INT NOT NULL,
    tanggal_kegiatan DATE,
    deskripsi_kegiatan TEXT,
    output_kegiatan TEXT,
    status_progres ENUM('ongoing', 'selesai') DEFAULT 'ongoing',
    input_oleh ENUM('perusahaan', 'mahasiswa') DEFAULT 'perusahaan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengajuan) REFERENCES pengajuan_magang(id_pengajuan)
);

-- ============================================================
-- Tabel: notifikasi
-- Deskripsi: Sistem notifikasi untuk user sesuai role dan aktivitas
-- ============================================================
CREATE TABLE IF NOT EXISTS notifikasi (
    id_notifikasi INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    tipe_notifikasi VARCHAR(50),
    judul VARCHAR(150),
    pesan TEXT,
    link_aksi VARCHAR(255),
    dibaca BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

-- ============================================================
-- Tabel: audit_log
-- Deskripsi: Mencatat semua aktivitas penting untuk audit sistem
-- ============================================================
CREATE TABLE IF NOT EXISTS audit_log (
    id_audit INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    aksi VARCHAR(100),
    tabel_target VARCHAR(50),
    id_target INT,
    deskripsi TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

-- ============================================================
-- Tabel: riwayat_password
-- Descripsi: Tracking perubahan password user
-- ============================================================
CREATE TABLE IF NOT EXISTS riwayat_password (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    password_lama VARCHAR(255),
    password_baru VARCHAR(255),
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

-- ============================================================
-- INDEX untuk performa query
-- ============================================================
CREATE INDEX idx_user_role ON users(role);
CREATE INDEX idx_pengajuan_status ON pengajuan_magang(status);
CREATE INDEX idx_notifikasi_user ON notifikasi(id_user);
CREATE INDEX idx_audit_user ON audit_log(id_user);

-- ============================================================
-- Data Default
-- ============================================================

-- Data Jurusan
INSERT INTO jurusan (nama_jurusan, kode_jurusan, deskripsi) VALUES
('Teknologi Informasi', 'TI', 'Program studi bidang Teknologi Informasi dan Komputer'),
('Teknik Mesin', 'TM', 'Program studi bidang Teknik Mesin dan Otomotif'),
('Administrasi Bisnis', 'AB', 'Program studi bidang Administrasi dan Manajemen Bisnis'),
('Teknik Sipil', 'TS', 'Program studi bidang Teknik Sipil dan Konstruksi'),
('Akuntansi', 'AK', 'Program studi bidang Akuntansi dan Keuangan');

-- ============================================================
-- Seed Data (Data Default untuk Testing)
-- Password: admin123 (bcrypt hash)
-- ============================================================

-- Fitur: User Default
-- Password: admin123 (plain text untuk development)
INSERT INTO users (username, password, email, nama_lengkap, role, status) VALUES
('admin', 'admin123', 'admin@sigmapnp.ac.id', 'Administrator SIGMA PNP', 'admin', 'aktif'),
('jurusan_ti', 'admin123', 'jurusan.ti@sigmapnp.ac.id', 'Koordinator Teknologi Informasi', 'jurusan', 'aktif'),
('jurusan_tm', 'admin123', 'jurusan.tm@sigmapnp.ac.id', 'Koordinator Teknik Mesin', 'jurusan', 'aktif'),
('mhs_001', 'admin123', 'budi.santoso@student.ac.id', 'Budi Santoso', 'mahasiswa', 'aktif'),
('mhs_002', 'admin123', 'siti.nurhaliza@student.ac.id', 'Siti Nurhaliza', 'mahasiswa', 'aktif'),
('perusahaan_pt1', 'admin123', 'hr@pt-teknologi.com', 'PT Teknologi Indonesia', 'perusahaan', 'aktif'),
('perusahaan_pt2', 'admin123', 'hr@pt-konstruksi.com', 'PT Konstruksi Nusantara', 'perusahaan', 'aktif');

-- Fitur: Mahasiswa Default
INSERT INTO mahasiswa (id_user, nim, nama_lengkap, email, no_telepon, alamat, id_jurusan, semester, status_akademik) VALUES
(4, '2021001', 'Budi Santoso', 'budi.santoso@student.ac.id', '08123456789', 'Jl. Merdeka No. 10, Jakarta', 1, 6, 'aktif'),
(5, '2021002', 'Siti Nurhaliza', 'siti.nurhaliza@student.ac.id', '08234567890', 'Jl. Sudirman No. 15, Bandung', 1, 6, 'aktif');

-- Fitur: Perusahaan Default
INSERT INTO perusahaan (id_user, nama_perusahaan, email, no_telepon, alamat, bidang_usaha, kontak_person, status) VALUES
(6, 'PT Teknologi Indonesia', 'hr@pt-teknologi.com', '02156789012', 'Jl. Gatot Subroto No. 100, Jakarta Selatan', 'Information Technology', 'Hendra Wijaya', 'aktif'),
(7, 'PT Konstruksi Nusantara', 'hr@pt-konstruksi.com', '02234567890', 'Jl. Ahmad Yani No. 20, Bandung', 'Engineering & Construction', 'Bambang Sutrisno', 'aktif');

-- Fitur: Lowongan Magang Default
INSERT INTO lowongan_magang (id_perusahaan, posisi_magang, deskripsi_pekerjaan, kuota, durasi_magang, status) VALUES
(1, 'Junior Web Developer', 'Mengembangkan aplikasi web menggunakan PHP dan JavaScript', 5, 3, 'aktif'),
(1, 'IT Support', 'Memberikan dukungan teknis kepada pengguna', 3, 3, 'aktif'),
(2, 'Surveyor', 'Melakukan survei lapangan untuk proyek konstruksi', 4, 4, 'aktif'),
(2, 'Design Drafter', 'Membuat desain teknis proyek', 2, 3, 'aktif');
