<?php
// ============================================================
// Fitur: Fungsi-Fungsi Umum
// Deskripsi: Helper functions untuk aplikasi SIGMA PNP
// ============================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';

// ============================================================
// Fitur: Session Management
// ============================================================

// Fitur: Inisialisasi session
function inisialisasi_session() {
    if (session_status() == PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
        
        // Cek session timeout
        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
                session_destroy();
                header("Location: " . base_url("auth/login.php?msg=session_expired"));
                exit;
            }
        }
        $_SESSION['last_activity'] = time();
    }
}

// Fitur: Cek apakah user sudah login
function sudah_login() {
    inisialisasi_session();
    return isset($_SESSION['id_user']) && !empty($_SESSION['id_user']);
}

// Fitur: Redirect jika tidak login
function cek_login() {
    if (!sudah_login()) {
        header("Location: " . base_url("auth/login.php"));
        exit;
    }
}

// Fitur: Cek role user
function cek_role($role_yang_diizinkan = []) {
    global $koneksi;
    cek_login();
    
    if (!in_array($_SESSION['role'], $role_yang_diizinkan)) {
        die("<h3>Akses Ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.</h3>");
    }
}

// ============================================================
// Fitur: URL Helper
// ============================================================

// Fitur: Base URL aplikasi
function base_url($path = "") {
    return APP_URL . "/" . $path;
}

// ============================================================
// Fitur: Enkripsi dan Hashing Password
// ============================================================

// Fitur: Hash password dengan bcrypt
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Fitur: Verifikasi password
function verifikasi_password($password, $hash) {
    return $password == $hash;
}

// ============================================================
// Fitur: Validasi Input
// ============================================================

// Fitur: Bersihkan input dari XSS
function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Fitur: Validasi email
function validasi_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fitur: Validasi nomor telepon
function validasi_telepon($telepon) {
    return preg_match('/^(\+62|0)[0-9]{8,12}$/', $telepon);
}

// ============================================================
// Fitur: Database Queries Helper
// ============================================================

// Fitur: Ambil data user berdasarkan ID
function ambil_user($id_user) {
    global $koneksi;
    $id_user = (int)$id_user;
    $result = $koneksi->query("SELECT * FROM users WHERE id_user = $id_user");
    return $result->fetch_assoc();
}

// Fitur: Ambil data mahasiswa berdasarkan ID user
function ambil_mahasiswa($id_user) {
    global $koneksi;
    $id_user = (int)$id_user;
    $result = $koneksi->query("SELECT * FROM mahasiswa WHERE id_user = $id_user");
    return $result->fetch_assoc();
}

// Fitur: Ambil semua jurusan
function ambil_semua_jurusan() {
    global $koneksi;
    $result = $koneksi->query("SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
    $jurusan = [];
    while ($row = $result->fetch_assoc()) {
        $jurusan[] = $row;
    }
    return $jurusan;
}

// Fitur: Hitung jumlah baris
function hitung_data($tabel, $kondisi = "") {
    global $koneksi;
    $sql = "SELECT COUNT(*) as total FROM $tabel";
    if (!empty($kondisi)) {
        $sql .= " WHERE $kondisi";
    }
    $result = $koneksi->query($sql);
    $data = $result->fetch_assoc();
    return $data['total'];
}

// ============================================================
// Fitur: Notifikasi
// ============================================================

// Fitur: Buat notifikasi untuk user
function buat_notifikasi($id_user, $tipe, $judul, $pesan, $link = "") {
    global $koneksi;
    $id_user = (int)$id_user;
    $tipe = bersihkan_input($tipe);
    $judul = bersihkan_input($judul);
    $pesan = bersihkan_input($pesan);
    $link = bersihkan_input($link);
    
    $sql = "INSERT INTO notifikasi (id_user, tipe_notifikasi, judul, pesan, link_aksi) 
            VALUES ($id_user, '$tipe', '$judul', '$pesan', '$link')";
    return $koneksi->query($sql);
}

// Fitur: Ambil notifikasi belum dibaca
function ambil_notifikasi_belum_dibaca($id_user) {
    global $koneksi;
    $id_user = (int)$id_user;
    $result = $koneksi->query("SELECT * FROM notifikasi WHERE id_user = $id_user AND dibaca = 0 ORDER BY created_at DESC");
    $notifikasi = [];
    while ($row = $result->fetch_assoc()) {
        $notifikasi[] = $row;
    }
    return $notifikasi;
}

// ============================================================
// Fitur: Audit Log
// ============================================================

// Fitur: Catat aktivitas ke audit log
function catat_audit($id_user, $aksi, $tabel, $id_target, $deskripsi = "") {
    global $koneksi;
    $id_user = (int)$id_user;
    $aksi = bersihkan_input($aksi);
    $tabel = bersihkan_input($tabel);
    $id_target = (int)$id_target;
    $deskripsi = bersihkan_input($deskripsi);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    $sql = "INSERT INTO audit_log (id_user, aksi, tabel_target, id_target, deskripsi, ip_address) 
            VALUES ($id_user, '$aksi', '$tabel', $id_target, '$deskripsi', '$ip_address')";
    return $koneksi->query($sql);
}

// ============================================================
// Fitur: Format tanggal
// ============================================================

// Fitur: Format tanggal ke bahasa Indonesia
function format_tanggal($tanggal, $format = "d F Y") {
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    
    $tgl = explode('-', $tanggal);
    return $tgl[2] . ' ' . $bulan[$tgl[1]] . ' ' . $tgl[0];
}

// ============================================================
// Fitur: Helper Upload File
// ============================================================

// Fitur: Upload file ke server
function upload_file($file, $folder = "documents") {
    $target_dir = UPLOAD_PATH . $folder . "/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . "_" . basename($file["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $folder . "/" . $file_name;
    }
    return false;
}

// ============================================================
// Fitur: Validasi Upload
// ============================================================

// Fitur: Validasi file upload
function validasi_upload($file, $max_size = 5242880, $allowed_types = ['pdf', 'doc', 'docx']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    if ($file['size'] > $max_size) {
        return false;
    }
    
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_ext, $allowed_types)) {
        return false;
    }
    
    return true;
}

// ============================================================
// Fitur: Messages/Flash Messages
// ============================================================

// Fitur: Set pesan flash
function set_pesan($tipe, $pesan) {
    $_SESSION['pesan_tipe'] = $tipe;
    $_SESSION['pesan'] = $pesan;
}

// Fitur: Ambil pesan flash
function ambil_pesan() {
    if (isset($_SESSION['pesan'])) {
        $pesan = [
            'tipe' => $_SESSION['pesan_tipe'],
            'teks' => $_SESSION['pesan']
        ];
        unset($_SESSION['pesan']);
        unset($_SESSION['pesan_tipe']);
        return $pesan;
    }
    return null;
}

// ============================================================
// Fitur: Helper Status
// ============================================================

// Fitur: Ubah status jadi text yang bagus
function format_status($status) {
    $status_map = [
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
        'diajukan' => 'Diajukan',
        'verifikasi_jurusan' => 'Verifikasi Jurusan',
        'diajukan_ke_uks' => 'Dikirim ke Kerja Sama',
        'surat_dibuat' => 'Surat Siap',
        'diajukan_ke_perusahaan' => 'Diajukan ke Perusahaan',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'uks' => 'Admin Kerja Sama'
    ];
    
    return isset($status_map[$status]) ? $status_map[$status] : ucfirst($status);
}

// Fitur: Warna status
function warna_status($status) {
    $color_map = [
        'aktif' => '#27AE60',
        'nonaktif' => '#95A5A6',
        'diajukan' => '#3498DB',
        'verifikasi_jurusan' => '#F39C12',
        'diajukan_ke_uks' => '#16A085',
        'surat_dibuat' => '#2980B9',
        'diajukan_ke_perusahaan' => '#9B59B6',
        'diterima' => '#27AE60',
        'ditolak' => '#E74C3C',
        'dibatalkan' => '#95A5A6'
    ];
    
    return isset($color_map[$status]) ? $color_map[$status] : '#34495E';
}

?>
