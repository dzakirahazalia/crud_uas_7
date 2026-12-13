<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Rasa Sunda')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #FBF9F2;
            color: #33291D;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: #FFFFFF;
            border-right: 1px solid #EAE5D9;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 28px 15px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: #365E40;
            border-bottom: 1px solid #EAE5D9;
        }

        .sidebar-subtitle {
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            font-weight: 400;
            color: #9A8F7E;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .sidebar-menu {
            padding: 25px 16px;
            flex: 1;
        }

        .sidebar-label {
            font-size: 11px;
            color: #A69A88;
            font-weight: 600;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 15px;
        }

        .sidebar-menu a {
            display: block;
            color: #554A3D;
            text-decoration: none;
            padding: 13px 16px;
            margin-bottom: 8px;
            border-radius: 7px;
            font-size: 14px;
            transition: .3s;
        }

        .sidebar-menu a:hover {
            background: #F5F0E5;
            color: #365E40;
        }

        .sidebar-menu a.active {
            background: #F1EBDD;
            color: #365E40;
            font-weight: 600;
            border-left: 3px solid #365E40;
        }

        /* LOGOUT */
        .sidebar-logout {
            padding: 20px;
            border-top: 1px solid #EAE5D9;
        }

        .sidebar-logout button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 7px;
            background: #A94432;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: .3s;
        }

        .sidebar-logout button:hover {
            background: #873729;
        }

        /* MAIN CONTENT */
        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .admin-topbar {
            background: #FFFFFF;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #EAE5D9;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 600;
            color: #365E40;
        }

        .topbar-user {
            font-size: 13px;
            color: #766B5C;
        }

        /* CONTENT */
        .admin-content {
            padding: 35px;
            min-height: calc(100vh - 65px);
            background: #FBF9F2;
        }

        /* GENERAL CARD */
        .admin-card {
            background: #FFFFFF;
            border: 1px solid #EEE9DF;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(65, 50, 30, .04);
        }

        .admin-heading {
            font-family: 'Playfair Display', serif;
            color: #365E40;
            font-weight: 700;
        }

        /* BUTTON */
        .btn-admin {
            background: #365E40;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 17px;
            text-decoration: none;
            display: inline-block;
            transition: .3s;
        }

        .btn-admin:hover {
            background: #284A32;
            color: white;
        }

        .btn-terracotta {
            background: #BC6C25;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 17px;
        }

        .btn-terracotta:hover {
            background: #9D571C;
            color: white;
        }

        /* TABLE */
        .table thead th {
            background: #F5F0E5;
            color: #554A3D;
            font-size: 13px;
            white-space: nowrap;
        }

        .table tbody td {
            color: #554A3D;
            font-size: 13px;
        }

        /* ALERT */
        .alert {
            border-radius: 8px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px;
            }

            .admin-main {
                margin-left: 200px;
            }

            .admin-content {
                padding: 20px 15px;
            }

            .admin-topbar {
                padding: 18px 15px;
            }
        }

        @media (max-width: 480px) {
            .admin-sidebar {
                width: 160px;
            }

            .admin-main {
                margin-left: 160px;
            }

            .sidebar-brand {
                font-size: 19px;
            }

            .sidebar-menu a {
                font-size: 12px;
                padding: 11px 8px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-brand">
            Rasa Sunda
            <span class="sidebar-subtitle">ADMIN PANEL</span>
        </div>

        <div class="sidebar-menu">

            <div class="sidebar-label">
                MENU UTAMA
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('tempat-kuliner.index') }}"
               class="{{ request()->routeIs('tempat-kuliner.*') ? 'active' : '' }}">
                Data Tempat Kuliner
            </a>

            <!-- MENU KELOLA HALAMAN TENTANG -->
            <a href="{{ route('tentang.edit') }}"
               class="{{ request()->routeIs('tentang.*') ? 'active' : '' }}">
                Kelola Halaman Tentang
            </a>

        </div>

        <!-- LOGOUT -->
        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <!-- TOPBAR -->
        <header class="admin-topbar">

            <div class="topbar-title">
                @yield('page-heading', 'Dashboard')
            </div>

            <div class="topbar-user">
                Halo, Admin!
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="admin-content">

            @yield('content')

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
