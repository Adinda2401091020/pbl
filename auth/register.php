<?php
// Since I want unique fields for Mahasiswa vs Perusahaan, and they are separate tables, 
// I will create separate logic or a switcher here.
// But wait, the user asked "apakah ada register".
// I will make `register.php` handle the view logic.

$role = isset($_GET['role']) ? $_GET['role'] : 'mahasiswa';
if (!in_array($role, ['mahasiswa', 'perusahaan'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar <?php echo ucfirst($role); ?> - SIGMAPNP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container">
        <div class="login-container" style="max-width: 500px;">
            <div class="text-center mb-4">
                <h2 class="text-primary fw-bold">SIGMAPNP</h2>
                <h5 class="text-muted">Registrasi <?php echo ucfirst($role); ?></h5>
            </div>
            
            <div class="card shadow">
                <div class="card-body p-4">
                    <form action="register_process.php" method="POST">
                        <input type="hidden" name="role" value="<?php echo $role; ?>">
                        
                        <!-- Common Fields -->
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <!-- Specific Fields -->
                        <?php if ($role == 'mahasiswa'): ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NIM</label>
                                <input type="text" name="nim" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jurusan</label>
                                <select name="jurusan" class="form-select" required>
                                    <option value="">- Pilih Jurusan -</option>
                                    <option value="Teknologi Informasi">Teknologi Informasi</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Teknik Komputer">Teknik Komputer</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                        <?php elseif ($role == 'perusahaan'): ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Perusahaan</label>
                                <input type="text" name="nama_perusahaan" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Kontak</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        <?php endif; ?>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                            <a href="login.php?role=<?php echo $role; ?>" class="btn btn-light">Batal / Kembali ke Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
