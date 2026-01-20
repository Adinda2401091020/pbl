<?php
// ============================================================
// Fitur: Laporan PKL (Admin)
// Deskripsi: Laporan dan statistik pengajuan magang
// ============================================================

$page_title = "Laporan PKL";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

include 'header.php';
?>

<!-- Fitur: Halaman Laporan PKL -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📊 Laporan PKL</h2>

    <!-- Fitur: Statistik Keseluruhan -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <div class="card" style="text-align: center;">
            <h4 style="margin: 0; font-size: 12px; color: #666;">Total Pengajuan</h4>
            <div style="font-size: 32px; font-weight: bold; color: #E67E22; margin: 10px 0;">
                <?php echo hitung_data('pengajuan_magang'); ?>
            </div>
        </div>
        <div class="card" style="text-align: center;">
            <h4 style="margin: 0; font-size: 12px; color: #666;">Diajukan</h4>
            <div style="font-size: 32px; font-weight: bold; color: #3498DB; margin: 10px 0;">
                <?php echo hitung_data('pengajuan_magang', "status = 'diajukan'"); ?>
            </div>
        </div>
        <div class="card" style="text-align: center;">
            <h4 style="margin: 0; font-size: 12px; color: #666;">Diterima</h4>
            <div style="font-size: 32px; font-weight: bold; color: #27AE60; margin: 10px 0;">
                <?php echo hitung_data('pengajuan_magang', "status = 'diterima'"); ?>
            </div>
        </div>
        <div class="card" style="text-align: center;">
            <h4 style="margin: 0; font-size: 12px; color: #666;">Ditolak</h4>
            <div style="font-size: 32px; font-weight: bold; color: #E74C3C; margin: 10px 0;">
                <?php echo hitung_data('pengajuan_magang', "status = 'ditolak'"); ?>
            </div>
        </div>
    </div>

    <!-- Fitur: Filter Laporan -->
    <div class="card" style="margin-bottom: 30px; background-color: #f9f9f9;">
        <h3 style="font-size: 16px;">📁 Filter Laporan</h3>
        <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 15px;">
            <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Semua Status</option>
                <option value="diajukan" <?php echo isset($_GET['status']) && $_GET['status'] === 'diajukan' ? 'selected' : ''; ?>>Diajukan</option>
                <option value="verifikasi_jurusan" <?php echo isset($_GET['status']) && $_GET['status'] === 'verifikasi_jurusan' ? 'selected' : ''; ?>>Verifikasi Jurusan</option>
                <option value="diajukan_ke_perusahaan" <?php echo isset($_GET['status']) && $_GET['status'] === 'diajukan_ke_perusahaan' ? 'selected' : ''; ?>>Diajukan ke Perusahaan</option>
                <option value="diterima" <?php echo isset($_GET['status']) && $_GET['status'] === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                <option value="ditolak" <?php echo isset($_GET['status']) && $_GET['status'] === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
            </select>

            <select name="jurusan" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Semua Jurusan</option>
                <?php
                $j_result = $koneksi->query("SELECT id_jurusan, nama_jurusan FROM jurusan ORDER BY nama_jurusan");
                while ($j_row = $j_result->fetch_assoc()):
                ?>
                    <option value="<?php echo $j_row['id_jurusan']; ?>" <?php echo isset($_GET['jurusan']) && $_GET['jurusan'] == $j_row['id_jurusan'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($j_row['nama_jurusan']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="text" name="bulan" placeholder="Bulan (MM-YYYY)" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            
            <button type="submit" class="btn" style="padding: 8px 15px;">Filter</button>
        </form>
    </div>

    <!-- Fitur: Tabel Laporan Detail -->
    <div class="card">
        <h3>📋 Detail Laporan</h3>
        <?php
        // Fitur: Build WHERE clause dari filter
        $where = "1=1";
        if (isset($_GET['status']) && !empty($_GET['status'])) {
            $status = bersihkan_input($_GET['status']);
            $where .= " AND pm.status = '$status'";
        }
        if (isset($_GET['jurusan']) && !empty($_GET['jurusan'])) {
            $jurusan = (int)$_GET['jurusan'];
            $where .= " AND pm.id_jurusan = $jurusan";
        }

        $result = $koneksi->query("
            SELECT pm.id_pengajuan, m.nama_lengkap, m.nim, j.nama_jurusan, p.nama_perusahaan, lo.posisi_magang, 
                   pm.status, pm.tgl_ajukan, pm.catatan_admin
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
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Jurusan</th>
                        <th>Posisi</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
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
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Fitur: Export Buttons -->
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <form method="GET" action="export_laporan.php" style="display: inline;">
                    <input type="hidden" name="format" value="excel">
                    <?php if (isset($_GET['status']) && !empty($_GET['status'])): ?>
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($_GET['status']); ?>">
                    <?php endif; ?>
                    <?php if (isset($_GET['jurusan']) && !empty($_GET['jurusan'])): ?>
                        <input type="hidden" name="jurusan" value="<?php echo htmlspecialchars($_GET['jurusan']); ?>">
                    <?php endif; ?>
                    <button type="submit" class="btn" style="background-color: #27AE60; color: white; padding: 10px 20px;">📊 Export Excel</button>
                </form>
                
                <form method="GET" action="export_laporan.php" style="display: inline;">
                    <input type="hidden" name="format" value="pdf">
                    <?php if (isset($_GET['status']) && !empty($_GET['status'])): ?>
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($_GET['status']); ?>">
                    <?php endif; ?>
                    <?php if (isset($_GET['jurusan']) && !empty($_GET['jurusan'])): ?>
                        <input type="hidden" name="jurusan" value="<?php echo htmlspecialchars($_GET['jurusan']); ?>">
                    <?php endif; ?>
                    <button type="submit" class="btn" style="background-color: #E74C3C; color: white; padding: 10px 20px;">📄 Export PDF</button>
                </form>
                
                <button class="btn" style="background-color: #3498DB; color: white; padding: 10px 20px;" onclick="window.print()">🖨️ Print</button>
            </div>
        <?php else: ?>
            <p style="color: #95A5A6; margin-top: 15px;">Tidak ada data yang sesuai dengan filter</p>
        <?php endif; ?>
    </div>

    <!-- Fitur: Statistik Per Jurusan -->
    <div class="card" style="margin-top: 30px;">
        <h3>📊 Statistik Per Jurusan</h3>
        <?php
        $jurusan_result = $koneksi->query("
            SELECT j.nama_jurusan,
                   COUNT(pm.id_pengajuan) as total,
                   SUM(CASE WHEN pm.status = 'diterima' THEN 1 ELSE 0 END) as diterima,
                   SUM(CASE WHEN pm.status = 'ditolak' THEN 1 ELSE 0 END) as ditolak
            FROM jurusan j
            LEFT JOIN pengajuan_magang pm ON j.id_jurusan = pm.id_jurusan
            GROUP BY j.id_jurusan, j.nama_jurusan
            ORDER BY total DESC
        ");
        ?>
        <table style="width: 100%; margin-top: 15px;">
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <th>Total Pengajuan</th>
                    <th>Diterima</th>
                    <th>Ditolak</th>
                    <th>Persentase Terima</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $jurusan_result->fetch_assoc()): 
                    $persentase = $row['total'] > 0 ? round(($row['diterima'] / $row['total']) * 100, 1) : 0;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                        <td><?php echo $row['total']; ?></td>
                        <td><span style="color: #27AE60; font-weight: bold;"><?php echo $row['diterima']; ?></span></td>
                        <td><span style="color: #E74C3C; font-weight: bold;"><?php echo $row['ditolak']; ?></span></td>
                        <td><?php echo $persentase; ?>%</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include 'footer.php';
?>
