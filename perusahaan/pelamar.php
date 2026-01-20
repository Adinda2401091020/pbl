<?php
// ============================================================
// Fitur: Daftar Pelamar
// Deskripsi: Halaman untuk melihat mahasiswa yang melamar
// ============================================================

$page_title = "Daftar Pelamar";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

$id_user = $_SESSION['id_user'];
$perusahaan = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE id_user = $id_user")->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'];

// Filter Status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$sql_filter = "";
if ($status_filter == 'pending') $sql_filter = "AND pm.status IN ('diajukan_ke_perusahaan', 'verifikasi_jurusan')"; // Customize based on your flow
if ($status_filter == 'diterima') $sql_filter = "AND pm.status = 'diterima'";
if ($status_filter == 'ditolak') $sql_filter = "AND pm.status = 'ditolak'";

$query = "
    SELECT pm.*, m.nama_lengkap, m.nim, lo.posisi_magang, j.nama_jurusan 
    FROM pengajuan_magang pm
    JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
    JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
    JOIN jurusan j ON m.id_jurusan = j.id_jurusan
    WHERE pm.id_perusahaan = $id_perusahaan $sql_filter
    ORDER BY pm.tgl_ajukan DESC
";
$result = $koneksi->query($query);

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 20px;">📋 Daftar Pelamar Magang</h2>

    <!-- Filter Buttons -->
    <div style="margin-bottom: 20px;">
        <a href="pelamar.php" class="btn btn-sm <?php echo $status_filter == '' ? 'btn-secondary' : 'btn-light'; ?>" style="border:1px solid #ccc;">Semua</a>
        <a href="pelamar.php?status=pending" class="btn btn-sm <?php echo $status_filter == 'pending' ? 'btn-warning' : 'btn-light'; ?>" style="border:1px solid #ccc;">Menunggu Review</a>
        <a href="pelamar.php?status=diterima" class="btn btn-sm <?php echo $status_filter == 'diterima' ? 'btn-success' : 'btn-light'; ?>" style="border:1px solid #ccc;">Diterima</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Posisi Dilamar</th>
                    <th>Jurusan</th>
                    <th>Tanggal Apply</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['nim']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                        <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                        <td>
                            <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                <?php echo format_status($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="detail_pelamar.php?id=<?php echo $row['id_pengajuan']; ?>" class="btn btn-sm">Detail & Seleksi</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="card text-center" style="padding: 40px;">
            <p class="text-muted">Tidak ada data pelamar yang ditemukan.</p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
