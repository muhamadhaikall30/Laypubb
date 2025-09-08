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
    <title>Daftar KTP</title>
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
            <div class="container-fluid px-4"></div>
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h4>Form Pendaftaran Kartu Tanda Penduduk (KTP)</h4>
                            </div>
                            <div class="card-body">
                                <form action="proses_daftar_ktp.php" method="POST">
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
                                        <label for="alamat" class="form-label">Alamat:</label>
                                        <textarea class="form-control" id="alamat" name="alamat" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir:</label>
                                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin:</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                id="laki_laki" value="Laki-laki" required>
                                            <label class="form-check-label" for="laki_laki">Laki-laki</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                id="perempuan" value="Perempuan" required>
                                            <label class="form-check-label" for="perempuan">Perempuan</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="agama" class="form-label">Agama:</label>
                                        <select class="form-select" id="agama" name="agama" required>
                                            <option value="Islam">Islam</option>
                                            <option value="Kristen">Kristen</option>
                                            <option value="Katolik">Katolik</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Buddha">Buddha</option>
                                            <option value="Konghucu">Konghucu</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                            <script
                                src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
                                integrity="sha384-42lA0muMu7Z8K+M1xVh4AHqN/iCzK5vdfMAw2JoYMtrAv81eflbSMOnj4yDm5E/i"
                                crossorigin="anonymous"></script>
                        </div>
                    </div>
</body>

</html>