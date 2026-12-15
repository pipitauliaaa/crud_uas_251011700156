<footer class="bg-dark text-light py-4 mt-auto">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-6 text-center text-md-start">
                <div class="fw-bold d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
                    <i class="bi bi-bank2 text-warning"></i>
                    <span>Museum Nusantara</span>
                </div>
                <p class="mb-0 text-secondary small">
                    Sistem Informasi Katalog Koleksi &amp; Pelestarian Warisan Budaya
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end small">
                <div class="mb-1">
                    <a href="{{ route('public.home') }}" class="text-decoration-none text-light me-3">Home</a>
                    <a href="{{ route('public.koleksi') }}" class="text-decoration-none text-light me-3">Koleksi</a>
                    <a href="{{ route('public.about') }}" class="text-decoration-none text-light me-3">About</a>
                    <a href="{{ route('public.kontak') }}" class="text-decoration-none text-light">Kontak</a>
                </div>
                <p class="mb-0 text-secondary">
                    &copy; {{ date('Y') }} Prodi Sistem Informasi - Universitas Pamulang (UAS Rekayasa Web)
                </p>
            </div>
        </div>
    </div>
</footer>
