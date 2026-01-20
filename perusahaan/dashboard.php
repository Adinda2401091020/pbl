<?php
// ============================================================
// Fitur: Dashboard Perusahaan
// Deskripsi: Dashboard untuk perusahaan mitra magang
// ============================================================

$page_title = "Dashboard Perusahaan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

// Fitur: Ambil data perusahaan
$id_user = $_SESSION['id_user'];
$sql = "SELECT * FROM perusahaan WHERE id_user = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$perusahaan = $stmt->get_result()->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'] ?? 0;

// Fitur: Hitung data
$jml_lowongan = hitung_data('lowongan_magang', "id_perusahaan = $id_perusahaan");
$jml_pelamar = hitung_data('pengajuan_magang', "id_perusahaan = $id_perusahaan");
$jml_diterima = hitung_data('pengajuan_magang', "id_perusahaan = $id_perusahaan AND status = 'diterima'");
$jml_ditolak = hitung_data('pengajuan_magang', "id_perusahaan = $id_perusahaan AND status = 'ditolak'");
$jml_pending = $jml_pelamar - $jml_diterima - $jml_ditolak;

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Dashboard Perusahaan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📊 Dashboard Perusahaan</h2>

    <!-- Fitur: Greeting dan Info Perusahaan -->
    <div class="card" style="background: linear-gradient(135deg, #E67E22 0%, #D35400 100%); color: white; margin-bottom: 30px;">
        <div style="padding: 20px;">
            <h3 style="margin: 0; color: white;">Selamat datang, <?php echo htmlspecialchars($perusahaan['nama_perusahaan'] ?? 'Perusahaan'); ?>! 👋</h3>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Bidang Usaha: <?php echo htmlspecialchars($perusahaan['bidang_usaha'] ?? 'N/A'); ?></p>
        </div>
    </div>

    <!-- Fitur: Statistik Ringkasan -->
    <div class="card-row">
        <!-- Lowongan Aktif -->
        <div class="card-stat">
            <h4>Lowongan Aktif</h4>
            <div class="number"><?php echo $jml_lowongan; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Lowongan Magang Aktif</p>
        </div>

        <!-- Total Pelamar -->
        <div class="card-stat">
            <h4>Total Pelamar</h4>
            <div class="number"><?php echo $jml_pelamar; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Mahasiswa Melamar</p>
        </div>

        <!-- Pengajuan Pending -->
        <div class="card-stat">
            <h4>Menunggu Respons</h4>
            <div class="number" style="color: #F39C12;"><?php echo $jml_pending; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Belum Dibalas</p>
        </div>

        <!-- Mahasiswa Diterima -->
        <div class="card-stat">
            <h4>Diterima</h4>
            <div class="number" style="color: #27AE60;"><?php echo $jml_diterima; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Mahasiswa Diterima</p>
        </div>

        <!-- Mahasiswa Ditolak -->
        <div class="card-stat">
            <h4>Ditolak</h4>
            <div class="number" style="color: #E74C3C;"><?php echo $jml_ditolak; ?></div>
            <p style="color: #95A5A6; font-size: 12px;">Tidak Diterima</p>
        </div>

        <!-- Profil -->
        <div class="card-stat">
            <h4>Status Perusahaan</h4>
            <div class="number" style="font-size: 18px;">
                <span class="badge" style="background-color: <?php echo ($perusahaan['status'] === 'aktif') ? '#27AE60' : '#95A5A6'; ?>; color: white;">
                    <?php echo ucfirst($perusahaan['status'] ?? 'N/A'); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Fitur: Menu Aksi Cepat -->
    <div class="grid-2" style="margin-top: 30px;">
        <!-- Card: Kelola Lowongan -->
        <div class="card">
            <h3>📢 Kelola Lowongan Magang</h3>
            <p style="color: #666; font-size: 14px;">Tambah, edit, atau tutup lowongan magang</p>
            <a href="kelola_lowongan.php" class="btn" style="display: inline-block;">Kelola Lowongan</a>
        </div>

        <!-- Card: Lihat Pelamar -->
        <div class="card">
            <h3>📋 Lihat Pelamar</h3>
            <p style="color: #666; font-size: 14px;">Review profil dan CV mahasiswa yang melamar</p>
            <a href="lihat_pelamar.php" class="btn btn-secondary" style="display: inline-block;">Lihat Pelamar</a>
        </div>
    </div>

    <!-- Fitur: Daftar Pelamar Terbaru -->
    <div class="card" style="margin-top: 30px;">
        <h3>📨 Pelamar Terbaru</h3>
        <?php
        // Fitur: Ambil pelamar terbaru
        $result = $koneksi->query("
            SELECT pm.*, m.nama_lengkap, m.nim, lo.posisi_magang
            FROM pengajuan_magang pm
            JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
            JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
            WHERE pm.id_perusahaan = $id_perusahaan
            ORDER BY pm.tgl_ajukan DESC
            LIMIT 10
        ");

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Tanggal Melamar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                            <td>
                                <span class="badge" style="background-color: <?php echo warna_status($row['status']); ?>; color: white;">
                                    <?php echo format_status($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                            <td>
                                <a href="lihat_pelamar.php" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px;">Tinjau</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #95A5A6; padding: 20px;">Belum ada pelamar untuk lowongan Anda</p>
        <?php endif; ?>
    </div>

    <!-- Fitur: Informasi Profil Perusahaan -->
    <div class="card" style="margin-top: 30px;">
        <h3>🏢 Profil Perusahaan</h3>
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <td style="width: 30%; font-weight: bold;">Nama Perusahaan</td>
                <td><?php echo htmlspecialchars($perusahaan['nama_perusahaan'] ?? '-'); ?></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
                <td style="font-weight: bold;">Email</td>
                <td><?php echo htmlspecialchars($perusahaan['email'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Nomor Telepon</td>
                <td><?php echo htmlspecialchars($perusahaan['no_telepon'] ?? '-'); ?></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
                <td style="font-weight: bold;">Bidang Usaha</td>
                <td><?php echo htmlspecialchars($perusahaan['bidang_usaha'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Kontak Person</td>
                <td><?php echo htmlspecialchars($perusahaan['kontak_person'] ?? '-'); ?></td>
            </tr>
        </table>
        <a href="#" class="btn btn-secondary" style="display: inline-block; margin-top: 15px;">Edit Profil</a>
    </div>
</div>

<?php
include __DIR__ . '/../admin/footer.php';
?>
