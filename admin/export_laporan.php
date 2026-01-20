<?php
// ============================================================
// Fitur: Export Laporan PKL (Admin)
// Deskripsi: Export laporan dalam format PDF dan Excel
// ============================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_role(['admin']);

// Fitur: Ambil format export
$format = isset($_GET['format']) ? bersihkan_input($_GET['format']) : 'pdf';
$status_filter = isset($_GET['status']) && !empty($_GET['status']) ? bersihkan_input($_GET['status']) : '';
$jurusan_filter = isset($_GET['jurusan']) && !empty($_GET['jurusan']) ? (int)$_GET['jurusan'] : 0;

// Fitur: Build WHERE clause
$where = "1=1";
if (!empty($status_filter)) {
    $where .= " AND pm.status = '$status_filter'";
}
if ($jurusan_filter > 0) {
    $where .= " AND pm.id_jurusan = $jurusan_filter";
}

// Fitur: Ambil data laporan
$result = $koneksi->query("
    SELECT pm.id_pengajuan, m.nama_lengkap, m.nim, j.nama_jurusan, p.nama_perusahaan, lo.posisi_magang, 
           pm.status, pm.tgl_ajukan
    FROM pengajuan_magang pm
    JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
    JOIN jurusan j ON pm.id_jurusan = j.id_jurusan
    JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
    JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
    WHERE $where
    ORDER BY pm.tgl_ajukan DESC
");

// Fitur: Ambil data statistik
$jurusan_result = $koneksi->query("
    SELECT j.nama_jurusan,
           COUNT(pm.id_pengajuan) as total,
           SUM(CASE WHEN pm.status = 'diterima' THEN 1 ELSE 0 END) as diterima,
           SUM(CASE WHEN pm.status = 'ditolak' THEN 1 ELSE 0 END) as ditolak
    FROM jurusan j
    LEFT JOIN pengajuan_magang pm ON j.id_jurusan = pm.id_jurusan
    GROUP BY j.id_jurusan, j.nama_jurusan
    ORDER BY total DESC
");

if ($format === 'excel') {
    // Fitur: Export ke Excel
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename=laporan_pkl_' . date('Y-m-d_H-i-s') . '.xls');
    
    echo "LAPORAN PKL - SIGMA PNP\n";
    echo "Tanggal Export: " . date('d-m-Y H:i:s') . "\n\n";
    
    echo "DETAIL PENGAJUAN\n";
    echo "No\tMahasiswa\tNIM\tJurusan\tPosisi\tPerusahaan\tStatus\tTanggal Ajukan\n";
    
    $no = 1;
    $result->data_seek(0);
    while ($row = $result->fetch_assoc()) {
        echo $no . "\t";
        echo htmlspecialchars($row['nama_lengkap']) . "\t";
        echo htmlspecialchars($row['nim']) . "\t";
        echo htmlspecialchars($row['nama_jurusan']) . "\t";
        echo htmlspecialchars($row['posisi_magang']) . "\t";
        echo htmlspecialchars($row['nama_perusahaan']) . "\t";
        echo format_status($row['status']) . "\t";
        echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)) . "\n";
        $no++;
    }
    
    echo "\n\nSTATISTIK PER JURUSAN\n";
    echo "Jurusan\tTotal\tDiterima\tDitolak\tPersentase Terima\n";
    
    $jurusan_result->data_seek(0);
    while ($row = $jurusan_result->fetch_assoc()) {
        $persentase = $row['total'] > 0 ? round(($row['diterima'] / $row['total']) * 100, 1) : 0;
        echo htmlspecialchars($row['nama_jurusan']) . "\t";
        echo $row['total'] . "\t";
        echo $row['diterima'] . "\t";
        echo $row['ditolak'] . "\t";
        echo $persentase . "%\n";
    }
    
} elseif ($format === 'pdf') {
    // Fitur: Export ke PDF (menggunakan TCPDF jika tersedia, atau HTML untuk print)
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename=laporan_pkl_' . date('Y-m-d_H-i-s') . '.pdf');
    
    // Fitur: Generate PDF menggunakan built-in PHP (simple implementation)
    // Untuk implementasi lebih baik, gunakan library seperti TCPDF atau mPDF
    
    // Fitur: Fallback ke format HTML yang bisa di-print ke PDF via browser
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan PKL</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                color: #333;
            }
            .header {
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 2px solid #E67E22;
                padding-bottom: 15px;
            }
            .header h1 {
                margin: 0;
                color: #E67E22;
            }
            .header p {
                margin: 5px 0;
                font-size: 12px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            th {
                background-color: #E67E22;
                color: white;
                padding: 10px;
                text-align: left;
                border: 1px solid #ddd;
                font-weight: bold;
            }
            td {
                padding: 8px 10px;
                border: 1px solid #ddd;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            .section-title {
                background-color: #f0f0f0;
                padding: 10px;
                margin-top: 20px;
                font-weight: bold;
                border-left: 4px solid #E67E22;
            }
            .footer {
                margin-top: 30px;
                font-size: 12px;
                text-align: center;
                color: #666;
                border-top: 1px solid #ddd;
                padding-top: 10px;
            }
            @media print {
                body { margin: 0; }
                .no-print { display: none; }
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>LAPORAN PKL - SIGMA PNP</h1>
            <p>Sistem Informasi Manajemen Magang Kampus</p>
            <p>Tanggal Export: <?php echo date('d-m-Y H:i:s'); ?></p>
        </div>
        
        <div class="section-title">DETAIL PENGAJUAN MAGANG</div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mahasiswa</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Posisi</th>
                    <th>Perusahaan</th>
                    <th>Status</th>
                    <th>Tanggal Ajukan</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $result->data_seek(0);
                while ($row = $result->fetch_assoc()): 
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['nim']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                        <td><?php echo htmlspecialchars($row['posisi_magang']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                        <td><?php echo format_status($row['status']); ?></td>
                        <td><?php echo format_tanggal(substr($row['tgl_ajukan'], 0, 10)); ?></td>
                    </tr>
                    <?php $no++; ?>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="section-title">STATISTIK PER JURUSAN</div>
        <table>
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <th>Total Pengajuan</th>
                    <th>Diterima</th>
                    <th>Ditolak</th>
                    <th>Persentase Terima</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $jurusan_result->data_seek(0);
                while ($row = $jurusan_result->fetch_assoc()): 
                    $persentase = $row['total'] > 0 ? round(($row['diterima'] / $row['total']) * 100, 1) : 0;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                        <td><?php echo $row['total']; ?></td>
                        <td><?php echo $row['diterima']; ?></td>
                        <td><?php echo $row['ditolak']; ?></td>
                        <td><?php echo $persentase; ?>%</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="footer">
            <p>© 2024 SIGMA PNP - Sistem Informasi Manajemen Magang Kampus</p>
            <p>Dokumen ini dihasilkan secara otomatis oleh sistem</p>
        </div>
        
        <script>
            // Auto-open print dialog untuk PDF
            window.print();
        </script>
    </body>
    </html>
    <?php
    exit;
}
?>
