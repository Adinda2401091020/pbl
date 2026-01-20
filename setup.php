<?php
// ============================================================
// Fitur: Setup Database
// Deskripsi: Script untuk setup database SIGMA PNP
// ============================================================

require_once __DIR__ . '/includes/config.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Setup SIGMA PNP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #E67E22 0%, #D35400 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #E67E22;
            text-align: center;
            margin: 0 0 10px 0;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .info {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #E67E22;
        }
        .info p {
            margin: 5px 0;
            font-size: 14px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #f5c6cb;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffeeba;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        button, a.btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-primary {
            background: #E67E22;
            color: white;
        }
        .btn-primary:hover {
            background: #D35400;
        }
        .btn-secondary {
            background: #95A5A6;
            color: white;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .accounts {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .accounts h3 {
            margin-top: 0;
            color: #E67E22;
        }
        .account-item {
            background: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            border-left: 3px solid #E67E22;
        }
        .account-item p {
            margin: 3px 0;
            font-size: 13px;
        }
        .account-item strong {
            color: #E67E22;
        }
    </style>
</head>
<body>
    <div class='container'>";

// Fitur: Cek dan buat database
if (isset($_GET['action']) && $_GET['action'] === 'setup') {
    echo "<h1>⚙️ Setup SIGMA PNP</h1>
    <p class='subtitle'>Membuat Database dan Import Data...</p>";
    
    // Fitur: Koneksi ke MySQL (tanpa database dulu)
    $koneksi_temp = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($koneksi_temp->connect_error) {
        echo "<div class='error'>❌ Error: Tidak bisa terhubung ke MySQL<br>
        Detail: " . $koneksi_temp->connect_error . "</div>";
    } else {
        // Fitur: Buat database jika belum ada
        if ($koneksi_temp->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME)) {
            echo "<div class='success'>✅ Database '" . DB_NAME . "' berhasil dibuat/ditemukan</div>";
        } else {
            echo "<div class='error'>❌ Error membuat database: " . $koneksi_temp->error . "</div>";
        }
        
        // Fitur: Pilih database
        $koneksi_temp->select_db(DB_NAME);
        
        // Fitur: Baca file database.sql
        $sql_file = __DIR__ . '/database.sql';
        
        if (!file_exists($sql_file)) {
            echo "<div class='error'>❌ Error: File database.sql tidak ditemukan di: " . $sql_file . "</div>";
        } else {
            // Fitur: Baca dan jalankan SQL
            $sql = file_get_contents($sql_file);
            
            // Fitur: Split SQL statements
            $statements = array_filter(
                array_map('trim', preg_split('/;[\r\n]+/', $sql)),
                function($s) { return !empty($s) && !str_starts_with(trim($s), '--'); }
            );
            
            $success_count = 0;
            $error_count = 0;
            
            foreach ($statements as $statement) {
                if (trim($statement) !== '') {
                    if ($koneksi_temp->query($statement)) {
                        $success_count++;
                    } else {
                        $error_count++;
                        echo "<div class='error'>❌ Error: " . htmlspecialchars($koneksi_temp->error) . "</div>";
                    }
                }
            }
            
            echo "<div class='success'>✅ Sukses: " . $success_count . " queries dijalankan</div>";
            if ($error_count > 0) {
                echo "<div class='warning'>⚠️ Warning: " . $error_count . " queries gagal (mungkin table sudah ada)</div>";
            }
        }
        
        $koneksi_temp->close();
        
        echo "<div class='success' style='margin-top: 20px;'>
        <strong>🎉 Database Setup Selesai!</strong><br><br>
        Anda sekarang bisa login dengan akun default:<br><br>
        </div>";
        
        echo "<div class='accounts'>
            <h3>👤 Akun Default</h3>
            
            <div class='account-item'>
                <p><strong>ADMIN:</strong></p>
                <p>Username: <code>admin</code></p>
                <p>Password: <code>admin123</code></p>
            </div>
            
            <div class='account-item'>
                <p><strong>JURUSAN TI:</strong></p>
                <p>Username: <code>jurusan_ti</code></p>
                <p>Password: <code>admin123</code></p>
            </div>
            
            <div class='account-item'>
                <p><strong>MAHASISWA:</strong></p>
                <p>Username: <code>mhs_001</code></p>
                <p>Password: <code>admin123</code></p>
            </div>
            
            <div class='account-item'>
                <p><strong>PERUSAHAAN:</strong></p>
                <p>Username: <code>perusahaan_pt1</code></p>
                <p>Password: <code>admin123</code></p>
            </div>
        </div>";
    }
    
    echo "<div class='button-group'>
        <a href='auth/login.php' class='btn btn-primary'>➡️ Ke Halaman Login</a>
    </div>";
    
} else {
    // Fitur: Halaman info setup
    echo "<h1>🚀 Setup SIGMA PNP</h1>
    <p class='subtitle'>Sistem Informasi Manajemen Magang Kampus</p>
    
    <div class='info'>
        <p><strong>📝 Konfigurasi Database:</strong></p>
        <p>Host: <code>" . DB_HOST . "</code></p>
        <p>User: <code>" . DB_USER . "</code></p>
        <p>Database: <code>" . DB_NAME . "</code></p>
    </div>
    
    <div class='warning'>
        <strong>⚠️ Perhatian:</strong><br>
        Setup ini akan membuat database baru dan import struktur tabel serta data default.
        Pastikan MySQL/MariaDB sudah berjalan di XAMPP.
    </div>
    
    <div class='button-group'>
        <a href='?action=setup' class='btn btn-primary'>▶️ Mulai Setup Database</a>
        <a href='auth/login.php' class='btn btn-secondary'>➡️ Ke Login</a>
    </div>";
}

echo "    </div>
</body>
</html>";
?>
