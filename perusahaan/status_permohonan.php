<?php
// ============================================================
// Fitur: Status Permohonan (Perusahaan)
// Deskripsi: Daftar permohonan magang yang masuk ke perusahaan
// ============================================================

$page_title = "Status Permohonan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

// Fitur: Ambil data perusahaan
$id_user = $_SESSION['id_user'];
$perusahaan_result = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE id_user = $id_user");
$perusahaan = $perusahaan_result->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'] ?? 0;

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Status Permohonan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📋 Daftar Permohonan Magang</h2>

    <!-- Fitur: Filter dan Pencarian -->
    <div class="card" style="margin-bottom: 20px; background-color: #f9f9f9;">
        <h3 style="font-size: 16px;">Filter Status</h3>
        <div style="margin-top: 15px;">
            <form method="GET" style="display: flex; gap: 10px;">
                <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">Semua Status</option>
                    <option value="diajukan">Diajukan</option>
                    <option value="diterima">Diterima</option>
                    <option value="ditolak">Ditolak</option>
                </select>
                <button type="submit" class="btn" style="padding: 8px 15px; font-size: 12px;">Filter</button>
            </form>
        </div>
    </div>

    <!-- Fitur: Daftar Permohonan -->
    <?php
    // Fitur: Query dengan filter optional
    $status_filter = isset($_GET['status']) && !empty($_GET['status']) ? " AND pm.status = '" . bersihkan_input($_GET['status']) . "'" : "";
    
    $result = $koneksi->query("
        SELECT pm.*, m.nama_lengkap, m.nim, m.email, lo.posisi_magang
        FROM pengajuan_magang pm
        JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
        JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
        WHERE pm.id_perusahaan = $id_perusahaan $status_filter
        ORDER BY pm.tgl_ajukan DESC
    ");

    if ($result->num_rows > 0):
        while ($permohonan = $result->fetch_assoc()):
    ?>
            <!-- Fitur: Card Permohonan -->
            <div class="card" style="margin-bottom: 20px; border-left: 4px solid <?php echo warna_status($permohonan['status']); ?>;">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: start;">
                    <div>
                        <h3 style="margin: 0 0 10px 0; color: #2C3E50;">
                            <?php echo htmlspecialchars($permohonan['nama_lengkap']); ?>
                            <span style="font-size: 14px; color: #666;">- <?php echo htmlspecialchars($permohonan['posisi_magang']); ?></span>
                        </h3>
                        
                        <p style="margin: 5px 0; color: #666; font-size: 13px;">
                            <strong>🎓 NIM:</strong> <?php echo htmlspecialchars($permohonan['nim']); ?>
                        </p>
                        <p style="margin: 5px 0; color: #666; font-size: 13px;">
                            <strong>📧 Email:</strong> <?php echo htmlspecialchars($permohonan['email']); ?>
                        </p>
                        <p style="margin: 10px 0 0 0; color: #95A5A6; font-size: 12px;">
                            📅 Diajukan: <?php echo format_tanggal(substr($permohonan['tgl_ajukan'], 0, 10)); ?>
                        </p>
                    </div>

                    <div style="text-align: right;">
                        <span class="badge" style="background-color: <?php echo warna_status($permohonan['status']); ?>; color: white; padding: 8px 12px; font-size: 12px;">
                            <?php echo format_status($permohonan['status']); ?>
                        </span>

                        <div style="margin-top: 15px;">
                            <a href="<?php echo base_url('perusahaan/tinjau_permohonan.php?id=' . $permohonan['id_pengajuan']); ?>" class="btn btn-sm" style="padding: 6px 12px; font-size: 12px;">Tinjau</a>
                        </div>
                    </div>
                </div>
            </div>
    <?php
        endwhile;
    else:
    ?>
        <!-- Fitur: Pesan Jika Tidak Ada Permohonan -->
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <p style="color: #95A5A6; font-size: 18px; margin: 0;">📭 Belum ada permohonan masuk</p>
            <p style="color: #95A5A6; margin: 10px 0;">Mahasiswa akan mengirimkan permohonan saat membuat lowongan aktif.</p>
        </div>
    <?php
    endif;
    ?>

    <!-- Fitur: Statistik Permohonan -->
    <div class="card" style="margin-top: 30px;">
        <h3>📊 Statistik Permohonan</h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 15px;">
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; color: #3498DB;">Total Permohonan</h4>
                <div style="font-size: 28px; color: #3498DB; font-weight: bold; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_perusahaan = $id_perusahaan"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; color: #27AE60;">Diterima</h4>
                <div style="font-size: 28px; color: #27AE60; font-weight: bold; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_perusahaan = $id_perusahaan AND status = 'diterima'"); ?>
                </div>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
                <h4 style="margin: 0; color: #E74C3C;">Ditolak</h4>
                <div style="font-size: 28px; color: #E74C3C; font-weight: bold; margin-top: 10px;">
                    <?php echo hitung_data('pengajuan_magang', "id_perusahaan = $id_perusahaan AND status = 'ditolak'"); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
