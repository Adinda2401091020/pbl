<?php
// ============================================================
// Fitur: Rekap Pengajuan (Jurusan)
// Deskripsi: Laporan dan rekap pengajuan magang per jurusan
// ============================================================

$page_title = "Rekap Pengajuan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

// Fitur: Handle Kirim ke UKS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'kirim_uks') {
    $id_pengajuan = (int)$_POST['id_pengajuan'];
    
    // Upload PDF dari Jurusan
    $file_path = '';
    if (isset($_FILES['file_permohonan']) && $_FILES['file_permohonan']['error'] === UPLOAD_ERR_OK) {
        $file_path = upload_file($_FILES['file_permohonan'], 'surat_permohonan');
    }

    if ($file_path) {
        $sql = "UPDATE pengajuan_magang SET status = 'diajukan_ke_uks', file_surat_permohonan = '$file_path' WHERE id_pengajuan = $id_pengajuan AND status = 'verifikasi_jurusan'";
        if ($koneksi->query($sql)) {
            catat_audit($_SESSION['id_user'], 'KIRIM_UKS', 'pengajuan_magang', $id_pengajuan, 'Jurusan mengirim rekap dan Permohonan Magang ke Kerja Sama');
            set_pesan('success', 'Data pengajuan dan Permohonan Magang telah dikirim ke Admin Kerja Sama.');
        }
    } else {
        set_pesan('error', 'Gagal mengupload Permohonan Magang. Pastikan file PDF sudah dipilih.');
    }
}

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Rekap Pengajuan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📊 Rekap Pengajuan Magang</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Statistik Ringkasan -->
    <div class="card-row">
        <?php
        // Fitur: Hitung statistik
        $total = hitung_data('pengajuan_magang');
        $diajukan = hitung_data('pengajuan_magang', "status = 'diajukan'");
        $verifikasi = hitung_data('pengajuan_magang', "status = 'verifikasi_jurusan'");
        $dikirim = hitung_data('pengajuan_magang', "status = 'diajukan_ke_perusahaan'");
        $diterima = hitung_data('pengajuan_magang', "status = 'diterima'");
        $ditolak = hitung_data('pengajuan_magang', "status = 'ditolak'");
        ?>
        
        <div class="card-stat">
            <h4>Total Pengajuan</h4>
            <div class="number"><?php echo $total; ?></div>
        </div>
        <div class="card-stat">
            <h4>Diajukan</h4>
            <div class="number" style="color: #3498DB;"><?php echo $diajukan; ?></div>
        </div>
        <div class="card-stat">
            <h4>Verifikasi</h4>
            <div class="number" style="color: #F39C12;"><?php echo $verifikasi; ?></div>
        </div>
        <div class="card-stat">
            <h4>Dikirim ke Perusahaan</h4>
            <div class="number" style="color: #9B59B6;"><?php echo $dikirim; ?></div>
        </div>
        <div class="card-stat">
            <h4>Diterima</h4>
            <div class="number" style="color: #27AE60;"><?php echo $diterima; ?></div>
        </div>
        <div class="card-stat">
            <h4>Ditolak</h4>
            <div class="number" style="color: #E74C3C;"><?php echo $ditolak; ?></div>
        </div>
    </div>

    <!-- Fitur: Tabel Rekap Lengkap -->
    <div class="card" style="margin-top: 30px;">
        <h3>Daftar Lengkap Pengajuan Magang</h3>
        
        <?php
        // Fitur: Ambil semua pengajuan dengan detail lengkap
        $result = $koneksi->query("
            SELECT pm.*, m.nama_lengkap, m.nim, j.nama_jurusan, p.nama_perusahaan, lo.posisi_magang
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN jurusan j ON pm.id_jurusan = j.id_jurusan
            JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
            JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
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
                                <?php if ($row['status'] === 'verifikasi_jurusan'): ?>
                                    <form method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 5px;">
                                        <input type="hidden" name="id_pengajuan" value="<?php echo $row['id_pengajuan']; ?>">
                                        <input type="hidden" name="aksi" value="kirim_uks">
                                        <div style="font-size: 10px; color: #666;">
                                            <label>Pilih Permohonan Magang (PDF):</label><br>
                                            <input type="file" name="file_permohonan" accept=".pdf" required style="font-size: 10px;">
                                        </div>
                                        <button type="submit" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px; background: #16A085;">
                                            📤 Kirim ke Kerja Sama
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 11px; font-style: italic;">Tidak ada aksi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #95A5A6; padding: 40px;">Tidak ada data pengajuan</p>
        <?php endif; ?>
    </div>

    <!-- Fitur: Download Laporan -->
    <div class="card" style="margin-top: 30px;">
        <h3>📥 Download Laporan</h3>
        <p style="color: #666; margin-top: 10px;">Ekspor data pengajuan dalam format Excel atau PDF untuk keperluan administrasi.</p>
        <div class="btn-group" style="margin-top: 15px;">
            <button class="btn" style="padding: 10px 20px; font-size: 13px;">📊 Download Excel</button>
            <button class="btn btn-secondary" style="padding: 10px 20px; font-size: 13px; margin-left: 10px;">📄 Download PDF</button>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
