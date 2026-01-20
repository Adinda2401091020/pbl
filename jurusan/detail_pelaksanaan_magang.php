<?php
// ============================================================
// Fitur: Detail Surat Pelaksanaan (untuk Print)
// Deskripsi: Tampilan detail surat pelaksanaan magang official PNP
// ============================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

cek_login();

// Fitur: Ambil data pengajuan berdasarkan ID
$id_pengajuan = (int)($_GET['id'] ?? 0);

if (!$id_pengajuan) {
    echo "<p style='text-align: center; color: red;'>Data tidak ditemukan</p>";
    exit;
}

$stmt = $koneksi->prepare("
    SELECT pm.*, m.nama_lengkap, m.nim, m.no_telepon, m.alamat, j.nama_jurusan, j.kode_jurusan, p.nama_perusahaan, p.alamat as alamat_perusahaan, lo.posisi_magang
    FROM pengajuan_magang pm
    JOIN mahasiswa m ON pm.id_mahasiswa = m.id_mahasiswa
    JOIN jurusan j ON pm.id_jurusan = j.id_jurusan
    JOIN perusahaan p ON pm.id_perusahaan = p.id_perusahaan
    JOIN lowongan_magang lo ON pm.id_lowongan = lo.id_lowongan
    WHERE pm.id_pengajuan = ?
");
$stmt->bind_param("i", $id_pengajuan);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<p style='text-align: center; color: red;'>Data tidak ditemukan</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelaksanaan Magang - <?php echo htmlspecialchars($data['nama_lengkap']); ?></title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 20px;
            background: #f0f0f0;
            color: #000;
        }
        .paper {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm 25mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
            position: relative;
        }
        
        /* Official Header */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #000;
            padding-bottom: 5px;
            margin-bottom: 2px;
        }
        .kop-surat .logo {
            width: 80px;
            height: 80px;
            margin-right: 15px;
        }
        .kop-surat .header-text {
            text-align: center;
            flex-grow: 1;
        }
        .kop-surat .header-text h1 {
            margin: 0;
            font-size: 14pt;
            font-weight: normal;
        }
        .kop-surat .header-text h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }
        .kop-surat .header-text p {
            margin: 0;
            font-size: 10pt;
        }
        .double-line {
            border-top: 1px solid #000;
            margin-top: 2px;
            margin-bottom: 25px;
        }

        .title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 30px;
        }

        .surat-body {
            text-align: justify;
            font-size: 11pt;
            line-height: 1.5;
        }
        .surat-body p {
            margin-bottom: 15px;
        }

        .info-table {
            margin: 20px 40px;
            font-size: 11pt;
        }
        .info-table td {
            padding: 5px;
            vertical-align: top;
        }

        .signature-area {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }
        .signature-box {
            width: 300px;
            text-align: left;
        }
        .signature-space {
            height: 70px;
        }

        @media print {
            body { background: none; padding: 0; }
            .paper { box-shadow: none; margin: 0; width: 100%; padding: 0; }
            .btn-print { display: none; }
        }

        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #E67E22;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            z-index: 100;
        }
    </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">🖨️ Cetak Surat</button>

    <div class="paper">
        <div class="kop-surat">
            <div class="logo">
                <svg viewBox="0 0 100 100" width="80" height="80">
                    <circle cx="50" cy="50" r="48" fill="none" stroke="#000" stroke-width="2"/>
                    <text x="50" y="55" font-family="Arial" font-size="20" text-anchor="middle" font-weight="bold">PNP</text>
                </svg>
            </div>
            <div class="header-text">
                <h1>KEMENTERIAN PENDIDIKAN TINGGI, SAINS DAN TEKNOLOGI</h1>
                <h2>POLITEKNIK NEGERI PADANG</h2>
                <p>Kampus Politeknik Negeri Padang, Limau Manis, Padang 25163</p>
                <p>Telepon: (0751) 72590, Fax: (0751) 72576</p>
                <p>Laman: www.pnp.ac.id, Pos-el: pnp@pnp.ac.id</p>
            </div>
        </div>
        <div class="double-line"></div>

        <div class="title">SURAT PELAKSANAAN</div>

        <div class="surat-body">
            <p>Berdasarkan hasil seleksi dan konfirmasi dari pihak industri/perusahaan, maka dengan ini Politeknik Negeri Padang menugaskan mahasiswa di bawah ini untuk melaksanakan kegiatan Magang/PKL pada:</p>
            
            <table class="info-table">
                <tr>
                    <td width="150">Nama Perusahaan</td>
                    <td>:</td>
                    <td><strong><?php echo htmlspecialchars($data['nama_perusahaan']); ?></strong></td>
                </tr>
                <tr>
                    <td>Alamat Magang</td>
                    <td>:</td>
                    <td><?php echo htmlspecialchars($data['alamat_perusahaan'] ?: '-'); ?></td>
                </tr>
                <tr>
                    <td>Posisi Magang</td>
                    <td>:</td>
                    <td><?php echo htmlspecialchars($data['posisi_magang']); ?></td>
                </tr>
            </table>

            <p>Data Mahasiswa Pelaksana:</p>
            <table border="1" style="width: 100%; border-collapse: collapse; text-align: center; margin-bottom: 20px;">
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($data['nim']); ?></td>
                    <td><?php echo htmlspecialchars($data['nama_jurusan']); ?></td>
                </tr>
            </table>

            <p>Demikian surat pelaksanaan ini dibuat untuk dapat dipergunakan sebagaimana mestinya. Kepada mahasiswa yang bersangkutan agar dapat menjaga nama baik almamater selama kegiatan berlangsung.</p>
        </div>

        <div class="signature-area">
            <div class="signature-box">
                <p>Padang, <?php echo format_tanggal(date('Y-m-d')); ?></p>
                <p>Wakil Direktur Bidang Kerjasama,</p>
                <div class="signature-space"></div>
                <p><strong>Ir. Nasril, M.T.</strong></p>
                <p>NIP. 196412151990031002</p>
            </div>
        </div>
    </div>
</body>
</html>
