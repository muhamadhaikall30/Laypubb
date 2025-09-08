<?php
require_once 'config.php';

// Ambil ID, user_id, dan source_table dari URL
$id = $_GET['id'] ?? null;
$user_id = $_GET['user_id'] ?? null;
$source_table = $_GET['source_table'] ?? null;

// Debugging: cek parameter yang diterima
echo "ID: $id<br>";
echo "User ID: $user_id<br>";
echo "Source Table: $source_table<br>";

// Validasi apakah parameter ID, user_id, dan source_table ada
if (!$id || !$user_id || !$source_table || !in_array($source_table, ['pendaftaran_kk', 'pendaftaran_ktp', 'pendaftaran_akta', 'pendaftaran_surat_pindah'])) {
    echo "<script>alert('Data tidak valid. ID atau User ID tidak ditemukan.'); window.location.href='manage_surat_pengantar.php';</script>";
    exit;
}

// Query DELETE untuk menghapus data
$sql = "DELETE FROM $source_table WHERE id = ? AND user_id = ?";
echo "SQL: $sql<br>";  // Debugging: tampilkan query SQL

$stmt = $conn->prepare($sql);

// Cek apakah query berhasil disiapkan
if ($stmt) {
    // Bind parameter untuk mencegah SQL injection
    $stmt->bind_param("ii", $id, $user_id);

    // Eksekusi statement
    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus'); window.location.href='manage_surat_pengantar.php';</script>";
    } else {
        // Debugging: tampilkan error jika gagal
        echo "Error executing query: " . $stmt->error;
        echo "<script>alert('Gagal menghapus data'); window.location.href='manage_surat_pengantar.php';</script>";
    }

    // Menutup statement
    $stmt->close();
} else {
    // Debugging: tampilkan error jika query gagal disiapkan
    echo "Error preparing query: " . $conn->error;
    echo "<script>alert('Kesalahan dalam query'); window.location.href='manage_surat_pengantar.php';</script>";
}

$conn->close();
