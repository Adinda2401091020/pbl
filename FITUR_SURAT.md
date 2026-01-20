# 📋 Panduan Fitur Surat Permohonan dan Kelola Mahasiswa

## ✅ Apa yang Sudah Ditambahkan

### 1. **Menu Jurusan - Kelola Mahasiswa** ✨
- **File**: `jurusan/kelola_mahasiswa.php`
- **Fitur**:
  - Melihat daftar mahasiswa sesuai jurusan
  - Filter berdasarkan nama/NIM dan status akademik
  - Statistik mahasiswa (Total, Aktif, Sedang Magang)
  - Responsive table dengan informasi lengkap

### 2. **Menu Jurusan - Surat Permohonan** 📄
- **File**: `jurusan/kelola_surat_permohonan.php`
- **Fitur**:
  - Melihat semua surat permohonan dari mahasiswa jurusan
  - Filter berdasarkan status dan pencarian
  - **Tombol Cetak Halaman** (🖨️) - Langsung cetak halaman saat ini
  - Tombol **Lihat Detail** untuk melihat surat secara detail
  - Statistik surat permohonan per status

### 3. **Detail Surat Permohonan (Print)** 🖨️
- **File**: `jurusan/detail_surat_permohonan.php`
- **Fitur**:
  - Tampilan profesional surat permohonan
  - Data mahasiswa, perusahaan, dan magang
  - Optimasi untuk print (header, footer, tanda tangan)
  - Format rapi dengan border dan section terpisah

### 4. **Admin - Surat Pengantar Update** 📄
- **File**: `admin/kelola_surat_pengantar.php` (UPDATED)
- **Fitur Baru**:
  - **Tombol Cetak Halaman** (🖨️) - Print seluruh halaman
  - Tombol **Lihat Detail** untuk setiap pengajuan
  - Membuka window baru dengan detail surat

### 5. **Detail Surat Pengantar (Print)** 🖨️
- **File**: `admin/detail_surat_pengantar.php`
- **Fitur**:
  - Tampilan profesional surat pengantar
  - Mirip dengan surat permohonan tapi dari Admin
  - Siap untuk diprint atau disimpan sebagai PDF

## 🎯 Cara Menggunakan

### Untuk Role Jurusan:

1. **Kelola Mahasiswa**:
   - Klik menu **Kelola Mahasiswa** di sidebar
   - Lihat daftar semua mahasiswa di jurusan Anda
   - Gunakan filter untuk mencari mahasiswa tertentu
   - Lihat statistik mahasiswa aktif dan sedang magang

2. **Surat Permohonan**:
   - Klik menu **Surat Permohonan** di sidebar
   - Lihat semua surat permohonan dari mahasiswa
   - Klik **🖨️ Cetak Halaman** untuk print daftar surat
   - Klik **👁️ Lihat** untuk melihat detail surat
   - Di halaman detail, klik **Print** atau Ctrl+P untuk cetak

### Untuk Role Admin:

1. **Kelola Pengajuan**:
   - Klik menu **Kelola Pengajuan** di sidebar
   - Lihat daftar semua pengajuan dari semua mahasiswa
   - Klik **🖨️ Cetak Halaman** untuk print daftar
   - Klik **👁️ Lihat** untuk melihat detail surat pengantar
   - Di halaman detail, klik **Print** atau Ctrl+P untuk cetak

## 🖨️ Fitur Print

Ada 2 cara untuk print:

### Cara 1: Print Halaman Daftar
- Klik tombol **🖨️ Cetak Halaman** (di header setiap halaman)
- Akan print tabel lengkap dengan semua data yang ditampilkan
- Cocok untuk laporan dan dokumentasi

### Cara 2: Print Detail Surat
- Klik tombol **👁️ Lihat** pada salah satu baris
- Window baru akan membuka dengan detail lengkap surat
- Klik **Print** atau tekan **Ctrl+P**
- Format profesional dengan tempat tanda tangan

## 📊 Update Header Menu

### Menu Jurusan (Updated):
```
📊 Dashboard
✅ Verifikasi Data
👥 Kelola Mahasiswa ← BARU (sebelumnya tidak bisa diklik)
📄 Surat Permohonan ← BARU
📊 Rekap
👤 Profil
```

### Menu Admin (sudah ada):
```
📊 Dashboard
👥 Kelola Jurusan
🏢 Kelola Perusahaan
👨‍🎓 Kelola Mahasiswa
📄 Kelola Pengajuan (dengan tombol cetak)
📊 Laporan
👤 Profil
```

## 📁 File yang Ditambahkan/Diubah

### File Baru (Ditambahkan):
- ✨ `jurusan/kelola_mahasiswa.php` - Menu kelola mahasiswa untuk jurusan
- ✨ `jurusan/kelola_surat_permohonan.php` - Menu surat permohonan untuk jurusan
- ✨ `jurusan/detail_surat_permohonan.php` - Halaman detail surat permohonan (print)
- ✨ `admin/detail_surat_pengantar.php` - Halaman detail surat pengantar (print)
- ✨ `assets/css/print.css` - CSS khusus untuk print

### File yang Diubah:
- 🔄 `admin/header.php` - Update menu jurusan & link Surat Permohonan
- 🔄 `admin/kelola_surat_pengantar.php` - Tambah tombol cetak & lihat detail

## ✅ Testing Checklist

- [ ] Login sebagai role **jurusan_ti**
- [ ] Klik menu **Kelola Mahasiswa** - harus bisa dibuka dan menampilkan list
- [ ] Klik menu **Surat Permohonan** - harus bisa dibuka
- [ ] Di halaman surat permohonan, klik **🖨️ Cetak Halaman** - window print harus muncul
- [ ] Klik salah satu tombol **👁️ Lihat** - window baru dengan detail harus terbuka
- [ ] Login sebagai role **admin**
- [ ] Klik menu **Kelola Pengajuan**
- [ ] Klik tombol **🖨️ Cetak Halaman** - harus bisa print
- [ ] Klik tombol **👁️ Lihat** - window detail harus terbuka
- [ ] Coba print dengan Ctrl+P di halaman detail

## 🎨 Styling

- Semua halaman menggunakan tema orange (#E67E22)
- Responsive design untuk semua ukuran layar
- Optimasi khusus untuk print (tanpa sidebar, header clean)
- Format surat profesional dengan tempat tanda tangan

## 📝 Catatan

- Password masih plain text "admin123" untuk development
- Untuk production, gunakan bcrypt hashing
- Tombol cetak menggunakan browser built-in print (Ctrl+P)
- Bisa disimpan sebagai PDF menggunakan "Save as PDF" di print dialog

