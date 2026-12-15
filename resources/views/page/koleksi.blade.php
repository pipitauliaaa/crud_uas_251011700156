<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi - Museum Nusantara</title>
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
        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #334155 60%, #475569 100%);
            color: #ffffff;
            padding: 3rem 0;
        }
        .collection-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .collection-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12) !important;
        }
        .collection-img {
            height: 210px;
            object-fit: cover;
            background-color: #e2e8f0;
        }
        .placeholder-art {
            height: 210px;
            background: linear-gradient(135deg, #cbd5e1 0%, #e2e8f0 100%);
            color: #475569;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="flex-grow-1">
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <h1 class="fw-bold mb-2">Katalog Koleksi Museum</h1>
                        <p class="lead text-light opacity-75 mb-0">
                            Cari dan jelajahi seluruh koleksi bersejarah yang tersimpan di Museum Nusantara.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                            {{ $totalKoleksi }} Koleksi &bull; {{ $totalKategori }} Kategori
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="container my-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('public.koleksi') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="search" class="form-label fw-semibold small text-muted">Cari Koleksi</label>
                            <input type="text" name="search" id="search" class="form-control"
                                   placeholder="Cari nama koleksi, ID, asal, atau lokasi..."
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="kategori" class="form-label fw-semibold small text-muted">Filter Kategori</label>
                            <select name="kategori" id="kategori" class="form-select">
                                <option value="Semua">Semua Kategori</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-dark fw-semibold">
                                <i class="bi bi-search me-1"></i> Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($koleksi->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-inbox display-3 text-muted"></i>
                    <h5 class="mt-3 fw-bold">Koleksi Tidak Ditemukan</h5>
                    <p class="text-muted mb-3">Belum ada data koleksi yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('public.koleksi') }}" class="btn btn-outline-dark btn-sm">Reset Filter</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($koleksi as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="card collection-card shadow-sm h-100">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}"
                                         class="card-img-top collection-img"
                                         alt="{{ $item->nama_koleksi }}">
                                @else
                                    <div class="placeholder-art d-flex flex-column align-items-center justify-content-center">
                                        <i class="bi bi-image fs-1 mb-1"></i>
                                        <span class="small fw-semibold">Tidak Ada Gambar</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary-subtle text-primary fw-semibold">
                                            {{ $item->kategori }}
                                        </span>
                                        <span class="badge bg-secondary-subtle text-dark">
                                            {{ $item->id_koleksi }}
                                        </span>
                                    </div>

                                    <h5 class="card-title fw-bold mb-3">{{ $item->nama_koleksi }}</h5>

                                    <ul class="list-unstyled small text-muted mb-4 flex-grow-1">
                                        <li class="mb-2">
                                            <i class="bi bi-calendar-event text-warning me-2"></i>
                                            <strong>Tahun:</strong> {{ $item->tahun }}
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-geo-alt text-danger me-2"></i>
                                            <strong>Asal:</strong> {{ $item->asal_koleksi }}
                                        </li>
                                        <li>
                                            <i class="bi bi-building text-success me-2"></i>
                                            <strong>Lokasi:</strong> {{ $item->lokasi_penyimpanan }}
                                        </li>
                                    </ul>

                                    <button type="button"
                                            class="btn btn-outline-dark btn-sm w-100 fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailModal{{ $item->id }}">
                                        <i class="bi bi-eye me-1"></i> Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detail Koleksi -->
                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 rounded-4 overflow-hidden">
                                    <div class="modal-header bg-dark text-white">
                                        <h5 class="modal-title fw-bold">{{ $item->nama_koleksi }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                                 class="img-fluid rounded-3 mb-3 w-100"
                                                 style="max-height: 260px; object-fit: cover;"
                                                 alt="{{ $item->nama_koleksi }}">
                                        @endif
                                        <table class="table table-sm table-borderless mb-0">
                                            <tr>
                                                <th class="text-muted" width="40%">ID Koleksi</th>
                                                <td class="fw-semibold">{{ $item->id_koleksi }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Nama Koleksi</th>
                                                <td class="fw-semibold">{{ $item->nama_koleksi }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Tahun</th>
                                                <td>{{ $item->tahun }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Kategori</th>
                                                <td><span class="badge bg-primary">{{ $item->kategori }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Asal Koleksi</th>
                                                <td>{{ $item->asal_koleksi }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Lokasi Penyimpanan</th>
                                                <td>{{ $item->lokasi_penyimpanan }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
