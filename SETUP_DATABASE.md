# 🚀 PANDUAN SETUP DATABASE SIGMA PNP

## 📋 Persyaratan
- XAMPP sudah terinstall dan MySQL/MariaDB berjalan
- Folder `pbl_sigmapnp` sudah ada di `C:\xampp\htdocs\`

---

## ✅ Langkah 1: Pastikan MySQL/MariaDB Berjalan

### Di XAMPP Control Panel:
1. Buka **XAMPP Control Panel**
2. Cari **MySQL** atau **MariaDB**
3. Klik tombol **START** (jika belum berjalan)
4. Status akan berubah menjadi **Running** (hijau)

Atau gunakan PowerShell:
```powershell
# Cek status MySQL
Get-Service | Where-Object {$_.Name -like '*mysql*'} | Select-Object Status
```

---

## ✅ Langkah 2: Setup Database Otomatis

### Cara Termudah: Gunakan Script Setup

1. **Buka browser** dan navigasi ke:
   ```
   http://localhost/pbl_sigmapnp/setup.php
   ```

2. **Halaman setup akan tampil** dengan informasi konfigurasi
   - Host: `localhost`
   - User: `root`
   - Database: `sigma_pnp`

3. **Klik tombol "▶️ Mulai Setup Database"**

4. **Tunggu proses selesai** - Anda akan melihat:
   - ✅ Database berhasil dibuat
   - ✅ Tabel-tabel berhasil dibuat
   - ✅ Data default berhasil diimport

5. **Selesai!** 🎉 Database sudah siap digunakan

---

## ✅ Langkah 3: Login dengan Akun Default

Setelah setup selesai, Anda bisa login dengan akun berikut:

### 👨‍💼 **Admin (Tata Usaha)**
- Username: `admin`
- Password: `admin123`
- Dashboard: Kelola semua data sistem

### 🏫 **Jurusan**
- Username: `jurusan_ti` atau `jurusan_tm`
- Password: `admin123`
- Dashboard: Verifikasi pengajuan mahasiswa

### 👨‍🎓 **Mahasiswa**
- Username: `mhs_001` atau `mhs_002`
- Password: `admin123`
- Dashboard: Ajukan magang & lihat status

### 🏢 **Perusahaan**
- Username: `perusahaan_pt1` atau `perusahaan_pt2`
- Password: `admin123`
- Dashboard: Kelola lowongan & pelamar

---

## 🔧 Setup Manual (Jika Setup Otomatis Gagal)

### Langkah 1: Buka phpMyAdmin
```
http://localhost/phpmyadmin/
```

### Langkah 2: Buat Database Baru
1. Klik tab **Databases**
2. Ketik nama: `sigma_pnp`
3. Klik **Create**

### Langkah 3: Import File SQL
1. Pilih database `sigma_pnp` yang baru dibuat
2. Klik tab **Import**
3. Klik **Choose File** dan pilih: `C:\xampp\htdocs\pbl_sigmapnp\database.sql`
4. Klik **Import**

### Langkah 4: Verifikasi
- Klik database `sigma_pnp`
- Di panel kiri, cek apakah sudah ada tabel:
  - users ✅
  - mahasiswa ✅
  - jurusan ✅
  - perusahaan ✅
  - lowongan_magang ✅
  - pengajuan_magang ✅
  - dll

---

## ❌ Troubleshooting

### Error: "Error Koneksi Database"
**Solusi:**
1. Pastikan MySQL/MariaDB berjalan di XAMPP
2. Cek file `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Password root biasanya kosong
   define('DB_NAME', 'sigma_pnp');
   ```

### Error: "Database tidak ditemukan"
**Solusi:**
- Jalankan setup.php lagi
- Atau buat database manual via phpMyAdmin

### Error: "Table tidak ada"
**Solusi:**
- Pastikan file database.sql sudah di-import dengan lengkap
- Cek apakah ada error saat import

---

## 📚 File Penting
- `includes/config.php` - Konfigurasi database
- `includes/db.php` - Koneksi database
- `database.sql` - Struktur & data database
- `setup.php` - Script setup otomatis

---

## 🎯 Verifikasi Setup Berhasil

Untuk memastikan setup berhasil:

1. **Akses halaman login:**
   ```
   http://localhost/pbl_sigmapnp/auth/login.php
   ```

2. **Coba login dengan akun admin:**
   - Username: `admin`
   - Password: `admin123`
   - Role: Admin Tata Usaha

3. **Jika berhasil**, Anda akan masuk ke dashboard admin ✅

---

## 💾 Backup Database (Opsional)

Untuk backup database SIGMA PNP:

1. Buka phpMyAdmin
2. Pilih database `sigma_pnp`
3. Klik menu **Export**
4. Pilih format: **SQL**
5. Klik **Go**

---

**Selamat! Database SIGMA PNP sudah siap digunakan! 🚀**
