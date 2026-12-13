<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | Rasa Sunda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        .login-page {
            min-height: 100vh;

            background-image:
                linear-gradient(
                    rgba(25, 50, 31, 0.60),
                    rgba(25, 50, 31, 0.60)
                ),
                url("{{ asset('images/latar-belakang.jpg') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 35px 15px;
        }

        .login-card {
            background: #fff;
            width: 100%;
            max-width: 450px;
            padding: 45px 38px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,.2);
        }

        .login-logo {
            width: 85px;
            height: 85px;
            background: #f1f5ed;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #365e40;
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: bold;
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            color: #365e40;
            font-size: 30px;
            font-weight: bold;
            text-align: center;
        }

        .login-subtitle {
            color: #82796d;
            font-size: 13px;
            text-align: center;
            line-height: 1.8;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #33291d;
        }

        .form-control {
            height: 48px;
            border: 1px solid #dce4d9;
            border-radius: 7px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #365e40;
            box-shadow: 0 0 0 3px rgba(54,94,64,.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #758075;
            cursor: pointer;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: #365e40;
        }

        .password-toggle svg {
            width: 20px;
            height: 20px;
        }

        .login-button {
            width: 100%;
            height: 48px;
            background: #386641;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: 600;
            transition: .3s;
        }

        .login-button:hover {
            background: #284a32;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #386641;
            text-decoration: none;
            font-size: 13px;
            margin-top: 25px;
        }

        .back-link:hover {
            color: #bc6c25;
        }

        .login-footer {
            text-align: center;
            font-size: 11px;
            color: #999;
            margin-top: 30px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <!-- LOGO -->
        <div class="login-logo">
            RS
        </div>

        <!-- JUDUL -->
        <h2 class="login-title">
            Login Admin
        </h2>

        <p class="login-subtitle mb-4">
            Rasa Sunda<br>
            Silakan masuk untuk mengelola data kuliner.
        </p>

        <!-- PESAN ERROR -->
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <!-- USERNAME -->
            <div class="mb-3">

                <label class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required>

            </div>

            <!-- PASSWORD -->
            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password">

                        <!-- IKON MATA -->
                        <svg
                            id="eyeIcon"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>

                        </svg>

                    </button>

                </div>

            </div>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="login-button">
                Masuk sebagai Admin
            </button>

        </form>

        <!-- KEMBALI -->
        <a href="{{ route('home') }}" class="back-link">
            ← Kembali ke Halaman Utama
        </a>

        <!-- FOOTER -->
        <div class="login-footer">
            © 2026 Rasa Sunda. All Rights Reserved.
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const toggleButton = document.getElementById('togglePassword');

        if (password.type === 'password') {

            password.type = 'text';

            toggleButton.setAttribute('aria-label', 'Sembunyikan password');

            eyeIcon.innerHTML = `
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3 3.8"/>
                <path d="M6.6 6.6C3.6 8.4 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
            `;

        } else {

            password.type = 'password';

            toggleButton.setAttribute('aria-label', 'Tampilkan password');

            eyeIcon.innerHTML = `
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                <circle cx="12" cy="12" r="3"/>
            `;

        }
    }
</script>

</body>
</html>