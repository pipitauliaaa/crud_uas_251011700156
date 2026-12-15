<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Museum Nusantara - Katalog Koleksi')</title>
    <!-- Local Bootstrap CSS (letakkan folder bootstrap di public/bootstrap) -->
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
    @stack('styles')
</head>
<body>
    @include('partials.header')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Local Bootstrap JS -->
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
