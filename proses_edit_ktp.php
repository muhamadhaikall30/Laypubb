<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil ID dan data lainnya dari form
    $id = $_POST['edit_id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    // Query SQL untuk memperbarui data pada tabel pendaftaran_ktp
    $sql = "UPDATE pendaftaran_ktp SET nama=?, nik=?, alamat=?, tanggal_lahir=?, jenis_kelamin=?, agama=?, tanggal_pendaftaran=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);

    // Bind parameter untuk query
    $stmt->bind_param("ssssssssi", $nama, $nik, $alamat, $tanggal_lahir, $jenis_kelamin, $agama, $tanggal_pendaftaran, $status, $id);

    // Mengeksekusi query dan mengarahkan setelah berhasil
    if ($stmt->execute()) {
        header("Location: manage_ktp.php");
        exit; // Pastikan untuk menghentikan eksekusi setelah pengalihan
    } else {
        echo "Error: " . $stmt->error;
    }

    // Menutup statement dan koneksi
    $stmt->close();
    $conn->close();
}