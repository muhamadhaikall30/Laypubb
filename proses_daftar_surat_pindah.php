<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Debugging untuk memastikan data POST diterima
    if (empty($_POST)) {
        echo "<script>alert('Form tidak berhasil dikirimkan. Periksa koneksi atau kesalahan lain.'); window.location.href = 'daftar_surat_pindah.php';</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $alamat_lama = $_POST['alamat_lama'];
    $alamat_baru = $_POST['alamat_baru'];
    $alasan_pindah = $_POST['alasan_pindah'];
    $tanggal_pindah = $_POST['tanggal_pindah'];
    $tanggal_pendaftaran = isset($_POST['tanggal_pendaftaran']) ? $_POST['tanggal_pendaftaran'] : date('Y-m-d');

    // Query untuk menyimpan data ke dalam tabel pendaftaran_surat_pindah
    $sql = "INSERT INTO pendaftaran_surat_pindah (user_id, nama, nik, alamat_lama, alamat_baru, alasan_pindah, tanggal_pindah, tanggal_pendaftaran) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssss", $user_id, $nama, $nik, $alamat_lama, $alamat_baru, $alasan_pindah, $tanggal_pindah, $tanggal_pendaftaran);

    if ($stmt->execute()) {
        header("Location: daftar_surat_pindah.php?status=success");
    } else {
        header("Location: daftar_surat_pindah.php?status=error&message=" . urlencode($stmt->error));
    }

    $stmt->close();
    $conn->close();
}