<?php
// ============================================================
// Fitur: Upload Dokumen Mahasiswa
// Deskripsi: Halaman untuk mengunggah dokumen (CV, dll) ke profil
// ============================================================

$page_title = "Upload Dokumen";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['mahasiswa']);

$id_user = $_SESSION['id_user'];
$mahasiswa = ambil_mahasiswa($id_user);

$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file_cv = isset($_FILES['file_cv']) ? $_FILES['file_cv'] : null;
    $max_file_size = 5 * 1024 * 1024; // 5 MB
    $allowed_extensions = ['pdf', 'doc', 'docx'];
    
    if (!$file_cv || $file_cv['error'] === UPLOAD_ERR_NO_FILE) {
        $pesan_error = "Pilih file CV untuk diunggah!";
    } else {
        $cv_ext = strtolower(pathinfo($file_cv['name'], PATHINFO_EXTENSION));
        
        if (!in_array($cv_ext, $allowed_extensions)) {
            $pesan_error = "Format file tidak didukung. Gunakan PDF, DOC, atau DOCX.";
        } elseif ($file_cv['size'] > $max_file_size) {
            $pesan_error = "Ukuran file terlalu besar (max 5 MB).";
        } else {
            // Upload file
            $upload_dir = __DIR__ . '/../uploads/cv/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $cv_filename = "cv_profil_" . $mahasiswa['id_mahasiswa'] . "_" . time() . "." . $cv_ext;
            $cv_path = "uploads/cv/" . $cv_filename;
            
            if (move_uploaded_file($file_cv['tmp_name'], __DIR__ . '/../' . $cv_path)) {
                // Update database
                $stmt = $koneksi->prepare("UPDATE mahasiswa SET cv_path = ? WHERE id_mahasiswa = ?");
                $stmt->bind_param("si", $cv_path, $mahasiswa['id_mahasiswa']);
                
                if ($stmt->execute()) {
                    $pesan_sukses = "CV berhasil diunggah!";
                    // Update session/variable if needed
                    $mahasiswa['cv_path'] = $cv_path;
                } else {
                    $pesan_error = "Gagal menyimpan data ke database.";
                    unlink(__DIR__ . '/../' . $cv_path);
                }
            } else {
                $pesan_error = "Gagal mengunggah file ke server.";
            }
        }
    }
}

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📄 Upload Dokumen</h2>

    <?php if ($pesan_sukses): ?>
        <div class="alert alert-success" style="margin-bottom: 20px;">
            ✓ <?php echo $pesan_sukses; ?>
        </div>
    <?php endif; ?>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            ✕ <?php echo $pesan_error; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>CV (Curriculum Vitae)</h3>
        <p style="color: #666; margin-bottom: 20px;">Unggah CV terbaru Anda untuk keperluan profil dan pengajuan magang.</p>
        
        <?php if (!empty($mahasiswa['cv_path'])): ?>
            <div style="margin-bottom: 20px; padding: 10px; background-color: #f0f8ff; border-radius: 4px;">
                <p style="margin: 0 0 5px 0;"><strong>CV Saat Ini:</strong></p>
                <a href="<?php echo base_url($mahasiswa['cv_path']); ?>" target="_blank" class="btn btn-sm btn-info">👁️ Lihat CV Saya</a>
            </div>
        <?php else: ?>
            <div style="margin-bottom: 20px; padding: 10px; background-color: #fff0f0; border-radius: 4px; color: #E74C3C;">
                ⚠️ Anda belum mengunggah CV.
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="file_cv" style="display: block; margin-bottom: 8px; font-weight: bold;">Pilih File CV Baru</label>
                <input type="file" name="file_cv" id="file_cv" accept=".pdf,.doc,.docx" required style="margin-bottom: 10px;">
                <small style="display: block; color: #999;">Format: PDF, DOC, DOCX. Max 5 MB.</small>
            </div>
            
            <button type="submit" class="btn" style="margin-top: 20px; padding: 10px 20px;">📤 Upload CV</button>
            <a href="dashboard.php" class="btn btn-secondary" style="margin-top: 20px; padding: 10px 20px; margin-left: 10px;">Kembali</a>
        </form>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
