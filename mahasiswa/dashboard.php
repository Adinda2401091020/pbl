<?php
// ============================================================
// Fitur: Dashboard Mahasiswa
// Deskripsi: Dashboard untuk mahasiswa dengan status pengajuan
// ============================================================

$page_title = "Dashboard Mahasiswa";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['mahasiswa']);

// Fitur: Ambil data mahasiswa
$id_user = $_SESSION['id_user'];
$mahasiswa = ambil_mahasiswa($id_user);

// Fitur: Hitung pengajuan
$jml_pengajuan = hitung_data('pengajuan_magang', "id_mahasiswa = " . $mahasiswa['id_mahasiswa']);
$jml_diterima = hitung_data('pengajuan_magang', "id_mahasiswa = " . $mahasiswa['id_mahasiswa'] . " AND status = 'diterima'");
$jml_ditolak = hitung_data('pengajuan_magang', "id_mahasiswa = " . $mahasiswa['id_mahasiswa'] . " AND status = 'ditolak'");
$jml_pending = $jml_pengajuan - $jml_diterima - $jml_ditolak;

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Dashboard Mahasiswa -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📊 Dashboard Mahasiswa</h2>

    <!-- Fitur: Greeting dan Info Singkat -->
    <div class="card" style="background: linear-gradient(135deg, #E67E22 0%, #D35400 100%); color: white; margin-bottom: 30px;">
        <div style="padding: 20px;">
            <h3 style="margin: 0; color: white;">Selamat datang, <?php echo htmlspecialchars($mahasiswa['nama_lengkap']); ?>! 👋</h3>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">NIM: <?php echo htmlspecialchars($mahasiswa['nim']); ?> | Jurusan: <?php echo htmlspecialchars($_SESSION['jurusan'] ?? 'N/A'); ?></p>
        </div>
    </div>

    <!-- Fitur: Status Pengajuan Ringkasan -->
    <div class="card-row">
        <!-- Total Pengajuan -->
        <div class="card-stat">
            <h4>Total Pengajuan</h4>
            <div class="number"><?php echo $jml_pengajuan; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Pengajuan Dibuat</p>
        </div>

        <!-- Pengajuan Pending -->
        <div class="card-stat">
            <h4>Status Pending</h4>
            <div class="number" style="color: #F39C12;"><?php echo $jml_pending; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Menunggu Verifikasi</p>
        </div>

        <!-- Pengajuan Diterima -->
        <div class="card-stat">
            <h4>Pengajuan Diterima</h4>
            <div class="number" style="color: #27AE60;"><?php echo $jml_diterima; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Diterima Perusahaan</p>
        </div>

        <!-- Pengajuan Ditolak -->
        <div class="card-stat">
            <h4>Pengajuan Ditolak</h4>
            <div class="number" style="color: #E74C3C;"><?php echo $jml_ditolak; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Ditolak</p>
        </div>
    </div>

    <!-- Fitur: Menu Aksi Cepat -->
    <div class="grid-2" style="margin-top: 30px;">
        <!-- Card: Pengajuan Baru -->
        <div class="card">
            <h3>🚀 Mulai Pengajuan</h3>
            <p style="color: #666; font-size: 14px;">Buat pengajuan magang baru ke perusahaan pilihan Anda</p>
            <a href="<?php echo base_url('mahasiswa/form_pengajuan.php'); ?>" class="btn" style="display: inline-block;">Ajukan Sekarang</a>
        </div>

        <!-- Card: Informasi Lengkap -->
        <div class="card">
            <h3>📋 Informasi Lengkap</h3>
            <p style="color: #666; font-size: 14px;">Pastikan profil dan dokumen Anda sudah lengkap</p>
            <div class="btn-group" style="gap: 10px;">
                <a href="<?php echo base_url('mahasiswa/edit_profil.php'); ?>" class="btn btn-secondary" style="display: inline-block; padding: 8px 15px;">✏️ Edit Profil</a>
                <a href="<?php echo base_url('mahasiswa/upload_dokumen.php'); ?>" class="btn btn-secondary" style="display: inline-block; padding: 8px 15px;">📄 Upload Dokumen</a>
            </div>
        </div>
    </div>

    <!-- Fitur: Pengajuan Terbaru -->
    <div class="card" style="margin-top: 30px;">
        <h3>📨 Riwayat Pengajuan Terakhir</h3>
        <?php
        // Fitur: Ambil pengajuan terbaru mahasiswa
        $result = $koneksi->query("
            SELECT pm.*, p.nama_perusahaan, lo.posisi_magang
            FROM pengajuan_magang pm
            JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
            JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
            WHERE pm.id_mahasiswa = " . $mahasiswa['id_mahasiswa'] . "
            ORDER BY pm.tgl_ajukan DESC
            LIMIT 5
        ");

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Perusahaan</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Tanggal Ajukan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['nama_perusahaan']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                            <td>
                                <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                            <td>
                                <a href="<?php echo base_url('mahasiswa/status_pkl.php?id=' . $row['id_pengajuan']); ?>" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px;">Lihat Detail</a>
                                <?php if ($row['status'] === 'diterima' && !empty($row['file_surat_balasan'])): ?>
                                    <a href="<?php echo base_url($row['file_surat_balasan']); ?>" target="_blank" class="btn btn-sm btn-success" style="padding: 4px 8px; font-size: 11px; margin-left: 5px;">📄 Pelaksanaan</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #95A5A6; padding: 20px;">Belum ada pengajuan. <a href="<?php echo base_url('mahasiswa/form_pengajuan.php'); ?>">Mulai pengajuan sekarang</a></p>
        <?php endif; ?>
    </div>

    <!-- Fitur: Timeline Proses Magang -->
    <div class="card" style="margin-top: 30px;">
        <h3>📅 Timeline Proses Magang</h3>
        <div style="padding: 20px; color: #666; font-size: 14px;">
            <p><strong>1. Diajukan</strong> - Pengajuan dikirim oleh Anda</p>
            <p style="margin-top: 15px;"><strong>2. Verifikasi Jurusan</strong> - Jurusan meninjau data Anda</p>
            <p style="margin-top: 15px;"><strong>3. Admin Kerja Sama</strong> - Pembuatan Permohonan Magang resmi</p>
            <p style="margin-top: 15px;"><strong>4. Ke Perusahaan</strong> - Kirim surat & tunggu respons perusahaan</p>
            <p style="margin-top: 15px;"><strong>5. Diterima / Ditolak</strong> - Dapatkan hasil & unduh Pelaksanaan Magang</p>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
