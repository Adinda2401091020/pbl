<?php
// ============================================================
// Fitur: Logout
// Deskripsi: Menghapus session dan redirect ke login
// ============================================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Fitur: Inisialisasi session
inisialisasi_session();

// Fitur: Catat audit log sebelum logout
if (isset($_SESSION['id_user'])) {
    catat_audit($_SESSION['id_user'], 'LOGOUT', 'users', $_SESSION['id_user'], 'User melakukan logout');
}

// Fitur: Destroy session
session_destroy();

// Fitur: Redirect ke halaman login
header("Location: " . base_url("auth/login.php"));
exit;

?>
