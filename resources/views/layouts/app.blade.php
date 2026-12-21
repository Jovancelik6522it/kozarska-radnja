<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kožarska radnja')</title>

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --leather-dark: #3b2314;
            --leather-medium: #6f4225;
            --leather-accent: #c89b6e;
            --leather-bg: #f8f5f0;
        }

        body {
            background-color: var(--leather-bg);
            color: #2b211b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-leather {
            background-color: var(--leather-dark);
        }

        .navbar-leather .navbar-brand {
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .navbar-leather .nav-link {
            color: rgba(255, 255, 255, 0.82);
            transition: color 0.15s ease;
        }

        .navbar-leather .nav-link:hover,
        .navbar-leather .nav-link.active {
            color: var(--leather-accent);
        }

        .btn-leather {
            background-color: var(--leather-medium);
            border-color: var(--leather-medium);
            color: #fff;
        }

        .btn-leather:hover {
            background-color: var(--leather-dark);
            border-color: var(--leather-dark);
            color: #fff;
        }

        .btn-outline-leather {
            color: var(--leather-medium);
            border-color: var(--leather-medium);
        }

        .btn-outline-leather:hover {
            background-color: var(--leather-medium);
            border-color: var(--leather-medium);
            color: #fff;
        }

        .card {
            border: 1px solid rgba(59, 35, 20, 0.1);
            box-shadow: 0 2px 8px rgba(59, 35, 20, 0.05);
        }

        .card-header-leather {
            background-color: rgba(200, 155, 110, 0.15);
            border-bottom: 1px solid rgba(59, 35, 20, 0.1);
            font-weight: 600;
        }

        main {
            flex: 1;
        }

        footer {
            background-color: var(--leather-dark);
            color: rgba(255, 255, 255, 0.75);
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-leather shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-scissors text-warning"></i>
                <span>Kožarska radnja</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Prikaži navigaciju">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('category.*') ? 'active fw-semibold' : '' }}" href="{{ route('category.index') }}">
                            <i class="bi bi-tags me-1"></i>Kategorije
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('product.*') ? 'active fw-semibold' : '' }}" href="{{ route('product.index') }}">
                            <i class="bi bi-bag me-1"></i>Proizvodi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('material.*') ? 'active fw-semibold' : '' }}" href="{{ route('material.index') }}">
                            <i class="bi bi-layers me-1"></i>Materijali (Koža)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('order.*') && !request()->routeIs('order.create') ? 'active fw-semibold' : '' }}" href="{{ route('order.index') }}">
                            <i class="bi bi-receipt me-1"></i>Porudžbine
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('order.create') }}" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i>Poruči po meri
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Molimo ispravite sledeće greške:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center small">
            <span>&copy; {{ date('Y') }} Kožarska radnja &mdash; Izrada kožnih proizvoda po meri</span>
            <span class="text-white-50">Novčanici &bull; Kaiševi &bull; Torbe</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
