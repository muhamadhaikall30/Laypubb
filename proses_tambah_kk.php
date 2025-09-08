<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $no_kk = $_POST['no_kk'];
    $alamat = $_POST['alamat'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    $sql = "INSERT INTO pendaftaran_kk (nama, nik, no_kk, alamat, tanggal_pendaftaran, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nama, $nik, $no_kk, $alamat, $tanggal_pendaftaran, $status);

    if ($stmt->execute()) {
        header("Location: manage_kk.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}