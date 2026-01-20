<?php
// ============================================================
// Fitur: Edit Profil Admin
// Deskripsi: Edit data profil admin
// ============================================================

$page_title = "Edit Profil";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

// Fitur: Ambil data user
$stmt = $koneksi->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->bind_param("i", $_SESSION['id_user']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

include 'header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👤 Edit Profil Admin</h2>

    <div class="card" style="max-width: 600px;">
        <div style="display: grid; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Nama Lengkap</label>
                <input type="text" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Username</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Email</label>
                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <p style="color: #666;">Hubungi super admin untuk mengubah informasi profil.</p>
            </div>

            <a href="<?php echo base_url('mahasiswa/ganti_password.php'); ?>" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; text-align: center; text-decoration: none;">🔐 Ganti Password</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
