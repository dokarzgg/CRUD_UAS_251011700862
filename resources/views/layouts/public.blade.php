<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko SerbaAda - Katalog Produk Toko')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header class="public-navbar sticky-top">
        <nav class="navbar navbar-expand-lg py-2" aria-label="Navigasi utama">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">
                        <i class="bi bi-shop-window"></i>
                    </span>
                    <span class="font-display fw-bold fs-4 text-dark">Toko SerbaAda</span>
                </a>

                <button class="navbar-toggler border-secondary-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbarNav" aria-controls="publicNavbarNav" aria-expanded="false" aria-label="Buka atau tutup navigasi" style="min-width: 44px; min-height: 44px;">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="publicNavbarNav">
                    <ul class="navbar-nav ms-lg-4 me-auto gap-1 my-2 my-lg-0">
                        <li class="nav-item">
                            <a class="public-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="public-nav-link {{ request()->routeIs('home.produk', 'home.show') ? 'active' : '' }}" href="{{ route('home.produk') }}">Produk</a>
                        </li>
                    </ul>

                    @auth
                        <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
                            <a href="{{ route('dashboard') }}" class="btn btn-pine">
                                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                <span>Panel Admin</span>
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content" class="flex-grow-1">
        @if (session('error'))
            <div class="container pt-4">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup peringatan"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-pine mt-5 py-5">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-start">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-mark border border-light border-opacity-25" aria-hidden="true">
                            <i class="bi bi-shop-window"></i>
                        </span>
                        <span class="font-display fs-4 fw-bold text-white">Toko SerbaAda</span>
                    </div>
                    <p class="mb-3" style="color: #D7E4DC; max-width: 56ch;">
                        Katalog produk toko ritel umum dengan informasi stok, kategori, dan harga Rupiah yang terkelola secara terpusat.
                    </p>
                    <p class="small mb-0" style="color: #D7E4DC;">
                        Pembuat: <strong class="text-white">Muhammad Dafa Abiyyu</strong> &middot;
                        NIM: <strong class="text-white">251011700862</strong> &middot;
                        Prodi Sistem Informasi S-1, Universitas Pamulang
                    </p>
                </div>

                <div class="col-lg-4">
                    <h2 class="h6 text-uppercase fw-bold mb-3" style="color: #D7E4DC; letter-spacing: 0.06em;">Tautan Halaman</h2>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li>
                            <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-flex align-items-center py-1">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('home.produk') }}" class="text-decoration-none text-white d-inline-flex align-items-center py-1">Katalog Produk</a>
                        </li>
                        @auth
                            <li>
                                <a href="{{ route('dashboard') }}" class="text-decoration-none text-white d-inline-flex align-items-center py-1">Buka Panel Admin</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>

            <hr class="border-light border-opacity-25 my-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 small" style="color: #D7E4DC;">
                <span>&copy; {{ date('Y') }} Toko SerbaAda. UAS Rekayasa Web.</span>
                <span>Laravel &amp; Bootstrap 5</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
