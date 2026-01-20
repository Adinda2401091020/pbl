<?php
// ============================================================
// Fitur: Koneksi Database
// Deskripsi: Menghubungkan aplikasi ke database MySQL
// ============================================================

require_once __DIR__ . '/config.php';

// Fitur: Membuat koneksi database
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Fitur: Cek koneksi database
if ($koneksi->connect_error) {
    die("Error Koneksi Database: " . $koneksi->connect_error);
}

// Set charset
$koneksi->set_charset("utf8mb4");

// Function base_url moved to functions.php

function check_role($allowed_roles) {
    if (!isset($_SESSION['role'])) {
        header("Location: " . base_url("auth/login.php"));
        exit;
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        echo "Akses ditolak. Anda tidak memiliki izin.";
        exit;
    }
}
?>
