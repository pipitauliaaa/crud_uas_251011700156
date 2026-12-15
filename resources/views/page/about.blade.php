<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Museum Nusantara</title>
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
    </style>
</head>
<body>
    @include('partials.header')

    <main class="flex-grow-1">
        <section class="hero-section">
            <div class="container">
                <h1 class="fw-bold mb-2">Tentang Museum Nusantara</h1>
                <p class="lead text-light opacity-75 mb-0">
                    Mengenal sejarah, visi, misi, dan peran Museum Nusantara dalam melestarikan warisan budaya bangsa.
                </p>
            </div>
        </section>

        <section class="container my-5">
            <div class="row g-4 align-items-center mb-5">
                <div class="col-lg-7">
                    <h3 class="fw-bold mb-3">Profil &amp; Sejarah Singkat</h3>
                    <p class="text-muted">
                        Museum Nusantara hadir sebagai pusat dokumentasi, konservasi, dan edukasi benda-benda cagar budaya dari berbagai penjuru Indonesia. Melalui sistem katalog digital ini, masyarakat dapat mengakses informasi mengenai koleksi arkeologi, etnografi, numismatika, keramik, hingga benda pusaka bersejarah secara terbuka.
                    </p>
                    <p class="text-muted mb-0">
                        Saat ini kami menyimpan <strong>{{ $totalKoleksi }}</strong> koleksi terdokumentasi yang terbagi ke dalam <strong>{{ $totalKategori }}</strong> kategori utama dengan pengelolaan ruang pamer dan penyimpanan yang terstandarisasi.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-4">
                        <h5 class="fw-bold text-warning mb-3"><i class="bi bi-clock me-2"></i>Jam Operasional</h5>
                        <ul class="list-unstyled mb-0 small">
                            <li class="d-flex justify-content-between py-2 border-bottom border-secondary">
                                <span>Selasa - Jumat</span>
                                <span class="fw-semibold">08.00 - 16.00 WIB</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom border-secondary">
                                <span>Sabtu - Minggu</span>
                                <span class="fw-semibold">09.00 - 17.00 WIB</span>
                            </li>
                            <li class="d-flex justify-content-between pt-2">
                                <span>Senin &amp; Hari Libur Nasional</span>
                                <span class="text-warning fw-semibold">Tutup</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-eye text-warning me-2"></i>Visi</h5>
                        <p class="text-muted mb-0">
                            Menjadi museum modern yang terdepan dalam pelestarian warisan sejarah dan budaya Nusantara serta menjadi sumber pengetahuan yang mudah diakses oleh seluruh lapisan masyarakat.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-bullseye text-warning me-2"></i>Misi</h5>
                        <ul class="text-muted mb-0 ps-3">
                            <li class="mb-2">Melakukan pencatatan, pemeliharaan, dan digitalisasi data koleksi museum secara berkala.</li>
                            <li class="mb-2">Menyajikan informasi koleksi yang akurat untuk kebutuhan pendidikan dan penelitian.</li>
                            <li>Meningkatkan kesadaran publik akan pentingnya menjaga benda cagar budaya nasional.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
