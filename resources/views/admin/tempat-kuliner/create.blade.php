@extends('layouts.app')

@section('title', 'Tambah Kuliner | Rasa Sunda')

@section('content')

<style>
    .form-page {
        background: #fbf9f2;
        min-height: 75vh;
        padding: 55px 0;
    }

    .form-card {
        background: white;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .form-title {
        font-family: Georgia, serif;
        color: #365e40;
        font-weight: bold;
    }

    .btn-green {
        background: #365e40;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 6px;
    }

    .btn-green:hover {
        background: #284a32;
        color: white;
    }
</style>

<section class="form-page">
    <div class="container">

        <div class="form-card">

            <h2 class="form-title mb-2">
                Tambah Data Kuliner
            </h2>

            <p class="text-muted mb-4">
                Masukkan informasi kuliner tradisional Jawa Barat.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tempat-kuliner.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Kuliner</label>
                    <input type="text"
                           name="nama_tempat"
                           class="form-control"
                           value="{{ old('nama_tempat') }}"
                           placeholder="Contoh: Karedok"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat atau asal daerah"
                              required>{{ old('alamat') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Makanan</label>
                    <textarea name="jenis_makanan"
                              class="form-control"
                              rows="3"
                              placeholder="Deskripsi jenis makanan"
                              required>{{ old('jenis_makanan') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jam Operasional</label>
                    <input type="text"
                           name="jam_operasional"
                           class="form-control"
                           value="{{ old('jam_operasional') }}"
                           placeholder="Contoh: Tidak berlaku - makanan tradisional"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Gambar Kuliner</label>
                    <input type="file"
                           name="gambar"
                           id="gambar"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           required>

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    <!-- PREVIEW GAMBAR -->
                    <div class="mt-3">
                        <img id="preview-gambar"
                             src=""
                             alt="Preview Gambar"
                             style="display:none; width:250px; height:180px; object-fit:cover; border-radius:10px; border:1px solid #ddd;">

                        <p id="nama-file" class="text-muted mt-2"></p>
                    </div>
                </div>

                <button type="submit" class="btn-green">
                    Simpan Data
                </button>

                <a href="{{ route('tempat-kuliner.index') }}"
                   class="btn btn-secondary ms-2">
                    Batal
                </a>

            </form>

        </div>

    </div>
</section>

<script>
    document.getElementById('gambar').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const preview = document.getElementById('preview-gambar');
        const namaFile = document.getElementById('nama-file');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            namaFile.textContent = file.name;
        } else {
            preview.style.display = 'none';
            namaFile.textContent = '';
        }

    });
</script>

@endsection
