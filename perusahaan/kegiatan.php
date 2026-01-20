<?php
// ============================================================
// Fitur: Kegiatan Magang / Monitoring
// Deskripsi: Perusahaan memantau kegiatan mahasiswa aktif
// ============================================================

$page_title = "Monitoring Kegiatan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

$id_user = $_SESSION['id_user'];
$perusahaan = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE id_user = $id_user")->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'];

// Fitur: Ambil Daftar Mahasiswa Magang Aktif (Diterima)
$mahasiswa_aktif = $koneksi->query("
    SELECT pm.id_pengajuan, m.nama_lengkap, lo.posisi_magang
    FROM pengajuan_magang pm
    JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
    JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
    WHERE pm.id_perusahaan = $id_perusahaan AND pm.status = 'diterima'
");

// Filter ID Pengajuan yang dipilih
$selected_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Jika tidak ada yg dipilih, default ke yang pertama
if ($selected_id == 0 && $mahasiswa_aktif->num_rows > 0) {
    $first = $mahasiswa_aktif->fetch_assoc();
    $selected_id = $first['id_pengajuan'];
    // Reset pointer
    $mahasiswa_aktif->data_seek(0);
}

// Proses Tambah Kegiatan (Jika perusahaan yang input)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_kegiatan = $_POST['tgl_kegiatan'];
    $deskripsi = bersihkan_input($_POST['deskripsi']);
    $output = bersihkan_input($_POST['output']);
    
    $stmt = $koneksi->prepare("INSERT INTO kegiatan_magang (id_pengajuan, tanggal_kegiatan, deskripsi_kegiatan, output_kegiatan, input_oleh) VALUES (?, ?, ?, ?, 'perusahaan')");
    $stmt->bind_param("isss", $selected_id, $tgl_kegiatan, $deskripsi, $output);
    $stmt->execute();
    header("Location: kegiatan.php?id=$selected_id&msg=added");
    exit;
}

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 20px;">📅 Monitoring & Kegiatan</h2>

    <div class="row" style="display: flex; gap: 20px; flex-wrap: wrap;">
        
        <!-- Sidebar Daftar Mahasiswa -->
        <div style="flex: 1; min-width: 250px; max-width: 300px;">
            <div class="card">
                <h4>👨‍🎓 Mahasiswa Aktif</h4>
                <?php if ($mahasiswa_aktif->num_rows > 0): ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php while ($mhs = $mahasiswa_aktif->fetch_assoc()): 
                            $isActive = $mhs['id_pengajuan'] == $selected_id;
                        ?>
                            <li style="margin-bottom: 10px;">
                                <a href="kegiatan.php?id=<?php echo $mhs['id_pengajuan']; ?>" 
                                   style="display: block; padding: 10px; background: <?php echo $isActive ? '#FFF3CD' : '#f9f9f9'; ?>; color: #333; text-decoration: none; border-radius: 4px; border-left: 3px solid <?php echo $isActive ? '#F39C12' : 'transparent'; ?>;">
                                    <strong><?php echo htmlspecialchars($mhs['nama_lengkap']); ?></strong><br>
                                    <small style="color: #666;"><?php echo htmlspecialchars($mhs['posisi_magang']); ?></small>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted small">Belum ada mahasiswa magang aktif.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Konten Log Kegiatan -->
        <div style="flex: 2; min-width: 300px;">
            <?php if ($selected_id > 0): ?>
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3>Log Kegiatan</h3>
                        <!-- Button trigger modal or collapse could go here -->
                        <button onclick="document.getElementById('form-kegiatan').style.display = 'block'" class="btn btn-sm">＋ Input Kegiatan</button>
                    </div>

                    <!-- Form Input Hidden by default -->
                    <div id="form-kegiatan" style="display: none; background: #f0f8ff; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                        <h4 style="margin-top: 0;">Input Kegiatan Baru</h4>
                        <form method="POST">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" name="tgl_kegiatan" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi Kegiatan / Tugas</label>
                                <textarea name="deskripsi" rows="2" class="form-control" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Output / Hasil</label>
                                <input type="text" name="output">
                            </div>
                            <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                            <button type="button" onclick="document.getElementById('form-kegiatan').style.display='none'" class="btn btn-sm btn-secondary">Batal</button>
                        </form>
                    </div>

                    <!-- Tabel Log -->
                    <?php
                    $logs = $koneksi->query("SELECT * FROM kegiatan_magang WHERE id_pengajuan = $selected_id ORDER BY tanggal_kegiatan DESC");
                    if ($logs->num_rows > 0):
                    ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kegiatan</th>
                                    <th>Output</th>
                                    <th>Input Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($log = $logs->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo format_tanggal($log['tanggal_kegiatan']); ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($log['deskripsi_kegiatan'])); ?></td>
                                        <td><?php echo htmlspecialchars($log['output_kegiatan']); ?></td>
                                        <td>
                                            <?php if ($log['input_oleh'] == 'perusahaan'): ?>
                                                <span class="badge badge-warning">Perusahaan</span>
                                            <?php else: ?>
                                                <span class="badge badge-info">Mahasiswa</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted text-center" style="padding: 20px;">Belum ada catatan kegiatan.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="card text-center" style="padding: 50px;">
                    <h3 style="color: #ccc;">Silakan pilih mahasiswa</h3>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
