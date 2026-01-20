<?php
// ============================================================
// Fitur: Lihat Pelamar (Perusahaan)
// Deskripsi: Lihat daftar pelamar untuk lowongan magang
// ============================================================

$page_title = "Lihat Pelamar";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

// Fitur: Ambil ID perusahaan dari user yang login
$stmt = $koneksi->prepare("SELECT id_perusahaan, nama_perusahaan FROM perusahaan WHERE id_user = ? LIMIT 1");
$stmt->bind_param("i", $_SESSION['id_user']);
$stmt->execute();
$perusahaan_data = $stmt->get_result()->fetch_assoc();
$id_perusahaan = $perusahaan_data['id_perusahaan'] ?? 0;
$nama_perusahaan = $perusahaan_data['nama_perusahaan'] ?? 'Perusahaan';
$stmt->close();

// Fitur: Handle Aksi Terima/Tolak
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id_pengajuan = (int)$_POST['id_pengajuan'];
    
    // Ambil data pengajuan untuk notifikasi
    $stmt = $koneksi->prepare("SELECT pm.id_mahasiswa, pm.id_lowongan, m.id_user FROM pengajuan_magang pm JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa WHERE pm.id_pengajuan = ?");
    $stmt->bind_param("i", $id_pengajuan);
    $stmt->execute();
    $data_pengajuan = $stmt->get_result()->fetch_assoc();
    $id_mhs_user = $data_pengajuan['id_user'];
    $id_lowongan = $data_pengajuan['id_lowongan'];
    $stmt->close();

    if ($aksi === 'terima') {
        $koneksi->begin_transaction();
        try {
            // Update status pengajuan
            $file_balasan = '';
            if (isset($_FILES['file_pelaksanaan']) && $_FILES['file_pelaksanaan']['error'] === UPLOAD_ERR_OK) {
                $file_balasan = upload_file($_FILES['file_pelaksanaan'], 'surat_balasan');
            }

            $stmt = $koneksi->prepare("UPDATE pengajuan_magang SET status = 'diterima', tgl_terima = NOW(), catatan_perusahaan = ?, file_surat_balasan = ? WHERE id_pengajuan = ? AND id_perusahaan = ?");
            $catatan = "Selamat, Anda diterima magang di perusahaan kami.";
            $stmt->bind_param("ssii", $catatan, $file_balasan, $id_pengajuan, $id_perusahaan);
            $stmt->execute();

            // Update kuota lowongan
            $stmt = $koneksi->prepare("UPDATE lowongan_magang SET kuota_terisi = kuota_terisi + 1 WHERE id_lowongan = ?");
            $stmt->bind_param("i", $id_lowongan);
            $stmt->execute();

            // Buat notifikasi untuk mahasiswa
            buat_notifikasi($id_mhs_user, 'pengajuan_diterima', 'Pengajuan Magang Diterima', "Selamat! Pengajuan magang Anda di $nama_perusahaan telah diterima.", 'mahasiswa/status_pkl.php');

            // Catat audit log
            catat_audit($_SESSION['id_user'], 'PENGAJUAN_TERIMA', 'pengajuan_magang', $id_pengajuan, "Perusahaan menerima pelamar magang");

            $koneksi->commit();
            set_pesan('success', 'Pelamar berhasil diterima!');
        } catch (Exception $e) {
            $koneksi->rollback();
            set_pesan('error', 'Gagal memproses data: ' . $e->getMessage());
        }
    } elseif ($aksi === 'tolak') {
        $koneksi->begin_transaction();
        try {
            // Update status pengajuan
            $stmt = $koneksi->prepare("UPDATE pengajuan_magang SET status = 'ditolak', tgl_tolak = NOW(), catatan_perusahaan = ? WHERE id_pengajuan = ? AND id_perusahaan = ?");
            $catatan = "Mohon maaf, kualifikasi belum sesuai.";
            $stmt->bind_param("sii", $catatan, $id_pengajuan, $id_perusahaan);
            $stmt->execute();

            // Buat notifikasi untuk mahasiswa
            buat_notifikasi($id_mhs_user, 'pengajuan_ditolak', 'Pengajuan Magang Ditolak', "Mohon maaf, pengajuan magang Anda di $nama_perusahaan ditolak.", 'mahasiswa/status_pkl.php');

            // Catat audit log
            catat_audit($_SESSION['id_user'], 'PENGAJUAN_TOLAK', 'pengajuan_magang', $id_pengajuan, "Perusahaan menolak pelamar magang");

            $koneksi->commit();
            set_pesan('success', 'Pelamar telah ditolak.');
        } catch (Exception $e) {
            $koneksi->rollback();
            set_pesan('error', 'Gagal memproses data: ' . $e->getMessage());
        }
    }
    header("Location: " . base_url('perusahaan/lihat_pelamar.php'));
    exit;
}

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📋 Lihat Pelamar</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>Daftar Mahasiswa Pelamar</h3>
        <?php
        $query = "
            SELECT pm.*, m.nama_lengkap, m.nim, l.posisi_magang, m.cv_path 
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN lowongan_magang l ON pm.id_lowongan = l.id_lowongan
            WHERE pm.id_perusahaan = ?
            ORDER BY pm.tgl_ajukan DESC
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
                        <th style="padding: 12px; text-align: left;">Mahasiswa</th>
                        <th style="padding: 12px; text-align: left;">Posisi</th>
                        <th style="padding: 12px; text-align: left;">Tanggal</th>
                        <th style="padding: 12px; text-align: left;">CV</th>
                        <th style="padding: 12px; text-align: center;">Status</th>
                        <th style="padding: 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 12px;">
                                <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                <small style="color: #666;"><?php echo htmlspecialchars($row['nim']); ?></small>
                            </td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                            <td style="padding: 12px;"><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                            <td style="padding: 12px;">
                                <?php if ($row['cv_path']): ?>
                                    <a href="<?php echo base_url($row['cv_path']); ?>" target="_blank" style="text-decoration: none; color: #2980B9;">📄 Lihat CV</a>
                                <?php else: ?>
                                    <span style="color: #999;">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <?php if ($row['status'] == 'diajukan_ke_perusahaan'): ?>
                                    <form method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 5px; align-items: center;">
                                        <input type="hidden" name="aksi" value="terima">
                                        <input type="hidden" name="id_pengajuan" value="<?php echo $row['id_pengajuan']; ?>">
                                        
                                        <div style="font-size: 10px; color: #666; width: 150px;">
                                            <label>Upload Pelaksanaan Magang (PDF):</label><br>
                                            <input type="file" name="file_pelaksanaan" accept=".pdf" required style="width: 100%;">
                                        </div>
                                        
                                        <div style="display: flex; gap: 5px;">
                                            <button type="submit" class="btn btn-success" style="padding: 6px 12px; font-size: 11px;">✓ Terima & Kirim Surat</button>
                                            <button type="button" onclick="if(confirm('Tolak mahasiswa ini?')){this.form.aksi.value='tolak'; this.form.submit();}" class="btn btn-danger" style="padding: 6px 12px; font-size: 11px;">✕ Tolak</button>
                                        </div>
                                    </form>
                                <?php elseif ($row['status'] == 'diajukan' || $row['status'] == 'verifikasi_jurusan' || $row['status'] == 'diajukan_ke_uks' || $row['status'] == 'surat_dibuat'): ?>
                                    <span style="color: #F39C12; font-style: italic; font-size: 12px;">Menunggu Proses Kampus</span>
                                <?php else: ?>
                                    <span style="color: #aaa; font-style: italic;">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #999; padding: 20px;">📭 Belum ada pelamar masuk</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
