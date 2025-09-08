<?php
require_once __DIR__ . '/vendor/autoload.php'; // Pastikan path ke autoload.php sudah benar
require_once 'config.php'; // Pastikan koneksi database sudah terhubung dengan benar

// Query untuk mengambil data pendaftaran KK
$query = "SELECT * FROM pendaftaran_kk";
$result = $conn->query($query);

$html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Pendaftaran KK</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Data Pendaftaran KK</h1>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIK</th>
                <th>No KK</th>
                <th>Alamat</th>
                <th>Tanggal Pendaftaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>
            <td>' . htmlspecialchars($row['nama']) . '</td>
            <td>' . htmlspecialchars($row['nik']) . '</td>
            <td>' . htmlspecialchars($row['no_kk']) . '</td>
            <td>' . htmlspecialchars($row['alamat']) . '</td>
            <td>' . htmlspecialchars($row['tanggal_pendaftaran']) . '</td>
            <td>' . htmlspecialchars($row['status']) . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="6">Belum ada data pendaftaran KK.</td></tr>';
}

$html .= '
        </tbody>
    </table>
</body>
</html>';

// Menginstansiasi mPDF
$mpdf = new \Mpdf\Mpdf();

// Menulis HTML ke PDF
$mpdf->WriteHTML($html);

// Output file PDF ke browser
$mpdf->Output('laporan_pendaftaran_kk.pdf', 'I');
