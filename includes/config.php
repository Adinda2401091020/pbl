<?php
// ============================================================
// Fitur: Konfigurasi Sistem
// Deskripsi: File konfigurasi untuk database dan setting umum
// ============================================================

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sigma_pnp');

// Konfigurasi Aplikasi
define('APP_NAME', 'SIGMA PNP');
define('APP_SUBTITLE', 'Sistem Informasi Manajemen Magang Kampus');
define('APP_URL', 'http://localhost/pbl_sigmapnp');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Konfigurasi Session
define('SESSION_TIMEOUT', 3600); // 1 jam dalam detik
define('SESSION_NAME', 'sigma_pnp_session');

// Warna Kampus
define('PRIMARY_COLOR', '#E67E22'); // Orange
define('SECONDARY_COLOR', '#34495E'); // Dark gray
define('SUCCESS_COLOR', '#27AE60'); // Green
define('ERROR_COLOR', '#E74C3C'); // Red
define('WARNING_COLOR', '#F39C12'); // Yellow

// Role permissions (siapa bisa akses apa)
$ROLE_PERMISSIONS = [
    'admin' => ['all'],
    'jurusan' => ['dashboard', 'mahasiswa', 'verifikasi', 'laporan'],
    'perusahaan' => ['dashboard', 'lowongan', 'seleksi', 'kegiatan'],
    'mahasiswa' => ['dashboard', 'profil', 'pengajuan', 'monitoring']
];

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting
if ($_SERVER['HTTP_HOST'] == 'localhost') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
