<?php
// ============================================================
// Fitur: Kelola Mahasiswa (Admin)
// Deskripsi: Manajemen data mahasiswa
// ============================================================

$page_title = "Kelola Mahasiswa";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

// Fitur: Handle Hapus Mahasiswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];
    
    if ($aksi === 'hapus') {
        $id_user = (int)$_POST['id_user'];
        
        // Fitur: Hapus mahasiswa
        $stmt = $koneksi->prepare("DELETE FROM mahasiswa WHERE id_user = ?");
        $stmt->bind_param("i", $id_user);
        
        if ($stmt->execute()) {
            $stmt_user = $koneksi->prepare("DELETE FROM users WHERE id_user = ?");
            $stmt_user->bind_param("i", $id_user);
            $stmt_user->execute();
            $stmt_user->close();
            
            catat_audit($_SESSION['id_user'], 'DELETE', 'mahasiswa', 'Menghapus mahasiswa dengan ID: ' . $id_user);
            set_pesan('success', 'Mahasiswa berhasil dihapus!');
        } else {
            set_pesan('error', 'Gagal menghapus mahasiswa!');
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<!-- Fitur: Halaman Kelola Mahasiswa -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👨‍🎓 Kelola Mahasiswa</h2>

    <!-- Fitur: Pesan Notifikasi -->
    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Statistik -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <?php
        $result_count = $koneksi->query("SELECT COUNT(*) as total FROM mahasiswa");
        $data_count = $result_count->fetch_assoc();
        $total_mahasiswa = $data_count['total'];
        
        $result_aktif = $koneksi->query("SELECT COUNT(*) as total FROM mahasiswa WHERE status_akademik = 'aktif'");
        $data_aktif = $result_aktif->fetch_assoc();
        $total_aktif = $data_aktif['total'];
        ?>
        <div class="card" style="padding: 20px; text-align: center; background: linear-gradient(135deg, #E67E22 0%, #D35400 100%); color: white;">
            <div style="font-size: 32px; font-weight: bold;"><?php echo $total_mahasiswa; ?></div>
            <div style="font-size: 14px; opacity: 0.9;">Total Mahasiswa</div>
        </div>
        <div class="card" style="padding: 20px; text-align: center; background: linear-gradient(135deg, #27AE60 0%, #229954 100%); color: white;">
            <div style="font-size: 32px; font-weight: bold;"><?php echo $total_aktif; ?></div>
            <div style="font-size: 14px; opacity: 0.9;">Mahasiswa Aktif</div>
        </div>
    </div>

    <!-- Fitur: Tabel Data Mahasiswa -->
    <div class="card">
        <h3>📋 Daftar Mahasiswa</h3>
        
        <?php
        $query = "
            SELECT m.*, u.username, u.email, j.nama_jurusan 
            FROM mahasiswa m 
            LEFT JOIN users u ON m.id_user = u.id_user 
            LEFT JOIN jurusan j ON m.id_jurusan = j.id_jurusan 
            ORDER BY m.nama_lengkap ASC
        ";
        $result = $koneksi->query($query);
        
        if ($result->num_rows > 0):
        ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #f5f5f5; border-bottom: 2px solid #E67E22;">
                        <tr>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Nama</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">NIM</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Username</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Email</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Jurusan</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Semester</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Status</th>
                            <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['nim']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['username']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo $row['semester']; ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;">
                                    <span style="
                                        padding: 4px 8px; 
                                        border-radius: 4px; 
                                        font-size: 12px;
                                        background: <?php echo $row['status_akademik'] === 'aktif' ? '#d4edda' : '#f8d7da'; ?>;
                                        color: <?php echo $row['status_akademik'] === 'aktif' ? '#155724' : '#721c24'; ?>;
                                    ">
                                        <?php echo ucfirst($row['status_akademik']); ?>
                                    </span>
                                </td>
                                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?');">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_user" value="<?php echo $row['id_user']; ?>">
                                        <button type="submit" style="
                                            background: #E74C3C;
                                            color: white;
                                            border: none;
                                            padding: 6px 12px;
                                            border-radius: 4px;
                                            cursor: pointer;
                                            font-size: 12px;
                                        ">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 20px; text-align: center; color: #999;">
                📭 Belum ada data mahasiswa
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
