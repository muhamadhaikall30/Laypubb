<?php
require_once __DIR__ . '/vendor/autoload.php'; // Menggunakan Composer autoloader
require_once 'config.php'; // Menghubungkan ke database

// Ambil ID dari parameter URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die('Invalid ID');
}

// Query untuk menggabungkan semua tabel
$sql = "SELECT 'pendaftaran_kk' AS source_table, id, user_id, nik, nama, alamat FROM pendaftaran_kk WHERE id = ?
        UNION ALL
        SELECT 'pendaftaran_ktp' AS source_table, id, user_id, nik, nama, alamat FROM pendaftaran_ktp WHERE id = ?
        UNION ALL
        SELECT 'pendaftaran_akta' AS source_table, id, user_id, nik, nama, alamat FROM pendaftaran_akta WHERE id = ?
        UNION ALL
        SELECT 'pendaftaran_surat_pindah' AS source_table, id, user_id, nik, nama, alamat_lama FROM pendaftaran_surat_pindah WHERE id = ?";

// Eksekusi query dengan parameter
$stmt = $conn->prepare($sql);
$stmt->bind_param('iiii', $id, $id, $id, $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$data) {
    die('Data not found');
}

// Format nomor surat dan tanggal pendaftaran
$tanggal = new DateTime(); // Update this if you have a specific date from the data
$nomor_surat = sprintf("No. %s/%s/%d", $tanggal->format('Y'), $tanggal->format('m'), $id);
$tanggal_pendaftaran = $tanggal->format('d F Y'); // Format tanggal pendaftaran untuk ditampilkan

// Konfigurasi mPDF
$mpdf = new \Mpdf\Mpdf();

// Format surat pengantar
$html = '
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .container { width: 80%; margin: auto; }
        .header { display: flex; align-items: center; margin-bottom: 50px; }
        .header img { width: 30mm; height: 35mm; margin-right: 20px; }
        .header-content { 
            text-align: left; 
        }
        .header-content h2, .header-content p { margin: 0; padding: 0; }
        .line { border-top: 1px solid black; margin: 10px 0; }
        .footer { margin-top: 30px; text-align: center; }
        .footer p { margin: 0; }
        .signature { margin-top: 40px; text-align: right; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="assets/img/logoo1.svg" alt="Logo">
            <div class="header-content">
                <h2>Kecamatan Sukalarang</h2>
                <p>Alamat: JL. Raya Sukabumi-Cianjur No. 13, Sukabumi</p>
                <p>Telepon: 000000000</p>
            </div>
        </div>
        <div class="line"></div>
        <h3>Surat Pengantar Pendaftaran</h3>
        <p>' . htmlspecialchars($nomor_surat) . '</p>
        <p>Kepada Yth,</p>
        <p>Petugas Pendaftaran</p>
        <p>di Tempat</p>
        <p>Dengan hormat,</p>
        <p>Yang bertanda tangan di bawah ini:</p>
        <p><strong>NIK:</strong> ' . htmlspecialchars($data['nik']) . '</p>
        <p><strong>Nama:</strong> ' . htmlspecialchars($data['nama']) . '</p>
        <p><strong>Alamat:</strong> ' . htmlspecialchars($data['alamat']) . '</p>
        <p>Demikian surat pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
        <div class="signature">
            <p>Sukalarang, ' . htmlspecialchars($tanggal_pendaftaran) . '</p>
            <p>Kepala Kecamatan [Nama Kecamatan]</p>
            <p>[Nama Kepala Kecamatan]</p>
        </div>
        <div class="footer">
            <p>&copy; Kecamatan Sukalarang 2024</p>
            <p>Privacy Policy | Terms & Conditions</p>
        </div>
    </div>
</body>
</html>
';

// Menulis HTML ke PDF
$mpdf->WriteHTML($html);

// Output PDF ke browser
$mpdf->Output('Surat_Pengantar_Pendaftaran.pdf', \Mpdf\Output\Destination::INLINE);
exit;