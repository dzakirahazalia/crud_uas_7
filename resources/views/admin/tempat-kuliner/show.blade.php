@extends('layouts.app')

@section('title', 'Detail Kuliner | Rasa Sunda')

@section('content')

<style>
    .detail-admin-page {
        background: #fbf9f2;
        min-height: 75vh;
        padding: 55px 0;
    }

    .detail-admin-card {
        background: white;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .detail-admin-title {
        font-family: Georgia, serif;
        color: #365e40;
        font-weight: bold;
    }

    .detail-admin-image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 10px;
    }

    .info-title {
        color: #365e40;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .info-text {
        color: #756b5e;
        margin-bottom: 22px;
    }

    .btn-green {
        background: #365e40;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-green:hover {
        background: #284a32;
        color: white;
    }
</style>

<section class="detail-admin-page">
    <div class="container">

        <div class="detail-admin-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="detail-admin-title">
                    Detail Data Kuliner
                </h2>

                <a href="{{ route('tempat-kuliner.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            <div class="row g-4">

                <div class="col-lg-5">
                    <img
                        src="{{ asset('storage/' . $tempatKuliner->gambar) }}"
                        alt="{{ $tempatKuliner->nama_tempat }}"
                        class="detail-admin-image">
                </div>

                <div class="col-lg-7">

                    <h3 class="detail-admin-title mb-4">
                        {{ $tempatKuliner->nama_tempat }}
                    </h3>

                    <h6 class="info-title">Alamat</h6>
                    <p class="info-text">
                        {{ $tempatKuliner->alamat }}
                    </p>

                    <h6 class="info-title">Jenis Makanan</h6>
                    <p class="info-text">
                        {{ $tempatKuliner->jenis_makanan }}
                    </p>

                    <h6 class="info-title">Jam Operasional</h6>
                    <p class="info-text">
                        {{ $tempatKuliner->jam_operasional }}
                    </p>

                    <h6 class="info-title">Tanggal Ditambahkan</h6>
                    <p class="info-text">
                        {{ $tempatKuliner->created_at->format('d-m-Y H:i') }}
                    </p>

                    <a href="{{ route('tempat-kuliner.edit', $tempatKuliner->id_tempat) }}"
                       class="btn-green">
                        Edit Data
                    </a>

                    <form action="{{ route('tempat-kuliner.destroy', $tempatKuliner->id_tempat) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus data kuliner ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger ms-2">
                            Hapus Data
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection
