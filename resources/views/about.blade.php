@extends('layouts.app')

@section('title', 'Tentang | Rasa Sunda')

@section('content')

<style>
    .about-page {
        background: #fbf9f2;
        color: #33291d;
    }

    .about-hero {
        padding: 85px 0;
        background: #f2efe4;
    }

    .about-hero img {
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 180px 180px 15px 15px;
    }

    .about-label {
        color: #b86b24;
        letter-spacing: 4px;
        font-size: 12px;
        font-weight: bold;
    }

    .about-title {
        font-family: Georgia, serif;
        font-size: 48px;
        line-height: 1.2;
        color: #365e40;
        font-weight: bold;
    }

    .about-section {
        padding: 75px 0;
    }

    .about-section img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 12px;
    }

    .about-heading {
        font-family: Georgia, serif;
        color: #365e40;
        font-size: 35px;
        font-weight: bold;
    }

    .about-text {
        color: #756b5e;
        line-height: 1.9;
        font-size: 16px;
    }

    .about-values {
        background: #365e40;
        color: white;
        padding: 65px 0;
    }

    .value-item {
        padding: 20px;
    }

    .value-item h4 {
        font-family: Georgia, serif;
        margin-bottom: 15px;
    }
</style>

<div class="about-page">

    <!-- HERO TENTANG -->
    <section class="about-hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <span class="about-label">
                        MENGENAL WARISAN KULINER
                    </span>

                    <h1 class="about-title mt-4">
                        Cerita di Balik
                        Kelezatan Kuliner Sunda
                    </h1>

                    <p class="about-text mt-4">
                        Rasa Sunda merupakan platform informasi
                        yang memperkenalkan kekayaan kuliner
                        tradisional Jawa Barat. Melalui website
                        ini, pengunjung dapat mengenal berbagai
                        makanan khas Sunda, mulai dari sejarah,
                        cita rasa, hingga keunikan setiap hidangan.
                    </p>
                </div>

                <div class="col-lg-6">
                    <img src="{{ asset('images/karedok.jpg') }}"
                         alt="Karedok makanan khas Sunda">
                </div>

            </div>
        </div>
    </section>

    <!-- CERITA KULINER -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <img src="{{ asset('images/nasi-timbel.jpg') }}"
                         alt="Nasi timbel khas Sunda">
                </div>

                <div class="col-lg-6">
                    <span class="about-label">
                        KEKAYAAN BUDAYA
                    </span>

                    <h2 class="about-heading mt-3">
                        Kuliner sebagai Warisan Budaya
                    </h2>

                    <p class="about-text mt-3">
                        Kuliner Sunda memiliki keunikan tersendiri
                        melalui penggunaan bahan-bahan segar,
                        aneka sayuran, sambal, dan berbagai
                        olahan tradisional.
                    </p>

                    <p class="about-text">
                        Setiap hidangan memiliki karakteristik
                        dan cerita yang menjadi bagian dari
                        kekayaan budaya masyarakat Jawa Barat.
                        Oleh karena itu, kuliner tidak hanya
                        dikenal sebagai makanan, tetapi juga
                        sebagai bagian dari identitas budaya.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- TUJUAN WEBSITE -->
    <section class="about-values">
        <div class="container text-center">

            <span class="about-label text-warning">
                TENTANG RASA SUNDA
            </span>

            <h2 class="mt-3 mb-5"
                style="font-family: Georgia, serif;">
                Mengenal, Menjaga, dan Memperkenalkan
            </h2>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="value-item">
                        <h4>Mengenal</h4>
                        <p>
                            Memberikan informasi mengenai
                            berbagai makanan tradisional
                            khas Jawa Barat.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="value-item">
                        <h4>Melestarikan</h4>
                        <p>
                            Memperkenalkan kekayaan kuliner
                            tradisional agar tetap dikenal
                            oleh generasi berikutnya.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="value-item">
                        <h4>Mengeksplorasi</h4>
                        <p>
                            Mengajak pengunjung menjelajahi
                            beragam cita rasa dan keunikan
                            kuliner Jawa Barat.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

@endsection
