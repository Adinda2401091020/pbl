<?php
// ============================================================
// Fitur: Lihat Balasan Perusahaan (Jurusan)
// Deskripsi: Halaman untuk melihat surat balasan/pelaksanaan dari perusahaan
// ============================================================

$page_title = "Balasan Perusahaan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">✉️ Balasan & Surat Pelaksanaan</h2>

    <div class="card">
        <h3>Daftar Surat Balasan Perusahaan</h3>
        <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Berikut adalah daftar mahasiswa yang sudah menerima respons (Diterima/Ditolak) beserta surat pelaksanaannya.</p>

        <?php
        $query = "
            SELECT pm.*, m.nama_lengkap, m.nim, p.nama_perusahaan, lo.posisi_magang
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
            JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
            WHERE pm.status IN ('diterima', 'ditolak')
            ORDER BY pm.updated_at DESC
        ";
        $result = $koneksi->query($query);

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #2980B9; color: white;">
                        <th style="padding: 12px; text-align: left;">Mahasiswa</th>
                        <th style="padding: 12px; text-align: left;">Perusahaan / Posisi</th>
                        <th style="padding: 12px; text-align: center;">Status</th>
                        <th style="padding: 12px; text-align: left;">Permohonan Magang</th>
                        <th style="padding: 12px; text-align: left;">Pelaksanaan Magang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">
                                <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['nim']); ?></small>
                            </td>
                            <td style="padding: 12px;">
                                <strong><?php echo htmlspecialchars($row['nama_perusahaan']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['posisi_magang']); ?></small>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 12px;">
                                <?php if ($row['file_surat_permohonan']): ?>
                                    <a href="detail_surat_permohonan.php?id=<?php echo $row['id_pengajuan']; ?>" target="_blank" style="color: #E67E22; text-decoration: none; font-size: 11px; font-weight: bold;">👁️ Lihat Official</a>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 11px;">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px;">
                                <?php if ($row['file_surat_balasan']): ?>
                                    <div style="display: flex; flex-direction: column; gap: 5px;">
                                        <a href="<?php echo base_url($row['file_surat_balasan']); ?>" target="_blank" style="color: #2980B9; text-decoration: none; font-size: 11px;">📄 Unduh Balasan</a>
                                        <a href="detail_pelaksanaan_magang.php?id=<?php echo $row['id_pengajuan']; ?>" target="_blank" style="color: #E67E22; text-decoration: none; font-size: 11px; font-weight: bold;">👁️ Lihat Official</a>
                                    </div>
                                <?php elseif ($row['status'] === 'diterima'): ?>
                                    <a href="detail_pelaksanaan_magang.php?id=<?php echo $row['id_pengajuan']; ?>" target="_blank" style="color: #E67E22; text-decoration: none; font-size: 11px; font-weight: bold;">👁️ Buat Pelaksanaan</a>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 11px;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #999;">
                📭 Belum ada respons balasan dari perusahaan.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
