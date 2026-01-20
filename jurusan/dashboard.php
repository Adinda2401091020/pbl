<?php
// ============================================================
// Fitur: Dashboard Jurusan
// Deskripsi: Dashboard untuk koordinator jurusan
// ============================================================

$page_title = "Dashboard Jurusan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

// Fitur: Ambil ID user login (yang merupakan jurusan)
$id_user = $_SESSION['id_user'];

// Fitur: Hitung mahasiswa per jurusan
$sql_jurusan = "SELECT * FROM users WHERE id_user = ? AND role = 'jurusan'";
$stmt = $koneksi->prepare($sql_jurusan);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$user_jurusan = $stmt->get_result()->fetch_assoc();

// Fitur: Hitung data
$jml_mahasiswa_jurusan = hitung_data('mahasiswa', "id_jurusan = " . ($user_jurusan['id_jurusan'] ?? 0));
$jml_pengajuan_pending = hitung_data('pengajuan_magang', "id_jurusan = " . ($user_jurusan['id_jurusan'] ?? 0) . " AND status = 'diajukan'");
$jml_pengajuan_verifikasi = hitung_data('pengajuan_magang', "id_jurusan = " . ($user_jurusan['id_jurusan'] ?? 0) . " AND status = 'verifikasi_jurusan'");
$jml_pengajuan_total = hitung_data('pengajuan_magang', "id_jurusan = " . ($user_jurusan['id_jurusan'] ?? 0));

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Dashboard Jurusan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📊 Dashboard Jurusan</h2>

    <!-- Fitur: Statistik Ringkasan -->
    <div class="card-row">
        <!-- Mahasiswa Jurusan -->
        <div class="card-stat">
            <h4>Mahasiswa Jurusan</h4>
            <div class="number"><?php echo $jml_mahasiswa_jurusan; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Terdaftar</p>
        </div>

        <!-- Pengajuan Menunggu Verifikasi -->
        <div class="card-stat">
            <h4>Menunggu Verifikasi</h4>
            <div class="number" style="color: #F39C12;"><?php echo $jml_pengajuan_pending; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Data Belum Diverifikasi</p>
        </div>

        <!-- Pengajuan Diverifikasi -->
        <div class="card-stat">
            <h4>Dalam Verifikasi</h4>
            <div class="number" style="color: #3498DB;"><?php echo $jml_pengajuan_verifikasi; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Sedang Diproses</p>
        </div>

        <!-- Total Pengajuan -->
        <div class="card-stat">
            <h4>Total Pengajuan</h4>
            <div class="number"><?php echo $jml_pengajuan_total; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Semua Tahun</p>
        </div>
    </div>

    <!-- Fitur: Menu Aksi Cepat -->
    <div class="grid-2" style="margin-top: 30px;">
        <!-- Card: Verifikasi Pengajuan -->
        <div class="card">
            <h3>✅ Verifikasi Pengajuan</h3>
            <p style="color: #666; font-size: 14px;">Verifikasi kelengkapan data dan berkas mahasiswa</p>
            <a href="<?php echo base_url('jurusan/verifikasi_pengajuan.php'); ?>" class="btn" style="display: inline-block;">Mulai Verifikasi</a>
            <?php if ($jml_pengajuan_pending > 0): ?>
                <span class="badge badge-warning" style="margin-left: 10px;">Ada <?php echo $jml_pengajuan_pending; ?> menunggu</span>
            <?php endif; ?>
        </div>


        <!-- Card: Lihat Balasan -->
        <div class="card">
            <h3>✉️ Balasan Perusahaan</h3>
            <p style="color: #666; font-size: 14px;">Lihat surat pelaksanaan magang yang diunggah oleh perusahaan</p>
            <a href="<?php echo base_url('jurusan/lihat_balasan.php'); ?>" class="btn btn-secondary" style="display: inline-block;">Lihat Semua Balasan</a>
        </div>
    </div>

    <!-- Fitur: Daftar Pengajuan yang Perlu Diverifikasi -->
    <div class="card" style="margin-top: 30px;">
        <h3>🔔 Pengajuan yang Perlu Diverifikasi</h3>
        <?php
        // Fitur: Ambil pengajuan yang status "diajukan"
        $result = $koneksi->query("
            SELECT pm.*, m.nama_lengkap, m.nim, p.nama_perusahaan
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
            WHERE pm.status = 'diajukan'
            ORDER BY pm.tgl_ajukan ASC
            LIMIT 10
        ");

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Perusahaan</th>
                        <th>Tanggal Ajukan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                            <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                            <td>
                                <a href="<?php echo base_url('jurusan/verifikasi_pengajuan.php?id=' . $row['id_pengajuan']); ?>" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px;">Verifikasi</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #95A5A6; padding: 20px;">Tidak ada pengajuan yang perlu diverifikasi</p>
        <?php endif; ?>
    </div>

    <!-- Fitur: Statistik Pengajuan -->
    <div class="card" style="margin-top: 30px;">
        <h3>📈 Statistik Pengajuan</h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 15px;">
            <div style="text-align: center; padding: 15px; border: 1px solid #E0E0E0; border-radius: 4px;">
                <h4 style="margin: 0; color: #F39C12;">Belum Diverifikasi</h4>
                <div style="font-size: 28px; color: #F39C12; font-weight: bold; margin-top: 10px;"><?php echo $jml_pengajuan_pending; ?></div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #E0E0E0; border-radius: 4px;">
                <h4 style="margin: 0; color: #3498DB;">Sedang Diproses</h4>
                <div style="font-size: 28px; color: #3498DB; font-weight: bold; margin-top: 10px;"><?php echo $jml_pengajuan_verifikasi; ?></div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #E0E0E0; border-radius: 4px;">
                <h4 style="margin: 0; color: #E67E22;">Total Semua</h4>
                <div style="font-size: 28px; color: #E67E22; font-weight: bold; margin-top: 10px;"><?php echo $jml_pengajuan_total; ?></div>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
