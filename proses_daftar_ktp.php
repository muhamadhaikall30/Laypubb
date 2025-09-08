<?php
session_start();

// Memeriksa apakah user telah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Mengimpor konfigurasi database
require_once 'config.php';

try {
    // Mendapatkan data dari form dan session
    $user_id = $_SESSION['user_id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $tanggal_pendaftaran = date('Y-m-d'); // Menggunakan tanggal pendaftaran saat ini

    // Query untuk memasukkan data pendaftaran ke dalam tabel pendaftaran_ktp
    $sql = "INSERT INTO pendaftaran_ktp (user_id, nama, nik, alamat, tanggal_lahir, jenis_kelamin, agama, tanggal_pendaftaran) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssss", $user_id, $nama, $nik, $alamat, $tanggal_lahir, $jenis_kelamin, $agama, $tanggal_pendaftaran);

    // Memeriksa apakah query berhasil dijalankan
    if ($stmt->execute()) {
        header("Location: dashboard_user.php?status=success");
    } else {
        throw new Exception("Gagal melakukan pendaftaran. Silakan coba lagi.");
    }
} catch (Exception $e) {
    // Mengarahkan ke dashboard_user dengan status error jika terjadi masalah
    header("Location: dashboard_user.php?status=error&message=" . urlencode($e->getMessage()));
} finally {
    // Menutup statement dan koneksi database
    $stmt->close();
    $conn->close();
}