<?php
// ============================================================
// Fitur: Dashboard Tata Usaha / Admin
// Deskripsi: Ringkasan statistik dan data sistem
// ============================================================

$page_title = "Dashboard Admin";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

// Fitur: Hitung jumlah data
$jml_mahasiswa = hitung_data('mahasiswa');
$jml_jurusan = hitung_data('jurusan');
$jml_perusahaan = hitung_data('perusahaan');
$jml_pengajuan_pending = hitung_data('pengajuan_magang', "status = 'diajukan'");
$jml_pengajuan_diterima = hitung_data('pengajuan_magang', "status = 'diterima'");
$jml_pengajuan_ditolak = hitung_data('pengajuan_magang', "status = 'ditolak'");
$jml_pengajuan_total = hitung_data('pengajuan_magang');

include 'header.php';
?>

<!-- Fitur: Halaman Dashboard Admin -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📊 Dashboard Tata Usaha / Admin</h2>

    <!-- Fitur: Statistik Ringkasan -->
    <div class="card-row">
        <!-- Statistik Mahasiswa -->
        <div class="card-stat">
            <h4>Total Mahasiswa</h4>
            <div class="number"><?php echo $jml_mahasiswa; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Mahasiswa Terdaftar</p>
        </div>

        <!-- Statistik Jurusan -->
        <div class="card-stat">
            <h4>Total Jurusan</h4>
            <div class="number"><?php echo $jml_jurusan; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Program Studi</p>
        </div>

        <!-- Statistik Perusahaan -->
        <div class="card-stat">
            <h4>Total Perusahaan</h4>
            <div class="number"><?php echo $jml_perusahaan; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Mitra Magang</p>
        </div>

        <!-- Statistik Pengajuan Pending -->
        <div class="card-stat">
            <h4>Pengajuan Pending</h4>
            <div class="number" style="color: #F39C12;"><?php echo $jml_pengajuan_pending; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Menunggu Verifikasi</p>
        </div>

        <!-- Statistik Pengajuan Diterima -->
        <div class="card-stat">
            <h4>Pengajuan Diterima</h4>
            <div class="number" style="color: #27AE60;"><?php echo $jml_pengajuan_diterima; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Disetujui</p>
        </div>

        <!-- Statistik Pengajuan Ditolak -->
        <div class="card-stat">
            <h4>Pengajuan Ditolak</h4>
            <div class="number" style="color: #E74C3C;"><?php echo $jml_pengajuan_ditolak; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Ditolak</p>
        </div>
    </div>

    <!-- Fitur: Informasi Tambahan -->
    <div class="grid-2" style="margin-top: 30px;">
        <!-- Card: Status Pengajuan -->
        <div class="card">
            <h3>Status Pengajuan Magang</h3>
            <table style="width: 100%; margin-top: 15px;">
                <tr>
                    <td><strong>Total Pengajuan</strong></td>
                    <td style="text-align: right;"><?php echo $jml_pengajuan_total; ?></td>
                </tr>
                <tr>
                    <td><span class="badge badge-warning">Pending</span></td>
                    <td style="text-align: right;"><strong><?php echo $jml_pengajuan_pending; ?></strong></td>
                </tr>
                <tr>
                    <td><span class="badge badge-success">Diterima</span></td>
                    <td style="text-align: right;"><strong><?php echo $jml_pengajuan_diterima; ?></strong></td>
                </tr>
                <tr>
                    <td><span class="badge badge-danger">Ditolak</span></td>
                    <td style="text-align: right;"><strong><?php echo $jml_pengajuan_ditolak; ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- Card: Akses Cepat -->
        <div class="card">
            <h3>Menu Manajemen</h3>
            <div class="btn-group" style="flex-direction: column; margin-top: 15px;">
                <a href="<?php echo base_url('admin/kelola_surat_pengantar.php'); ?>" class="btn" style="text-align: left; margin-bottom: 10px;">➜ Kelola Pengajuan Magang</a>
                <a href="<?php echo base_url('admin/laporan_pkl.php'); ?>" class="btn btn-secondary" style="text-align: left; margin-bottom: 10px;">➜ Laporan & Arsip</a>
            </div>
        </div>
    </div>

    <!-- Fitur: Informasi Daftar Pengajuan Terbaru -->
    <div class="card" style="margin-top: 30px;">
        <h3>📋 Pengajuan Magang Terbaru</h3>
        <?php
        // Fitur: Ambil 5 pengajuan terbaru
        $result = $koneksi->query("
            SELECT pm.*, m.nama_lengkap, p.nama_perusahaan, j.nama_jurusan
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
            JOIN jurusan j ON pm.id_jurusan = j.id_jurusan
            ORDER BY pm.tgl_ajukan DESC
            LIMIT 5
        ");

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Jurusan</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Tanggal Ajukan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                            <td>
                                <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #95A5A6; padding: 20px;">Tidak ada data pengajuan</p>
        <?php endif; ?>
    </div>
</div>

<?php
include 'footer.php';
?>
