<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Koleksi Museum</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #94a3b8;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA KOLEKSI MUSEUM NUSANTARA</h2>
        <p>Program Studi Sistem Informasi S-1 | Universitas Pamulang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="11%">ID Koleksi</th>
                <th class="text-center" width="12%">Gambar</th>
                <th width="21%">Nama Koleksi</th>
                <th class="text-center" width="7%">Tahun</th>
                <th width="12%">Kategori</th>
                <th width="18%">Lokasi Penyimpanan</th>
                <th width="15%">Asal Koleksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($koleksi as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->id_koleksi }}</td>
                    <td class="text-center">
                        @if($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                            <img src="{{ public_path('storage/' . $item->gambar) }}" width="55" height="40">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->nama_koleksi }}</td>
                    <td class="text-center">{{ $item->tahun }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->lokasi_penyimpanan }}</td>
                    <td>{{ $item->asal_koleksi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data koleksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
