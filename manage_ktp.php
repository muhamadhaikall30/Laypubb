<?php
// Mengimpor konfigurasi database
require_once 'config.php';

// Query untuk mengambil data pendaftaran KTP
$query = "SELECT * FROM pendaftaran_ktp";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Data Pendaftaran KK</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="dashboard_admin.php">Dashboard Admin</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
            <i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
            </div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="dashboard_admin.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <div class="sb-sidenav-menu-heading">Interface</div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                            Pendaftaran
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne"
                            data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="manage_kk.php">KK</a>
                                <a class="nav-link" href="manage_ktp.php">KTP</a>
                                <a class="nav-link" href="manage_akta.php">Akta</a>
                                <a class="nav-link" href="manage_surat_pindah.php">Surat Pindah Domisili</a>
                            </nav>
                        </div>
                        <!-- Tambahkan bagian berikut untuk Surat Pengantar -->
                        <a class="nav-link" href="manage_surat_pengantar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                            Surat Pengantar
                        </a>
                        <a class="nav-link" href="tables.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                            Data Pendaftaran
                        </a>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Batas dashboard admin -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Data Pendaftaran KTP</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard_admin.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Pendaftaran KTP</li>
                    </ol>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Data Pendaftaran KTP
                        </div>
                        <div class="table-responsive-sm">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#inputdata">
                                Tambah
                            </button>
                            <table class="table table-bordered" id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Alamat</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Agama</th>
                                        <th>Tanggal Pendaftaran</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['nik']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['tanggal_lahir']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['jenis_kelamin']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['agama']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['tanggal_pendaftaran']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                                            echo "<td>";
                                            echo "<button type='button' class='btn btn-success btn-edit' data-id='" . $row['id'] . "' data-nama='" . $row['nama'] . "' data-nik='" . $row['nik'] . "' data-alamat='" . $row['alamat'] . "' data-tanggal_lahir='" . $row['tanggal_lahir'] . "' data-jenis_kelamin='" . $row['jenis_kelamin'] . "' data-agama='" . $row['agama'] . "' data-status='" . $row['status'] . "' data-bs-toggle='modal' data-bs-target='#edit'><i class='fas fa-edit'></i></button>";
                                            echo "<a href='delete_ktp.php?id=" . $row['id'] . "' class='btn btn-danger'><i class='fas fa-trash'></i></a>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8'>Belum ada data pendaftaran KTP.</td></tr>";
                                    }
                                    $conn->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Modal Tambah -->
                    <div class="modal fade" id="inputdata" tabindex="-1" aria-labelledby="inputdataLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="inputdataLabel">Tambah Data Pendaftaran KTP</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Form Tambah -->
                                    <form action="proses_tambah_ktp.php" method="POST">
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nik" class="form-label">NIK</label>
                                            <input type="text" class="form-control" id="nik" name="nik" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <input type="text" class="form-control" id="alamat" name="alamat" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                            <input type="date" class="form-control" id="tanggal_lahir"
                                                name="tanggal_lahir" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin"
                                                required>
                                                <option value="Laki-laki">Laki-laki</option>
                                                <option value="Perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="agama" class="form-label">Agama</label>
                                            <input type="text" class="form-control" id="agama" name="agama" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_pendaftaran" class="form-label">Tanggal
                                                Pendaftaran</label>
                                            <input type="date" class="form-control" id="tanggal_pendaftaran"
                                                name="tanggal_pendaftaran" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-control" id="status" name="status" required>
                                                <option value="Pending">Pending</option>
                                                <option value="Disetujui">Disetujui</option>
                                                <option value="Ditolak">Ditolak</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </form>
                                    <!-- End Form Tambah -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal Edit -->
                    <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="editLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editLabel">Edit Data Pendaftaran KTP</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Form Edit -->
                                    <form id="editForm" action="proses_edit_ktp.php" method="POST">
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nik" class="form-label">NIK</label>
                                            <input type="text" class="form-control" id="nik" name="nik" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="alamat" name="alamat"
                                                required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_lahir" class="form-label">Tanggal
                                                Lahir</label>
                                            <input type="date" class="form-control" id="tanggal_lahir"
                                                name="tanggal_lahir" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                            <input type="text" class="form-control" id="jenis_kelamin"
                                                name="jenis_kelamin" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="agama" class="form-label">Agama</label>
                                            <input type="text" class="form-control" id="agama" name="agama" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_pendaftaran" class="form-label">Tanggal
                                                Pendaftaran</label>
                                            <input type="date" class="form-control" id="tanggal_pendaftaran"
                                                name="tanggal_pendaftaran" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-control" id="status" name="status" required>
                                                <option value="Pending">Pending</option>
                                                <option value="Disetujui">Disetujui</option>
                                                <option value="Ditolak">Ditolak</option>
                                            </select>
                                        </div>
                                        <!-- Field untuk ID Data yang Akan Diedit -->
                                        <input type="hidden" id="edit_id" name="edit_id">
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </form>
                                    <!-- End Form Edit -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tambahkan file JavaScript Bootstrap -->
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
                        crossorigin="anonymous"></script>
                    <script src="js/scripts.js"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"
                        crossorigin="anonymous"></script>
                    <script src="assets/demo/chart-area-demo.js"></script>
                    <script src="assets/demo/chart-bar-demo.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
                        crossorigin="anonymous"></script>
                    <script src="js/datatables-simple-demo.js"></script>
                    <script src="https://kit.fontawesome.com/a076d05399.js"></script>

                    <script>
                    var namaInput = document.getElementById('nama');
                    var nikInput = document.getElementById('nik');
                    var alamatInput = document.getElementById('alamat');
                    var tanggalLahirInput = document.getElementById('tanggal_lahir');
                    var jenisKelaminInput = document.getElementById('jenis_kelamin');
                    var agamaInput = document.getElementById('agama');
                    var tanggalPendaftaranInput = document.getElementById('tanggal_pendaftaran');
                    var statusInput = document.getElementById('status');
                    var editForm = document.getElementById('editForm');

                    function isiNilai(nama, nik, alamat, tanggal_lahir, jenis_kelamin, agama, tanggal_pendaftaran,
                        status) {
                        namaInput.value = nama;
                        nikInput.value = nik;
                        alamatInput.value = alamat;
                        tanggalLahirInput.value = tanggal_lahir;
                        jenisKelaminInput.value = jenis_kelamin;
                        agamaInput.value = agama;
                        tanggalPendaftaranInput.value = tanggal_pendaftaran;
                        statusInput.value = status;
                    }

                    var editButtons = document.querySelectorAll('.btn-edit');

                    editButtons.forEach(function(button) {
                        button.addEventListener('click', function() {
                            var id = this.getAttribute('data-id');
                            var nama = this.getAttribute('data-nama');
                            var nik = this.getAttribute('data-nik');
                            var alamat = this.getAttribute('data-alamat');
                            var tanggal_lahir = this.getAttribute('data-tanggal_lahir');
                            var jenis_kelamin = this.getAttribute('data-jenis_kelamin');
                            var tanggal_pendaftaran = this.getAttribute('data-tanggal_pendaftaran');
                            var status = this.getAttribute('data-status');

                            isiNilai(nama, nik, alamat, tanggal_lahir, jenis_kelamin,
                                tanggal_pendaftaran, status);

                            editForm.querySelector('#edit_id').value = id;
                        });
                    });

                    document.getElementById('filter').addEventListener('change', function() {
                        var customDate = document.getElementById('custom-date');
                        if (this.value === 'custom') {
                            customDate.style.display = 'block';
                        } else {
                            customDate.style.display = 'none';
                        }
                    });
                    </script>

</body>

</html>