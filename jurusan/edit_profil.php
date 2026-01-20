<?php
// ============================================================
// Fitur: Edit Profil Jurusan
// Deskripsi: Edit data profil jurusan
// ============================================================

$page_title = "Edit Profil";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

// Fitur: Ambil data jurusan
$result = $koneksi->query("SELECT * FROM jurusan LIMIT 1");
$jurusan = $result->fetch_assoc();

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👤 Edit Profil Jurusan</h2>

    <div class="card" style="max-width: 600px;">
        <div style="display: grid; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Nama Jurusan</label>
                <input type="text" value="<?php echo htmlspecialchars($jurusan['nama_jurusan'] ?? ''); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Kode Jurusan</label>
                <input type="text" value="<?php echo htmlspecialchars($jurusan['kode_jurusan'] ?? ''); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
            </div>

            <div>
                <p style="color: #666;">Data jurusan tidak dapat diubah di sini. Hubungi admin untuk mengubah data.</p>
            </div>

            <a href="<?php echo base_url('mahasiswa/ganti_password.php'); ?>" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; text-align: center; text-decoration: none;">🔐 Ganti Password</a>
        </div>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
