@extends('layouts.admin')

@section('title', 'Edit Halaman Tentang')

@section('page-heading', 'Kelola Halaman Tentang')

@section('content')

<div class="mb-4">
    <h2 class="admin-heading">Edit Halaman Tentang</h2>
    <p class="text-muted">
        Perbarui informasi yang ditampilkan pada halaman Tentang website Rasa Sunda.
    </p>
</div>

<div class="admin-card">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tentang.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- SUBJUDUL -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Subjudul
            </label>

            <input type="text"
                   name="subjudul"
                   class="form-control"
                   value="{{ old('subjudul', $tentang->subjudul) }}"
                   placeholder="Masukkan subjudul">
        </div>

        <!-- JUDUL -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Judul Halaman
            </label>

            <input type="text"
                   name="judul"
                   class="form-control"
                   value="{{ old('judul', $tentang->judul) }}"
                   placeholder="Masukkan judul halaman"
                   required>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="6"
                      placeholder="Masukkan deskripsi halaman"
                      required>{{ old('deskripsi', $tentang->deskripsi) }}</textarea>
        </div>

        <!-- GAMBAR -->
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Gambar Halaman Tentang
            </label>

            @if($tentang->gambar)
                <div class="mb-3">
                    <p class="text-muted mb-2">
                        Gambar saat ini:
                    </p>

                    <img src="{{ asset('storage/' . $tentang->gambar) }}"
                         alt="Gambar Tentang Rasa Sunda"
                         style="width: 220px; height: 150px; object-fit: cover; border-radius: 10px;">
                </div>
            @endif

            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.webp">

            <small class="text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                Kosongkan jika tidak ingin mengganti gambar.
            </small>
        </div>

        <hr>

        <!-- TOMBOL -->
        <div class="d-flex gap-2">

            <button type="submit" class="btn-admin">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
