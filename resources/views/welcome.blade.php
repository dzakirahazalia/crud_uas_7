<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Kuliner Indonesia</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fffaf3;
        }

        .navbar {
            background-color: #ffffff;
        }

        .navbar-brand {
            color: #a34d24;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(90deg, rgba(50,30,15,.85), rgba(50,30,15,.3)),
                        url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1600');
            background-size: cover;
            background-position: center;
            min-height: 450px;
            display: flex;
            align-items: center;
            color: white;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
        }

        .section-title {
            color: #a34d24;
            font-weight: bold;
        }

        .btn-kuliner {
            background-color: #a34d24;
            color: white;
        }

        .btn-kuliner:hover {
            background-color: #7d3719;
            color: white;
        }

        footer {
            background-color: #4a2818;
            color: white;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fs-4" href="/">
            Jelajah Kuliner
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kuliner">Tempat Kuliner</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/login">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="col-lg-7">
            <h1>Temukan Tempat Kuliner Favoritmu</h1>
            <p class="fs-5 mt-3">
                Jelajahi berbagai tempat kuliner menarik,
                temukan makanan favorit, dan nikmati pengalaman
                wisata kuliner yang menyenangkan.
            </p>
            <a href="#kuliner" class="btn btn-light btn-lg mt-3">
                Jelajahi Kuliner
            </a>
        </div>
    </div>
</section>

<!-- TENTANG -->
<section class="py-5" id="tentang">
    <div class="container text-center">
        <h2 class="section-title mb-3">Tentang Jelajah Kuliner</h2>
        <p class="text-secondary mx-auto" style="max-width: 750px;">
            Jelajah Kuliner merupakan website informasi yang
            membantu pengunjung menemukan berbagai tempat kuliner
            beserta alamat, jenis makanan, dan jam operasionalnya.
        </p>
    </div>
</section>

<!-- DAFTAR KULINER -->
<section class="py-5 bg-white" id="kuliner">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Tempat Kuliner</h2>
            <p class="text-secondary">
                Temukan berbagai tempat kuliner pilihan.
            </p>
        </div>

        <div class="text-center py-4">
            <p class="text-secondary">
                Informasi tempat kuliner akan ditampilkan di sini.
            </p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-4" id="kontak">
    <div class="container text-center">
        <h5>Jelajah Kuliner</h5>
        <p class="mb-1">Temukan informasi tempat kuliner favoritmu.</p>
        <small>&copy; 2026 Jelajah Kuliner. All Rights Reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
