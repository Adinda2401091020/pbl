<?php
// ============================================================
// Fitur: Manajemen Lowongan
// Deskripsi: Halaman daftar lowongan magang perusahaan
// ============================================================

$page_title = "Manajemen Lowongan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

$id_user = $_SESSION['id_user'];
// Ambil ID Perusahaan
$perusahaan = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE id_user = $id_user")->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'];

// Fitur: Hapus lowongan (soft delete atau status tutup)
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tutup' && isset($_GET['id'])) {
    $id_lowongan = (int)$_GET['id'];
    $koneksi->query("UPDATE lowongan_magang SET status = 'tutup' WHERE id_lowongan = $id_lowongan AND id_perusahaan = $id_perusahaan");
    header("Location: lowongan.php?msg=ditutup");
    exit;
}

// Fitur: Pesan sukses
$msg = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'ditutup') $msg = 'Lowongan berhasil ditutup.';
    if ($_GET['msg'] == 'disimpan') $msg = 'Data lowongan berhasil disimpan.';
}

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #E67E22; margin: 0;">📢 Lowongan Magang</h2>
        <a href="lowongan_form.php" class="btn">＋ Tambah Lowongan</a>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-success">✓ <?php echo $msg; ?></div>
    <?php endif; ?>

    <!-- Daftar Lowongan -->
    <?php
    $result = $koneksi->query("SELECT * FROM lowongan_magang WHERE id_perusahaan = $id_perusahaan ORDER BY created_at DESC");
    
    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
            $status_color = ($row['status'] == 'aktif') ? '#27AE60' : '#95A5A6';
    ?>
        <div class="card" style="border-left: 4px solid <?php echo $status_color; ?>; margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1;">
                    <h3 style="margin: 0 0 10px 0;">
                        <?php echo htmlspecialchars($row['posisi_magang']); ?>
                        <span class="badge" style="background-color: <?php echo $status_color; ?>; color: white; font-size: 11px; vertical-align: middle;">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </h3>
                    <p style="color: #666; font-size: 14px; margin-bottom: 5px;">
                        📅 Durasi: <?php echo $row['durasi_magang']; ?> Bulan | 
                        🗓️ Periode: <?php echo format_tanggal($row['tanggal_mulai']); ?> s/d <?php echo format_tanggal($row['tanggal_selesai']); ?>
                    </p>
                    <p style="color: #666; font-size: 14px;">
                        👥 Kuota: <strong><?php echo $row['kuota_terisi']; ?>/<?php echo $row['kuota']; ?></strong> Terisi
                    </p>
                </div>
                
                <div class="btn-group">
                    <a href="lowongan_form.php?id=<?php echo $row['id_lowongan']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                    <?php if ($row['status'] == 'aktif'): ?>
                        <a href="lowongan.php?aksi=tutup&id=<?php echo $row['id_lowongan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menutup lowongan ini?')">Tutup</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; font-size: 13px; color: #555;">
                <strong>Deskripsi:</strong><br>
                <?php echo nl2br(htmlspecialchars(substr($row['deskripsi_pekerjaan'], 0, 200))) . (strlen($row['deskripsi_pekerjaan']) > 200 ? '...' : ''); ?>
            </div>
        </div>
    <?php 
        endwhile;
    else:
    ?>
        <div class="card text-center" style="padding: 40px;">
            <p class="text-muted">Belum ada lowongan magang yang dibuat.</p>
            <a href="lowongan_form.php" class="btn">Buat Lowongan Pertama</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
