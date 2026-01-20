<?php
// ============================================================
// Fitur: Manajemen Akun (Perusahaan)
// Deskripsi: Kelola akun perusahaan
// ============================================================

$page_title = "Manajemen Akun";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👤 Manajemen Akun</h2>

    <div class="card">
        <h3>Pengaturan Akun Perusahaan</h3>
        <div style="display: grid; gap: 15px;">
            <a href="<?php echo base_url('perusahaan/edit_profil.php'); ?>" class="card" style="padding: 20px; text-decoration: none; color: #333; border-left: 4px solid #E67E22;">
                <h4 style="margin: 0; color: #E67E22;">🏢 Edit Profil Perusahaan</h4>
                <p style="margin: 5px 0 0 0; color: #666;">Ubah informasi perusahaan Anda</p>
            </a>

            <a href="<?php echo base_url('mahasiswa/ganti_password.php'); ?>" class="card" style="padding: 20px; text-decoration: none; color: #333; border-left: 4px solid #E67E22;">
                <h4 style="margin: 0; color: #E67E22;">🔐 Ganti Password</h4>
                <p style="margin: 5px 0 0 0; color: #666;">Ubah password akun Anda</p>
            </a>
        </div>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
