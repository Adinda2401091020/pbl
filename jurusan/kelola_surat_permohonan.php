<?php
// ============================================================
// Fitur: Surat Permohonan Magang (Jurusan)
// Deskripsi: Kelola surat permohonan dari semua mahasiswa jurusan
// ============================================================

$page_title = "Surat Permohonan Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

// Fitur: Ambil ID Jurusan - untuk testing gunakan jurusan pertama
// Note: Untuk production, perlu menambahkan relation antara users dan jurusan
$result_jurusan = $koneksi->query("SELECT id_jurusan FROM jurusan LIMIT 1");
$jurusan_data = $result_jurusan->fetch_assoc();
$id_jurusan = $jurusan_data['id_jurusan'] ?? 1;

include '../admin/header.php';
?>

<!-- Fitur: Halaman Surat Permohonan -->
<div class="content-wrapper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #E67E22; margin: 0;">📄 Surat Permohonan Magang</h2>
        <button type="button" onclick="window.print();" class="btn" style="padding: 10px 20px; background: #27AE60;">
            🖨️ Cetak Halaman
        </button>
    </div>

    <!-- Fitur: Filter Status -->
    <div class="card" style="margin-bottom: 20px; background-color: #f9f9f9;">
        <h3 style="font-size: 16px;">Filter dan Pencarian</h3>
        <form method="GET" style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">
            <input type="text" name="cari" placeholder="Cari mahasiswa atau perusahaan..." value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>" style="flex: 1; min-width: 200px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Semua Status</option>
                <option value="diajukan" <?php echo ($_GET['status'] ?? '') === 'diajukan' ? 'selected' : ''; ?>>Diajukan</option>
                <option value="verifikasi_jurusan" <?php echo ($_GET['status'] ?? '') === 'verifikasi_jurusan' ? 'selected' : ''; ?>>Verifikasi Jurusan</option>
                <option value="diajukan_ke_perusahaan" <?php echo ($_GET['status'] ?? '') === 'diajukan_ke_perusahaan' ? 'selected' : ''; ?>>Diajukan ke Perusahaan</option>
                <option value="diterima" <?php echo ($_GET['status'] ?? '') === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                <option value="ditolak" <?php echo ($_GET['status'] ?? '') === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
            </select>
            <button type="submit" class="btn" style="padding: 8px 15px; font-size: 12px;">Cari</button>
        </form>
    </div>

    <!-- Fitur: Daftar Surat Permohonan -->
    <?php
    // Fitur: Query dengan filter
    $where = "pm.id_jurusan = $id_jurusan";
    if (isset($_GET['status']) && !empty($_GET['status'])) {
        $status = bersihkan_input($_GET['status']);
        $where .= " AND pm.status = '$status'";
    }
    if (isset($_GET['cari']) && !empty($_GET['cari'])) {
        $cari = bersihkan_input($_GET['cari']);
        $where .= " AND (m.nama_lengkap LIKE '%$cari%' OR p.nama_perusahaan LIKE '%$cari%')";
    }
    
    $result = $koneksi->query("
        SELECT pm.*, m.nama_lengkap, m.nim, m.no_telepon, j.nama_jurusan, p.nama_perusahaan, lo.posisi_magang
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
        <div class="card">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f5f5f5; border-bottom: 2px solid #E67E22;">
                    <tr>
                        <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Mahasiswa</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">NIM</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Posisi</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Perusahaan</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Status</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Tanggal</th>
                        <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;">
                                <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                                <button type="button" class="btn btn-sm" onclick="printDetail(<?php echo $row['id_pengajuan']; ?>)" style="padding: 6px 12px; font-size: 11px; background: #3498DB;">
                                    👁️ Lihat
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <p style="color: #95A5A6;">📭 Tidak ada surat permohonan</p>
        </div>
    <?php endif; ?>

    <!-- Fitur: Statistik Surat Permohonan -->
    <div class="card" style="margin-top: 30px;">
        <h3>📊 Statistik Surat Permohonan</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 15px;">
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Total Surat</h4>
                <div style="font-size: 28px; font-weight: bold; color: #E67E22; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_jurusan = $id_jurusan"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Diajukan</h4>
                <div style="font-size: 28px; font-weight: bold; color: #3498DB; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_jurusan = $id_jurusan AND status = 'diajukan'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Diterima</h4>
                <div style="font-size: 28px; font-weight: bold; color: #27AE60; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_jurusan = $id_jurusan AND status = 'diterima'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; font-size: 12px;">Ditolak</h4>
                <div style="font-size: 28px; font-weight: bold; color: #E74C3C; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_jurusan = $id_jurusan AND status = 'ditolak'"); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fitur: Fungsi Print Detail Surat Permohonan
    function printDetail(id) {
        window.open('<?php echo base_url('jurusan/detail_surat_permohonan.php?id='); ?>' + id, 'DetailSurat', 'width=800,height=600');
    }
</script>

<?php include '../admin/footer.php'; ?>
