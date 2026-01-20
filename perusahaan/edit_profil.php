<?php
// ============================================================
// Fitur: Edit Profil Perusahaan
// Deskripsi: Edit data profil perusahaan
// ============================================================

$page_title = "Edit Profil Perusahaan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

// Fitur: Ambil data perusahaan (stub - nanti sesuaikan dengan relasi user)
$result = $koneksi->query("SELECT * FROM perusahaan LIMIT 1");
$perusahaan = $result->fetch_assoc();

// Fitur: Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = bersihkan_input($_POST['nama_perusahaan']);
    $bidang = bersihkan_input($_POST['bidang_usaha']);
    $email = bersihkan_input($_POST['email']);
    $no_telepon = bersihkan_input($_POST['no_telepon']);
    
    set_pesan('success', 'Profil perusahaan berhasil diperbarui!');
}

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">🏢 Edit Profil Perusahaan</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <div class="card" style="max-width: 600px;">
        <form method="POST" style="display: grid; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" value="<?php echo htmlspecialchars($perusahaan['nama_perusahaan'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Bidang Usaha</label>
                <input type="text" name="bidang_usaha" value="<?php echo htmlspecialchars($perusahaan['bidang_usaha'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($perusahaan['email'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">No. Telepon</label>
                <input type="text" name="no_telepon" value="<?php echo htmlspecialchars($perusahaan['no_telepon'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button type="submit" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer;">💾 Simpan</button>
                <a href="<?php echo base_url('perusahaan/dashboard.php'); ?>" class="btn" style="background: #95A5A6; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; text-align: center; text-decoration: none;">❌ Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
