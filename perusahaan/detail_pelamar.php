<?php
// ============================================================
// Fitur: Detail Seleksi Pelamar
// Deskripsi: Halaman detail pelamar dan form penerimaan/penolakan
// ============================================================

$page_title = "Seleksi Pelamar";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

$id_pengajuan = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_user = $_SESSION['id_user'];
$perusahaan = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE id_user = $id_user")->fetch_assoc();

// Validasi akses (pastikan pengajuan ini milik perusahaan yang login)
$sql = "SELECT pm.*, m.*, lo.posisi_magang, j.nama_jurusan 
        FROM pengajuan_magang pm
        JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
        JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
        JOIN jurusan j ON m.id_jurusan = j.id_jurusan
        WHERE pm.id_pengajuan = $id_pengajuan AND pm.id_perusahaan = " . $perusahaan['id_perusahaan'];

$result = $koneksi->query($sql);
if ($result->num_rows == 0) {
    die("Data tidak ditemukan atau akses ditolak.");
}
$data = $result->fetch_assoc();

// Proses Seleksi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keputusan = $_POST['keputusan']; // 'terima' atau 'tolak'
    $catatan = bersihkan_input($_POST['catatan']);
    
    $status_baru = ($keputusan == 'terima') ? 'diterima' : 'ditolak';
    $kolom_tgl = ($keputusan == 'terima') ? 'tgl_terima' : 'tgl_tolak';
    
    $sql_update = "UPDATE pengajuan_magang SET status = ?, catatan_perusahaan = ?, $kolom_tgl = NOW() WHERE id_pengajuan = ?";
    $stmt = $koneksi->prepare($sql_update);
    $stmt->bind_param("ssi", $status_baru, $catatan, $id_pengajuan);
    
    if ($stmt->execute()) {
        // Update kuota terisi jika diterima
        if ($keputusan == 'terima') {
            $koneksi->query("UPDATE lowongan_magang SET kuota_terisi = kuota_terisi + 1 WHERE id_lowongan = " . $data['id_lowongan']);
        }
        
        // Notifikasi ke mahasiswa
        buat_notifikasi($data['id_user'], 'hasil_seleksi', 'Hasil Seleksi Magang', 'Perusahaan telah memberikan keputusan atas lamaran Anda.', 'mahasiswa/status_pkl.php');

        header("Location: pelamar.php?msg=sukses");
        exit;
    }
}

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <div style="margin-bottom: 20px;">
        <a href="pelamar.php" class="btn btn-secondary btn-sm">← Kembali ke Daftar</a>
    </div>

    <div class="row" style="display: flex; gap: 30px; flex-wrap: wrap;">
        <!-- Kolom Kiri: Profil Mahasiswa -->
        <div style="flex: 1; min-width: 300px;">
            <div class="card">
                <h3 style="color: #E67E22;">👤 Profil Pelamar</h3>
                <table class="table">
                    <tr><td><strong>Nama</strong></td><td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td></tr>
                    <tr><td><strong>NIM</strong></td><td><?php echo htmlspecialchars($data['nim']); ?></td></tr>
                    <tr><td><strong>Jurusan</strong></td><td><?php echo htmlspecialchars($data['nama_jurusan']); ?></td></tr>
                    <tr><td><strong>Email</strong></td><td><?php echo htmlspecialchars($data['email']); ?></td></tr>
                    <tr><td><strong>No Hp</strong></td><td><?php echo htmlspecialchars($data['no_telepon']); ?></td></tr>
                    <tr><td><strong>Alamat</strong></td><td><?php echo htmlspecialchars($data['alamat']); ?></td></tr>
                </table>
                <div style="margin-top: 15px;">
                    <h4 style="font-size: 14px;">Dokumen Pendukung</h4>
                    <?php if ($data['cv_path']): ?>
                        <a href="<?php echo base_url('uploads/' . $data['cv_path']); ?>" class="btn btn-sm btn-info" target="_blank">📄 Lihat CV</a>
                    <?php else: ?>
                        <span class="text-muted">CV belum diupload</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Lamaran & Aksi -->
        <div style="flex: 1; min-width: 300px;">
            <div class="card" style="margin-bottom: 20px;">
                <h3 style="color: #3498DB;">📄 Detail Lamaran</h3>
                <p><strong>Posisi Dilamar:</strong> <?php echo htmlspecialchars($data['posisi_magang']); ?></p>
                <p><strong>Tanggal Diajukan:</strong> <?php echo format_tanggal(substr($data['tgl_ajukan'], 0, 10)); ?></p>
                <p><strong>Status Saat Ini:</strong> <?php echo format_status($data['status']); ?></p>
            </div>

            <!-- Form Keputusan -->
            <div class="card" style="border-top: 4px solid #F39C12;">
                <h3>🎓 Keputusan Seleksi</h3>
                <?php if ($data['status'] == 'diterima' || $data['status'] == 'ditolak'): ?>
                    <div class="alert alert-info">
                        Keputusan telah diambil: <strong><?php echo strtoupper($data['status']); ?></strong><br>
                        <em>"<?php echo htmlspecialchars($data['catatan_perusahaan']); ?>"</em>
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div class="form-group">
                            <label>Catatan untuk Mahasiswa</label>
                            <textarea name="catatan" class="form-control" rows="4" placeholder="Berikan alasan diterima/ditolak atau instruksi selanjutnya..." required></textarea>
                        </div>
                        
                        <div style="display: flex; gap: 10px; margin-top: 15px;">
                            <button type="submit" name="keputusan" value="terima" class="btn btn-success" onclick="return confirm('Yakin TERIMA mahasiswa ini? Kuota akan berkurang.')">✅ Terima Mahasiswa</button>
                            <button type="submit" name="keputusan" value="tolak" class="btn btn-danger" onclick="return confirm('Yakin TOLAK mahasiswa ini?')">❌ Tolak Lamaran</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
