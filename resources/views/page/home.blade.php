<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Museum Nusantara</title>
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
            padding: 4rem 0;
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
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill fw-semibold">
                            <i class="bi bi-archive me-1"></i> Museum Nusantara
                        </span>
                        <h1 class="display-5 fw-bold mb-3">Jelajahi Warisan &amp; Koleksi Bersejarah</h1>
                        <p class="lead text-light opacity-75 mb-4">
                            Temukan informasi lengkap mengenai artefak, benda pusaka, keramik kuno, dan koleksi budaya Nusantara yang tersimpan rapi di Museum Nusantara.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('public.koleksi') }}" class="btn btn-warning fw-semibold px-4 py-2">
                                <i class="bi bi-collection me-1"></i> Lihat Semua Koleksi
                            </a>
                            <a href="{{ route('public.about') }}" class="btn btn-outline-light fw-semibold px-4 py-2">
                                Tentang Museum
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="row g-3 text-center">
                            <div class="col-6">
                                <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-light border-opacity-25">
                                    <div class="fs-2 fw-bold text-warning">{{ $totalKoleksi }}</div>
                                    <div class="small text-light">Total Koleksi</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-light border-opacity-25">
                                    <div class="fs-2 fw-bold text-warning">{{ $totalKategori }}</div>
                                    <div class="small text-light">Kategori</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container my-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Koleksi Terbaru</h3>
                    <p class="text-muted mb-0">Beberapa artefak pilihan yang baru didokumentasikan</p>
                </div>
                <a href="{{ route('public.koleksi') }}" class="btn btn-outline-dark btn-sm fw-semibold">
                    Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if($koleksiUnggulan->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <p class="text-muted mt-2 mb-0">Belum ada data koleksi yang tersedia.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($koleksiUnggulan as $item)
                        <div class="col-md-4">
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
                                        <span class="badge bg-primary-subtle text-primary fw-semibold">{{ $item->kategori }}</span>
                                        <span class="badge bg-secondary-subtle text-dark">{{ $item->id_koleksi }}</span>
                                    </div>
                                    <h5 class="card-title fw-bold mb-2">{{ $item->nama_koleksi }}</h5>
                                    <p class="small text-muted mb-0">
                                        <i class="bi bi-calendar-event text-warning me-1"></i> Tahun {{ $item->tahun }} &bull; {{ $item->asal_koleksi }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="bg-white py-5 border-top">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="bi bi-shield-check fs-1 text-warning mb-3 d-block"></i>
                            <h5 class="fw-bold">Terjaga &amp; Terdokumentasi</h5>
                            <p class="text-muted small mb-0">Setiap koleksi tercatat lengkap dengan tahun, asal daerah, dan lokasi penyimpanan.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="bi bi-search fs-1 text-warning mb-3 d-block"></i>
                            <h5 class="fw-bold">Pencarian Cepat</h5>
                            <p class="text-muted small mb-0">Temukan koleksi berdasarkan nama, ID koleksi, kategori, maupun asal daerah.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="bi bi-book fs-1 text-warning mb-3 d-block"></i>
                            <h5 class="fw-bold">Edukasi Publik</h5>
                            <p class="text-muted small mb-0">Terbuka untuk pelajar, peneliti, dan masyarakat umum yang ingin mengenal sejarah Nusantara.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
