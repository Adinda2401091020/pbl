<?php
// ============================================================
// Fitur: Form Lowongan
// Deskripsi: Tambah atau edit data lowongan magang
// ============================================================

$page_title = "Form Lowongan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

$id_user = $_SESSION['id_user'];
$perusahaan = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE id_user = $id_user")->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'];

$posisi = '';
$deskripsi = '';
$kuota = 1;
$durasi = 3;
$tgl_mulai = '';
$tgl_selesai = '';
$persyaratan = '';
$id_lowongan = 0;
$judul_form = "Tambah Lowongan Baru";

// Jika Mode Edit
if (isset($_GET['id'])) {
    $id_lowongan = (int)$_GET['id'];
    $judul_form = "Edit Lowongan";
    $result = $koneksi->query("SELECT * FROM lowongan_magang WHERE id_lowongan = $id_lowongan AND id_perusahaan = $id_perusahaan");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $posisi = $row['posisi_magang'];
        $deskripsi = $row['deskripsi_pekerjaan'];
        $kuota = $row['kuota'];
        $durasi = $row['durasi_magang'];
        $tgl_mulai = $row['tanggal_mulai'];
        $tgl_selesai = $row['tanggal_selesai'];
        $persyaratan = $row['persyaratan'];
    }
}

// Proses Simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posisi = bersihkan_input($_POST['posisi']);
    $deskripsi = bersihkan_input($_POST['deskripsi']);
    $kuota = (int)$_POST['kuota'];
    $durasi = (int)$_POST['durasi'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_selesai = $_POST['tgl_selesai'];
    $persyaratan = bersihkan_input($_POST['persyaratan']);
    
    if ($id_lowongan > 0) {
        $sql = "UPDATE lowongan_magang SET posisi_magang=?, deskripsi_pekerjaan=?, kuota=?, durasi_magang=?, tanggal_mulai=?, tanggal_selesai=?, persyaratan=? WHERE id_lowongan=? AND id_perusahaan=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssiisssii", $posisi, $deskripsi, $kuota, $durasi, $tgl_mulai, $tgl_selesai, $persyaratan, $id_lowongan, $id_perusahaan);
    } else {
        $sql = "INSERT INTO lowongan_magang (id_perusahaan, posisi_magang, deskripsi_pekerjaan, kuota, durasi_magang, tanggal_mulai, tanggal_selesai, persyaratan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("issiisss", $id_perusahaan, $posisi, $deskripsi, $kuota, $durasi, $tgl_mulai, $tgl_selesai, $persyaratan);
    }
    
    if ($stmt->execute()) {
        header("Location: lowongan.php?msg=disimpan");
        exit;
    } else {
        $error = "Gagal menyimpan: " . $koneksi->error;
    }
}

include __DIR__ . '/../admin/header.php';
?>

<div class="content-wrapper">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <a href="lowongan.php" class="btn btn-secondary btn-sm" style="margin-right: 15px;">← Kembali</a>
        <h2 style="color: #E67E22; margin: 0;"><?php echo $judul_form; ?></h2>
    </div>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <label>Posisi Magang / Judul Lowongan <span class="text-danger">*</span></label>
                <input type="text" name="posisi" value="<?php echo htmlspecialchars($posisi); ?>" required placeholder="Contoh: Web Developer Intern">
            </div>

            <div class="row" style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <div class="form-group">
                        <label>Kuota Mahasiswa</label>
                        <input type="number" name="kuota" value="<?php echo $kuota; ?>" min="1" required>
                    </div>
                </div>
                <div style="flex: 1;">
                    <div class="form-group">
                        <label>Durasi (Bulan)</label>
                        <input type="number" name="durasi" value="<?php echo $durasi; ?>" min="1" required>
                    </div>
                </div>
            </div>

            <div class="row" style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" value="<?php echo $tgl_mulai; ?>" required>
                    </div>
                </div>
                <div style="flex: 1;">
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" value="<?php echo $tgl_selesai; ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Pekerjaan</label>
                <textarea name="deskripsi" rows="5" required placeholder="Jelaskan tanggung jawab dan job description..."><?php echo htmlspecialchars($deskripsi); ?></textarea>
            </div>

            <div class="form-group">
                <label>Persyaratan Khusus</label>
                <textarea name="persyaratan" rows="4" placeholder="Keahlian yang dibutuhkan (opsional)..."><?php echo htmlspecialchars($persyaratan); ?></textarea>
            </div>

            <button type="submit" class="btn">Simpan Lowongan</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../admin/footer.php'; ?>
