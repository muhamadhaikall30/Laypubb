<?php
session_start(); // Memulai sesi

// Memeriksa apakah user telah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Mengimpor konfigurasi database
require_once 'config.php';

// Memeriksa apakah data dikirimkan melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id']; // Mendapatkan user_id dari sesi
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $no_kk = $_POST['no_kk'];
    $alamat = $_POST['alamat'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = 'Pending'; // Status awal adalah 'Pending'

    // Query untuk memasukkan data pendaftaran ke dalam tabel pendaftaran_kk
    $sql = "INSERT INTO pendaftaran_kk (user_id, nama, nik, no_kk, alamat, tanggal_pendaftaran, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $user_id, $nama, $nik, $no_kk, $alamat, $tanggal_pendaftaran, $status);

    // Memeriksa apakah query berhasil dijalankan
    if ($stmt->execute()) {
        echo "<script>alert('Pendaftaran berhasil!'); window.location.href = 'dashboard_user.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Menutup statement dan koneksi database
    $stmt->close();
    $conn->close();
}