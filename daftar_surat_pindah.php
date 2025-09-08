<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$user_id = $_SESSION['user_id'];

// Ambil data username dari database
$query = mysqli_query($conn, "SELECT username FROM users WHERE id = '$user_id'");
if (!$query) {
    die("Query error: " . mysqli_error($conn));
}

$data_user = mysqli_fetch_assoc($query);
$nama = $data_user['username'] ?? '';
$query_nik = "
    (SELECT nik FROM pendaftaran_kk WHERE user_id = $user_id AND nik != '' ORDER BY id DESC LIMIT 1)
    UNION
    (SELECT nik FROM pendaftaran_ktp WHERE user_id = $user_id AND nik != '' ORDER BY id DESC LIMIT 1)
    UNION
    (SELECT nik FROM pendaftaran_akta WHERE user_id = $user_id AND nik != '' ORDER BY id DESC LIMIT 1)
    UNION
    (SELECT nik FROM pendaftaran_surat_pindah WHERE user_id = $user_id AND nik != '' ORDER BY id DESC LIMIT 1)
    LIMIT 1
";

$result_nik = mysqli_query($conn, $query_nik);

$nik = '';
$is_readonly = '';

if ($result_nik && mysqli_num_rows($result_nik) > 0) {
    $data_nik = mysqli_fetch_assoc($result_nik);
    $nik = $data_nik['nik'];
    $is_readonly = 'readonly';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Daftar Surat Pindah Domisili</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="dashboard_user.php">Dashboard User</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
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
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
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
                        <a class="nav-link" href="dashboard_user.php">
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
                                <a class="nav-link" href="daftar_kk.php">KK</a>
                                <a class="nav-link" href="daftar_ktp.php">KTP</a>
                                <a class="nav-link" href="daftar_akta.php">Akta</a>
                                <a class="nav-link" href="daftar_surat_pindah.php">Surat Pindah Domisili</a>
                            </nav>
                        </div>
                        <a class="nav-link" href="cek_status_pendaftaran.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-check-circle"></i></div>
                            Cek Status Pendaftaran
                        </a>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <div class="container-fluid px-4">
                <h1 class="mt-4">Form Pendaftaran Surat Pindah Domisili</h1>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h4>Form Pendaftaran Surat Pindah Domisili</h4>
                            </div>
                            <div class="card-body">
                                <form action="proses_daftar_surat_pindah.php" method="POST">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            value="<?= htmlspecialchars($nama); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nik" class="form-label">NIK</label>
                                        <input type="text" class="form-control" id="nik" name="nik"
                                            value="<?php echo htmlspecialchars($nik); ?>" <?php echo $is_readonly; ?>
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="alamat_lama" class="form-label">Alamat Asal</label>
                                        <textarea class="form-control" id="alamat_lama" name="alamat_lama"
                                            required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="alamat_baru" class="form-label">Alamat Baru</label>
                                        <textarea class="form-control" id="alamat_baru" name="alamat_baru"
                                            required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="alasan_pindah" class="form-label">Alasan Pindah</label>
                                        <textarea class="form-control" id="alasan_pindah" name="alasan_pindah"
                                            required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal_pindah" class="form-label">Tanggal Pindah</label>
                                        <input type="date" class="form-control" id="tanggal_pindah"
                                            name="tanggal_pindah" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal_pendaftaran" class="form-label">Tanggal Pendaftaran</label>
                                        <input type="date" class="form-control" id="tanggal_pendaftaran"
                                            name="tanggal_pendaftaran" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Daftar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Tambahkan file JavaScript Bootstrap -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        </div>
    </div>
    </div>
</body>

</html>