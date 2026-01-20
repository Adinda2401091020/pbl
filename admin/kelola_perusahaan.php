<?php
// ============================================================
// Fitur: Kelola Perusahaan (Admin)
// Deskripsi: Manajemen data perusahaan
// ============================================================

$page_title = "Kelola Perusahaan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

// Fitur: Handle Tambah/Edit Perusahaan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    
    if ($aksi === 'tambah') {
        $nama_perusahaan = bersihkan_input($_POST['nama_perusahaan']);
        $bidang_usaha = bersihkan_input($_POST['bidang_usaha']);
        $alamat = bersihkan_input($_POST['alamat']);
        $email = bersihkan_input($_POST['email']);
        $no_telepon = bersihkan_input($_POST['no_telepon']);
        $kontak_person = bersihkan_input($_POST['kontak_person']);
        $username_perusahaan = bersihkan_input($_POST['username_perusahaan'] ?? '');
        $password_perusahaan = $_POST['password_perusahaan'] ?? '';
        
        if (empty($nama_perusahaan) || empty($bidang_usaha) || empty($email) || empty($username_perusahaan) || empty($password_perusahaan)) {
            set_pesan('error', 'Field yang wajib diisi: Nama, Bidang Usaha, Email, Username, Password!');
        } else {
            // Fitur: Cek email sudah terdaftar
            $cek_email = $koneksi->query("SELECT id_perusahaan FROM perusahaan WHERE email = '$email'");
            if ($cek_email->num_rows > 0) {
                set_pesan('error', 'Email sudah terdaftar di sistem!');
            } else {
                // Fitur: Cek username sudah ada
                $cek_username = $koneksi->query("SELECT id_user FROM users WHERE username = '$username_perusahaan'");
                if ($cek_username->num_rows > 0) {
                    set_pesan('error', 'Username sudah terdaftar!');
                } else {
                    // Fitur: Buat user account untuk perusahaan (manual input dari admin)
                    $role = 'perusahaan';
                    
                    $stmt_user = $koneksi->prepare("INSERT INTO users (username, password, email, nama_lengkap, role) VALUES (?, ?, ?, ?, ?)");
                    $stmt_user->bind_param("sssss", $username_perusahaan, $password_perusahaan, $email, $nama_perusahaan, $role);
                    
                    if ($stmt_user->execute()) {
                        $id_user_baru = $koneksi->insert_id;
                        
                        // Fitur: Insert data perusahaan dengan id_user
                        $stmt = $koneksi->prepare("INSERT INTO perusahaan (id_user, nama_perusahaan, bidang_usaha, alamat, email, no_telepon, kontak_person) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("issssss", $id_user_baru, $nama_perusahaan, $bidang_usaha, $alamat, $email, $no_telepon, $kontak_person);
                        
                        if ($stmt->execute()) {
                            catat_audit($_SESSION['id_user'], 'CREATE', 'perusahaan', 'Menambah perusahaan: ' . $nama_perusahaan . ' dengan akun: ' . $username_perusahaan);
                            buat_notifikasi($_SESSION['id_user'], 'CREATE', 'Perusahaan Baru', 'Perusahaan ' . $nama_perusahaan . ' telah ditambahkan');
                            
                            // Fitur: Tampilkan info akun yang telah dibuat
                            $_SESSION['akun_info'] = [
                                'username' => $username_perusahaan,
                                'password' => $password_perusahaan,
                                'role' => 'Perusahaan',
                                'nama' => $nama_perusahaan,
                                'email' => $email
                            ];
                            
                            set_pesan('success', 'Perusahaan dan akun login berhasil dibuat!');
                        } else {
                            set_pesan('error', 'Gagal menambahkan perusahaan!');
                            // Hapus user yang sudah dibuat jika insert perusahaan gagal
                            $koneksi->query("DELETE FROM users WHERE id_user = $id_user_baru");
                        }
                        $stmt->close();
                    } else {
                        set_pesan('error', 'Gagal membuat akun login!');
                    }
                    $stmt_user->close();
                }
            }
        }
    } elseif ($aksi === 'edit') {
        $id_perusahaan = (int)$_POST['id_perusahaan'];
        $nama_perusahaan = bersihkan_input($_POST['nama_perusahaan']);
        $bidang_usaha = bersihkan_input($_POST['bidang_usaha']);
        $alamat = bersihkan_input($_POST['alamat']);
        $email = bersihkan_input($_POST['email']);
        $no_telepon = bersihkan_input($_POST['no_telepon']);
        $kontak_person = bersihkan_input($_POST['kontak_person']);
        
        if (empty($nama_perusahaan) || empty($bidang_usaha) || empty($email)) {
            set_pesan('error', 'Field yang wajib diisi: Nama, Bidang Usaha, Email!');
        } else {
            $stmt = $koneksi->prepare("UPDATE perusahaan SET nama_perusahaan = ?, bidang_usaha = ?, alamat = ?, email = ?, no_telepon = ?, kontak_person = ? WHERE id_perusahaan = ?");
            $stmt->bind_param("ssssssi", $nama_perusahaan, $bidang_usaha, $alamat, $email, $no_telepon, $kontak_person, $id_perusahaan);
            
            if ($stmt->execute()) {
                catat_audit($_SESSION['id_user'], 'UPDATE', 'perusahaan', 'Mengubah perusahaan ID: ' . $id_perusahaan);
                buat_notifikasi($_SESSION['id_user'], 'UPDATE', 'Perusahaan Diubah', 'Perusahaan ' . $nama_perusahaan . ' telah diperbarui');
                set_pesan('success', 'Perusahaan berhasil diperbarui!');
            } else {
                set_pesan('error', 'Gagal memperbarui perusahaan!');
            }
            $stmt->close();
        }
    } elseif ($aksi === 'hapus') {
        $id_perusahaan = (int)$_POST['id_perusahaan'];
        
        $stmt = $koneksi->prepare("DELETE FROM perusahaan WHERE id_perusahaan = ?");
        $stmt->bind_param("i", $id_perusahaan);
        
        if ($stmt->execute()) {
            catat_audit($_SESSION['id_user'], 'DELETE', 'perusahaan', 'Menghapus perusahaan ID: ' . $id_perusahaan);
            set_pesan('success', 'Perusahaan berhasil dihapus!');
        } else {
            set_pesan('error', 'Gagal menghapus perusahaan!');
        }
        $stmt->close();
    }
    
    header("Location: " . base_url("admin/kelola_perusahaan.php"));
    exit;
}

include 'header.php';
?>

<!-- Fitur: Halaman Kelola Perusahaan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">🏢 Kelola Perusahaan</h2>

    <!-- Fitur: Pesan Notifikasi -->
    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Info Akun Perusahaan Baru (jika ada) -->
    <?php
    if (isset($_SESSION['akun_info'])):
        $akun = $_SESSION['akun_info'];
    ?>
        <div style="background-color: #e3f2fd; border: 2px solid #2196F3; padding: 20px; border-radius: 6px; margin-bottom: 20px;">
            <h3 style="color: #1976D2; margin-top: 0;">✅ Akun Login Berhasil Dibuat</h3>
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; width: 150px;">Perusahaan:</td>
                    <td style="padding: 8px 0;"><?php echo htmlspecialchars($akun['nama']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Email:</td>
                    <td style="padding: 8px 0;"><?php echo htmlspecialchars($akun['email']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Role:</td>
                    <td style="padding: 8px 0;"><?php echo $akun['role']; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Username:</td>
                    <td style="padding: 8px 0; background-color: #f5f5f5; padding: 8px; border-radius: 4px; font-family: monospace;">
                        <strong><?php echo htmlspecialchars($akun['username']); ?></strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Password:</td>
                    <td style="padding: 8px 0; background-color: #f5f5f5; padding: 8px; border-radius: 4px; font-family: monospace;">
                        <strong id="password-display"><?php echo htmlspecialchars($akun['password']); ?></strong>
                        <button type="button" onclick="togglePasswordDisplay()" style="margin-left: 10px; padding: 4px 10px; background-color: #E67E22; color: white; border: none; border-radius: 4px; cursor: pointer;">👁️ Tampilkan</button>
                        <button type="button" onclick="copyToClipboard('<?php echo htmlspecialchars($akun['password']); ?>')" style="margin-left: 5px; padding: 4px 10px; background-color: #3498DB; color: white; border: none; border-radius: 4px; cursor: pointer;">📋 Salin</button>
                    </td>
                </tr>
            </table>
            <p style="color: #d32f2f; margin-top: 15px; margin-bottom: 0;">
                ⚠️ <strong>PENTING:</strong> Catat username & password ini. Berikan ke Perusahaan untuk login pertama kali.
            </p>
            <button type="button" onclick="clearAkunInfo()" style="margin-top: 10px; padding: 8px 15px; background-color: #9E9E9E; color: white; border: none; border-radius: 4px; cursor: pointer;">Sembunyikan Info Ini</button>
        </div>
    <?php 
    endif; 
    unset($_SESSION['akun_info']);
    ?>

    <!-- Fitur: Form Tambah Perusahaan -->
    <div class="card" style="margin-bottom: 30px;">
        <h3>➕ Tambah Perusahaan & Buat Akun Login</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <input type="hidden" name="aksi" value="tambah">
            <input type="text" name="nama_perusahaan" placeholder="Nama Perusahaan *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="text" name="bidang_usaha" placeholder="Bidang Usaha *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="email" name="email" placeholder="Email *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="text" name="no_telepon" placeholder="Telepon" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="text" name="kontak_person" placeholder="Kontak Person" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="text" name="username_perusahaan" placeholder="Username untuk Login *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <div style="position: relative;">
                <input type="password" id="password_perusahaan_input" name="password_perusahaan" placeholder="Password untuk Login *" required style="padding: 8px; padding-right: 35px; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box;">
                <button type="button" id="toggle_password_perusahaan" onclick="togglePasswordFieldPerusahaan()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 18px; padding: 0;">🙈</button>
            </div>
            <textarea name="alamat" placeholder="Alamat" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; grid-column: 1 / -1;"></textarea>
            <button type="submit" class="btn" style="padding: 8px 20px; grid-column: 1 / -1;">Tambah Perusahaan & Akun</button>
        </form>
    </div>

    <!-- Fitur: Daftar Perusahaan -->
    <div class="card">
        <h3>📋 Daftar Perusahaan</h3>
        <?php
        $result = $koneksi->query("
            SELECT id_perusahaan, nama_perusahaan, bidang_usaha, email, no_telepon, alamat, kontak_person
            FROM perusahaan 
            ORDER BY nama_perusahaan ASC
        ");

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Perusahaan</th>
                        <th>Bidang Usaha</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                            <td><?php echo htmlspecialchars($row['bidang_usaha']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['no_telepon'] ?? '-'); ?></td>
                            <td style="display: flex; gap: 5px;">
                                <button onclick="editPerusahaan(<?php echo $row['id_perusahaan']; ?>)" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px; background-color: #3498DB;">Edit</button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Hapus perusahaan ini?');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id_perusahaan" value="<?php echo $row['id_perusahaan']; ?>">
                                    <button type="submit" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px; background-color: #E74C3C; color: white;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #95A5A6; margin-top: 15px;">Belum ada data perusahaan</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Fitur: Edit Perusahaan (Redirect ke form edit)
function editPerusahaan(id) {
    // Implementasi: Buat form modal atau halaman edit terpisah
    alert('Edit perusahaan ID: ' + id + ' (implementasi lanjutan)');
}

// Fitur: Toggle tampilan password
function togglePasswordDisplay() {
    const display = document.getElementById('password-display');
    const btn = event.target;
    if (display.style.display === 'none') {
        display.style.display = 'inline';
        btn.textContent = '🚫 Sembunyikan';
    } else {
        display.style.display = 'none';
        btn.textContent = '👁️ Tampilkan';
    }
}

// Fitur: Copy ke clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('✓ Password disalin ke clipboard!');
    }).catch(() => {
        // Fallback untuk browser lama
        const input = document.createElement('input');
        input.value = text;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        alert('✓ Password disalin ke clipboard!');
    });
}

// Fitur: Sembunyikan info akun
function clearAkunInfo() {
    const infoBox = document.querySelector('[style*="background-color: #e3f2fd"]');
    if (infoBox) {
        infoBox.style.display = 'none';
    }
}

// Fitur: Sembunyikan password otomatis saat page load
document.addEventListener('DOMContentLoaded', function() {
    const passwordDisplay = document.getElementById('password-display');
    if (passwordDisplay) {
        passwordDisplay.style.display = 'none';
    }
});

// Fitur: Toggle password visibility di form input Perusahaan
function togglePasswordFieldPerusahaan() {
    const input = document.getElementById('password_perusahaan_input');
    const btn = document.getElementById('toggle_password_perusahaan');
    
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '👁️';
    } else {
        input.type = 'password';
        btn.textContent = '🙈';
    }
}

// Fitur: Edit Perusahaan (Redirect ke form edit)
function editPerusahaan(id) {
    // Implementasi: Buat form modal atau halaman edit terpisah
    alert('Edit perusahaan ID: ' + id + ' (implementasi lanjutan)');
}
</script>

<?php
include 'footer.php';
?>
