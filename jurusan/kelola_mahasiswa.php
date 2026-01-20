<?php
// ============================================================
// Fitur: Kelola Mahasiswa (Jurusan)
// Deskripsi: Manajemen data mahasiswa sesuai jurusan
// ============================================================

$page_title = "Kelola Mahasiswa";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['jurusan']);

// Fitur: Ambil ID Jurusan - untuk testing gunakan jurusan pertama
// Note: Untuk production, perlu menambahkan relation antara users dan jurusan
$result_jurusan = $koneksi->query("SELECT id_jurusan FROM jurusan LIMIT 1");
$jurusan_data = $result_jurusan->fetch_assoc();
$id_jurusan = $jurusan_data['id_jurusan'] ?? 1;

// Fitur: Handle Tambah Mahasiswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $username = bersihkan_input($_POST['username']);
    $password = $_POST['password']; // Password plain untuk di-hash
    $nama_lengkap = bersihkan_input($_POST['nama_lengkap']);
    $nim = bersihkan_input($_POST['nim']);
    $email = bersihkan_input($_POST['email']);
    
    // Validasi sederhana
    if (empty($username) || empty($password) || empty($nama_lengkap) || empty($nim) || empty($email)) {
        set_pesan('error', 'Semua field wajib diisi!');
    } else {
        // Cek username/email/nim duplicate (bisa ditambahkan nanti)
        
        // 1. Insert ke tabel users
        $role = 'mahasiswa';
        
        $stmt_user = $koneksi->prepare("INSERT INTO users (username, password, email, nama_lengkap, role, status) VALUES (?, ?, ?, ?, ?, 'aktif')");
        $stmt_user->bind_param("sssss", $username, $password, $email, $nama_lengkap, $role);
        
        if ($stmt_user->execute()) {
            $id_user = $koneksi->insert_id;
            
            // 2. Insert ke tabel mahasiswa
            $stmt_mhs = $koneksi->prepare("INSERT INTO mahasiswa (id_user, nim, nama_lengkap, email, id_jurusan, status_akademik) VALUES (?, ?, ?, ?, ?, 'aktif')");
            $stmt_mhs->bind_param("isssi", $id_user, $nim, $nama_lengkap, $email, $id_jurusan);
            
            if ($stmt_mhs->execute()) {
                set_pesan('success', 'Akun mahasiswa berhasil dibuat!');
            } else {
                set_pesan('error', 'Gagal membuat data mahasiswa: ' . $koneksi->error);
                // Rollback user jika perlu (delete user yg baru dibuat)
                $koneksi->query("DELETE FROM users WHERE id_user = $id_user");
            }
            $stmt_mhs->close();
        } else {
             set_pesan('error', 'Gagal membuat user: ' . $koneksi->error);
        }
        $stmt_user->close();
    }
}

include '../admin/header.php';
?>

<!-- Fitur: Halaman Kelola Mahasiswa Jurusan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">👨‍🎓 Kelola Mahasiswa - Jurusan</h2>

    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Form Tambah Mahasiswa -->
    <div class="card" style="margin-bottom: 30px;">
        <h3>➕ Tambah Akun Mahasiswa</h3>
        <p style="color: #666; font-size: 13px; margin-bottom: 15px;">Buat akun mahasiswa agar mahasiswa dapat login dan melengkapi profilnya.</p>
        
        <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <input type="hidden" name="aksi" value="tambah">
            
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">NIM</label>
                <input type="text" name="nim" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Email</label>
                <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Username</label>
                <input type="text" name="username" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="position: relative;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #E67E22;">Password</label>
                <input type="password" name="password" id="password" required style="width: 100%; padding: 10px; padding-right: 40px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="button" id="toggle-password" style="position: absolute; right: 10px; top: 32px; background: none; border: none; cursor: pointer; font-size: 18px;">🙈</button>
            </div>

            <div style="grid-column: 1 / -1;">
                <button type="submit" class="btn" style="background: #E67E22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; width: 100%;">Buat Akun Mahasiswa</button>
            </div>
        </form>
    </div>

    <!-- Script Password Toggle -->
    <script>
        document.getElementById('toggle-password').addEventListener('click', function() {
            var passwordInput = document.getElementById('password');
            var icon = this;
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.textContent = '👁️';
            } else {
                passwordInput.type = 'password';
                icon.textContent = '🙈';
            }
        });
    </script>

    <!-- Fitur: Statistik -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <?php
        $result_count = $koneksi->query("SELECT COUNT(*) as total FROM mahasiswa WHERE id_jurusan = $id_jurusan");
        $data_count = $result_count->fetch_assoc();
        $total_mahasiswa = $data_count['total'];
        
        $result_aktif = $koneksi->query("SELECT COUNT(*) as total FROM mahasiswa WHERE id_jurusan = $id_jurusan AND status_akademik = 'aktif'");
        $data_aktif = $result_aktif->fetch_assoc();
        $total_aktif = $data_aktif['total'];
        
        $result_magang = $koneksi->query("SELECT COUNT(*) as total FROM pengajuan_magang WHERE id_jurusan = $id_jurusan AND status = 'diterima'");
        $data_magang = $result_magang->fetch_assoc();
        $total_magang = $data_magang['total'];
        ?>
        <div class="card" style="padding: 20px; text-align: center; background: linear-gradient(135deg, #E67E22 0%, #D35400 100%); color: white;">
            <div style="font-size: 32px; font-weight: bold;"><?php echo $total_mahasiswa; ?></div>
            <div style="font-size: 14px; opacity: 0.9;">Total Mahasiswa</div>
        </div>
        <div class="card" style="padding: 20px; text-align: center; background: linear-gradient(135deg, #27AE60 0%, #229954 100%); color: white;">
            <div style="font-size: 32px; font-weight: bold;"><?php echo $total_aktif; ?></div>
            <div style="font-size: 14px; opacity: 0.9;">Mahasiswa Aktif</div>
        </div>
        <div class="card" style="padding: 20px; text-align: center; background: linear-gradient(135deg, #3498DB 0%, #2980B9 100%); color: white;">
            <div style="font-size: 32px; font-weight: bold;"><?php echo $total_magang; ?></div>
            <div style="font-size: 14px; opacity: 0.9;">Sedang Magang</div>
        </div>
    </div>

    <!-- Fitur: Filter Pencarian -->
    <div class="card" style="margin-bottom: 20px; background-color: #f9f9f9;">
        <h3 style="font-size: 16px;">Cari Mahasiswa</h3>
        <form method="GET" style="display: flex; gap: 10px; margin-top: 15px;">
            <input type="text" name="cari" placeholder="Cari nama atau NIM..." value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>" style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Semua Status</option>
                <option value="aktif" <?php echo ($_GET['status'] ?? '') === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                <option value="cuti" <?php echo ($_GET['status'] ?? '') === 'cuti' ? 'selected' : ''; ?>>Cuti</option>
                <option value="lulus" <?php echo ($_GET['status'] ?? '') === 'lulus' ? 'selected' : ''; ?>>Lulus</option>
            </select>
            <button type="submit" class="btn" style="padding: 8px 15px; font-size: 12px;">Cari</button>
        </form>
    </div>

    <!-- Fitur: Tabel Data Mahasiswa -->
    <div class="card">
        <h3>📋 Daftar Mahasiswa Jurusan</h3>
        
        <?php
        // Fitur: Query dengan filter
        $where = "id_jurusan = $id_jurusan";
        if (isset($_GET['cari']) && !empty($_GET['cari'])) {
            $cari = bersihkan_input($_GET['cari']);
            $where .= " AND (nama_lengkap LIKE '%$cari%' OR nim LIKE '%$cari%')";
        }
        if (isset($_GET['status']) && !empty($_GET['status'])) {
            $status = bersihkan_input($_GET['status']);
            $where .= " AND status_akademik = '$status'";
        }
        
        $query = "
            SELECT m.*, u.username, u.email 
            FROM mahasiswa m 
            LEFT JOIN users u ON m.id_user = u.id_user 
            WHERE $where
            ORDER BY m.nama_lengkap ASC
        ";
        $result = $koneksi->query($query);
        
        if ($result->num_rows > 0):
        ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #E67E22; color: white; border-bottom: 2px solid #D35400;">
                        <tr>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Nama</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">NIM</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Email</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Semester</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Status</th>
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">No. Telepon</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr style="background: <?php echo ($i++ % 2 === 0) ? '#ffffff' : '#f0f0f0'; ?> !important;">
                                <td style="padding: 12px; border: 1px solid #ddd; color: #333;"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd; color: #333;"><?php echo htmlspecialchars($row['nim']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd; color: #333;"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd; text-align: center; color: #333;"><?php echo $row['semester']; ?></td>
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
                                <td style="padding: 12px; border: 1px solid #ddd; color: #333;"><?php echo htmlspecialchars($row['no_telepon'] ?? '-'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 20px; text-align: center; color: #999;">
                📭 Belum ada mahasiswa
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../admin/footer.php'; ?>
