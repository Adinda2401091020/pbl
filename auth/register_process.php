<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Plain text password as requested
    
    // Check username exists
    $check = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.history.back();</script>";
        exit;
    }

    // Insert to users table
    $sql_user = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $sql_user)) {
        $user_id = mysqli_insert_id($conn);

        if ($role == 'mahasiswa') {
            $nama = mysqli_real_escape_string($conn, $_POST['nama']);
            $nim = mysqli_real_escape_string($conn, $_POST['nim']);
            $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            
            $sql_detail = "INSERT INTO mahasiswa (id_user, nama, nim, jurusan, email) VALUES ('$user_id', '$nama', '$nim', '$jurusan', '$email')";
        } elseif ($role == 'perusahaan') {
            $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
            $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            
            $sql_detail = "INSERT INTO perusahaan (id_user, nama_perusahaan, alamat, email) VALUES ('$user_id', '$nama_perusahaan', '$alamat', '$email')";
        }

        if (isset($sql_detail) && mysqli_query($conn, $sql_detail)) {
            $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
            header("Location: login.php?role=$role");
            exit;
        } else {
            // Rollback user if detail failed
            mysqli_query($conn, "DELETE FROM users WHERE id_user='$user_id'");
            echo "<script>alert('Gagal menyimpan detail profil: " . mysqli_error($conn) . "'); window.history.back();</script>";
        }

    } else {
        echo "<script>alert('Gagal registrasi user: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
} else {
    header("Location: register.php");
}
?>
