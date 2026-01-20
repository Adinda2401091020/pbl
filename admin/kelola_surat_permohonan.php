<?php
session_start();
require_once '../includes/db.php';
check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file_permohonan'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    
    // Upload logic
    $target_dir = "../uploads/";
    $filename = "permohonan_" . time() . "_" . basename($_FILES["file_permohonan"]["name"]);
    $target_file = $target_dir . $filename;
    
    if (move_uploaded_file($_FILES["file_permohonan"]["tmp_name"], $target_file)) {
        // Status changes to approved_uks (User can download, or system can allow user to send to company)
        // Request flow says: UKS gives surat to Mahasiswa (here via upload), Mahasiswa sends to Perusahaan.
        $sql = "UPDATE pengajuan_pkl SET status='approved_uks', file_surat_permohonan='$filename' WHERE id='$id_pengajuan'";
        mysqli_query($conn, $sql);
        echo "<script>alert('Surat Permohonan berhasil diupload!'); window.location='kelola_surat_permohonan.php';</script>";
    } else {
        echo "<script>alert('Gagal upload file.');</script>";
    }
}

// Get data sent by Jurusan
$query = "SELECT p.*, m.nama, m.nim, per.nama_perusahaan 
          FROM pengajuan_pkl p
          JOIN mahasiswa m ON p.id_mahasiswa = m.id
          JOIN perusahaan per ON p.id_perusahaan = per.id
          WHERE p.status = 'sent_to_uks'";
$result = mysqli_query($conn, $query);

include 'header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Kelola Surat Permohonan PKL</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Perusahaan</th>
                        <th>Upload Surat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['nim']; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['nama_perusahaan']; ?></td>
                        <td>
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="id_pengajuan" value="<?php echo $row['id']; ?>">
                                <div class="input-group">
                                    <input type="file" name="file_permohonan" class="form-control" required>
                                    <button class="btn btn-primary" type="submit">Upload</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php if(mysqli_num_rows($result) == 0) echo "<p class='text-center mt-3'>Tidak ada permohonan baru dari Jurusan.</p>"; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
