@extends('layouts.app')

@section('title', 'Jelajahi Kuliner | Rasa Sunda')

@section('content')

<style>
    .kuliner-page {
        background: #fbf9f2;
        padding: 70px 0;
        min-height: 80vh;
    }

    .kuliner-heading {
        font-family: Georgia, serif;
        color: #365e40;
        font-size: 46px;
        font-weight: bold;
    }

    .kuliner-desc {
        color: #756b5e;
        line-height: 1.8;
    }

    .food-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 5px 20px rgba(0,0,0,.06);
        transition: .3s;
    }

    .food-card:hover {
        transform: translateY(-6px);
    }

    .food-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
    }

    .food-content {
        padding: 22px;
    }

    .food-content h4 {
        font-family: Georgia, serif;
        color: #365e40;
        font-weight: bold;
    }

    .food-content p {
        color: #756b5e;
        font-size: 14px;
        line-height: 1.7;
    }

    .food-button {
        display: inline-block;
        background: #365e40;
        color: white;
        padding: 10px 18px;
        border-radius: 5px;
        text-decoration: none;
    }

    .food-button:hover {
        background: #284a32;
        color: white;
    }
</style>

<section class="kuliner-page">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-uppercase"
                style="letter-spacing:4px;color:#b86b24;font-size:12px;font-weight:bold;">
                CITA RASA JAWA BARAT
            </span>

            <h1 class="kuliner-heading mt-3">
                Jelajahi Kuliner Sunda
            </h1>

            <p class="kuliner-desc mt-3">
                Temukan beragam makanan tradisional khas Jawa Barat
                dengan cita rasa dan keunikan masing-masing.
            </p>

        </div>

        <div class="row g-4">

            @forelse ($tempatKuliner as $kuliner)

                <div class="col-md-6 col-lg-3">

                    <div class="food-card">

                        <img
                            src="{{ str_starts_with($kuliner->gambar, 'images/')
                                ? asset($kuliner->gambar)
                                : asset('storage/' . $kuliner->gambar) }}"
                            alt="{{ $kuliner->nama_tempat }}">

                        <div class="food-content">

                            <h4>
                                {{ $kuliner->nama_tempat }}
                            </h4>

                            <p>
                                {{ $kuliner->jenis_makanan }}
                            </p>

                            <a
                                href="{{ route('detail', $kuliner->id_tempat) }}"
                                class="food-button">

                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <p>
                        Belum ada data kuliner yang tersedia.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-5">
            {{ $tempatKuliner->links('pagination::bootstrap-5') }}
        </div>

    </div>

</section>

@endsection