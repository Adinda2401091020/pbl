<?php
// ============================================================
// Fitur: Form Pengajuan Magang
// Deskripsi: Form untuk mahasiswa mengajukan magang ke perusahaan
// ============================================================

$page_title = "Pengajuan Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['mahasiswa']);

// Fitur: Ambil data mahasiswa
$id_user = $_SESSION['id_user'];
$mahasiswa = ambil_mahasiswa($id_user);

// Fitur: Proses form submission
$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fitur: Validasi input
    $id_lowongan = isset($_POST['id_lowongan']) ? (int)$_POST['id_lowongan'] : 0;
    $file_cv = isset($_FILES['file_cv']) ? $_FILES['file_cv'] : null;
    $file_surat = isset($_FILES['file_surat_permohonan']) ? $_FILES['file_surat_permohonan'] : null;
    
    // Fitur: Validasi file
    $file_cv_path = null;
    $file_surat_path = null;
    $max_file_size = 5 * 1024 * 1024; // 5 MB
    $allowed_extensions = ['pdf', 'doc', 'docx'];
    
    if (empty($id_lowongan)) {
        $pesan_error = "Pilih lowongan magang terlebih dahulu!";
    } elseif (!$file_cv || $file_cv['error'] === UPLOAD_ERR_NO_FILE) {
        $pesan_error = "Unggah file CV terlebih dahulu!";
    } elseif (!$file_surat || $file_surat['error'] === UPLOAD_ERR_NO_FILE) {
        $pesan_error = "Unggah file surat permohonan terlebih dahulu!";
    } else {
        // Fitur: Validasi CV file
        $cv_error = null;
        if ($file_cv['error'] !== UPLOAD_ERR_OK) {
            $cv_error = "Error mengunggah CV. Kode error: " . $file_cv['error'];
        } else {
            $cv_ext = strtolower(pathinfo($file_cv['name'], PATHINFO_EXTENSION));
            if (!in_array($cv_ext, $allowed_extensions)) {
                $cv_error = "Format CV tidak didukung. Gunakan PDF, DOC, atau DOCX.";
            } elseif ($file_cv['size'] > $max_file_size) {
                $cv_error = "Ukuran file CV terlalu besar (max 5 MB).";
            }
        }
        
        // Fitur: Validasi Surat Permohonan file
        $surat_error = null;
        if ($file_surat['error'] !== UPLOAD_ERR_OK) {
            $surat_error = "Error mengunggah Surat Permohonan. Kode error: " . $file_surat['error'];
        } else {
            $surat_ext = strtolower(pathinfo($file_surat['name'], PATHINFO_EXTENSION));
            if (!in_array($surat_ext, $allowed_extensions)) {
                $surat_error = "Format Surat Permohonan tidak didukung. Gunakan PDF, DOC, atau DOCX.";
            } elseif ($file_surat['size'] > $max_file_size) {
                $surat_error = "Ukuran file Surat Permohonan terlalu besar (max 5 MB).";
            }
        }
        
        if ($cv_error) {
            $pesan_error = $cv_error;
        } elseif ($surat_error) {
            $pesan_error = $surat_error;
        } else {
            // Fitur: Cek apakah lowongan ada
            $cek_lowongan = $koneksi->query("SELECT * FROM lowongan_magang WHERE id_lowongan = $id_lowongan AND status = 'aktif'");
            
            if ($cek_lowongan->num_rows > 0) {
                $lowongan = $cek_lowongan->fetch_assoc();
                $id_perusahaan = $lowongan['id_perusahaan'];
                
                // Fitur: Ambil ID jurusan dari mahasiswa
                $id_jurusan = $mahasiswa['id_jurusan'];
                
                // Fitur: Cek apakah sudah pernah mengajukan ke lowongan yang sama
                $cek_duplikat = $koneksi->query("SELECT * FROM pengajuan_magang WHERE id_mahasiswa = " . $mahasiswa['id_mahasiswa'] . " AND id_lowongan = $id_lowongan");
                
                if ($cek_duplikat->num_rows > 0) {
                    $pesan_error = "Anda sudah pernah mengajukan ke lowongan ini!";
                } else {
                    // Fitur: Upload file
                    $upload_dir = __DIR__ . '/../uploads/pengajuan/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    // Generate nama file unik dengan timestamp
                    $timestamp = time();
                    $cv_filename = "cv_" . $mahasiswa['id_mahasiswa'] . "_" . $timestamp . "." . $cv_ext;
                    $surat_filename = "surat_" . $mahasiswa['id_mahasiswa'] . "_" . $timestamp . "." . $surat_ext;
                    
                    $cv_path = "uploads/pengajuan/" . $cv_filename;
                    $surat_path = "uploads/pengajuan/" . $surat_filename;
                    
                    if (move_uploaded_file($file_cv['tmp_name'], __DIR__ . '/../' . $cv_path) &&
                        move_uploaded_file($file_surat['tmp_name'], __DIR__ . '/../' . $surat_path)) {
                        
                        // Fitur: Insert pengajuan baru dengan file paths
                        $sql = "INSERT INTO pengajuan_magang (id_mahasiswa, id_lowongan, id_jurusan, id_perusahaan, status, file_cv, file_surat_permohonan)
                                VALUES (" . $mahasiswa['id_mahasiswa'] . ", $id_lowongan, $id_jurusan, $id_perusahaan, 'diajukan', '$cv_path', '$surat_path')";
                        
                        if ($koneksi->query($sql)) {
                            $id_pengajuan = $koneksi->insert_id;
                            
                            // Fitur: Catat audit log
                            catat_audit($id_user, 'PENGAJUAN_BUAT', 'pengajuan_magang', $id_pengajuan, 'Mahasiswa membuat pengajuan magang baru');
                            
                            // Fitur: Buat notifikasi untuk admin
                            buat_notifikasi(1, 'pengajuan_baru', 'Pengajuan Magang Baru', 'Mahasiswa ' . $mahasiswa['nama_lengkap'] . ' mengajukan magang', 'admin/kelola_surat_pengantar.php');
                            
                            $pesan_sukses = "Pengajuan berhasil dibuat! Silakan cek status pengajuan Anda di dashboard.";
                        } else {
                            $pesan_error = "Gagal membuat pengajuan. Silakan coba lagi.";
                            // Hapus file yang sudah diupload
                            unlink(__DIR__ . '/../' . $cv_path);
                            unlink(__DIR__ . '/../' . $surat_path);
                        }
                    } else {
                        $pesan_error = "Gagal mengunggah file. Silakan coba lagi.";
                    }
                }
            } else {
                $pesan_error = "Lowongan tidak ditemukan atau tidak aktif!";
            }
        }
    }
}

include __DIR__ . '/../admin/header.php';
?>

<!-- Fitur: Halaman Form Pengajuan Magang -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📝 Form Pengajuan Magang</h2>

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

    <!-- Fitur: Informasi Mahasiswa -->
    <div class="card" style="margin-bottom: 30px; background-color: #f9f9f9;">
        <h3>Informasi Anda</h3>
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <td style="width: 30%; font-weight: bold;">Nama Lengkap</td>
                <td><?php echo htmlspecialchars($mahasiswa['nama_lengkap']); ?></td>
            </tr>
            <tr style="background-color: white;">
                <td style="font-weight: bold;">NIM</td>
                <td><?php echo htmlspecialchars($mahasiswa['nim']); ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Email</td>
                <td><?php echo htmlspecialchars($mahasiswa['email']); ?></td>
            </tr>
            <tr style="background-color: white;">
                <td style="font-weight: bold;">Nomor Telepon</td>
                <td><?php echo htmlspecialchars($mahasiswa['no_telepon'] ?? '-'); ?></td>
            </tr>
        </table>
    </div>

    <!-- Fitur: Form Pengajuan -->
    <div class="card">
        <h3>Pilih Lowongan Magang & Upload Dokumen</h3>
        
        <form method="POST" id="formPengajuan" enctype="multipart/form-data" style="margin-top: 20px;">
            <!-- Fitur: Pencarian dan Filter Lowongan -->
            <div class="form-group">
                <label for="cari_perusahaan">Cari Perusahaan</label>
                <input type="text" id="cari_perusahaan" placeholder="Ketik nama perusahaan..." style="margin-bottom: 20px;">
            </div>

            <!-- Fitur: Daftar Lowongan Tersedia -->
            <div style="margin-bottom: 20px;">
                <h4>Lowongan Tersedia</h4>
                <?php
                // Fitur: Ambil semua lowongan aktif
                $result = $koneksi->query("
                    SELECT lo.*, p.nama_perusahaan, p.bidang_usaha
                    FROM lowongan_magang lo
                    JOIN perusahaan p ON lo.id_perusahaan = p.id_perusahaan
                    WHERE lo.status = 'aktif' AND p.status = 'aktif'
                    ORDER BY lo.tanggal_mulai DESC
                ");

                if ($result->num_rows > 0):
                    while ($lowongan = $result->fetch_assoc()):
                ?>
                    <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 4px; cursor: pointer; transition: all 0.3s;" class="lowongan-item" data-perusahaan="<?php echo strtolower(htmlspecialchars($lowongan['nama_perusahaan'])); ?>">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div style="flex: 1;">
                                <h4 style="margin: 0 0 5px 0; color: #E67E22;">
                                    <input type="radio" name="id_lowongan" value="<?php echo $lowongan['id_lowongan']; ?>" style="margin-right: 10px;">
                                    <?php echo htmlspecialchars($lowongan['posisi_magang']); ?>
                                </h4>
                                <p style="margin: 0; color: #666; font-size: 14px;">
                                    <strong><?php echo htmlspecialchars($lowongan['nama_perusahaan']); ?></strong> 
                                    <span style="color: #95A5A6;">| <?php echo htmlspecialchars($lowongan['bidang_usaha']); ?></span>
                                </p>
                                <p style="margin: 8px 0 0 0; color: #666; font-size: 13px;">
                                    <?php echo htmlspecialchars(substr($lowongan['deskripsi_pekerjaan'], 0, 100)) . '...'; ?>
                                </p>
                            </div>
                            <div style="text-align: right; margin-left: 20px;">
                                <span class="badge" style="background-color: #27AE60; color: white;">Kuota: <?php echo $lowongan['kuota'] - $lowongan['kuota_terisi']; ?>/<?php echo $lowongan['kuota']; ?></span>
                                <p style="margin: 10px 0 0 0; font-size: 12px; color: #95A5A6;">
                                    Durasi: <?php echo $lowongan['durasi_magang']; ?> bulan
                                </p>
                            </div>
                        </div>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                            <a href="#" class="btn btn-sm" style="padding: 4px 10px; font-size: 11px;">Detail Lowongan</a>
                        </div>
                    </div>
                <?php
                    endwhile;
                else:
                ?>
                    <div style="text-align: center; padding: 40px; color: #95A5A6;">
                        <p>Tidak ada lowongan magang yang tersedia saat ini.</p>
                        <p style="font-size: 12px;">Silakan cek kembali kemudian.</p>
                    </div>
                <?php
                endif;
                ?>
            </div>

            <!-- Fitur: Tombol Submit -->
            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd;">
                <h4 style="margin-bottom: 15px;">📎 Upload Dokumen Pendukung</h4>
                
                <!-- CV Upload -->
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="file_cv" style="display: block; margin-bottom: 8px;">
                        <span style="color: #E67E22; font-weight: bold;">CV (Curriculum Vitae) *</span>
                        <span style="display: block; font-size: 12px; color: #666; margin-top: 4px;">Format: PDF, DOC, DOCX | Ukuran maksimal: 5 MB</span>
                    </label>
                    <input type="file" id="file_cv" name="file_cv" accept=".pdf,.doc,.docx" required style="display: block; margin-bottom: 5px;">
                    <small id="cv_info" style="color: #666;"></small>
                </div>
                
                <!-- Surat Permohonan Upload -->
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="file_surat_permohonan" style="display: block; margin-bottom: 8px;">
                        <span style="color: #E67E22; font-weight: bold;">Surat Permohonan Magang *</span>
                        <span style="display: block; font-size: 12px; color: #666; margin-top: 4px;">Format: PDF, DOC, DOCX | Ukuran maksimal: 5 MB</span>
                    </label>
                    <input type="file" id="file_surat_permohonan" name="file_surat_permohonan" accept=".pdf,.doc,.docx" required style="display: block; margin-bottom: 5px;">
                    <small id="surat_info" style="color: #666;"></small>
                </div>
                
                <div style="background-color: #f0f8ff; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-size: 13px;">
                    <strong>💡 Catatan Penting:</strong>
                    <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                        <li>Pastikan CV Anda sudah lengkap dengan foto dan pengalaman yang relevan</li>
                        <li>Surat permohonan harus ditandatangani atau distempel oleh jurusan/institusi</li>
                        <li>Semua dokumen harus jelas dan mudah dibaca</li>
                        <li>Unggah dokumen dalam format PDF untuk hasil terbaik</li>
                    </ul>
                </div>
                
                <button type="submit" class="btn" style="padding: 12px 30px;">Ajukan Sekarang</button>
                <a href="<?php echo base_url('mahasiswa/dashboard.php'); ?>" class="btn btn-secondary" style="padding: 12px 30px; margin-left: 10px;">Batal</a>
            </div>
        </form>
    </div>

    <!-- Fitur: Panduan Pengajuan -->
    <div class="card" style="margin-top: 30px; background-color: #f0f8ff;">
        <h3>📋 Panduan Pengajuan Magang</h3>
        <ol style="margin-top: 15px; padding-left: 20px;">
            <li style="margin-bottom: 10px;">Pilih lowongan magang yang sesuai dengan program studi dan minat Anda</li>
            <li style="margin-bottom: 10px;">Pastikan semua data pribadi sudah lengkap dan benar</li>
            <li style="margin-bottom: 10px;">Siapkan CV dan dokumen pendukung lainnya</li>
            <li style="margin-bottom: 10px;">Klik tombol "Ajukan Sekarang" untuk mengirimkan pengajuan</li>
            <li style="margin-bottom: 10px;">Tunggu verifikasi dari jurusan dan respon dari perusahaan</li>
            <li>Pantau status pengajuan Anda di dashboard atau halaman "Riwayat Pengajuan"</li>
        </ol>
    </div>
</div>

<script>
    // Fitur: Filter lowongan berdasarkan pencarian
    document.getElementById('cari_perusahaan').addEventListener('keyup', function() {
        var cariText = this.value.toLowerCase();
        var items = document.querySelectorAll('.lowongan-item');
        
        items.forEach(function(item) {
            var perusahaan = item.getAttribute('data-perusahaan');
            if (perusahaan.includes(cariText)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Fitur: Validasi file size dan type untuk CV
    document.getElementById('file_cv').addEventListener('change', function() {
        var file = this.files[0];
        var info = document.getElementById('cv_info');
        var maxSize = 5 * 1024 * 1024; // 5 MB
        var allowedExts = ['pdf', 'doc', 'docx'];
        
        if (!file) {
            info.textContent = '';
            return;
        }
        
        var ext = file.name.split('.').pop().toLowerCase();
        var sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        if (!allowedExts.includes(ext)) {
            info.textContent = '❌ Format file tidak didukung. Gunakan PDF, DOC, atau DOCX.';
            info.style.color = '#E74C3C';
            this.value = '';
            return;
        }
        
        if (file.size > maxSize) {
            info.textContent = '❌ Ukuran file terlalu besar (' + sizeInMB + ' MB). Maksimal 5 MB.';
            info.style.color = '#E74C3C';
            this.value = '';
            return;
        }
        
        info.textContent = '✓ ' + file.name + ' (' + sizeInMB + ' MB)';
        info.style.color = '#27AE60';
    });

    // Fitur: Validasi file size dan type untuk Surat Permohonan
    document.getElementById('file_surat_permohonan').addEventListener('change', function() {
        var file = this.files[0];
        var info = document.getElementById('surat_info');
        var maxSize = 5 * 1024 * 1024; // 5 MB
        var allowedExts = ['pdf', 'doc', 'docx'];
        
        if (!file) {
            info.textContent = '';
            return;
        }
        
        var ext = file.name.split('.').pop().toLowerCase();
        var sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        if (!allowedExts.includes(ext)) {
            info.textContent = '❌ Format file tidak didukung. Gunakan PDF, DOC, atau DOCX.';
            info.style.color = '#E74C3C';
            this.value = '';
            return;
        }
        
        if (file.size > maxSize) {
            info.textContent = '❌ Ukuran file terlalu besar (' + sizeInMB + ' MB). Maksimal 5 MB.';
            info.style.color = '#E74C3C';
            this.value = '';
            return;
        }
        
        info.textContent = '✓ ' + file.name + ' (' + sizeInMB + ' MB)';
        info.style.color = '#27AE60';
    });

    // Fitur: Validasi form submission
    document.getElementById('formPengajuan').addEventListener('submit', function(e) {
        var selectedLowongan = document.querySelector('input[name="id_lowongan"]:checked');
        var fileCv = document.getElementById('file_cv').files[0];
        var fileSurat = document.getElementById('file_surat_permohonan').files[0];
        
        if (!selectedLowongan) {
            e.preventDefault();
            alert('Pilih lowongan magang terlebih dahulu!');
            return false;
        }
        
        if (!fileCv) {
            e.preventDefault();
            alert('Unggah file CV terlebih dahulu!');
            return false;
        }
        
        if (!fileSurat) {
            e.preventDefault();
            alert('Unggah file surat permohonan terlebih dahulu!');
            return false;
        }
    });
</script>

<?php
include __DIR__ . '/../admin/footer.php';
?>
