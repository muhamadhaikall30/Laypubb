<?php
// Mulai sesi untuk mengakses data pengguna yang masuk
session_start();

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION["user_id"])) {
    // Redirect pengguna ke halaman login jika belum masuk
    header("Location: login.php");
    exit;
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
    <title>Dashboard User</title>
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
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..."
                    aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i
                        class="fas fa-search"></i></button>
            </div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!">Settings</a></li>
                    <li><a class="dropdown-item" href="#!">Activity Log</a></li>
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
                                <a class="nav-link" href="form_kk.php">KK</a>
                                <a class="nav-link" href="form_ktp.php">KTP</a>
                                <a class="nav-link" href="form_akta.php">Akta</a>
                                <a class="nav-link" href="form_pindah_domisili.php">Surat Pindah Domisili</a>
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
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Status Pendaftaran</h1>
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Nik</th>
                                            <th>Tanggal Pendaftaran</th>
                                            <th>Jenis Pendaftaran</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Ambil ID pengguna dari sesi
                                        $user_id = $_SESSION["user_id"];

                                        // Informasi koneksi ke database
                                        $servername = "localhost";
                                        $database = "db_laypubb";
                                        $username = "root";
                                        $password = "";

                                        // Membuat koneksi ke database
                                        $mysqli = new mysqli($servername, $username, $password, $database);

                                        // Memeriksa koneksi
                                        if ($mysqli->connect_error) {
                                            die("Koneksi gagal: " . $mysqli->connect_error);
                                        }

                                        // Query untuk mengambil data pendaftaran berdasarkan ID pengguna
                                        $sql = "SELECT id, nama, nik, tanggal_pendaftaran, 'KTP' as jenis_pendaftaran, status FROM pendaftaran_ktp WHERE user_id = $user_id
                                                UNION ALL
                                                SELECT id, nama, nik, tanggal_pendaftaran, 'KK' as jenis_pendaftaran, status FROM pendaftaran_kk WHERE user_id = $user_id
                                                UNION ALL
                                                SELECT id, nama, nik, tanggal_pendaftaran, 'Akta Kelahiran' as jenis_pendaftaran, status FROM pendaftaran_akta WHERE user_id = $user_id
                                                UNION ALL
                                                SELECT id, nama, nik, tanggal_pendaftaran, 'Surat Pindah Domisili' as jenis_pendaftaran, status FROM pendaftaran_surat_pindah WHERE user_id = $user_id";

                                        $result = $mysqli->query($sql);

                                        // Memeriksa apakah query berhasil dieksekusi
                                        if ($result) {
                                            // Memeriksa apakah ada setidaknya satu baris data yang diambil
                                            if ($result->num_rows > 0) {
                                                // Output data dari setiap baris
                                                while ($row = $result->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>" . $row['nama'] . "</td>";
                                                    echo "<td>" . $row['nik'] . "</td>";
                                                    echo "<td>" . $row['tanggal_pendaftaran'] . "</td>";
                                                    echo "<td>" . $row['jenis_pendaftaran'] . "</td>";
                                                    echo "<td>" . $row['status'] . "</td>";
                                                    // Tombol download dengan icon
                                                    echo "<td><a href='download.php?id=" . $row['id'] . "' class='btn btn-primary'><i class='fas fa-download'></i> Download</a></td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='6'>Error: " . $mysqli->error . "</td></tr>";
                                        }

                                        // Menutup koneksi
                                        $mysqli->close();
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

</html>