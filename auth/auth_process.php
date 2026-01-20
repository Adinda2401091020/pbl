<?php
// ============================================================
// Fitur: Proses Login
// Deskripsi: Validasi username, password, dan role user
// ============================================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Fitur: Inisialisasi session
inisialisasi_session();

// Fitur: Check request method
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: " . base_url("auth/login.php"));
    exit;
}

// Fitur: Ambil dan bersihkan input
$username = bersihkan_input($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = bersihkan_input($_POST['role'] ?? '');

// Fitur: Validasi input
if (empty($username) || empty($password) || empty($role)) {
    header("Location: " . base_url("auth/login.php?msg=invalid_login"));
    exit;
}

// Fitur: Query user berdasarkan username dan role
$sql = "SELECT * FROM users WHERE username = ? AND role = ? AND status = 'aktif'";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ss", $username, $role);
$stmt->execute();
$result = $stmt->get_result();

// Fitur: Validasi hasil query
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Fitur: Verifikasi password (plain text untuk development)
    if ($password === $user['password']) {
        // Fitur: Password benar - set session
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['status'] = 'login';
        
        // Fitur: Catat audit log
        catat_audit($user['id_user'], 'LOGIN', 'users', $user['id_user'], 'User berhasil login');
        
        // Fitur: Redirect ke dashboard sesuai role
        switch($role) {
            case 'mahasiswa':
                header("Location: " . base_url("mahasiswa/dashboard.php"));
                break;
            case 'jurusan':
                header("Location: " . base_url("jurusan/dashboard.php"));
                break;
            case 'perusahaan':
                header("Location: " . base_url("perusahaan/dashboard.php"));
                break;
            case 'admin':
                header("Location: " . base_url("admin/dashboard.php"));
                break;
            case 'uks':
                header("Location: " . base_url("uks/dashboard.php"));
                break;
            default:
                header("Location: " . base_url("index.php"));
        }
        exit;
    } else {
        // Fitur: Password salah
        header("Location: " . base_url("auth/login.php?msg=invalid_login"));
        exit;
    }
} else {
    // Fitur: User tidak ditemukan
    header("Location: " . base_url("auth/login.php?msg=invalid_login"));
    exit;
}

$stmt->close();

?>

