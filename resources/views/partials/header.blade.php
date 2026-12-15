<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('public.home') }}">
            <i class="bi bi-bank2 text-warning"></i>
            <span>Museum Nusantara</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic"
                aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarPublic">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.home') ? 'active fw-semibold text-warning' : '' }}"
                       href="{{ route('public.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.koleksi') ? 'active fw-semibold text-warning' : '' }}"
                       href="{{ route('public.koleksi') }}">Koleksi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.about') ? 'active fw-semibold text-warning' : '' }}"
                       href="{{ route('public.about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.kontak') ? 'active fw-semibold text-warning' : '' }}"
                       href="{{ route('public.kontak') }}">Kontak</a>
                </li>
                @auth
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-warning btn-sm fw-semibold px-3" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                @else
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-warning btn-sm fw-semibold px-3" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Petugas
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
