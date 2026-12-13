<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Rasa Sunda')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fffdf7;
            color: #332719;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            background-color: #fffdf7;
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: #386641;
        }

        .navbar-brand:hover {
            color: #bc6c25;
        }

        .nav-link {
            color: #332719;
            font-weight: 500;
            margin-left: 15px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #bc6c25;
        }

        .navbar-toggler {
            border-color: #386641;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.15rem rgba(56, 102, 65, 0.25);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-height: 70vh;
        }

        /* FOOTER */
        footer {
            background-color: #386641;
            color: white;
            padding: 35px 0;
            margin-top: auto;
        }

        footer h4 {
            font-family: 'Playfair Display', serif;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 15px;
            }

            .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                Rasa Sunda.
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav"
                    aria-controls="navbarNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about') }}">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/kuliner') }}">
                            Jelajahi Kuliner
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/login') }}">
                            Admin
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container text-center">

            <h4 class="fw-bold mb-3">
                Rasa Sunda
            </h4>

            <p class="mb-2">
                Mengenal kekayaan kuliner tradisional Jawa Barat.
            </p>

            <small>
                &copy; 2026 Rasa Sunda. All Rights Reserved.
            </small>

        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
