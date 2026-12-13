@extends('layouts.app')

@section('title', $tempatKuliner->nama_tempat . ' | Rasa Sunda')

@section('content')

<style>
    .detail-page {
        background: #fbf9f2;
        padding: 65px 0 85px;
        color: #33291d;
        min-height: 80vh;
    }

    .detail-label {
        color: #b86b24;
        letter-spacing: 4px;
        font-size: 12px;
        font-weight: bold;
    }

    .detail-title {
        font-family: Georgia, serif;
        color: #365e40;
        font-size: 48px;
        font-weight: bold;
    }

    .detail-image {
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 12px;
    }

    .detail-description {
        color: #756b5e;
        line-height: 1.9;
        font-size: 16px;
    }

    .detail-info {
        background: white;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .detail-info h5 {
        font-family: Georgia, serif;
        color: #365e40;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .detail-info p {
        color: #756b5e;
        margin-bottom: 22px;
    }

    .back-button {
        display: inline-block;
        background: #365e40;
        color: white;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 5px;
        margin-top: 15px;
    }

    .back-button:hover {
        background: #284a32;
        color: white;
    }
</style>

<section class="detail-page">

    <div class="container">

        <!-- JUDUL -->
        <div class="mb-5">

            <span class="detail-label">
                MENGENAL CITA RASA SUNDA
            </span>

            <h1 class="detail-title mt-3">
                {{ $tempatKuliner->nama_tempat }}
            </h1>

            <p class="detail-description">
                {{ $tempatKuliner->jenis_makanan }}
            </p>

        </div>

        <!-- FOTO DAN INFORMASI -->
        <div class="row g-5">

            <div class="col-lg-7">

                <img
                    src="{{ str_starts_with($tempatKuliner->gambar, 'images/')
                        ? asset($tempatKuliner->gambar)
                        : asset('storage/' . $tempatKuliner->gambar) }}"
                    alt="{{ $tempatKuliner->nama_tempat }}"
                    class="detail-image">

                <h2 class="detail-title mt-4"
                    style="font-size:30px;">

                    Mengenal {{ $tempatKuliner->nama_tempat }}

                </h2>

                <p class="detail-description mt-3">

                    {{ $tempatKuliner->jenis_makanan }}

                </p>

            </div>

            <!-- INFORMASI -->
            <div class="col-lg-5">

                <div class="detail-info">

                    <h3 class="detail-title mb-4"
                        style="font-size:27px;">

                        Informasi Kuliner

                    </h3>

                    <h5>Nama Kuliner</h5>

                    <p>
                        {{ $tempatKuliner->nama_tempat }}
                    </p>

                    <h5>Asal Daerah / Alamat</h5>

                    <p>
                        {{ $tempatKuliner->alamat }}
                    </p>

                    <h5>Jenis Makanan</h5>

                    <p>
                        {{ $tempatKuliner->jenis_makanan }}
                    </p>

                    <h5>Jam Operasional</h5>

                    <p>
                        {{ $tempatKuliner->jam_operasional }}
                    </p>

                    <a href="{{ route('kuliner') }}"
                       class="back-button">

                        ← Kembali ke Kuliner

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection