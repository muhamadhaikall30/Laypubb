<?php
require_once 'config.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Mengambil data dengan melacak asal tabel
    $sql = "SELECT id, user_id, nik, nama, alamat, 'pendaftaran_kk' AS source_table FROM pendaftaran_kk WHERE id = ?
            UNION
            SELECT id, user_id, nik, nama, alamat, 'pendaftaran_ktp' FROM pendaftaran_ktp WHERE id = ?
            UNION
            SELECT id, user_id, nik, nama, alamat, 'pendaftaran_akta' FROM pendaftaran_akta WHERE id = ?
            UNION
            SELECT id, user_id, nik, nama, alamat_lama, 'pendaftaran_surat_pindah' FROM pendaftaran_surat_pindah WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $id, $id, $id, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
}

// Proses pembaruan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $source_table = $data['source_table'];

    // Tentukan tabel asal untuk perintah UPDATE
    $update_sql = "UPDATE $source_table SET user_id=?, nik=?, nama=?, alamat=? WHERE id=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssi", $user_id, $nik, $nama, $alamat, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='manage_surat_pengantar.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat Pengantar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h2 class="mt-4">Edit Surat Pengantar</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="user_id" class="form-label">User ID</label>
                <input type="text" class="form-control" id="user_id" name="user_id"
                    value="<?= htmlspecialchars($data['user_id'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control" id="nik" name="nik"
                    value="<?= htmlspecialchars($data['nik'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama"
                    value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat"
                    value="<?= htmlspecialchars($data['alamat'] ?? '') ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="manage_surat_pengantar.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>

</html>