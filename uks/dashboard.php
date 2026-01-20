<?php
// ============================================================
// Fitur: Dashboard (UKS / Admin Tata Usaha)
// Deskripsi: Halaman utama untuk role UKS
// ============================================================

$page_title = "Dashboard Kerja Sama";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['uks']);

include '../admin/header.php';
?>

<div class="content-wrapper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #E67E22; margin: 0;">📊 Dashboard Admin Kerja Sama</h2>
        <div style="font-size: 14px; color: #666;">
            <?php echo format_tanggal(date('Y-m-d')); ?>
        </div>
    </div>

    <!-- Fitur: Statistik Ringkasan -->
    <div class="card-row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <?php
        $total_rekap = hitung_data('pengajuan_magang', "status = 'diajukan_ke_uks'");
        $total_siap = hitung_data('pengajuan_magang', "status = 'surat_dibuat'");
        $total_aktif = hitung_data('pengajuan_magang', "status IN ('diajukan_ke_perusahaan', 'diterima')");
        ?>
        
        <div class="card" style="margin: 0; border-left: 5px solid #F39C12;">
            <h4 style="margin: 0; color: #666; font-size: 14px;">Rekap Masuk</h4>
            <div style="font-size: 24px; font-weight: bold; margin-top: 10px; color: #F39C12;"><?php echo $total_rekap; ?></div>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">Menunggu pembuatan surat</p>
        </div>
        
        <div class="card" style="margin: 0; border-left: 5px solid #3498DB;">
            <h4 style="margin: 0; color: #666; font-size: 14px;">Surat Selesai</h4>
            <div style="font-size: 24px; font-weight: bold; margin-top: 10px; color: #3498DB;"><?php echo $total_siap; ?></div>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">Siap diambil/unduh mhs</p>
        </div>
        
        <div class="card" style="margin: 0; border-left: 5px solid #27AE60;">
            <h4 style="margin: 0; color: #666; font-size: 14px;">Proses Magang</h4>
            <div style="font-size: 24px; font-weight: bold; margin-top: 10px; color: #27AE60;"><?php echo $total_aktif; ?></div>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">Sedang berjalan/diterima</p>
        </div>
    </div>

    <div class="card">
        <h3>🔔 Pengumuman & Info Sistem</h3>
        <p style="color: #666; font-size: 14px; line-height: 1.6;">
            Selamat datang di Dashboard Admin Kerja Sama. <br>
            Tugas Anda adalah:
            <ol style="color: #666; font-size: 14px; margin-top: 10px;">
                <li>Menerima rekap pengajuan dari Jurusan.</li>
                <li>Memproses dan mengunggah **Surat Permohonan PKL**.</li>
                <li>Memastikan mahasiswa mendapatkan surat untuk dikirim ke Perusahaan.</li>
                <li>Mengarsipkan surat balasan dari Perusahaan jika sudah tersedia.</li>
            </ol>
        </p>
        <a href="rekap_masuk.php" class="btn" style="display: inline-block; margin-top: 15px;">Lihat Rekap Masuk</a>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
