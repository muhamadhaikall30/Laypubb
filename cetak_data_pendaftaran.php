<?php
require_once __DIR__ . '/vendor/autoload.php'; // Include Composer autoload

// Import database configuration
require_once 'config.php';

// Create an instance of mPDF
$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4',
    'orientation' => 'P',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 20,
    'margin_bottom' => 20,
]);

// SQL query to fetch registration data
$sql = "
    SELECT id, nama, nik, alamat, tanggal_pendaftaran, 'KTP' as jenis_pendaftaran, status 
    FROM pendaftaran_ktp
    UNION ALL
    SELECT id, nama, nik, alamat, tanggal_pendaftaran, 'KK' as jenis_pendaftaran, status 
    FROM pendaftaran_kk
    UNION ALL
    SELECT id, nama, nik, alamat, tanggal_pendaftaran, 'Akta Kelahiran' as jenis_pendaftaran, status 
    FROM pendaftaran_akta
    UNION ALL
    SELECT id, nama, nik, alamat_lama, tanggal_pendaftaran, 'Surat Pindah Domisili' as jenis_pendaftaran, status 
    FROM pendaftaran_surat_pindah
";

// Execute the query
$result = $conn->query($sql);

// Check for query execution errors
if (!$result) {
    die("Query failed: " . $conn->error);
}

// Prepare HTML content
$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 150px;
            height: auto;
        }
        h1 {
            font-size: 24px;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="assets/img/Logoo1.svg" alt="Logo">
            <h1>Data Pendaftaran Pelayanan Publik</h1>
                <h2>KECAMATAN SUKALARANG</h2>
                <p>Jl. Raya Sukabumi-Cianjur No. 13, Sukabumi</p>
                <p>Telp: (0266) 123456 | Fax: (0266) 123456</p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Alamat</th>
                    <th>Tanggal Pendaftaran</th>
                    <th>Jenis Pendaftaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';

while ($row = $result->fetch_assoc()) {
    $html .= '
                <tr>
                    <td>' . htmlspecialchars($row['nama']) . '</td>
                    <td>' . htmlspecialchars($row['nik']) . '</td>
                    <td>' . htmlspecialchars($row['alamat']) . '</td>
                    <td>' . htmlspecialchars($row['tanggal_pendaftaran']) . '</td>
                    <td>' . htmlspecialchars($row['jenis_pendaftaran']) . '</td>
                    <td>' . htmlspecialchars($row['status']) . '</td>
                </tr>';
}

$html .= '
            </tbody>
        </table>
        <div class="footer">
            &copy; ' . date('Y') . ' Kecamatan Sukalarang.
        </div>
    </div>
</body>
</html>';

// Write HTML to mPDF
$mpdf->WriteHTML($html);

// Output PDF to browser
$mpdf->Output('data_pendaftaran_report.pdf', 'I');