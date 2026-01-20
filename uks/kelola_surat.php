<?php
// ============================================================
// Fitur: Arsip Surat (UKS / Admin Tata Usaha)
// Deskripsi: Halaman untuk melihat semua surat yang pernah diproses
// ============================================================

$page_title = "Arsip Surat Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['uks']);

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">💾 Arsip Surat Magang</h2>

    <div class="card" style="margin-bottom: 20px;">
        <h3>Filter & Pencarian</h3>
        <form method="GET" style="display: flex; gap: 10px; margin-top: 15px;">
            <input type="text" name="cari" placeholder="Cari mahasiswa atau perusahaan..." value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #34495E; color: white;">
                    <th style="padding: 12px; text-align: left;">Mahasiswa</th>
                    <th style="padding: 12px; text-align: left;">Perusahaan</th>
                    <th style="padding: 12px; text-align: left;">Permohonan Magang</th>
                    <th style="padding: 12px; text-align: left;">Pelaksanaan Magang</th>
                    <th style="padding: 12px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $where = "status != 'diajukan'";
                if (isset($_GET['cari']) && !empty($_GET['cari'])) {
                    $cari = bersihkan_input($_GET['cari']);
                    $where .= " AND (m.nama_lengkap LIKE '%$cari%' OR p.nama_perusahaan LIKE '%$cari%')";
                }

                $query = "
                    SELECT pm.*, m.nama_lengkap, m.nim, p.nama_perusahaan
                    FROM pengajuan_magang pm
                    JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
                    JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
                    WHERE $where
                    ORDER BY pm.updated_at DESC
                ";
                $result = $koneksi->query($query);

                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">
                                <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['nim']); ?></small>
                            </td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                            <td style="padding: 12px;">
                                <?php if ($row['file_surat_permohonan']): ?>
                                    <a href="../jurusan/detail_surat_permohonan.php?id=<?php echo $row['id_pengajuan']; ?>" target="_blank" style="color: #E67E22; text-decoration: none; font-size: 11px; font-weight: bold;">👁️ Lihat Official</a>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 11px;">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px;">
                                <?php if ($row['file_surat_balasan']): ?>
                                    <div style="display: flex; flex-direction: column; gap: 5px;">
                                        <a href="<?php echo base_url($row['file_surat_balasan']); ?>" target="_blank" style="color: #2980B9; text-decoration: none; font-size: 11px;">📄 Unduh Balasan</a>
                                        <a href="../jurusan/detail_pelaksanaan_magang.php?id=<?php echo $row['id_pengajuan']; ?>" target="_blank" style="color: #E67E22; text-decoration: none; font-size: 11px; font-weight: bold;">👁️ Lihat Official</a>
                                    </div>
                                <?php elseif ($row['status'] === 'diterima'): ?>
                                    <a href="../jurusan/detail_pelaksanaan_magang.php?id=<?php echo $row['id_pengajuan']; ?>" target="_blank" style="color: #E67E22; text-decoration: none; font-size: 11px; font-weight: bold;">👁️ Lihat Official</a>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 11px;">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white; font-size: 10px;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                        </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #999;">Tidak ada data arsip.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
