<?php
// ============================================================
// Fitur: Kelola Lowongan Magang (Perusahaan)
// Deskripsi: Tambah, edit, hapus lowongan magang
// ============================================================

$page_title = "Kelola Lowongan Magang";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['perusahaan']);

// Fitur: Ambil ID perusahaan dari user yang login
$stmt = $koneksi->prepare("SELECT id_perusahaan FROM perusahaan WHERE nama_perusahaan IN (SELECT nama_lengkap FROM users WHERE id_user = ?) LIMIT 1");
$stmt->bind_param("i", $_SESSION['id_user']);
$stmt->execute();
$result = $stmt->get_result();
$perusahaan = $result->fetch_assoc();
$id_perusahaan = $perusahaan['id_perusahaan'] ?? 1;
$stmt->close();

// Fitur: Handle CRUD Lowongan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    
    if ($aksi === 'tambah') {
        $posisi = bersihkan_input($_POST['posisi_magang']);
        $deskripsi = bersihkan_input($_POST['deskripsi_pekerjaan']);
        $kuota = (int)$_POST['kuota'];
        
        if (empty($posisi) || empty($deskripsi) || $kuota <= 0) {
            set_pesan('error', 'Semua field harus diisi dengan benar!');
        } else {
            $stmt = $koneksi->prepare("INSERT INTO lowongan_magang (id_perusahaan, posisi_magang, deskripsi_pekerjaan, kuota, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("issi", $id_perusahaan, $posisi, $deskripsi, $kuota);
            
            if ($stmt->execute()) {
                set_pesan('success', 'Lowongan berhasil ditambahkan!');
                header("Location: " . base_url('perusahaan/kelola_lowongan.php'));
                exit;
            }
            $stmt->close();
        }
    } elseif ($aksi === 'edit') {
        $id = (int)$_POST['id_lowongan'];
        $posisi = bersihkan_input($_POST['posisi_magang']);
        $deskripsi = bersihkan_input($_POST['deskripsi_pekerjaan']);
        $kuota = (int)$_POST['kuota'];
        
        $stmt = $koneksi->prepare("UPDATE lowongan_magang SET posisi_magang = ?, deskripsi_pekerjaan = ?, kuota = ? WHERE id_lowongan = ? AND id_perusahaan = ?");
        $stmt->bind_param("sssii", $posisi, $deskripsi, $kuota, $id, $id_perusahaan);
        
        if ($stmt->execute()) {
            set_pesan('success', 'Lowongan berhasil diperbarui!');
            header("Location: " . base_url('perusahaan/kelola_lowongan.php'));
            exit;
        }
        $stmt->close();
    } elseif ($aksi === 'hapus') {
        $id = (int)$_POST['id_lowongan'];
        $stmt = $koneksi->prepare("DELETE FROM lowongan_magang WHERE id_lowongan = ? AND id_perusahaan = ?");
        $stmt->bind_param("ii", $id, $id_perusahaan);
        
        if ($stmt->execute()) {
            set_pesan('success', 'Lowongan berhasil dihapus!');
            header("Location: " . base_url('perusahaan/kelola_lowongan.php'));
            exit;
        }
        $stmt->close();
    }
}

include '../admin/header.php';
?>

<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">📢 Kelola Lowongan Magang</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Form Tambah Lowongan -->
    <div class="card" style="margin-bottom: 30px;">
        <h3>➕ Tambah Lowongan Baru</h3>
        <form method="POST" style="display: grid; gap: 15px;">
            <input type="hidden" name="aksi" value="tambah">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Posisi Magang</label>
                <input type="text" name="posisi_magang" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Deskripsi Pekerjaan</label>
                <textarea name="deskripsi_pekerjaan" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; height: 100px;"></textarea>
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Kuota</label>
                <input type="number" name="kuota" required min="1" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <button type="submit" class="btn" style="background: #27AE60; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer;">✓ Tambah Lowongan</button>
        </form>
    </div>

    <!-- Fitur: Daftar Lowongan -->
    <div class="card">
        <h3>📋 Daftar Lowongan</h3>
        <?php
        $result = $koneksi->query("SELECT * FROM lowongan_magang WHERE id_perusahaan = $id_perusahaan ORDER BY created_at DESC");
        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #E67E22; color: white;">
                    <tr>
                        <th style="padding: 12px; text-align: left;">Posisi</th>
                        <th style="padding: 12px; text-align: left;">Kuota</th>
                        <th style="padding: 12px; text-align: left;">Tanggal</th>
                        <th style="padding: 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 12px;"><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                            <td style="padding: 12px;"><?php echo $row['kuota']; ?> orang</td>
                            <td style="padding: 12px;"><?php echo format_tanggal($row['created_at']); ?></td>
                            <td style="padding: 12px; text-align: center;">
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus lowongan ini?');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id_lowongan" value="<?php echo $row['id_lowongan']; ?>">
                                    <button type="submit" style="background: #E74C3C; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #999; padding: 20px;">📭 Belum ada lowongan</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
