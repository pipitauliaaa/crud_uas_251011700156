<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Museum Nusantara</title>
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
                <h1 class="fw-bold mb-2">Hubungi Kami</h1>
                <p class="lead text-light opacity-75 mb-0">
                    Punya pertanyaan seputar kunjungan, penelitian, atau koleksi museum? Silakan hubungi kami.
                </p>
            </div>
        </section>

        <section class="container my-5">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <h5 class="fw-bold mb-4">Informasi Kontak</h5>
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-geo-alt-fill text-warning fs-4"></i>
                            <div>
                                <div class="fw-semibold">Alamat Museum</div>
                                <div class="text-muted small">Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan, Banten</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-telephone-fill text-warning fs-4"></i>
                            <div>
                                <div class="fw-semibold">Telepon</div>
                                <div class="text-muted small">(021) 742-7010</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-envelope-fill text-warning fs-4"></i>
                            <div>
                                <div class="fw-semibold">Email</div>
                                <div class="text-muted small">info@museumnusantara.id</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-clock-fill text-warning fs-4"></i>
                            <div>
                                <div class="fw-semibold">Jam Kunjungan</div>
                                <div class="text-muted small">Selasa - Minggu, 08.00 - 17.00 WIB</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold mb-3">Kirim Pesan</h5>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('public.kontak.send') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label fw-semibold small">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama"
                                           class="form-control @error('nama') is-invalid @enderror"
                                           value="{{ old('nama') }}" placeholder="Nama Anda">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold small">Email</label>
                                    <input type="email" name="email" id="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" placeholder="nama@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="subjek" class="form-label fw-semibold small">Subjek</label>
                                    <input type="text" name="subjek" id="subjek"
                                           class="form-control @error('subjek') is-invalid @enderror"
                                           value="{{ old('subjek') }}" placeholder="Perihal pesan Anda">
                                    @error('subjek')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="pesan" class="form-label fw-semibold small">Pesan</label>
                                    <textarea name="pesan" id="pesan" rows="4"
                                              class="form-control @error('pesan') is-invalid @enderror"
                                              placeholder="Tulis pesan atau pertanyaan Anda...">{{ old('pesan') }}</textarea>
                                    @error('pesan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-dark fw-semibold px-4">
                                        <i class="bi bi-send me-1"></i> Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
