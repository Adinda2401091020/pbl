<?php
// ============================================================
// Fitur: Template Header
// Deskripsi: Header dan navigasi universal untuk dashboard
// ============================================================

require_once __DIR__ . '/../includes/functions.php';
cek_login();

$notifikasi_belum_dibaca = ambil_notifikasi_belum_dibaca($_SESSION['id_user']);
$jumlah_notifikasi = count($notifikasi_belum_dibaca);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>SIGMA PNP</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
    <!-- Fitur: Header Navigasi Utama -->
    <header>
        <div class="header-content">
            <!-- Logo dan Judul -->
            <a href="<?php echo base_url('index.php'); ?>" class="header-logo" style="text-decoration: none;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background-color: white; display: flex; align-items: center; justify-content: center; color: #E67E22; font-size: 28px; font-weight: bold;">
                    Σ
                </div>
                <div class="header-title" style="margin: 0;">
                    <h1 style="margin: 0; font-size: 22px;">SIGMA PNP</h1>
                    <p style="margin: 0; font-size: 11px;">Sistem Manajemen Magang</p>
                </div>
            </a>

            <!-- Menu Navigasi dan User -->
            <div class="nav-wrapper">
                <nav style="display: flex; gap: 20px;">
                    <?php if ($_SESSION['role'] === 'mahasiswa'): ?>
                        <a href="<?php echo base_url('mahasiswa/dashboard.php'); ?>" style="color: white; text-decoration: none;">Dashboard</a>
                        <a href="<?php echo base_url('mahasiswa/form_pengajuan.php'); ?>" style="color: white; text-decoration: none;">Pengajuan</a>
                    <?php elseif ($_SESSION['role'] === 'jurusan'): ?>
                        <a href="<?php echo base_url('jurusan/dashboard.php'); ?>" style="color: white; text-decoration: none;">Dashboard</a>
                        <a href="<?php echo base_url('jurusan/verifikasi_pengajuan.php'); ?>" style="color: white; text-decoration: none;">Verifikasi</a>
                    <?php elseif ($_SESSION['role'] === 'perusahaan'): ?>
                        <a href="<?php echo base_url('perusahaan/dashboard.php'); ?>" style="color: white; text-decoration: none;">Dashboard</a>
                        <a href="<?php echo base_url('perusahaan/status_permohonan.php'); ?>" style="color: white; text-decoration: none;">Permohonan</a>
                    <?php elseif ($_SESSION['role'] === 'admin'): ?>
                        <a href="<?php echo base_url('admin/dashboard.php'); ?>" style="color: white; text-decoration: none;">Dashboard</a>
                        <a href="<?php echo base_url('admin/kelola_surat_pengantar.php'); ?>" style="color: white; text-decoration: none;">Data</a>
                    <?php elseif ($_SESSION['role'] === 'uks'): ?>
                        <a href="<?php echo base_url('uks/dashboard.php'); ?>" style="color: white; text-decoration: none;">Dashboard</a>
                        <a href="<?php echo base_url('uks/rekap_masuk.php'); ?>" style="color: white; text-decoration: none;">Rekap</a>
                    <?php endif; ?>
                </nav>

                <div class="user-menu" style="display: flex; align-items: center; gap: 15px;">
                    <!-- Notifikasi -->
                    <div style="position: relative; color: white;">
                        🔔 <small style="position: absolute; top: -5px; right: -5px; background: #E74C3C; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 11px;"><?php echo $jumlah_notifikasi; ?></small>
                    </div>

                    <!-- User Info -->
                    <div style="color: white; font-size: 12px; text-align: right;">
                        <strong><?php echo htmlspecialchars(substr($_SESSION['nama_lengkap'], 0, 20)); ?></strong><br>
                        <small style="opacity: 0.8; text-transform: capitalize;"><?php echo $_SESSION['role']; ?></small>
                    </div>

                    <!-- Logout -->
                    <a href="<?php echo base_url('auth/logout.php'); ?>" class="btn logout" style="margin: 0;">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Fitur: Container dengan Sidebar -->
    <div class="container-wrapper">
        <!-- Fitur: Sidebar Menu -->
        <aside class="sidebar">
            <h3 style="color: white; padding: 15px 20px; margin: 0; border-bottom: 1px solid rgba(255,255,255,0.1);">Menu</h3>
            <ul style="list-style: none;">
                <?php if ($_SESSION['role'] === 'mahasiswa'): ?>
                    <li><a href="<?php echo base_url('mahasiswa/dashboard.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Dashboard</a></li>
                    <li><a href="<?php echo base_url('mahasiswa/form_pengajuan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📝 Pengajuan Magang</a></li>
                    <li><a href="<?php echo base_url('mahasiswa/status_pkl.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📋 Riwayat Pengajuan</a></li>
                    <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px;"><a href="<?php echo base_url('mahasiswa/edit_profil.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👤 Profil</a></li>
                    <li><a href="<?php echo base_url('mahasiswa/ganti_password.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">🔐 Ganti Password</a></li>

                <?php elseif ($_SESSION['role'] === 'jurusan'): ?>
                    <li><a href="<?php echo base_url('jurusan/dashboard.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Dashboard</a></li>
                    <li><a href="<?php echo base_url('jurusan/verifikasi_pengajuan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">✅ Verifikasi Data</a></li>
                    <li><a href="<?php echo base_url('jurusan/kelola_mahasiswa.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👥 Kelola Data</a></li>
                    <li><a href="<?php echo base_url('jurusan/kelola_surat_permohonan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📄 Permohonan Magang</a></li>
                    <li><a href="<?php echo base_url('jurusan/rekap_pengajuan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Rekap</a></li>
                    <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px;"><a href="<?php echo base_url('jurusan/edit_profil.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👤 Profil</a></li>

                <?php elseif ($_SESSION['role'] === 'perusahaan'): ?>
                    <li><a href="<?php echo base_url('perusahaan/dashboard.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Dashboard</a></li>
                    <li><a href="<?php echo base_url('perusahaan/edit_profil.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">🏢 Profil Perusahaan</a></li>
                    <li><a href="<?php echo base_url('perusahaan/kelola_lowongan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📢 Kelola Lowongan</a></li>
                    <li><a href="<?php echo base_url('perusahaan/lihat_pelamar.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📋 Lihat Pelamar</a></li>
                    <li><a href="<?php echo base_url('perusahaan/monitoring_kegiatan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📅 Monitoring Kegiatan</a></li>
                    <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px;"><a href="<?php echo base_url('perusahaan/manajemen_akun.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👤 Akun</a></li>

                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <li><a href="<?php echo base_url('admin/dashboard.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Dashboard</a></li>
                    <li><a href="<?php echo base_url('admin/kelola_jurusan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👥 Kelola Jurusan</a></li>
                    <li><a href="<?php echo base_url('admin/kelola_perusahaan.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">🏢 Kelola Perusahaan</a></li>
                    <li><a href="<?php echo base_url('admin/kelola_mahasiswa.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👨‍🎓 Kelola Mahasiswa</a></li>
                    <li><a href="<?php echo base_url('admin/kelola_surat_pengantar.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📄 Kelola Pengajuan</a></li>
                    <li><a href="<?php echo base_url('admin/laporan_pkl.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Laporan</a></li>
                    <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px;"><a href="<?php echo base_url('admin/edit_profil.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👤 Profil</a></li>
                <?php elseif ($_SESSION['role'] === 'uks'): ?>
                    <li><a href="<?php echo base_url('uks/dashboard.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📊 Dashboard</a></li>
                    <li><a href="<?php echo base_url('uks/rekap_masuk.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">📄 Rekap & Antrian</a></li>
                    <li><a href="<?php echo base_url('uks/kelola_surat.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">💾 Arsip Permohonan & Pelaksanaan</a></li>
                    <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px;"><a href="<?php echo base_url('uks/edit_profil.php'); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none;">👤 Profil</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <!-- Fitur: Main Content Area -->
        <main>

