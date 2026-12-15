<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Koleksi Museum')</title>
    <!-- Local Bootstrap CSS (letakkan folder bootstrap di public/bootstrap) -->
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            width: 250px;
            background-color: #1e293b;
            color: #cbd5e1;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 8px;
            padding: 0.65rem 1rem;
            margin-bottom: 0.25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #334155;
            color: #ffffff;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>
<body>
<div class="d-flex flex-column flex-md-row">
    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-secondary">
                <i class="bi bi-bank2 text-warning fs-4"></i>
                <div>
                    <div class="fw-bold text-white lh-1">SI MUSEUM</div>
                    <small class="text-secondary">SI UNPAM</small>
                </div>
            </div>
            <div class="small text-uppercase text-secondary fw-semibold px-2 mb-2">Menu Navigasi</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('koleksi.index') }}" class="nav-link {{ request()->routeIs('koleksi.*') ? 'active' : '' }}">
                        <i class="bi bi-collection me-2"></i> Koleksi
                    </a>
                </li>
                <li class="nav-item mt-2 pt-2 border-top border-secondary">
                    <a href="{{ route('public.home') }}" target="_blank" class="nav-link">
                        <i class="bi bi-globe me-2"></i> Lihat Halaman Publik
                    </a>
                </li>
            </ul>
        </div>

        <div class="pt-3 border-top border-secondary">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout ({{ Auth::user()->username }})
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name ?? Auth::user()->username }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top px-4 py-3 text-muted small d-flex justify-content-between">
            <span>{{ date('Y') }} &copy; Prodi Sistem Informasi</span>
            <span>Universitas Pamulang</span>
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Local Bootstrap JS -->
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>