<?php
// ============================================================
// Fitur: Rekap Masuk (UKS / Admin Tata Usaha)
// Deskripsi: Halaman untuk TU memproses rekap dari Jurusan
// ============================================================

$page_title = "Rekap Masuk dari Jurusan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['uks']);

// Fitur: Handle Proses Selesai
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'proses_selesai') {
    $id_pengajuan = (int)$_POST['id_pengajuan'];
    $sql = "UPDATE pengajuan_magang SET status = 'surat_dibuat' WHERE id_pengajuan = $id_pengajuan AND status = 'diajukan_ke_uks'";
    if ($koneksi->query($sql)) {
        // Notifikasi ke mahasiswa
        $pengajuan = $koneksi->query("SELECT id_mahasiswa FROM pengajuan_magang WHERE id_pengajuan = $id_pengajuan")->fetch_assoc();
        $mahasiswa = $koneksi->query("SELECT id_user FROM mahasiswa WHERE id_mahasiswa = " . $pengajuan['id_mahasiswa'])->fetch_assoc();
        
        buat_notifikasi($mahasiswa['id_user'], 'surat_siap', 'Permohonan Magang Siap', 'Permohonan Magang PKL Anda sudah diproses Admin Kerja Sama. Silakan unduh dan kirim ke perusahaan.', 'mahasiswa/status_pkl.php');
        
        catat_audit($_SESSION['id_user'], 'PROSES_SURAT', 'pengajuan_magang', $id_pengajuan, 'Admin Kerja Sama memproses Permohonan Magang');
        set_pesan('success', 'Pengajuan berhasil diproses. Mahasiswa telah dinotifikasi.');
    }
}

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📄 Rekap Masuk & Permohonan Magang</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>Daftar Antrian Permohonan Magang</h3>
        <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Berikut adalah daftar pengajuan yang telah dikirim oleh Jurusan dan menunggu stempel/proses Kerja Sama.</p>

        <?php
        $query = "
            SELECT pm.*, m.nama_lengkap, m.nim, j.nama_jurusan, p.nama_perusahaan, lo.posisi_magang
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN jurusan j ON pm.id_jurusan = j.id_jurusan
            JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
            JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
            WHERE pm.status = 'diajukan_ke_uks'
            ORDER BY pm.updated_at ASC
        ";
        $result = $koneksi->query($query);

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #F39C12; color: white;">
                        <th style="padding: 12px; text-align: left;">Mahasiswa</th>
                        <th style="padding: 12px; text-align: left;">Jurusan</th>
                        <th style="padding: 12px; text-align: left;">Perusahaan</th>
                        <th style="padding: 12px; text-align: left;">Draft Permohonan</th>
                        <th style="padding: 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">
                                <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['nim']); ?></small>
                            </td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                            <td style="padding: 12px;">
                                <strong><?php echo htmlspecialchars($row['nama_perusahaan']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['posisi_magang']); ?></small>
                            </td>
                            <td style="padding: 12px;">
                                <?php if ($row['file_surat_permohonan']): ?>
                                    <a href="<?php echo base_url($row['file_surat_permohonan']); ?>" target="_blank" class="btn btn-sm btn-secondary" style="font-size: 11px; padding: 5px 10px;">📄 Permohonan Magang</a>
                                <?php else: ?>
                                    <span style="color: #E74C3C;">File tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <form method="POST" onsubmit="return confirm('Tandai surat ini sudah selesai diproses?');">
                                    <input type="hidden" name="id_pengajuan" value="<?php echo $row['id_pengajuan']; ?>">
                                    <input type="hidden" name="aksi" value="proses_selesai">
                                    <button type="submit" class="btn btn-sm" style="background: #27AE60;">✅ Selesaikan Permohonan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #999;">
                📭 Belum ada antrian Permohonan Magang.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
