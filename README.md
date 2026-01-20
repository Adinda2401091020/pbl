# SIGMA PNP - Sistem Informasi Manajemen Magang Kampus

## 🎯 Deskripsi Sistem
SIGMA PNP adalah sistem web untuk mengelola proses pengajuan dan monitoring magang mahasiswa di kampus. Sistem ini mendukung 4 user roles:

- **Admin/Tata Usaha** - Mengelola keseluruhan sistem
- **Jurusan** - Memverifikasi pengajuan mahasiswa
- **Mahasiswa** - Mengajukan dan monitoring magang
- **Perusahaan** - Mengelola lowongan dan pelamar

---

## 🚀 Quick Start

### 1. Cek Prerequisite
- ✅ XAMPP sudah terinstall
- ✅ MySQL/MariaDB berjalan
- ✅ Folder `pbl_sigmapnp` ada di `C:\xampp\htdocs\`

### 2. Setup Database (3 Cara)

#### Cara 1: Setup Otomatis (RECOMMENDED) ⭐
```
http://localhost/pbl_sigmapnp/setup.php
```
Klik tombol "▶️ Mulai Setup Database" - selesai!

#### Cara 2: Test Dulu
Untuk cek apakah koneksi sudah benar:
```
http://localhost/pbl_sigmapnp/test_db.php
```

#### Cara 3: Manual via phpMyAdmin
1. Buka http://localhost/phpmyadmin/
2. Buat database baru: `sigma_pnp`
3. Import file `database.sql`

### 3. Login
```
http://localhost/pbl_sigmapnp/auth/login.php
```

**Akun Default:**
| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| Jurusan TI | `jurusan_ti` | `admin123` |
| Mahasiswa | `mhs_001` | `admin123` |
| Perusahaan | `perusahaan_pt1` | `admin123` |

---

## 📁 Struktur Folder

```
pbl_sigmapnp/
├── admin/                    # Dashboard & fitur admin
│   ├── dashboard.php        # Admin dashboard
│   ├── kelola_jurusan.php   # Kelola data jurusan
│   ├── kelola_perusahaan.php
│   ├── kelola_surat_pengantar.php
│   ├── laporan_pkl.php
│   ├── header.php           # Universal header
│   └── footer.php
├── mahasiswa/               # Fitur mahasiswa
│   ├── dashboard.php
│   ├── form_pengajuan.php
│   ├── status_pkl.php
│   ├── header.php
│   └── footer.php
├── jurusan/                 # Fitur jurusan
│   ├── dashboard.php
│   ├── verifikasi_pengajuan.php
│   ├── rekap_pengajuan.php
│   ├── header.php
│   └── footer.php
├── perusahaan/              # Fitur perusahaan
│   ├── dashboard.php
│   ├── status_permohonan.php
│   ├── header.php
│   └── footer.php
├── auth/                    # Sistem login
│   ├── login.php
│   ├── auth_process.php
│   └── logout.php
├── includes/                # Library & helper
│   ├── config.php          # Konfigurasi database
│   ├── db.php              # Koneksi database
│   ├── functions.php       # 30+ helper functions
├── assets/
│   └── css/
│       └── style.css       # Orange theme 800+ lines
├── database.sql            # Struktur database
├── index.php               # Landing page
├── setup.php               # Database setup
├── test_db.php             # Test koneksi
└── README.md               # File ini
```

---

## 🔧 Konfigurasi

### File: `includes/config.php`
```php
define('DB_HOST', 'localhost');  // Host MySQL
define('DB_USER', 'root');       // Username MySQL
define('DB_PASS', '');           // Password MySQL (kosong)
define('DB_NAME', 'sigma_pnp');  // Nama database
```

**Jika MySQL Anda pakai password:**
```php
define('DB_PASS', 'your_password');
```

---

## 🎨 Design & Styling

- **Color Scheme:** Orange (#E67E22) - warna kampus
- **Framework:** Pure CSS3 (tanpa Bootstrap)
- **Responsive:** Bekerja di desktop & mobile
- **Fitur:**
  - Header dengan navigation bar
  - Sidebar menu per role
  - Card-based layout
  - Status badges dengan warna-coding
  - Responsive table

---

## 👥 Fitur Per Role

### 1. ADMIN (Tata Usaha)
- 📊 Dashboard dengan statistik
- 👥 Kelola Jurusan - CRUD jurusan
- 🏢 Kelola Perusahaan - CRUD perusahaan
- 📄 Kelola Pengajuan - Review semua aplikasi
- 📊 Laporan PKL - Export & statistik
- 👤 Profil - Edit data admin

### 2. JURUSAN
- 📊 Dashboard - Overview pengajuan
- ✅ Verifikasi Pengajuan - Verifikasi dokumen
- 📊 Rekap Pengajuan - Laporan & statistik
- 👥 Kelola Mahasiswa - Lihat data mahasiswa
- 👤 Profil - Edit data jurusan

### 3. MAHASISWA
- 📊 Dashboard - Status pengajuan
- 📝 Form Pengajuan - Ajukan magang
- 📋 Status PKL - Lihat riwayat aplikasi
- 👤 Profil - Edit data diri
- 🔐 Ganti Password

### 4. PERUSAHAAN
- 📊 Dashboard - Overview lowongan
- 📋 Status Permohonan - Lihat pelamar
- 📢 Kelola Lowongan - Buat/edit lowongan
- 📊 Monitoring Kegiatan - Pantau magang
- 👤 Profil Perusahaan - Edit data

---

## 🔐 Security

- ✅ Password hashing dengan bcrypt
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS prevention (htmlspecialchars)
- ✅ Session timeout (3600 detik)
- ✅ Role-based access control
- ✅ Audit logging untuk semua aksi

---

## 📊 Database Schema

**11 Tabel Utama:**

1. **users** - Data login semua role
2. **mahasiswa** - Data detail mahasiswa
3. **jurusan** - Data program studi
4. **perusahaan** - Data perusahaan
5. **lowongan_magang** - Lowongan dari perusahaan
6. **pengajuan_magang** - Tracking status aplikasi
7. **kegiatan_magang** - Progress kegiatan
8. **notifikasi** - Sistem notifikasi
9. **audit_log** - Log semua aktivitas
10. **riwayat_password** - Tracking password changes
11. **riwayat_sesi** - Tracking login sessions (opsional)

---

## 🛠️ Teknologi

- **Backend:** PHP 7.0+ (MySQLi Procedural)
- **Database:** MySQL 5.7+ / MariaDB
- **Frontend:** HTML5 + CSS3 (Pure CSS, tanpa framework)
- **Server:** Apache (XAMPP)

---

## 📝 Default Data

Setelah setup, sistem sudah terisi dengan:
- ✅ 3 Jurusan (TI, Teknik Mesin, Administrasi Bisnis, Teknik Sipil, Akuntansi)
- ✅ 2 Mahasiswa (Budi Santoso, Siti Nurhaliza)
- ✅ 2 Perusahaan (PT Teknologi, PT Konstruksi)
- ✅ 4 Lowongan Magang

---

## 🐛 Troubleshooting

### Q: Setup page tidak muncul
**A:** Pastikan file `setup.php` ada di root folder. Buka:
```
http://localhost/pbl_sigmapnp/setup.php
```

### Q: Koneksi database gagal
**A:** 
1. Cek apakah MySQL berjalan di XAMPP
2. Buka `test_db.php` untuk diagnosis
3. Verifikasi konfigurasi di `includes/config.php`

### Q: Login gagal
**A:**
1. Pastikan database sudah di-import
2. Periksa apakah user `admin` ada di tabel `users`
3. Password default adalah `admin123`

### Q: Halaman blank/error
**A:**
1. Buka `test_db.php` untuk cek error details
2. Pastikan semua tabel sudah dibuat
3. Check PHP error log di XAMPP

---

## 📞 Support

Untuk bantuan lebih lanjut:
1. Buka `test_db.php` - detail error biasanya ada di sini
2. Cek file `setup.php` - pastikan database setup berhasil
3. Review `SETUP_DATABASE.md` - panduan lengkap

---

## 📄 File Penting

| File | Fungsi |
|------|--------|
| `setup.php` | Database setup otomatis |
| `test_db.php` | Test koneksi database |
| `database.sql` | Struktur & data database |
| `includes/config.php` | Konfigurasi sistem |
| `includes/functions.php` | 30+ helper functions |
| `auth/login.php` | Halaman login |

---

## ✅ Checklist Setelah Install

- [ ] XAMPP MySQL running
- [ ] File `pbl_sigmapnp` di `htdocs`
- [ ] Jalankan `setup.php`
- [ ] Database `sigma_pnp` dibuat
- [ ] Login dengan akun default berhasil
- [ ] Dashboard tampil dengan benar
- [ ] Menu sidebar berfungsi

---

**Selamat! Sistem SIGMA PNP siap digunakan! 🎉**

Last Updated: January 19, 2026
Version: 1.0
