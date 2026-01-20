<?php
// ============================================================
// Fitur: Reset & Fresh Setup Database
// Deskripsi: Drop database lama dan setup baru
// ============================================================

require_once __DIR__ . '/includes/config.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Fresh Setup SIGMA PNP</title>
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
            border-left: 4px solid #dc3545;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        a {
            flex: 1;
            padding: 12px;
            background: #E67E22;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
        }
        a:hover {
            background: #D35400;
        }
        .btn-danger {
            background: #E74C3C;
        }
        .btn-danger:hover {
            background: #C0392B;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔄 Fresh Setup SIGMA PNP</h1>";

if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    // Koneksi ke MySQL tanpa database
    $koneksi_temp = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($koneksi_temp->connect_error) {
        echo "<div class='error'>❌ Error: Tidak bisa terhubung ke MySQL<br>" . $koneksi_temp->connect_error . "</div>";
    } else {
        // Drop database lama
        echo "<p>Dropping database lama...</p>";
        if ($koneksi_temp->query("DROP DATABASE IF EXISTS " . DB_NAME)) {
            echo "<div class='success'>✅ Database lama berhasil dihapus</div>";
        } else {
            echo "<div class='warning'>⚠️ Database tidak ada atau gagal dihapus</div>";
        }
        
        // Buat database baru
        echo "<p>Membuat database baru...</p>";
        if ($koneksi_temp->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME)) {
            echo "<div class='success'>✅ Database baru berhasil dibuat</div>";
        } else {
            echo "<div class='error'>❌ Error membuat database: " . $koneksi_temp->error . "</div>";
            echo "</div></body></html>";
            exit;
        }
        
        // Select database
        $koneksi_temp->select_db(DB_NAME);
        
        // Import SQL
        echo "<p>Membuat tabel dan import data...</p>";
        
        $sql_file = __DIR__ . '/database.sql';
        if (!file_exists($sql_file)) {
            echo "<div class='error'>❌ File database.sql tidak ditemukan</div>";
        } else {
            $sql = file_get_contents($sql_file);
            
            // Split statements
            $statements = array_filter(
                array_map('trim', preg_split('/;[\r\n]+/', $sql)),
                function($s) { return !empty($s) && !str_starts_with(trim($s), '--'); }
            );
            
            $success_count = 0;
            $error_count = 0;
            $errors = [];
            
            foreach ($statements as $statement) {
                if (trim($statement) !== '') {
                    if ($koneksi_temp->query($statement)) {
                        $success_count++;
                    } else {
                        $error_count++;
                        $errors[] = $koneksi_temp->error;
                    }
                }
            }
            
            echo "<div class='success'>✅ Sukses: " . $success_count . " queries dijalankan</div>";
            
            if ($error_count > 0) {
                echo "<div class='error'>❌ Error: " . $error_count . " queries gagal";
                foreach ($errors as $err) {
                    echo "<br>- " . htmlspecialchars($err);
                }
                echo "</div>";
            } else {
                echo "<div class='success'>✅ Semua queries berhasil dijalankan!</div>";
                echo "<div class='success' style='margin-top: 20px;'>
                    <strong>🎉 Setup Selesai!</strong><br><br>
                    Database sudah siap. Silakan login dengan akun default:<br><br>
                    <strong>Admin:</strong> admin / admin123<br>
                    <strong>Jurusan:</strong> jurusan_ti / admin123<br>
                    <strong>Mahasiswa:</strong> mhs_001 / admin123<br>
                    <strong>Perusahaan:</strong> perusahaan_pt1 / admin123
                </div>";
            }
        }
        
        $koneksi_temp->close();
    }
    
    echo "<div class='button-group'>
        <a href='auth/login.php'>➡️ Ke Login</a>
    </div>";
    
} else {
    echo "<div class='warning'>
        <strong>⚠️ Perhatian:</strong><br>
        Proses ini akan menghapus database lama dan membuat database baru.<br>
        Semua data lama akan hilang!
    </div>
    
    <div class='button-group'>
        <a href='?action=reset' class='btn-danger' onclick='return confirm(\"Yakin ingin reset database?\")'>🔄 Reset Database</a>
        <a href='auth/login.php'>➡️ Ke Login</a>
    </div>";
}

echo "    </div>
</body>
</html>";
?>
