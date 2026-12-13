<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Tempat Kuliner - Rasa Sunda</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333333;
            font-size: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #365e40;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #365e40;
            font-size: 24px;
            margin: 0 0 7px;
        }

        .header p {
            color: #777777;
            margin: 0;
            font-size: 11px;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.8;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #999999;
            padding: 9px 7px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #f1ebdd;
            color: #365e40;
            font-weight: bold;
        }

        td.alamat,
        td.jenis {
            text-align: left;
        }

        .food-image {
            width: 65px;
            height: 50px;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #cccccc;
            text-align: center;
            color: #888888;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h1>RASA SUNDA</h1>

        <p>
            Laporan Data Tempat Kuliner Tradisional Khas Jawa Barat
        </p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <div class="info">

        <strong>Tanggal Cetak:</strong>
        {{ date('d-m-Y') }}

        <br>

        <strong>Total Data:</strong>
        {{ $tempatKuliner->count() }} Tempat Kuliner

    </div>

    <!-- TABEL DATA -->
    <table>

        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="10%">ID Tempat</th>
                <th width="12%">Gambar</th>
                <th width="18%">Nama Tempat</th>
                <th width="20%">Alamat</th>
                <th width="20%">Jenis Makanan</th>
                <th width="15%">Jam Operasional</th>
            </tr>
        </thead>

        <tbody>

            @forelse($tempatKuliner as $index => $kuliner)

                <tr>

                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $kuliner->id_tempat ?? $kuliner->id }}
                    </td>

                    <td>
                        @php
                            $gambarPath = null;

                            if ($kuliner->gambar) {
                                $gambarPath = public_path(
                                    'storage/' . $kuliner->gambar
                                );

                                if (!file_exists($gambarPath)) {
                                    $gambarPath = public_path(
                                        $kuliner->gambar
                                    );
                                }

                                if (!file_exists($gambarPath)) {
                                    $gambarPath = public_path(
                                        'images/' . basename($kuliner->gambar)
                                    );
                                }
                            }
                        @endphp

                        @if($gambarPath && file_exists($gambarPath))

                            <img
                                src="{{ $gambarPath }}"
                                class="food-image"
                            >

                        @else

                            -

                        @endif
                    </td>

                    <td>
                        {{ $kuliner->nama_tempat }}
                    </td>

                    <td class="alamat">
                        {{ $kuliner->alamat }}
                    </td>

                    <td class="jenis">
                        {{ $kuliner->jenis_makanan }}
                    </td>

                    <td>
                        {{ $kuliner->jam_operasional }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data tempat kuliner.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <!-- FOOTER -->
    <div class="footer">
        Rasa Sunda - Sistem Informasi Kuliner Jawa Barat
    </div>

</body>
</html>
