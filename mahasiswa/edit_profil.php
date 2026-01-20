<?php
// ============================================================
// Fitur: Edit Profil Mahasiswa
// Deskripsi: Edit data profil mahasiswa
// ============================================================

$page_title = "Edit Profil";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['mahasiswa']);

// Fitur: Ambil data user
$stmt = $koneksi->prepare("SELECT u.*, m.* FROM users u LEFT JOIN mahasiswa m ON u.id_user = m.id_user WHERE u.id_user = ?");
$stmt->bind_param("i", $_SESSION['id_user']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Fitur: Handle update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = bersihkan_input($_POST['nama_lengkap']);
    $semester = bersihkan_input($_POST['semester']);
    $no_telepon = bersihkan_input($_POST['no_telepon']);
    $alamat = bersihkan_input($_POST['alamat']);
    
    $stmt = $koneksi->prepare("UPDATE mahasiswa SET nama_lengkap = ?, semester = ?, no_telepon = ?, alamat = ? WHERE id_user = ?");
    $stmt->bind_param("sisii", $nama_lengkap, $semester, $no_telepon, $alamat, $_SESSION['id_user']);
    
    if ($stmt->execute()) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        set_pesan('success', 'Profil berhasil diperbarui!');
        header("Location: " . base_url("mahasiswa/dashboard.php"));
        exit;
    } else {
        set_pesan('error', 'Gagal memperbarui profil!');
    }
    $stmt->close();
}

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👤 Edit Profil Mahasiswa</h2>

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
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap'] ?? ''); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Semester</label>
                <input type="number" name="semester" value="<?php echo htmlspecialchars($user['semester'] ?? ''); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Email</label>
                <input type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f5f5f5;">
                <small style="color: #666;">Email tidak bisa diubah</small>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">No. Telepon</label>
                <input type="text" name="no_telepon" value="<?php echo htmlspecialchars($user['no_telepon'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Alamat</label>
                <textarea name="alamat" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; height: 100px;"><?php echo htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button type="submit" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer;">💾 Simpan Perubahan</button>
                <a href="<?php echo base_url('mahasiswa/dashboard.php'); ?>" class="btn" style="background: #95A5A6; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; text-align: center; text-decoration: none;">❌ Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
