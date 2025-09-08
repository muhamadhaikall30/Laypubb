<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan</title>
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
    }

    .navbar {
        background-color: rgba(0, 0, 0, 0.7);
        /* Semi-transparent navbar */
    }

    .container,
    .card,
    .card-body {
        background-color: rgba(0, 0, 0, 0.6);
        /* Semi-transparent container and cards */
        border-radius: 10px;
        padding: 20px;
    }

    .container h2,
    .card-title,
    .card-text,
    .navbar-brand,
    .nav-link,
    .card-title,
    .card-text {
        color: white;
        /* Ensure text is readable on dark background */
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
        /* Add text shadow for better readability */
    }

    .btn-primary {
        background-color: #007bff;
        /* Primary button color */
        border: none;
        /* Remove button border */
    }

    .btn-primary:hover {
        background-color: #0056b3;
        /* Darker blue on hover */
    }

    .jumbotron {
        background-color: rgba(0, 0, 0, 0.6);
        /* Semi-transparent background */
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
    }

    .jumbotron img {
        border-radius: 10px;
        margin-bottom: 20px;
    }

    a {
        color: #007bff;
        /* Link color */
    }

    a:hover {
        color: #0056b3;
        /* Darker link color on hover */
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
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

    <div class="container mt-5">
        <h2>Layanan</h2>
        <p>Di sini Anda dapat menemukan berbagai layanan yang kami tawarkan.</p>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Layanan KK</h5>
                        <p class="card-text">Layanan pembuatan Kartu Keluarga (KK).</p>
                        <a href="kkf.php" class="btn btn-primary">Akses Layanan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Layanan KTP</h5>
                        <p class="card-text">Layanan pembuatan Kartu Tanda Penduduk (KTP).</p>
                        <a href="ktpf.php" class="btn btn-primary">Akses Layanan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Layanan Akta</h5>
                        <p class="card-text">Layanan pembuatan Akta Kelahiran, Kematian, dll.</p>
                        <a href="login.php" class="btn btn-primary">Akses Layanan</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Layanan Surat Masuk</h5>
                        <p class="card-text">Layanan Pindah Alamat</p>
                        <a href="login.php" class="btn btn-primary">Akses Layanan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 right">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Layanan Surat Keluar</h5>
                        <p class="card-text">Layanan Pindah Keluar Alamat</p>
                        <a href="login.php" class="btn btn-primary">Akses Layanan</a>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <p>Jika Anda belum memiliki akun, silakan <a href="register.php">Register</a>.</p>
                <p>Sudah memiliki akun? <a href="login.php">Login</a>.</p>
            </div>
        </div>

        <!-- Bootstrap JS and jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>

</html>