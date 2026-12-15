<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $koleksi->nama_koleksi }} - Detail Koleksi Museum Nusantara</title>
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .detail-img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            background-color: #e2e8f0;
        }
        .placeholder-art {
            height: 360px;
            background: linear-gradient(135deg, #cbd5e1 0%, #e2e8f0 100%);
            color: #475569;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="flex-grow-1 py-5">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public.koleksi') }}" class="text-decoration-none">Koleksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $koleksi->nama_koleksi }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-lg-6 bg-light d-flex align-items-center justify-content-center">
                        @if($koleksi->gambar)
                            <img src="{{ asset('storage/' . $koleksi->gambar) }}"
                                 alt="{{ $koleksi->nama_koleksi }}"
                                 class="detail-img h-100">
                        @else
                            <div class="placeholder-art w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                <i class="bi bi-image display-3 mb-2"></i>
                                <span class="fw-semibold">Tidak Ada Gambar</span>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-6 p-4 p-lg-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2">
                                    {{ $koleksi->kategori }}
                                </span>
                                <span class="badge bg-secondary-subtle text-dark px-3 py-2">
                                    {{ $koleksi->id_koleksi }}
                                </span>
                            </div>

                            <h2 class="fw-bold mb-4">{{ $koleksi->nama_koleksi }}</h2>

                            <table class="table table-borderless align-middle mb-4">
                                <tr class="border-bottom">
                                    <th class="text-muted py-3" width="42%">
                                        <i class="bi bi-upc-scan text-primary me-2"></i>ID Koleksi
                                    </th>
                                    <td class="fw-semibold py-3">{{ $koleksi->id_koleksi }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted py-3">
                                        <i class="bi bi-calendar-event text-warning me-2"></i>Tahun
                                    </th>
                                    <td class="py-3">{{ $koleksi->tahun }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted py-3">
                                        <i class="bi bi-tags text-info me-2"></i>Kategori
                                    </th>
                                    <td class="py-3">{{ $koleksi->kategori }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted py-3">
                                        <i class="bi bi-geo-alt text-danger me-2"></i>Asal Koleksi
                                    </th>
                                    <td class="py-3">{{ $koleksi->asal_koleksi }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted py-3">
                                        <i class="bi bi-building text-success me-2"></i>Lokasi Penyimpanan
                                    </th>
                                    <td class="py-3">{{ $koleksi->lokasi_penyimpanan }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                            <a href="{{ route('public.koleksi') }}" class="btn btn-dark fw-semibold px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Koleksi
                            </a>
                            <a href="{{ route('public.home') }}" class="btn btn-outline-secondary fw-semibold px-4">
                                Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>