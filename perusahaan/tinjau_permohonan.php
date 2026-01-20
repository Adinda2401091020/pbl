<?php
session_start();
require_once '../includes/db.php';
check_role(['perusahaan']);

$id_perusahaan = $_SESSION['perusahaan_id'];

// Fetch applications that have the letter ready (approved_uks) or specifically marked sent
$query = "SELECT p.*, m.nama, m.nim, m.jurusan 
          FROM pengajuan_pkl p
          JOIN mahasiswa m ON p.id_mahasiswa = m.id
          WHERE p.id_perusahaan = '$id_perusahaan' AND p.status IN ('approved_uks', 'sent_to_company')";
$result = mysqli_query($conn, $query);

include 'header.php';
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Tinjau Permohonan PKL</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Surat Permohonan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['nim']; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['jurusan']; ?></td>
                        <td>
                            <?php if($row['file_surat_permohonan']): ?>
                                <a href="../uploads/<?php echo $row['file_surat_permohonan']; ?>" class="btn btn-sm btn-primary" target="_blank">Lihat Surat</a>
                            <?php else: ?>
                                <span class="text-muted">Menunggu Upload Admin</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="upload_balasan.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-reply"></i> Proses (Terima/Tolak)
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php if(mysqli_num_rows($result) == 0) echo "<p class='text-center mt-3'>Tidak ada permohonan baru.</p>"; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
