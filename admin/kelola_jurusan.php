<?php
// ============================================================
// Fitur: Kelola Jurusan (Admin)
// Deskripsi: Manajemen data jurusan
// ============================================================

$page_title = "Kelola Jurusan";
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

// Fitur: Handle Tambah/Edit Jurusan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    
    if ($aksi === 'tambah') {
        $nama_jurusan = bersihkan_input($_POST['nama_jurusan']);
        $kode_jurusan = bersihkan_input($_POST['kode_jurusan']);
        $username_jurusan = bersihkan_input($_POST['username_jurusan'] ?? '');
        $password_jurusan = $_POST['password_jurusan'] ?? '';
        
        if (empty($nama_jurusan) || empty($kode_jurusan) || empty($username_jurusan) || empty($password_jurusan)) {
            set_pesan('error', 'Semua field (Nama, Kode, Username, Password) harus diisi!');
        } else {
            // Fitur: Cek kode jurusan sudah ada atau belum
            $cek_kode = $koneksi->query("SELECT id_jurusan FROM jurusan WHERE kode_jurusan = '$kode_jurusan'");
            if ($cek_kode->num_rows > 0) {
                set_pesan('error', 'Kode jurusan sudah terdaftar!');
            } else {
                // Fitur: Cek username sudah ada
                $cek_username = $koneksi->query("SELECT id_user FROM users WHERE username = '$username_jurusan'");
                if ($cek_username->num_rows > 0) {
                    set_pesan('error', 'Username sudah terdaftar!');
                } else {
                    // Fitur: Buat user account untuk jurusan (manual input dari admin)
                    $email_jurusan = $username_jurusan . '@jurusan.sigma';
                    $role = 'jurusan';
                    
                    $stmt_user = $koneksi->prepare("INSERT INTO users (username, password, email, nama_lengkap, role) VALUES (?, ?, ?, ?, ?)");
                    $stmt_user->bind_param("sssss", $username_jurusan, $password_jurusan, $email_jurusan, $nama_jurusan, $role);
                    
                    if ($stmt_user->execute()) {
                        $id_user_baru = $koneksi->insert_id;
                        
                        // Fitur: Insert data jurusan dengan id_user
                        $stmt = $koneksi->prepare("INSERT INTO jurusan (nama_jurusan, kode_jurusan) VALUES (?, ?)");
                        $stmt->bind_param("ss", $nama_jurusan, $kode_jurusan);
                        
                        if ($stmt->execute()) {
                            catat_audit($_SESSION['id_user'], 'CREATE', 'jurusan', 'Menambah jurusan: ' . $nama_jurusan . ' dengan akun: ' . $username_jurusan);
                            buat_notifikasi($_SESSION['id_user'], 'CREATE', 'Jurusan Baru', 'Jurusan ' . $nama_jurusan . ' telah ditambahkan');
                            
                            // Fitur: Tampilkan info akun yang telah dibuat
                            $_SESSION['akun_info'] = [
                                'username' => $username_jurusan,
                                'password' => $password_jurusan,
                                'role' => 'Jurusan',
                                'nama' => $nama_jurusan,
                                'email' => $email_jurusan
                            ];
                            
                            set_pesan('success', 'Jurusan dan akun login berhasil dibuat!');
                        } else {
                            set_pesan('error', 'Gagal menambahkan jurusan!');
                            // Hapus user yang sudah dibuat jika insert jurusan gagal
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
        $id_jurusan = (int)$_POST['id_jurusan'];
        $nama_jurusan = bersihkan_input($_POST['nama_jurusan']);
        $kode_jurusan = bersihkan_input($_POST['kode_jurusan']);
        
        if (empty($nama_jurusan) || empty($kode_jurusan)) {
            set_pesan('error', 'Semua field harus diisi!');
        } else {
            $stmt = $koneksi->prepare("UPDATE jurusan SET nama_jurusan = ?, kode_jurusan = ? WHERE id_jurusan = ?");
            $stmt->bind_param("ssi", $nama_jurusan, $kode_jurusan, $id_jurusan);
            
            if ($stmt->execute()) {
                catat_audit($_SESSION['id_user'], 'UPDATE', 'jurusan', 'Mengubah jurusan ID: ' . $id_jurusan);
                buat_notifikasi($_SESSION['id_user'], 'UPDATE', 'Jurusan Diubah', 'Jurusan ' . $nama_jurusan . ' telah diperbarui');
                set_pesan('success', 'Jurusan berhasil diperbarui!');
            } else {
                set_pesan('error', 'Gagal memperbarui jurusan!');
            }
            $stmt->close();
        }
    } elseif ($aksi === 'hapus') {
        $id_jurusan = (int)$_POST['id_jurusan'];
        
        $stmt = $koneksi->prepare("DELETE FROM jurusan WHERE id_jurusan = ?");
        $stmt->bind_param("i", $id_jurusan);
        
        if ($stmt->execute()) {
            catat_audit($_SESSION['id_user'], 'DELETE', 'jurusan', 'Menghapus jurusan ID: ' . $id_jurusan);
            set_pesan('success', 'Jurusan berhasil dihapus!');
        } else {
            set_pesan('error', 'Gagal menghapus jurusan!');
        }
        $stmt->close();
    }
    
    header("Location: " . base_url("admin/kelola_jurusan.php"));
    exit;
}

include 'header.php';
?>

<!-- Fitur: Halaman Kelola Jurusan -->
<div class="content-wrapper">
    <h2 style="color: #E67E22; margin-bottom: 30px;">🏫 Kelola Jurusan</h2>

    <!-- Fitur: Pesan Notifikasi -->
    <?php
    $pesan = ambil_pesan();
    if ($pesan):
    ?>
        <div class="alert alert-<?php echo $pesan['tipe']; ?>" style="margin-bottom: 20px;">
            <?php echo $pesan['teks']; ?>
        </div>
    <?php endif; ?>

    <!-- Fitur: Info Akun Jurusan Baru (jika ada) -->
    <?php
    if (isset($_SESSION['akun_info'])):
        $akun = $_SESSION['akun_info'];
    ?>
        <div style="background-color: #e8f5e9; border: 2px solid #27AE60; padding: 20px; border-radius: 6px; margin-bottom: 20px;">
            <h3 style="color: #27AE60; margin-top: 0;">✅ Akun Login Berhasil Dibuat</h3>
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; width: 150px;">Jurusan:</td>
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
                ⚠️ <strong>PENTING:</strong> Catat username & password ini. Berikan ke Jurusan untuk login pertama kali.
            </p>
            <button type="button" onclick="clearAkunInfo()" style="margin-top: 10px; padding: 8px 15px; background-color: #9E9E9E; color: white; border: none; border-radius: 4px; cursor: pointer;">Sembunyikan Info Ini</button>
        </div>
    <?php 
    endif; 
    unset($_SESSION['akun_info']);
    ?>

    <!-- Fitur: Form Tambah Jurusan -->
    <div class="card" style="margin-bottom: 30px;">
        <h3>➕ Tambah Jurusan & Buat Akun Login</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <input type="hidden" name="aksi" value="tambah">
            <input type="text" name="nama_jurusan" placeholder="Nama Jurusan *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="text" name="kode_jurusan" placeholder="Kode Jurusan *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <input type="text" name="username_jurusan" placeholder="Username untuk Login *" required style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <div style="position: relative;">
                <input type="password" id="password_jurusan_input" name="password_jurusan" placeholder="Password untuk Login *" required style="padding: 8px; padding-right: 35px; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box;">
                <button type="button" id="toggle_password_jurusan" onclick="togglePasswordFieldJurusan()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 18px; padding: 0;">🙈</button>
            </div>
            <button type="submit" class="btn" style="padding: 8px 20px; grid-column: 1 / -1;">Tambah Jurusan & Akun</button>
        </form>
    </div>

    <!-- Fitur: Daftar Jurusan -->
    <div class="card">
        <h3>📋 Daftar Jurusan</h3>
        <?php
        $result = $koneksi->query("
            SELECT id_jurusan, nama_jurusan, kode_jurusan 
            FROM jurusan 
            ORDER BY nama_jurusan ASC
        ");

        if ($result->num_rows > 0):
        ?>
            <table style="width: 100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jurusan</th>
                        <th>Kode Jurusan</th>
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
                            <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                            <td><?php echo htmlspecialchars($row['kode_jurusan']); ?></td>
                            <td>
                                <button onclick="editJurusan(<?php echo $row['id_jurusan']; ?>, '<?php echo htmlspecialchars($row['nama_jurusan']); ?>', '<?php echo htmlspecialchars($row['kode_jurusan']); ?>')" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px; background-color: #3498DB;">Edit</button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Hapus jurusan ini?');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id_jurusan" value="<?php echo $row['id_jurusan']; ?>">
                                    <button type="submit" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px; background-color: #E74C3C; color: white;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #95A5A6; margin-top: 15px;">Belum ada data jurusan</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Fitur: Modal Edit Jurusan
function editJurusan(id, nama, kode) {
    const namaBaru = prompt('Edit Nama Jurusan:', nama);
    if (namaBaru === null) return;
    
    const kodeBaru = prompt('Edit Kode Jurusan:', kode);
    if (kodeBaru === null) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id_jurusan" value="${id}">
        <input type="hidden" name="nama_jurusan" value="${namaBaru}">
        <input type="hidden" name="kode_jurusan" value="${kodeBaru}">
    `;
    document.body.appendChild(form);
    form.submit();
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
    const infoBox = document.querySelector('[style*="background-color: #e8f5e9"]');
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

// Fitur: Toggle password visibility di form input Jurusan
function togglePasswordFieldJurusan() {
    const input = document.getElementById('password_jurusan_input');
    const btn = document.getElementById('toggle_password_jurusan');
    
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '👁️';
    } else {
        input.type = 'password';
        btn.textContent = '🙈';
    }
}

// Fitur: Modal Edit Jurusan
function editJurusan(id, nama, kode) {
    const namaBaru = prompt('Edit Nama Jurusan:', nama);
    if (namaBaru === null) return;
    
    const kodeBaru = prompt('Edit Kode Jurusan:', kode);
    if (kodeBaru === null) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id_jurusan" value="${id}">
        <input type="hidden" name="nama_jurusan" value="${namaBaru}">
        <input type="hidden" name="kode_jurusan" value="${kodeBaru}">
    `;
    document.body.appendChild(form);
    form.submit();
}

<?php
include 'footer.php';
?>
