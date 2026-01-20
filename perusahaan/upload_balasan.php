<?php
session_start();
require_once '../includes/db.php';
check_role(['perusahaan']);

$id_pengajuan = $_GET['id'] ?? null;
if (!$id_pengajuan) {
    header("Location: tinjau_permohonan.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status_keputusan = $_POST['status_keputusan']; // accepted / rejected
    
    // Upload Balasan
    if (isset($_FILES['file_balasan']) && $_FILES['file_balasan']['error'] == 0) {
        $target_dir = "../uploads/";
        $filename = "balasan_" . time() . "_" . basename($_FILES["file_balasan"]["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["file_balasan"]["tmp_name"], $target_file)) {
            $sql = "UPDATE pengajuan_pkl SET status='$status_keputusan', file_balasan='$filename' WHERE id='$id_pengajuan'";
            mysqli_query($conn, $sql);
            echo "<script>alert('Respon berhasil dikirim!'); window.location='tinjau_permohonan.php';</script>";
        } else {
            echo "<script>alert('Gagal upload file.');</script>";
        }
    }
}

include 'header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Upload Surat Balasan</h6>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Keputusan</label>
                <select name="status_keputusan" class="form-select" required>
                    <option value="accepted">DITERIMA - Mahasiswa diterima magang</option>
                    <option value="rejected">DITOLAK - Mahasiswa ditolak</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Upload Surat Balasan (PDF/JPG)</label>
                <input type="file" name="file_balasan" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="tinjau_permohonan.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Keputusan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
