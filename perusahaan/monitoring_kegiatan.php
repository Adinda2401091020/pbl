<?php
// ============================================================
// Fitur: Monitoring Kegiatan Magang (Perusahaan)
// Deskripsi: Lihat laporan kegiatan harian mahasiswa magang
// ============================================================

$page_title = "Monitoring Kegiatan Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

// Fitur: Ambil ID perusahaan
$stmt = $koneksi->prepare("SELECT id_perusahaan FROM perusahaan WHERE nama_perusahaan IN (SELECT nama_lengkap FROM users WHERE id_user = ?) LIMIT 1");
$stmt->bind_param("i", $_SESSION['id_user']);
$stmt->execute();
$id_perusahaan = $stmt->get_result()->fetch_assoc()['id_perusahaan'] ?? 1;
$stmt->close();

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📅 Monitoring Kegiatan Magang</h2>

    <div class="card">
        <h3>Daftar Kegiatan Mahasiswa</h3>
        <?php
        // Fitur: Ambil kegiatan dari mahasiswa yang diterima di perusahaan ini
        $query = "
            SELECT km.*, m.nama_lengkap, pm.status as status_magang
            FROM kegiatan_magang km
            JOIN pengajuan_magang pm ON km.id_pengajuan = pm.id_pengajuan
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            WHERE pm.id_perusahaan = ? AND pm.status = 'diterima'
            ORDER BY km.tanggal_kegiatan DESC
        ";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #E67E22; color: white;">
                    <tr>
                        <th style="padding: 12px; text-align: left;">Tanggal</th>
                        <th style="padding: 12px; text-align: left;">Mahasiswa</th>
                        <th style="padding: 12px; text-align: left;">Deskripsi Kegiatan</th>
                        <th style="padding: 12px; text-align: left;">Output</th>
                        <th style="padding: 12px; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 12px;"><?php echo format_tanggal($row['tanggal_kegiatan']); ?></td>
                            <td style="padding: 12px;"><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                            <td style="padding: 12px;"><?php echo nl2br(htmlspecialchars($row['deskripsi_kegiatan'])); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($row['output_kegiatan']); ?></td>
                            <td style="padding: 12px; text-align: center;">
                                <span class="badge" style="background-color: <?php echo $row['status_progres'] == 'selesai' ? '#27AE60' : '#F39C12'; ?>; color: white;">
                                    <?php echo ucfirst($row['status_progres']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #999; padding: 20px;">📭 Belum ada laporan kegiatan dari mahasiswa</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
