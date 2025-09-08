<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari form
    $nama = trim($_POST['nama']);
    $nik = trim($_POST['nik']);
    $alamat = trim($_POST['alamat']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $tanggal_pendaftaran = $_POST['tanggal_pendaftaran'];
    $status = $_POST['status'];

    // Validasi input untuk memastikan tidak ada yang kosong
    if (empty($nama) || empty($nik) || empty($alamat) || empty($tanggal_lahir) || empty($jenis_kelamin) || empty($agama) || empty($tanggal_pendaftaran) || empty($status)) {
        die("Semua kolom harus diisi.");
    }

    // Memastikan koneksi berhasil
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Persiapan query SQL untuk menyimpan data
    $sql = "INSERT INTO pendaftaran_ktp (nama, nik, alamat, tanggal_lahir, jenis_kelamin, agama, tanggal_pendaftaran, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    // Menyiapkan statement
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error dalam mempersiapkan statement: " . $conn->error);
    }

    // Mengikat parameter ke statement
    $stmt->bind_param("ssssssss", $nama, $nik, $alamat, $tanggal_lahir, $jenis_kelamin, $agama, $tanggal_pendaftaran, $status);

    // Mengeksekusi statement
    if ($stmt->execute()) {
        // Redirect ke halaman manage_ktp.php setelah sukses
        header("Location: manage_ktp.php");
        exit(); // pastikan untuk mengakhiri script setelah redirect
    } else {
        echo "Error: " . $stmt->error; // Menampilkan error jika eksekusi gagal
    }

    // Menutup statement dan koneksi
    $stmt->close();
    $conn->close();
}