@extends('layouts.admin')

@section('title', 'Dashboard Admin | Rasa Sunda')
@section('page-heading', 'Dashboard Admin')

@section('content')

<style>
    .dashboard-page {
        padding: 5px;
    }

    .welcome-section {
        margin-bottom: 30px;
    }

    .welcome-title {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 700;
        color: #365E40;
        margin-bottom: 10px;
    }

    .welcome-description {
        color: #82796D;
        font-size: 14px;
        line-height: 1.8;
    }

    /* STATISTIK */
    .stat-card {
        background: #FFFFFF;
        border: 1px solid #EEE9DF;
        border-radius: 12px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(65, 50, 30, .04);
    }

    .stat-label {
        color: #82796D;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .stat-number {
        color: #365E40;
        font-size: 32px;
        font-weight: 700;
        margin: 0;
    }

    .stat-icon {
        font-size: 23px;
        margin-bottom: 12px;
    }

    /* MENU PENGELOLAAN */
    .manage-card {
        background: #FFFFFF;
        border: 1px solid #EEE9DF;
        border-radius: 12px;
        padding: 28px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(65, 50, 30, .04);
        transition: .3s;
    }

    .manage-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(65, 50, 30, .07);
    }

    .manage-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #F1EBDD;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 18px;
    }

    .manage-title {
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 700;
        color: #365E40;
        margin-bottom: 12px;
    }

    .manage-description {
        color: #82796D;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .btn-manage {
        display: inline-block;
        background: #365E40;
        color: #FFFFFF;
        text-decoration: none;
        padding: 10px 17px;
        border-radius: 6px;
        font-size: 13px;
        transition: .3s;
    }

    .btn-manage:hover {
        background: #284A32;
        color: #FFFFFF;
    }

    @media(max-width: 576px) {
        .welcome-title {
            font-size: 25px;
        }

        .manage-card,
        .stat-card {
            padding: 20px;
        }
    }
</style>

<div class="dashboard-page">

    <!-- SAMBUTAN -->
    <div class="welcome-section">

        <h2 class="welcome-title">
            Selamat Datang, Admin!
        </h2>

        <p class="welcome-description">
            Kelola informasi kuliner tradisional khas Jawa Barat
            melalui halaman administrasi Rasa Sunda.
        </p>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    🍲
                </div>

                <p class="stat-label">
                    Total Tempat Kuliner
                </p>

                <h3 class="stat-number">
                    {{ $totalTempatKuliner ?? 0 }}
                </h3>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    <span>🟢</span>
                </div>

                <p class="stat-label">
                    Status Administrasi
                </p>

                <h3 class="stat-number" style="font-size: 23px;">
                    Aktif
                </h3>

            </div>

        </div>

    </div>

    <!-- MENU PENGELOLAAN -->
    <div class="mb-3">

        <h4 class="manage-title">
            Menu Pengelolaan
        </h4>

        <p class="welcome-description">
            Pilih halaman yang ingin dikelola.
        </p>

    </div>

    <div class="row g-4">

        <!-- DATA KULINER -->
        <div class="col-md-6">

            <div class="manage-card">

                <div class="manage-icon">
                    🍜
                </div>

                <h4 class="manage-title">
                    Data Tempat Kuliner
                </h4>

                <p class="manage-description">
                    Tambah, lihat, edit, dan hapus informasi
                    tempat kuliner tradisional khas Jawa Barat.
                </p>

                <a href="{{ route('tempat-kuliner.index') }}"
                   class="btn-manage">
                    Kelola Data Kuliner →
                </a>

            </div>

        </div>

        <!-- HALAMAN TENTANG -->
        <div class="col-md-6">

            <div class="manage-card">

                <div class="manage-icon">
                    📖
                </div>

                <h4 class="manage-title">
                    Halaman Tentang
                </h4>

                <p class="manage-description">
                    Perbarui judul, deskripsi, subjudul,
                    dan gambar pada halaman Tentang website.
                </p>

                <a href="{{ route('tentang.edit') }}"
                   class="btn-manage">
                    Kelola Halaman Tentang →
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
