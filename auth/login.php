<?php
// ============================================================
// Fitur: Halaman Login
// Deskripsi: Form login untuk semua user dengan validasi
// ============================================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Fitur: Jika sudah login, redirect ke dashboard
inisialisasi_session();
if (sudah_login()) {
    header("Location: " . base_url("index.php"));
    exit;
}

// Fitur: Ambil pesan error jika ada
$pesan_error = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'session_expired') {
        $pesan_error = 'Sesi Anda telah berakhir, silakan login kembali.';
    } elseif ($_GET['msg'] == 'invalid_login') {
        $pesan_error = 'Username atau password salah!';
    } elseif ($_GET['msg'] == 'access_denied') {
        $pesan_error = 'Anda tidak memiliki akses ke halaman tersebut.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGMA PNP</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    <style>
        body.login-page {
            background: linear-gradient(135deg, #E67E22 0%, #D35400 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="login-page">
    <!-- Fitur: Container Login -->
    <div class="login-container">
        <!-- Fitur: Logo dan Judul -->
        <div class="logo">
            <!-- Placeholder: Ganti dengan path logo kampus yang sebenarnya -->
            <div style="width: 80px; height: 80px; margin: 0 auto; border-radius: 50%; background-color: #E67E22; display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; font-weight: bold;">
                Σ
            </div>
        </div>

        <h2>SIGMA PNP</h2>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">
            Sistem Informasi Manajemen Magang Kampus
        </p>

        <!-- Fitur: Alert Error -->
        <?php if ($pesan_error): ?>
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <span><?php echo $pesan_error; ?></span>
            </div>
        <?php endif; ?>

        <!-- Fitur: Form Login -->
        <form method="POST" action="<?php echo base_url('auth/auth_process.php'); ?>" id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required>
            </div>

            <!-- Fitur: Input Password dengan Toggle -->
            <div class="form-group" style="position: relative;">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required style="padding-right: 45px;">
                <!-- Fitur: Toggle Show/Hide Password -->
                <button 
                    type="button" 
                    id="toggle-password" 
                    style="
                        position: absolute;
                        right: 15px;
                        top: 40px;
                        background: none;
                        border: none;
                        cursor: pointer;
                        font-size: 20px;
                        color: #E67E22;
                        padding: 0;
                        width: 30px;
                        height: 30px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    "
                    title="Tampilkan/Sembunyikan Password"
                >
                    🙈
                </button>
            </div>

            <div class="form-group">
                <label for="role">Login Sebagai</label>
                <select id="role" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="jurusan">Jurusan</option>
                    <option value="perusahaan">Perusahaan</option>
                    <option value="uks">Admin Kerja Sama</option>
                    <option value="admin">Super Admin</option>
                </select>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 12px;">Login</button>
        </form>

        <!-- Fitur: Link Informasi -->
        <div style="margin-top: 30px; text-align: center; border-top: 1px solid #ddd; padding-top: 20px;">
            <p style="color: #666; font-size: 13px;">
                Hubungi admin jika lupa password atau belum memiliki akun
            </p>
        </div>
    </div>

    <script>
        // Fitur: Toggle Tampil/Sembunyikan Password
        document.getElementById('toggle-password').addEventListener('click', function(e) {
            e.preventDefault();
            var passwordInput = document.getElementById('password');
            var toggleBtn = document.getElementById('toggle-password');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = '👁️';  // Mata terbuka (password terlihat, klik untuk sembunyikan)
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = '🙈';  // Mata tertutup (password tersembunyi, klik untuk lihat)
            }
        });

        // Fitur: Validasi Form Client-Side
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            var username = document.getElementById('username').value.trim();
            var password = document.getElementById('password').value.trim();
            var role = document.getElementById('role').value;

            if (!username || !password || !role) {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }

            if (username.length < 3) {
                e.preventDefault();
                alert('Username minimal 3 karakter!');
                return false;
            }

            if (password.length < 1) {
                e.preventDefault();
                alert('Password minimal 1 karakter!');
                return false;
            }
        });
    </script>
</body>
</html>
