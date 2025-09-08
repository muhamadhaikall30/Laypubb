<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['edit_id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $no_kk = $_POST['no_kk'];
    $alamat = $_POST['alamat'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    $sql = "UPDATE pendaftaran_kk SET nama=?, nik=?, no_kk=?, alamat=?, tanggal_pendaftaran=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $nama, $nik, $no_kk, $alamat, $tanggal_pendaftaran, $status, $id);

    if ($stmt->execute()) {
        header("Location: manage_kk.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}