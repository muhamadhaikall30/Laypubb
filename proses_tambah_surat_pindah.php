<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $alamat_lama = $_POST['alamat_lama']; // Hilangkan tanda @
    $alamat_baru = $_POST['alamat_baru'];
    $alasan_pindah = $_POST['alasan_pindah'];
    $tanggal_pindah = $_POST['tanggal_pindah'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    // Pastikan bahwa kolom dan nilai sesuai
    $sql = "INSERT INTO pendaftaran_surat_pindah (nama, nik, alamat_lama, alamat_baru, alasan_pindah, tanggal_pindah, tanggal_pendaftaran, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Sesuaikan tipe data: s = string, i = integer, d = double, b = blob
    $stmt->bind_param("ssssssss", $nama, $nik, $alamat_lama, $alamat_baru, $alasan_pindah, $tanggal_pindah, $tanggal_pendaftaran, $status);

    if ($stmt->execute()) {
        header("Location: manage_surat_pindah.php");
        exit; // Pastikan tidak ada kode yang dieksekusi setelah header
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
