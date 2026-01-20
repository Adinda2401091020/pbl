<?php
// ============================================================
// Fitur: Profil Perusahaan
// Deskripsi: Halaman untuk melihat dan mengedit data profil perusahaan
// ============================================================

$page_title = "Profil Perusahaan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

$id_user = $_SESSION['id_user'];
$pesan_sukses = '';
$pesan_error = '';

// Fitur: Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_perusahaan = bersihkan_input($_POST['nama_perusahaan']);
    $email = bersihkan_input($_POST['email']);
    $no_telepon = bersihkan_input($_POST['no_telepon']);
    $alamat = bersihkan_input($_POST['alamat']);
    $bidang_usaha = bersihkan_input($_POST['bidang_usaha']);
    $kontak_person = bersihkan_input($_POST['kontak_person']);
    $persyaratan_magang = bersihkan_input($_POST['persyaratan_magang']);

    // Validasi
    if (empty($nama_perusahaan) || empty($email)) {
        $pesan_error = "Nama Perusahaan dan Email wajib diisi!";
    } else {
        $sql = "UPDATE perusahaan SET 
                nama_perusahaan = ?, 
                email = ?, 
                no_telepon = ?, 
                alamat = ?, 
                bidang_usaha = ?, 
                kontak_person = ?, 
                persyaratan_magang = ? 
                WHERE id_user = ?";
        
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("sssssssi", $nama_perusahaan, $email, $no_telepon, $alamat, $bidang_usaha, $kontak_person, $persyaratan_magang, $id_user);
        
        if ($stmt->execute()) {
            catat_audit($id_user, 'UPDATE_PROFIL', 'perusahaan', $id_user, 'Perusahaan memperbarui profil');
            $pesan_sukses = "Profil perusahaan berhasil diperbarui!";
        } else {
            $pesan_error = "Gagal memperbarui profil: " . $koneksi->error;
        }
    }
}

// Fitur: Ambil data perusahaan terbaru
$sql = "SELECT * FROM perusahaan WHERE id_user = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$perusahaan = $stmt->get_result()->fetch_assoc();

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 20px;">🏢 Profil Perusahaan</h2>

    <?php if ($pesan_sukses): ?>
        <div class="alert alert-success">✓ <?php echo $pesan_sukses; ?></div>
    <?php endif; ?>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger">✕ <?php echo $pesan_error; ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <div class="row" style="display: flex; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1; min-width: 300px;">
                    <div class="form-group">
                        <label>Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_perusahaan" value="<?php echo htmlspecialchars($perusahaan['nama_perusahaan']); ?>" required>
                    </div>
                </div>
                <div style="flex: 1; min-width: 300px;">
                    <div class="form-group">
                        <label>Bidang Usaha</label>
                        <input type="text" name="bidang_usaha" value="<?php echo htmlspecialchars($perusahaan['bidang_usaha']); ?>" placeholder="Contoh: Teknologi Informasi, Konstruksi, dll">
                    </div>
                </div>
            </div>

            <div class="row" style="display: flex; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1; min-width: 300px;">
                    <div class="form-group">
                        <label>Email Perusahaan <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($perusahaan['email']); ?>" required>
                    </div>
                </div>
                <div style="flex: 1; min-width: 300px;">
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="no_telepon" value="<?php echo htmlspecialchars($perusahaan['no_telepon']); ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" rows="3"><?php echo htmlspecialchars($perusahaan['alamat']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Kontak Person (PIC Magang)</label>
                <input type="text" name="kontak_person" value="<?php echo htmlspecialchars($perusahaan['kontak_person']); ?>" placeholder="Nama penanggung jawab magang">
            </div>

            <div class="form-group">
                <label>Persyaratan Magang (Umum)</label>
                <textarea name="persyaratan_magang" rows="5" placeholder="Tuliskan persyaratan umum untuk mahasiswa yang ingin magang di sini..."><?php echo htmlspecialchars($perusahaan['persyaratan_magang']); ?></textarea>
                <small class="text-muted">Persyaratan khusus dapat ditambahkan pada setiap lowongan.</small>
            </div>

            <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
