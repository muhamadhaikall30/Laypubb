<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-image: url('assets/img/homee.jpg');
        /* Path to your background image */
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        color: white;
        /* Optional: Change text color for better contrast */
        position: relative;
        height: 100vh;
        margin: 0;
    }

    .overlay {
        background-color: rgba(0, 0, 0, 0.5);
        /* Black with 50% opacity */
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 150%;
        z-index: 1;
        /* Place it behind the content */
    }

    .content {
        position: relative;
        z-index: 2;
        padding: 20px;
    }
    </style>
</head>

<body>
    <div class="overlay"></div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark content">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Pelayanan Publik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="layanan.php">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 content">
        <h2>Profile</h2>
        <!-- profile -->
        <section class="jumbotron text-center">
            <img src="assets/img/homee.jpg" class="img-thumbnail" alt="..." width="200">
            <h1 class="display-4">Kecamatan Sukalarang</h1>
            <p class="lead">Sukalarang adalah sebuah kecamatan di Kabupaten Sukabumi, Provinsi Jawa Barat, Indonesia.
            </p>
        </section>
        <!-- akhir profile -->

        <!-- about -->
        <section id="profile">
            <div class="container">
                <div class="row text-center mb-3">
                </div>
                <div class="row justify-content-center fs-5 text-center">
                    <div class="col-md-4">
                        <p>Visi</p>
                        <p>Membangun Sumber Daya Manusia yang Beriman, Berbudaya dan Berdaya Saing.
                            Meningkatkan Produktivitas dan Daya Saing Ekonomi Berbasis Agrobisnis, dan Pariwisata
                            Berkelanjutan.
                            Meningkatkan Konektivitas untuk Percepatan, Pertumbuhan Wilayah.
                            Meningkatkan Kualitas Pelayanan Publik yang Inovatif, Profesional dan Akuntabel.
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p>Misi</p>
                        <p>Terwujudnya Kabupaten Sukabumi yang Religius, Maju dan Inovatif menuju Masyarakat Sejahtera
                            Lahir Batin</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- akhir -->
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>