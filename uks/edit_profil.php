<?php
// ============================================================
// Fitur: Edit Profil (UKS / Admin Tata Usaha)
// Deskripsi: Halaman profil untuk role UKS
// ============================================================

$page_title = "Profil Saya";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['uks']);

$id_user = $_SESSION['id_user'];
$user = ambil_user($id_user);

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👤 Profil Admin Kerja Sama</h2>

    <div class="card" style="max-width: 600px;">
        <div style="display: grid; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Nama Lengkap</label>
                <input type="text" value="<?php echo htmlspecialchars($user['nama_lengkap'] ?? ''); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Username</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Email</label>
                <input type="text" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div style="margin-top: 10px; padding: 15px; background: #fff9f0; border: 1px solid #F39C12; border-radius: 4px;">
                <p style="color: #666; font-size: 13px; margin: 0;">Untuk mengubah data profil di atas, silakan hubungi Admin sistem.</p>
            </div>

            <a href="<?php echo base_url('mahasiswa/ganti_password.php'); ?>" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; text-align: center; text-decoration: none; margin-top: 10px;">🔐 Ganti Password Akun</a>
        </div>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
