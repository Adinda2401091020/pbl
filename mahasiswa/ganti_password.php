<?php
// ============================================================
// Fitur: Ganti Password
// Deskripsi: Ganti password user
// ============================================================

$page_title = "Ganti Password";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_login();

// Fitur: Handle ganti password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    
    // Fitur: Ambil password dari database
    $stmt = $koneksi->prepare("SELECT password FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $_SESSION['id_user']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Fitur: Validasi password lama
    if ($password_lama !== $user['password']) {
        set_pesan('error', 'Password lama salah!');
    } elseif (strlen($password_baru) < 6) {
        set_pesan('error', 'Password baru minimal 6 karakter!');
    } elseif ($password_baru !== $konfirmasi) {
        set_pesan('error', 'Konfirmasi password tidak cocok!');
    } else {
        // Fitur: Update password
        $stmt = $koneksi->prepare("UPDATE users SET password = ? WHERE id_user = ?");
        $stmt->bind_param("si", $password_baru, $_SESSION['id_user']);
        
        if ($stmt->execute()) {
            catat_audit($_SESSION['id_user'], 'UPDATE', 'users', $_SESSION['id_user'], 'Mengubah password');
            set_pesan('success', 'Password berhasil diubah! Silakan login kembali.');
            $stmt->close();
            header("Location: " . base_url("auth/logout.php"));
            exit;
        }
        $stmt->close();
    }
}

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">🔐 Ganti Password</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <div class="card" style="max-width: 500px;">
        <form method="POST" style="display: grid; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Password Lama</label>
                <input type="password" name="password_lama" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Password Baru</label>
                <input type="password" name="password_baru" required minlength="6" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <small style="color: #666;">Minimum 6 karakter</small>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi" required minlength="6" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button type="submit" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer;">✓ Ubah Password</button>
                <a href="<?php echo base_url($_SESSION['role'] . '/dashboard.php'); ?>" class="btn" style="background: #95A5A6; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; text-align: center; text-decoration: none;">❌ Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
