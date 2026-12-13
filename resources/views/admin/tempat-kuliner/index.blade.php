@extends('layouts.admin')

@section('title', 'Data Kuliner | Rasa Sunda')
@section('page-heading', 'Data Kuliner')

@section('content')

<style>
    .page-title {
        font-family: 'Playfair Display', Georgia, serif;
        color: #365E40;
        font-size: 30px;
        font-weight: 700;
    }

    .page-description {
        color: #82796D;
        font-size: 14px;
    }

    .data-card {
        background: #FFFFFF;
        border: 1px solid #EEE9DF;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .card-title {
        font-family: 'Playfair Display', Georgia, serif;
        color: #365E40;
        font-weight: 700;
        font-size: 21px;
    }

    .card-subtitle {
        color: #82796D;
        font-size: 13px;
    }

    .btn-add {
        background: #365E40;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        display: inline-block;
    }

    .btn-add:hover {
        background: #284A32;
        color: white;
    }

    .btn-pdf {
        background: #A94734;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        display: inline-block;
    }

    .btn-pdf:hover {
        background: #873828;
        color: white;
    }

    .kuliner-table {
        width: 100%;
        margin-top: 20px;
    }

    .kuliner-table thead th {
        background: #F1EBDD;
        color: #365E40;
        padding: 14px;
        font-size: 13px;
        white-space: nowrap;
    }

    .kuliner-table tbody td {
        padding: 13px;
        font-size: 13px;
        color: #51483D;
        vertical-align: middle;
    }

    .food-image {
        width: 85px;
        height: 65px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #EEE9DF;
    }

    .food-name {
        color: #365E40;
        font-weight: 700;
    }

    .btn-edit {
        background: #E9B65B;
        color: #493719;
    }

    .btn-delete {
        background: #A94734;
        color: white;
    }

    .btn-edit:hover {
        background: #D9A447;
        color: #493719;
    }

    .btn-delete:hover {
        background: #873828;
        color: white;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }

    .action-buttons .btn {
        font-size: 12px;
        padding: 7px 12px;
    }

    .dataTables_wrapper {
        font-size: 13px;
        color: #51483D;
    }

    .dataTables_wrapper input,
    .dataTables_wrapper select {
        border: 1px solid #E5DED1;
        border-radius: 5px;
        padding: 6px;
    }

    /* PAGINATION */

    .dataTables_wrapper .row:last-child {
        justify-content: center;
    }

    .dataTables_wrapper .row:last-child > div {
        flex: 0 0 100%;
        max-width: 100%;
        width: 100%;
        text-align: center !important;
    }

    .dataTables_wrapper .dataTables_info {
        float: none !important;
        width: 100%;
        text-align: center !important;
        padding-top: 15px !important;
        color: #82796D;
    }

    .dataTables_wrapper .dataTables_paginate {
        float: none !important;
        width: 100%;
        text-align: center !important;
        padding-top: 15px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #E5DED1 !important;
        background: #FFFFFF !important;
        color: #365E40 !important;
        border-radius: 6px !important;
        margin: 0 3px !important;
        padding: 8px 14px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #365E40 !important;
        color: #FFFFFF !important;
        border: 1px solid #365E40 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #E9E2D2 !important;
        color: #365E40 !important;
        border: 1px solid #E9E2D2 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        background: #F1F1F1 !important;
        color: #999999 !important;
    }

    @media(max-width: 768px) {
        .data-card {
            padding: 15px;
        }

        .page-title {
            font-size: 25px;
        }
    }
</style>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <div class="mb-4">
        <h2 class="page-title">Data Kuliner</h2>

        <p class="page-description">
            Kelola informasi makanan tradisional khas Jawa Barat
            yang ditampilkan pada website Rasa Sunda.
        </p>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CARD DATA -->
    <div class="data-card">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h4 class="card-title mb-1">
                    Daftar Kuliner Tradisional
                </h4>

                <p class="card-subtitle mb-0">
                    Informasi kuliner yang ditampilkan kepada pengunjung website.
                </p>
            </div>

            <!-- TOMBOL -->
            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ route('tempat-kuliner.pdf') }}"
                   class="btn-pdf">
                    Cetak / Unduh PDF
                </a>

                <a href="{{ route('tempat-kuliner.create') }}"
                   class="btn-add">
                    + Tambah Kuliner
                </a>

            </div>

        </div>

        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover kuliner-table"
                   id="tabelKuliner">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Kuliner</th>
                        <th>Asal / Alamat</th>
                        <th>Deskripsi Kuliner</th>
                        <th>Jam Operasional</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tempatKuliner as $index => $kuliner)

                        @php
                            $gambarPath = ltrim($kuliner->gambar ?? '', '/');

                            if (
                                $gambarPath &&
                                file_exists(storage_path('app/public/' . $gambarPath))
                            ) {
                                $gambarUrl = asset('storage/' . $gambarPath);

                            } elseif (
                                $gambarPath &&
                                file_exists(public_path($gambarPath))
                            ) {
                                $gambarUrl = asset($gambarPath);

                            } elseif (
                                $gambarPath &&
                                file_exists(public_path('images/' . basename($gambarPath)))
                            ) {
                                $gambarUrl = asset('images/' . basename($gambarPath));

                            } else {
                                $gambarUrl = null;
                            }
                        @endphp

                        <tr>

                            <!-- NOMOR -->
                            <td>{{ $index + 1 }}</td>

                            <!-- GAMBAR -->
                            <td>
                                @if($gambarUrl)
                                    <img
                                        src="{{ $gambarUrl }}"
                                        class="food-image"
                                        alt="{{ $kuliner->nama_tempat }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                                    >

                                    <span style="display:none;"
                                          class="text-muted">
                                        Gambar tidak tersedia
                                    </span>
                                @else
                                    <span class="text-muted">
                                        Belum ada gambar
                                    </span>
                                @endif
                            </td>

                            <!-- NAMA KULINER -->
                            <td>
                                <span class="food-name">
                                    {{ $kuliner->nama_tempat }}
                                </span>
                            </td>

                            <!-- ASAL / ALAMAT -->
                            <td>
                                {{ $kuliner->alamat }}
                            </td>

                            <!-- DESKRIPSI -->
                            <td>
                                {{ $kuliner->jenis_makanan }}
                            </td>

                            <!-- JAM OPERASIONAL -->
                            <td>
                                {{ $kuliner->jam_operasional }}
                            </td>

                            <!-- AKSI -->
                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('tempat-kuliner.edit', $kuliner->getKey()) }}"
                                       class="btn btn-edit btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('tempat-kuliner.destroy', $kuliner->getKey()) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kuliner ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-delete btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data kuliner.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- KEMBALI -->
    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}"
           class="text-decoration-none"
           style="color:#365E40; font-size:13px;">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

<!-- DATATABLES -->
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {

        $('#tabelKuliner').DataTable({

            pageLength: 10,

            lengthMenu: [10, 25, 50, 100],

            ordering: true,

            searching: true,

            paging: true,

            stateSave: false,

            language: {

                search: "Cari kuliner:",

                lengthMenu: "Tampilkan _MENU_ data",

                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data kuliner.",

                infoEmpty: "Belum ada data kuliner.",

                infoFiltered: "(difilter dari _MAX_ total data)",

                zeroRecords: "Kuliner tidak ditemukan.",

                emptyTable: "Belum ada data kuliner.",

                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }

            }

        });

    });
</script>

@endsection
