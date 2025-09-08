<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['edit_id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $alamat_lama = $_POST['alamat_lama'];
    $alamat_baru = $_POST['alamat_baru'];
    $alasan_pindah = $_POST['alasan_pindah'];
    $tanggal_pindah = $_POST['tanggal_pindah'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    // Periksa apakah semua variabel diisi dengan benar
    if (!empty($id) && !empty($nama) && !empty($nik) && !empty($alamat_lama) && !empty($alamat_baru) && !empty($alasan_pindah) && !empty($tanggal_pindah) && !empty($tanggal_pendaftaran) && !empty($status)) {
        $sql = "UPDATE pendaftaran_surat_pindah SET nama=?, nik=?, alamat_lama=?, alamat_baru=?, alasan_pindah=?, tanggal_pindah=?, tanggal_pendaftaran=?, status=? WHERE id=?";
        $stmt = $conn->prepare($sql);

        // Perbaiki string bind_param dan jumlah variabel
        $stmt->bind_param("ssssssssi", $nama, $nik, $alamat_lama, $alamat_baru, $alasan_pindah, $tanggal_pindah, $tanggal_pendaftaran, $status, $id);

        if ($stmt->execute()) {
            header("Location: manage_surat_pindah.php");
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
