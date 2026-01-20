<?php
// ============================================================
// Fitur: Kelola Pengajuan Magang (Admin)
// Deskripsi: Manajemen semua pengajuan magang dari semua mahasiswa
// ============================================================

$page_title = "Kelola Pengajuan Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

include 'header.php';
?>

<!-- Fitur: Halaman Kelola Pengajuan Magang -->
<div class="content-wrapper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #E67E22; margin: 0;">📄 Kelola Pengajuan Magang</h2>
        <button type="button" onclick="window.print();" class="btn" style="padding: 10px 20px; background: #27AE60;">
            🖨️ Cetak Halaman
        </button>
    </div>

    <!-- Fitur: Filter Status -->
    <div class="card" style="margin-bottom: 20px; background-color: #f9f9f9;">
        <h3 style="font-size: 16px;">Filter dan Pencarian</h3>
        <form method="GET" style="display: flex; gap: 10px; margin-top: 15px;">
            <input type="text" name="cari" placeholder="Cari mahasiswa atau perusahaan..." style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Semua Status</option>
                <option value="diajukan">Diajukan</option>
                <option value="verifikasi_jurusan">Verifikasi Jurusan</option>
                <option value="diajukan_ke_perusahaan">Diajukan ke Perusahaan</option>
                <option value="diterima">Diterima</option>
                <option value="ditolak">Ditolak</option>
            </select>
            <button type="submit" class="btn" style="padding: 8px 15px; font-size: 12px;">Cari</button>
        </form>
    </div>

    <!-- Fitur: Daftar Pengajuan Lengkap -->
    <?php
    // Fitur: Query dengan filter optional
    $where = "1=1";
    if (isset($_GET['status']) && !empty($_GET['status'])) {
        $status = bersihkan_input($_GET['status']);
        $where .= " AND pm.status = '$status'";
    }
    if (isset($_GET['cari']) && !empty($_GET['cari'])) {
        $cari = bersihkan_input($_GET['cari']);
        $where .= " AND (m.nama_lengkap LIKE '%$cari%' OR p.nama_perusahaan LIKE '%$cari%')";
    }
    
    $result = $koneksi->query("
        SELECT pm.*, m.nama_lengkap, m.nim, j.nama_jurusan, p.nama_perusahaan, lo.posisi_magang
        FROM pengajuan_magang pm
        JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
        JOIN jurusan j ON pm.id_jurusan = j.id_jurusan
        JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
        JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
        WHERE $where
        ORDER BY pm.tgl_ajukan DESC
    ");

    if ($result->num_rows > 0):
    ?>
        <table style="width: 100%; margin-bottom: 20px;">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Posisi</th>
                    <th>Perusahaan</th>
                    <th>Status</th>
                    <th>Tanggal Ajukan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['nim']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                        <td><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                        <td>
                            <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                <?php echo format_status($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm" onclick="window.open('<?php echo base_url('admin/detail_surat_pengantar.php?id='); ?>' + <?php echo $row['id_pengajuan']; ?>, 'DetailSurat', 'width=800,height=600')" style="padding: 4px 8px; font-size: 11px; background: #3498DB; color: white; border: none; border-radius: 4px; cursor: pointer;">👁️ Lihat</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <p style="color: #95A5A6;">Tidak ada pengajuan yang sesuai dengan filter</p>
        </div>
    <?php endif; ?>

    <!-- Fitur: Statistik Pengajuan -->
    <div class="card" style="margin-top: 30px;">
        <h3>📊 Statistik Pengajuan Magang</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 15px;">
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Total Pengajuan</h4>
                <div style="font-size: 28px; font-weight: bold; color: #E67E22; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang'); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Diajukan</h4>
                <div style="font-size: 28px; font-weight: bold; color: #3498DB; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "status = 'diajukan'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Verifikasi Jurusan</h4>
                <div style="font-size: 28px; font-weight: bold; color: #F39C12; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "status = 'verifikasi_jurusan'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Diajukan ke Perusahaan</h4>
                <div style="font-size: 28px; font-weight: bold; color: #9B59B6; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "status = 'diajukan_ke_perusahaan'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Diterima</h4>
                <div style="font-size: 28px; font-weight: bold; color: #27AE60; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "status = 'diterima'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Ditolak</h4>
                <div style="font-size: 28px; font-weight: bold; color: #E74C3C; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "status = 'ditolak'"); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>
