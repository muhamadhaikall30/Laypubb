<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $nama_ayah = $_POST['nama_ayah'];
    $nama_ibu = $_POST['nama_ibu'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    // Periksa apakah semua variabel diisi dengan benar
    if (!empty($id) && !empty($nama) && !empty($nik) && !empty($tempat_lahir) && !empty($tanggal_lahir) && !empty($nama_ayah) && !empty($nama_ibu) && !empty($tanggal_pendaftaran) && !empty($status)) {
        $sql = "UPDATE pendaftaran_akta SET nama=?, nik=?, tempat_lahir=?, tanggal_lahir=?, nama_ayah=?, nama_ibu=?, tanggal_pendaftaran=?, status=? WHERE id=?";
        $stmt = $conn->prepare($sql);

        // Perbaiki string bind_param dan jumlah variabel
        $stmt->bind_param("ssssssssi", $nama, $nik, $tempat_lahir, $tanggal_lahir, $nama_ayah, $nama_ibu, $tanggal_pendaftaran, $status, $id);

        if ($stmt->execute()) {
            header("Location: manage_akta.php");
            exit; // Pastikan untuk menghentikan eksekusi script setelah pengalihan
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Please fill in all required fields.";
    }

    $conn->close();
}
