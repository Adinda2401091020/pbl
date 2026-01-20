<?php
// ============================================================
// Fitur: Verifikasi Pengajuan Magang (Jurusan)
// Deskripsi: Halaman untuk jurusan memverifikasi pengajuan mahasiswa
// ============================================================

$page_title = "Verifikasi Pengajuan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

// Fitur: Proses form verifikasi
$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_verifikasi'])) {
    $id_pengajuan = isset($_POST['id_pengajuan']) ? (int)$_POST['id_pengajuan'] : 0;
    $aksi = isset($_POST['aksi']) ? bersihkan_input($_POST['aksi']) : '';
    $catatan = isset($_POST['catatan']) ? bersihkan_input($_POST['catatan']) : '';
    
    if ($id_pengajuan && $aksi) {
        // Fitur: Update status pengajuan
        if ($aksi === 'lanjut') {
            $status_baru = 'verifikasi_jurusan';
            $sql = "UPDATE pengajuan_magang SET status = '$status_baru', catatan_jurusan = '$catatan' WHERE id_pengajuan = $id_pengajuan";
            
            if ($koneksi->query($sql)) {
                // Fitur: Buat notifikasi untuk mahasiswa
                $pengajuan = $koneksi->query("SELECT id_mahasiswa FROM pengajuan_magang WHERE id_pengajuan = $id_pengajuan")->fetch_assoc();
                $mahasiswa = $koneksi->query("SELECT id_user FROM mahasiswa WHERE id_mahasiswa = " . $pengajuan['id_mahasiswa'])->fetch_assoc();
                
                buat_notifikasi($mahasiswa['id_user'], 'status_berubah', 'Pengajuan Diverifikasi Jurusan', 'Pengajuan Anda telah diverifikasi Jurusan dan akan diteruskan ke Admin Kerja Sama.', 'mahasiswa/status_pkl.php');
                
                catat_audit($_SESSION['id_user'], 'VERIFIKASI', 'pengajuan_magang', $id_pengajuan, 'Jurusan menyetujui verifikasi pengajuan');
                $pesan_sukses = "Pengajuan berhasil diverifikasi! Selanjutnya silakan kirim rekap ke Kerja Sama di menu Rekap.";
            }
        }
    }
}

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Verifikasi Pengajuan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">✅ Verifikasi Pengajuan Magang</h2>

    <!-- Fitur: Alert Pesan -->
    <?php if ($pesan_sukses): ?>
        <div class="alert alert-success" style="margin-bottom: 20px;">
            ✓ <?php echo $pesan_sukses; ?>
        </div>
    <?php endif; ?>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            ✕ <?php echo $pesan_error; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Daftar Pengajuan yang Perlu Diverifikasi -->
    <?php
    // Fitur: Ambil pengajuan dengan status 'diajukan'
    $result = $koneksi->query("
        SELECT pm.*, m.nama_lengkap, m.nim, m.email, p.nama_perusahaan, lo.posisi_magang
        FROM pengajuan_magang pm
        JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
        JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
        JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
        WHERE pm.status = 'diajukan'
        ORDER BY pm.tgl_ajukan ASC
    ");

    if ($result->num_rows > 0):
        while ($pengajuan = $result->fetch_assoc()):
    ?>
            <!-- Fitur: Card Pengajuan untuk Diverifikasi -->
            <div class="card" style="margin-bottom: 20px; border-left: 4px solid #F39C12;">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px;">
                    <!-- Fitur: Informasi Mahasiswa dan Pengajuan -->
                    <div>
                        <h3 style="margin: 0 0 10px 0; color: #2C3E50;">
                            <?php echo htmlspecialchars($pengajuan['posisi_magang']); ?> 
                            <span style="color: #666; font-size: 16px;">@ <?php echo htmlspecialchars($pengajuan['nama_perusahaan']); ?></span>
                        </h3>
                        
                        <div style="margin-top: 15px;">
                            <p style="margin: 5px 0; color: #666; font-size: 13px;">
                                <strong>👤 Mahasiswa:</strong> <?php echo htmlspecialchars($pengajuan['nama_lengkap']); ?>
                            </p>
                            <p style="margin: 5px 0; color: #666; font-size: 13px;">
                                <strong>🎓 NIM:</strong> <?php echo htmlspecialchars($pengajuan['nim']); ?>
                            </p>
                            <p style="margin: 5px 0; color: #666; font-size: 13px;">
                                <strong>📧 Email:</strong> <?php echo htmlspecialchars($pengajuan['email']); ?>
                            </p>
                            <p style="margin: 5px 0; color: #95A5A6; font-size: 12px;">
                                📅 Diajukan: <?php echo format_tanggal(substr($pengajuan['tgl_ajukan'], 0, 10)); ?>
                            </p>
                        </div>

                        <!-- Fitur: Checklist Verifikasi -->
                        <div style="margin-top: 15px; padding: 15px; background-color: #f9f9f9; border-radius: 4px;">
                            <h4 style="margin: 0 0 10px 0; color: #2C3E50; font-size: 14px;">Daftar Verifikasi</h4>
                            <div style="font-size: 13px;">
                                <p style="margin: 5px 0;"><input type="checkbox" disabled checked> Data pribadi mahasiswa lengkap</p>
                                <p style="margin: 5px 0;"><input type="checkbox" disabled checked> Dokumen akademik tersedia</p>
                                <p style="margin: 5px 0;"><input type="checkbox" disabled> CV terupload</p>
                                <p style="margin: 5px 0;"><input type="checkbox" disabled> Surat pengantar disiapkan</p>
                            </div>
                        </div>
                    </div>

                    <!-- Fitur: Form Verifikasi Inline -->
                    <div style="background-color: #f0f8ff; padding: 15px; border-radius: 4px; min-width: 250px;">
                        <h4 style="margin: 0 0 15px 0; color: #3498DB;">Verifikasi</h4>
                        
                        <form method="POST" style="display: flex; flex-direction: column; gap: 12px;">
                            <input type="hidden" name="id_pengajuan" value="<?php echo $pengajuan['id_pengajuan']; ?>">
                            <input type="hidden" name="proses_verifikasi" value="1">
                            
                            <textarea name="catatan" placeholder="Catatan verifikasi (opsional)" style="font-size: 12px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 60px;"></textarea>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <button type="button" class="btn btn-sm btn-secondary" onclick="this.form.querySelector('[name=aksi]').value='lanjut'; this.form.submit();" style="padding: 8px; font-size: 12px; cursor: pointer;">Lanjutkan</button>
                                <button type="button" class="btn btn-sm btn-danger" style="padding: 8px; font-size: 12px; cursor: pointer;">Tolak</button>
                            </div>
                            
                            <input type="hidden" name="aksi" value="">
                        </form>
                    </div>
                </div>
            </div>
    <?php
        endwhile;
    else:
    ?>
        <!-- Fitur: Pesan Jika Tidak Ada Pengajuan yang Perlu Diverifikasi -->
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <p style="color: #27AE60; font-size: 18px; margin: 0;">✅ Tidak ada pengajuan yang perlu diverifikasi</p>
            <p style="color: #95A5A6; margin: 10px 0;">Semua pengajuan sudah diverifikasi!</p>
        </div>
    <?php
    endif;
    ?>

    <!-- Fitur: Informasi Tahapan Verifikasi -->
    <div class="card" style="margin-top: 30px; background-color: #f9f9f9;">
        <h3>📋 Tahapan Verifikasi Pengajuan</h3>
        <div style="margin-top: 15px;">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                    <div style="font-size: 24px; margin-bottom: 5px;">📝</div>
                    <strong style="font-size: 12px;">1. Diajukan</strong>
                    <p style="font-size: 11px; color: #666; margin: 5px 0;">Mahasiswa mengajukan</p>
                </div>
                <div style="text-align: center; padding: 15px; border: 1px solid #F39C12; border-radius: 4px; background-color: #fff9f0;">
                    <div style="font-size: 24px; margin-bottom: 5px;">🔍</div>
                    <strong style="font-size: 12px; color: #F39C12;">2. Verifikasi Jurusan</strong>
                    <p style="font-size: 11px; color: #666; margin: 5px 0;">Anda di sini</p>
                </div>
                <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px; opacity: 0.5;">
                    <div style="font-size: 24px; margin-bottom: 5px;">🏢</div>
                    <strong style="font-size: 12px;">3. Admin Kerja Sama</strong>
                    <p style="font-size: 11px; color: #666; margin: 5px 0;">Pembuatan surat resmi</p>
                </div>
                <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px; opacity: 0.5;">
                    <div style="font-size: 24px; margin-bottom: 5px;">📤</div>
                    <strong style="font-size: 12px;">4. Ke Perusahaan</strong>
                    <p style="font-size: 11px; color: #666; margin: 5px 0;">Keputusan diterima/ditolak</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
