<?php
session_start();
require_once '../includes/db.php';
check_role(['mahasiswa']);

$id_mahasiswa = $_SESSION['mahasiswa_id'];
$query = "SELECT * FROM pengajuan_pkl WHERE id_mahasiswa = '$id_mahasiswa' AND file_surat_pengantar IS NOT NULL ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

include 'header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success">Surat Pengantar PKL</h6>
    </div>
    <div class="card-body">
        <?php if ($data): ?>
            <div class="text-center">
                <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                <h3>Surat Pengantar Tersedia</h3>
                <p>Silakan unduh surat pengantar ini dan serahkan ke perusahaan saat memulai PKL.</p>
                <a href="../uploads/<?php echo $data['file_surat_pengantar']; ?>" class="btn btn-success btn-lg" download>
                    <i class="fas fa-download"></i> Download Surat Pengantar
                </a>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Surat Pengantar belum diterbitkan oleh Admin/UKS.</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
