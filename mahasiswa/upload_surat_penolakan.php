<?php
session_start();
require_once '../includes/db.php';
check_role(['mahasiswa']);

$id_mahasiswa = $_SESSION['mahasiswa_id'];

// Find rejected application
$query = "SELECT * FROM pengajuan_pkl WHERE id_mahasiswa = '$id_mahasiswa' AND status = 'rejected' ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $data) {
    if (isset($_FILES['file_penolakan']) && $_FILES['file_penolakan']['error'] == 0) {
        $target_dir = "../uploads/";
        $filename = "penolakan_" . time() . "_" . basename($_FILES["file_penolakan"]["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["file_penolakan"]["tmp_name"], $target_file)) {
            $id_pengajuan = $data['id'];
            $sql = "UPDATE pengajuan_pkl SET file_surat_penolakan = '$filename' WHERE id = '$id_pengajuan'";
            mysqli_query($conn, $sql);
            
            echo "<script>alert('Surat penolakan berhasil diupload. Silakan ajukan ke perusahaan baru.'); window.location='form_pengajuan.php';</script>"; // Redirect to form to apply again
        } else {
            echo "<script>alert('Gagal upload file.');</script>";
        }
    }
}

include 'header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-danger">Upload Surat Penolakan</h6>
    </div>
    <div class="card-body">
        <?php if ($data): ?>
            <p>Pengajuan Anda ke perusahaan sebelumnya ditolak. Silakan upload bukti surat penolakan untuk arsip sebelum mengajukan kembali.</p>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>File Surat Penolakan (PDF/JPG)</label>
                    <input type="file" name="file_penolakan" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-danger">Upload & Ajukan Ulang</button>
            </form>
        <?php else: ?>
            <div class="alert alert-info">Tidak ada pengajuan dengan status Ditolak yang memerlukan upload surat.</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
