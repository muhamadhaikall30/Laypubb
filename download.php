<?php
require_once __DIR__ . '/vendor/autoload.php'; // Menggunakan autoload dari Composer

// Ambil ID dari query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Informasi koneksi ke database
$servername = "localhost";
$database = "db_laypubb";
$username = "root";
$password = "";

// Membuat koneksi ke database
$mysqli = new mysqli($servername, $username, $password, $database);

// Memeriksa koneksi
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

// Query untuk mengambil data berdasarkan ID
$sql = "SELECT * FROM (
            SELECT id, nama, nik, tanggal_pendaftaran, 'KTP' as jenis_pendaftaran, status FROM pendaftaran_ktp
            UNION ALL
            SELECT id, nama, nik, tanggal_pendaftaran, 'KK' as jenis_pendaftaran, status FROM pendaftaran_kk
            UNION ALL
            SELECT id, nama, nik, tanggal_pendaftaran, 'Akta Kelahiran' as jenis_pendaftaran, status FROM pendaftaran_akta
            UNION ALL
            SELECT id, nama, nik, tanggal_pendaftaran, 'Surat Pindah Domisili' as jenis_pendaftaran, status FROM pendaftaran_surat_pindah
        ) as pendaftaran WHERE id = $id";

$result = $mysqli->query($sql);

// Memeriksa apakah query berhasil dieksekusi
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Inisialisasi mPDF
    $mpdf = new \Mpdf\Mpdf();

    // Menambahkan konten HTML ke PDF
    $html = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; font-size: 12pt; }
            .container { width: 100%; margin: auto; padding: 20px; }
            .header { text-align: center; position: relative; margin-bottom: 20px; }
            .header img { position: absolute; top: 0; left: 0; width: 100px; } /* Ubah ukuran logo di sini */
            .header h1 { margin: 0; font-size: 14pt; }
            .header h2 { margin: 0; font-size: 12pt; }
            .header p { margin: 5px 0; font-size: 10pt; }
            .details { margin: 20px 0; }
            .details table { width: 100%; border-collapse: collapse; }
            .details table, .details th, .details td { border: 1px solid #000; }
            .details th, .details td { padding: 8px; text-align: left; }
            .footer { text-align: center; margin-top: 40px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <img src='assets/img/logo2.png' alt='Logo'>
                <h1>PEMERINTAH KABUPATEN SUKABUMI</h1>
                <h2>KECAMATAN SUKALARANG</h2>
                <p>Jl. Raya Sukabumi-Cianjur No. 13, Sukabumi</p>
                <p>Telp: (0266) 123456 | Fax: (0266) 123456</p>
            </div>
            <div class='details'>
                <h3>Surat Bukti Pendaftaran Pelayanan Publik</h3>
                <table>
                    <tr><th>Nama</th><td>{$row['nama']}</td></tr>
                    <tr><th>NIK</th><td>{$row['nik']}</td></tr>
                    <tr><th>Tanggal Pendaftaran</th><td>{$row['tanggal_pendaftaran']}</td></tr>
                    <tr><th>Jenis Pendaftaran</th><td>{$row['jenis_pendaftaran']}</td></tr>
                    <tr><th>Status</th><td>{$row['status']}</td></tr>
                </table>
            </div>
            <div class='footer'>
                <p>Terima kasih telah melakukan pendaftaran.</p>
                <p>Sukabumi, " . date("d F Y") . "</p>
                <p>ttd.</p>
                
                <p>(Nama Pejabat)</p>
                <p>NIP. 123456789</p>
            </div>
        </div>
    </body>
    </html>";

    $mpdf->WriteHTML($html);
    $mpdf->Output('surat_bukti_pendaftaran.pdf', 'D'); // 'D' untuk mendownload
} else {
    echo "Data tidak ditemukan.";
}

// Menutup koneksi
$mysqli->close();
?>
