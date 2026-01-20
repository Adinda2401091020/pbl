<?php
// ============================================================
// Fitur: Test Koneksi Database
// Deskripsi: Cek apakah aplikasi bisa terhubung ke database
// ============================================================

require_once __DIR__ . '/includes/config.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Test Database SIGMA PNP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #E67E22 0%, #D35400 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: 50px auto;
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
        .test-item {
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            border-left: 4px solid #E67E22;
        }
        .test-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }
        .test-error {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }
        .test-warning {
            background: #fff3cd;
            color: #856404;
            border-left-color: #ffc107;
        }
        .info-box {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #3498DB;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 14px;
        }
        code {
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #f5f5f5;
            font-weight: bold;
        }
        .btn-group {
            margin-top: 30px;
            display: flex;
            gap: 10px;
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
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Test Koneksi Database SIGMA PNP</h1>
        <p class='subtitle'>Verifikasi konfigurasi dan koneksi database</p>";

// Fitur: Test 1 - Cek Konfigurasi
echo "<div class='info-box'>
    <p><strong>📋 Konfigurasi:</strong></p>
    <p>Host: <code>" . DB_HOST . "</code></p>
    <p>User: <code>" . DB_USER . "</code></p>
    <p>Password: <code>" . (DB_PASS ? '***' : 'kosong') . "</code></p>
    <p>Database: <code>" . DB_NAME . "</code></p>
</div>";

// Fitur: Test 2 - Koneksi ke MySQL
echo "<h3>Test 1: Koneksi MySQL</h3>";

$conn_test = @new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn_test->connect_error) {
    echo "<div class='test-error'>
        ❌ GAGAL: Tidak bisa terhubung ke MySQL<br>
        <strong>Error:</strong> " . $conn_test->connect_error . "<br><br>
        <strong>Solusi:</strong>
        <ul>
            <li>Pastikan MySQL/MariaDB sudah berjalan di XAMPP</li>
            <li>Cek file <code>includes/config.php</code> untuk konfigurasi yang benar</li>
            <li>Jika belum ada password, biarkan kosong pada DB_PASS</li>
        </ul>
    </div>";
} else {
    echo "<div class='test-success'>
        ✅ BERHASIL: Terhubung ke MySQL<br>
        Server version: " . $conn_test->server_info . "
    </div>";
    
    // Fitur: Test 3 - Cek Database
    echo "<h3>Test 2: Database Existence</h3>";
    
    $db_check = $conn_test->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    
    if ($db_check && $db_check->num_rows > 0) {
        echo "<div class='test-success'>
            ✅ BERHASIL: Database '<code>" . DB_NAME . "</code>' sudah ada
        </div>";
        
        // Fitur: Test 4 - Select Database
        echo "<h3>Test 3: Select Database</h3>";
        
        if ($conn_test->select_db(DB_NAME)) {
            echo "<div class='test-success'>
                ✅ BERHASIL: Database '<code>" . DB_NAME . "</code>' dipilih
            </div>";
            
            // Fitur: Test 5 - Cek Tabel
            echo "<h3>Test 4: Struktur Tabel</h3>";
            
            $tables_result = $conn_test->query("SHOW TABLES");
            
            if ($tables_result && $tables_result->num_rows > 0) {
                echo "<div class='test-success'>
                    ✅ BERHASIL: Database memiliki " . $tables_result->num_rows . " tabel<br>
                </div>";
                
                echo "<table>
                    <tr>
                        <th>No</th>
                        <th>Nama Tabel</th>
                        <th>Status</th>
                    </tr>";
                
                $no = 1;
                $required_tables = ['users', 'mahasiswa', 'jurusan', 'perusahaan', 'lowongan_magang', 'pengajuan_magang', 'notifikasi', 'audit_log'];
                
                while ($row = $tables_result->fetch_row()) {
                    $table_name = $row[0];
                    $is_required = in_array($table_name, $required_tables);
                    $status_icon = $is_required ? '✅' : 'ⓘ';
                    $status_text = $is_required ? 'Tabel Utama' : 'Tabel Tambahan';
                    
                    echo "<tr>
                        <td>" . $no++ . "</td>
                        <td><code>" . htmlspecialchars($table_name) . "</code></td>
                        <td>" . $status_icon . " " . $status_text . "</td>
                    </tr>";
                }
                
                echo "</table>";
                
                // Fitur: Test 6 - Cek Data Sample
                echo "<h3>Test 5: Data Sample</h3>";
                
                $users_count = $conn_test->query("SELECT COUNT(*) as count FROM users")->fetch_assoc();
                $mahasiswa_count = $conn_test->query("SELECT COUNT(*) as count FROM mahasiswa")->fetch_assoc();
                $jurusan_count = $conn_test->query("SELECT COUNT(*) as count FROM jurusan")->fetch_assoc();
                
                if ($users_count['count'] > 0) {
                    echo "<div class='test-success'>
                        ✅ Data Default Ada:<br>
                        - Users: " . $users_count['count'] . "<br>
                        - Mahasiswa: " . $mahasiswa_count['count'] . "<br>
                        - Jurusan: " . $jurusan_count['count'] . "
                    </div>";
                } else {
                    echo "<div class='test-warning'>
                        ⚠️ Database kosong - belum ada data default<br>
                        <strong>Solusi:</strong> Jalankan <code>setup.php</code> untuk import data
                    </div>";
                }
                
            } else {
                echo "<div class='test-error'>
                    ❌ GAGAL: Database kosong atau error<br>
                    <strong>Solusi:</strong> Jalankan <code>setup.php</code> untuk membuat tabel
                </div>";
            }
            
        } else {
            echo "<div class='test-error'>
                ❌ GAGAL: Tidak bisa memilih database<br>
                Error: " . $conn_test->error . "
            </div>";
        }
        
    } else {
        echo "<div class='test-error'>
            ❌ GAGAL: Database '<code>" . DB_NAME . "</code>' tidak ditemukan<br>
            <strong>Solusi:</strong> Buka <code><a href='setup.php'>setup.php</a></code> untuk membuat database
        </div>";
    }
    
    $conn_test->close();
}

echo "        <div class='btn-group'>
            <a href='setup.php'>⚙️ Setup Database</a>
            <a href='auth/login.php'>🔐 Ke Login</a>
        </div>
    </div>
</body>
</html>";
?>
