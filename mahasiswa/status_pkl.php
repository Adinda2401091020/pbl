<?php
// ============================================================
// Fitur: Status PKL / Pengajuan Magang
// Deskripsi: Halaman untuk melihat status pengajuan magang mahasiswa
// ============================================================

$page_title = "Status Pengajuan Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['mahasiswa']);

// Fitur: Handle Aksi Mahasiswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $id_pengajuan = (int)$_POST['id_pengajuan'];
    $aksi = $_POST['aksi'];
    
    if ($aksi === 'batal') {
        $sql = "UPDATE pengajuan_magang SET status = 'dibatalkan' WHERE id_pengajuan = $id_pengajuan AND status IN ('diajukan', 'verifikasi_jurusan')";
        if ($koneksi->query($sql)) {
            set_pesan('success', 'Pengajuan berhasil dibatalkan.');
        }
    } elseif ($aksi === 'kirim_perusahaan') {
        $sql = "UPDATE pengajuan_magang SET status = 'diajukan_ke_perusahaan' WHERE id_pengajuan = $id_pengajuan AND status = 'surat_dibuat'";
        if ($koneksi->query($sql)) {
            catat_audit($_SESSION['id_user'], 'KIRIM_PERUSAHAAN', 'pengajuan_magang', $id_pengajuan, 'Mahasiswa mengonfirmasi pengiriman surat ke perusahaan');
            set_pesan('success', 'Status diperbarui. Menunggu respons dari perusahaan.');
        }
    }
}

// Fitur: Ambil data mahasiswa
$id_user = $_SESSION['id_user'];
$mahasiswa = ambil_mahasiswa($id_user);

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Status Pengajuan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📋 Riwayat Pengajuan Magang</h2>

    <!-- Fitur: Daftar Pengajuan -->
    <?php
    // Fitur: Ambil semua pengajuan mahasiswa
    $result = $koneksi->query("
        SELECT pm.*, p.nama_perusahaan, p.bidang_usaha, lo.posisi_magang, lo.durasi_magang
        FROM pengajuan_magang pm
        JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
        JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
        WHERE pm.id_mahasiswa = " . $mahasiswa['id_mahasiswa'] . "
        ORDER BY pm.tgl_ajukan DESC
    ");

    if ($result->num_rows > 0):
        while ($pengajuan = $result->fetch_assoc()):
    ?>
            <!-- Fitur: Card Pengajuan Individual -->
            <div class="card" style="margin-bottom: 20px; border-left: 4px solid <?php echo warna_status($pengajuan['status']); ?>;">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: start;">
                    <div>
                        <h3 style="margin: 0 0 10px 0; color: #2C3E50;">
                            <?php echo htmlspecialchars($pengajuan['posisi_magang']); ?>
                            <span class="badge" style="background-color: <?php echo warna_status($pengajuan['status']); ?>; color: white; margin-left: 10px;">
                                <?php echo format_status($pengajuan['status']); ?>
                            </span>
                        </h3>
                        
                        <p style="margin: 0; color: #666; font-weight: 500;">
                            🏢 <?php echo htmlspecialchars($pengajuan['nama_perusahaan']); ?>
                        </p>
                        <p style="margin: 5px 0; color: #666; font-size: 13px;">
                            📌 <?php echo htmlspecialchars($pengajuan['bidang_usaha']); ?> | 
                            ⏱️ <?php echo $pengajuan['durasi_magang']; ?> bulan
                        </p>

                        <p style="margin: 10px 0 0 0; color: #95A5A6; font-size: 12px;">
                            Diajukan: <?php echo format_tanggal(substr($pengajuan['tgl_ajukan'], 0, 10)); ?>
                        </p>
                    </div>

                    <!-- Fitur: Status Timeline -->
                    <div style="text-align: right; padding: 15px; background-color: #f9f9f9; border-radius: 4px; min-width: 200px;">
                        <div style="text-align: center;">
                            <div style="font-size: 32px; margin-bottom: 10px;">
                                <?php 
                                if ($pengajuan['status'] === 'diterima') {
                                    echo '✅';
                                } elseif ($pengajuan['status'] === 'ditolak') {
                                    echo '❌';
                                } elseif ($pengajuan['status'] === 'dibatalkan') {
                                    echo '⏹️';
                                } else {
                                    echo '⏳';
                                }
                                ?>
                            </div>
                            <div style="font-size: 12px; color: #666;">
                                <?php
                                if ($pengajuan['status'] === 'diterima' && $pengajuan['tgl_terima']) {
                                    echo 'Diterima: ' . format_tanggal(substr($pengajuan['tgl_terima'], 0, 10));
                                } elseif ($pengajuan['status'] === 'ditolak' && $pengajuan['tgl_tolak']) {
                                    echo 'Ditolak: ' . format_tanggal(substr($pengajuan['tgl_tolak'], 0, 10));
                                } else {
                                    echo 'Status: ' . format_status($pengajuan['status']);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fitur: Detail dan Catatan -->
                <?php if (!empty($pengajuan['catatan_jurusan']) || !empty($pengajuan['catatan_perusahaan']) || !empty($pengajuan['catatan_admin'])): ?>
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                        <h4 style="margin: 0 0 15px 0; color: #2C3E50;">Catatan dan Komentar</h4>
                        
                        <?php if ($pengajuan['catatan_jurusan']): ?>
                            <div style="margin-bottom: 15px; padding: 10px; background-color: #f0f8ff; border-left: 3px solid #3498DB; border-radius: 4px;">
                                <p style="margin: 0 0 5px 0; font-weight: bold; color: #3498DB;">💬 Catatan dari Jurusan</p>
                                <p style="margin: 0; color: #666; font-size: 13px;">
                                    <?php echo htmlspecialchars($pengajuan['catatan_jurusan']); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if ($pengajuan['catatan_perusahaan']): ?>
                            <div style="margin-bottom: 15px; padding: 10px; background-color: #f0fff0; border-left: 3px solid #27AE60; border-radius: 4px;">
                                <p style="margin: 0 0 5px 0; font-weight: bold; color: #27AE60;">💬 Catatan dari Perusahaan</p>
                                <p style="margin: 0; color: #666; font-size: 13px;">
                                    <?php echo htmlspecialchars($pengajuan['catatan_perusahaan']); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if ($pengajuan['catatan_admin']): ?>
                            <div style="margin-bottom: 15px; padding: 10px; background-color: #fffbf0; border-left: 3px solid #E67E22; border-radius: 4px;">
                                <p style="margin: 0 0 5px 0; font-weight: bold; color: #E67E22;">💬 Catatan dari Admin</p>
                                <p style="margin: 0; color: #666; font-size: 13px;">
                                    <?php echo htmlspecialchars($pengajuan['catatan_admin']); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Fitur: Tombol Aksi -->
                <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <?php if (in_array($pengajuan['status'], ['surat_dibuat', 'diajukan_ke_perusahaan', 'diterima', 'ditolak'])): ?>
                        <a href="../jurusan/detail_surat_permohonan.php?id=<?php echo $pengajuan['id_pengajuan']; ?>" target="_blank" class="btn btn-sm" style="background: #E67E22;">👁️ Permohonan Official</a>
                    <?php endif; ?>

                    <?php if ($pengajuan['status'] === 'surat_dibuat'): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="aksi" value="kirim_perusahaan">
                            <input type="hidden" name="id_pengajuan" value="<?php echo $pengajuan['id_pengajuan']; ?>">
                            <button type="submit" class="btn" style="background: #E67E22; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;" onclick="return confirm('Apakah Anda sudah benar-benar mengirimkan surat permohonan ke perusahaan?');">📤 Saya Sudah Kirim ke Perusahaan</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($pengajuan['status'] === 'diterima'): ?>
                        <div style="display: flex; gap: 10px;">
                            <?php if ($pengajuan['file_surat_balasan']): ?>
                                <a href="<?php echo base_url($pengajuan['file_surat_balasan']); ?>" target="_blank" class="btn btn-sm" style="background: #3498DB;">📄 File Pelaksanaan</a>
                            <?php endif; ?>
                            <a href="../jurusan/detail_pelaksanaan_magang.php?id=<?php echo $pengajuan['id_pengajuan']; ?>" target="_blank" class="btn btn-sm" style="background: #E67E22;">👁️ Pelaksanaan Official</a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($pengajuan['status'], ['diajukan', 'verifikasi_jurusan'])): ?>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?');">
                            <input type="hidden" name="aksi" value="batal">
                            <input type="hidden" name="id_pengajuan" value="<?php echo $pengajuan['id_pengajuan']; ?>">
                            <button type="submit" class="btn" style="background: #E74C3C; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">⏹️ Batalkan Pengajuan</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
    <?php
        endwhile;
    else:
    ?>
        <!-- Fitur: Pesan Jika Belum Ada Pengajuan -->
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <p style="color: #95A5A6; font-size: 18px; margin: 0;">📭 Belum ada pengajuan magang</p>
            <p style="color: #95A5A6; margin: 10px 0 20px 0;">Mulai pengajuan pertama Anda sekarang!</p>
            <a href="<?php echo base_url('mahasiswa/form_pengajuan.php'); ?>" class="btn" style="display: inline-block;">Ajukan Magang</a>
        </div>
    <?php
    endif;
    ?>

    <!-- Fitur: Panduan Status Pengajuan -->
    <div class="card" style="margin-top: 30px; background-color: #f9f9f9;">
        <h3>📚 Penjelasan Status Pengajuan</h3>
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <td style="width: 25%; font-weight: bold;">
                    <span class="badge" style="background-color: #3498DB;">Diajukan</span>
                </td>
                <td>Pengajuan Anda baru saja dikirim. Menunggu verifikasi dari jurusan.</td>
            </tr>
            <tr style="background-color: white;">
                <td style="font-weight: bold;">
                    <span class="badge" style="background-color: #16A085;">Dikirim ke Kerja Sama</span>
                </td>
                <td>Data dikirim ke Admin Kerja Sama untuk pembuatan surat.</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">
                    <span class="badge" style="background-color: #2980B9;">Surat Siap</span>
                </td>
                <td>Surat permohonan siap diunduh. Silakan kirim ke perusahaan.</td>
            </tr>
            <tr style="background-color: white;">
                <td style="font-weight: bold;">
                    <span class="badge" style="background-color: #9B59B6;">Ke Perusahaan</span>
                </td>
                <td>Menunggu respons/verifikasi dari perusahaan.</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">
                    <span class="badge" style="background-color: #27AE60;">Diterima</span> / 
                    <span class="badge" style="background-color: #E74C3C;">Ditolak</span>
                </td>
                <td>Keputusan akhir dari perusahaan.</td>
            </tr>
            <tr style="background-color: white;">
                <td style="font-weight: bold;">
                    <span class="badge" style="background-color: #95A5A6;">Dibatalkan</span>
                </td>
                <td>Pengajuan dibatalkan oleh mahasiswa.</td>
            </tr>
        </table>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
