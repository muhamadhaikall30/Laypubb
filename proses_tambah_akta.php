<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $tempat_lahir = $_POST['tempat_lahir']; // Hilangkan tanda @
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $nama_ayah = $_POST['nama_ayah'];
    $nama_ibu = $_POST['nama_ibu'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    // Pastikan bahwa kolom dan nilai sesuai
    $sql = "INSERT INTO pendaftaran_akta (nama, nik, tempat_lahir, tanggal_lahir, nama_ayah, nama_ibu, tanggal_pendaftaran, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Sesuaikan tipe data: s = string, i = integer, d = double, b = blob
    $stmt->bind_param("ssssssss", $nama, $nik, $tempat_lahir, $tanggal_lahir, $nama_ayah, $nama_ibu, $tanggal_pendaftaran, $status);

    if ($stmt->execute()) {
        header("Location: manage_akta.php");
        exit; // Pastikan tidak ada kode yang dieksekusi setelah header
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
