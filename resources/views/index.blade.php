@extends('layouts.app')

@section('title', 'Beranda | Rasa Sunda')

@section('content')

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center min-vh-75">

            <div class="col-lg-6 py-5">
                <span class="hero-label">
                    WARISAN RASA NUSANTARA
                </span>

                <h1>
                    Menjelajahi<br>
                    Kelezatan <span>Kuliner Sunda</span>
                </h1>

                <p class="hero-description">
                    Kenali kekayaan cita rasa Jawa Barat melalui
                    berbagai makanan tradisional yang penuh cerita,
                    budaya, dan kelezatan.
                </p>

                <a href="{{ url('/kuliner') }}" class="btn-hero">
                    Jelajahi Kuliner
                    <span>→</span>
                </a>
            </div>

            <div class="col-lg-6 py-4">
                <div class="hero-image">
                    <img src="{{ asset('images/nasi-liwet.jpg') }}"
                         alt="Hidangan nasi liwet khas Sunda">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- INTRODUCTION -->
<section class="introduction py-5">
    <div class="container text-center py-4">

        <span class="section-label">SELAMAT DATANG DI RASA SUNDA</span>

        <h2>Mengenal Lebih Dekat Kuliner Sunda</h2>

        <p class="intro-text">
            Kuliner Sunda merupakan bagian dari kekayaan budaya
            Jawa Barat yang dikenal dengan cita rasa khas,
            bahan-bahan alami, dan tradisi makan bersama.
            Melalui Rasa Sunda, mari mengenal berbagai hidangan
            khas yang menjadi kebanggaan masyarakat Sunda.
        </p>

    </div>
</section>

<!-- POPULAR FOOD -->
<section class="popular-food py-5">
    <div class="container">

        <div class="section-heading text-center mb-5">
            <span class="section-label">CITA RASA KHAS JAWA BARAT</span>
            <h2>Kuliner Favorit</h2>
            <p>Beberapa hidangan yang terkenal dari tanah Sunda.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="food-card">
                    <img src="{{ asset('images/nasi-timbel.jpg') }}"
                         alt="Nasi Timbel">
                    <div class="food-info">
                        <h4>Nasi Timbel</h4>
                        <p>
                            Nasi hangat yang dibungkus daun pisang
                            dan disajikan dengan lauk khas Sunda.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card">
                    <img src="{{ asset('images/karedok.jpg') }}"
                         alt="Karedok">
                    <div class="food-info">
                        <h4>Karedok</h4>
                        <p>
                            Hidangan sayuran mentah dengan
                            siraman bumbu kacang yang khas.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card">
                    <img src="{{ asset('images/soto-bandung.jpg') }}"
                         alt="Soto Bandung">
                    <div class="food-info">
                        <h4>Soto Bandung</h4>
                        <p>
                            Sajian sup khas Bandung dengan kuah
                            bening, daging sapi, dan lobak.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="{{ url('/kuliner') }}" class="btn-more">
                Lihat Semua Kuliner →
            </a>
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
    .hero {
        background: #f3f1e7;
        overflow: hidden;
    }

    .min-vh-75 {
        min-height: 570px;
    }

    .hero-label, .section-label {
        color: #bc6c25;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
    }

    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(38px, 5vw, 60px);
        font-weight: 700;
        line-height: 1.2;
        margin: 22px 0;
    }

    .hero h1 span {
        color: #386641;
    }

    .hero-description {
        color: #716b5e;
        line-height: 1.9;
        max-width: 480px;
        margin-bottom: 30px;
    }

    .hero-image img {
        width: 100%;
        height: 410px;
        object-fit: cover;
        border-radius: 180px 180px 15px 15px;
    }

    .btn-hero, .btn-more {
        display: inline-block;
        background: #386641;
        color: white;
        text-decoration: none;
        padding: 14px 25px;
        border-radius: 5px;
        font-weight: 600;
    }

    .btn-hero:hover, .btn-more:hover {
        background: #bc6c25;
        color: white;
    }

    .btn-hero span {
        margin-left: 15px;
    }

    .introduction {
        background: #fffdf7;
    }

    .introduction h2, .section-heading h2 {
        font-family: 'Playfair Display', serif;
        color: #386641;
        font-size: 36px;
        margin: 15px 0;
    }

    .intro-text {
        max-width: 750px;
        margin: 0 auto;
        line-height: 2;
        color: #716b5e;
    }

    .popular-food {
        background: #f3f1e7;
    }

    .section-heading p {
        color: #716b5e;
    }

    .food-card {
        background: white;
        border-radius: 10px;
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

    .food-info {
        padding: 22px;
    }

    .food-info h4 {
        color: #386641;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
    }

    .food-info p {
        color: #716b5e;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .hero-image img {
            height: 300px;
        }

        .introduction h2, .section-heading h2 {
            font-size: 28px;
        }
    }
</style>
@endpush
