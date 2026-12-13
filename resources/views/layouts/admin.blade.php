<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin - Toko SerbaAda')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <a href="#admin-content" class="skip-link">Lewati ke konten admin</a>

    <div class="admin-shell">
        {{-- Sidebar Desktop --}}
        <aside class="admin-sidebar d-none d-lg-flex p-3" aria-label="Menu navigasi admin">
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-4 border-bottom border-light border-opacity-25 pb-3">
                <span class="brand-mark border border-light border-opacity-25" aria-hidden="true">
                    <i class="bi bi-box-seam"></i>
                </span>
                <div>
                    <div class="font-display fw-bold text-white lh-sm">Toko SerbaAda</div>
                    <small style="color: #D7E4DC;">Panel Admin</small>
                </div>
            </div>

            <nav class="d-flex flex-column gap-1 flex-grow-1">
                <a href="{{ route('dashboard') }}" class="admin-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('produk.index') }}" class="admin-sidebar-link {{ request()->routeIs('produk.index', 'produk.show', 'produk.edit') ? 'active' : '' }}">
                    <i class="bi bi-grid" aria-hidden="true"></i>
                    <span>Data Produk</span>
                </a>
                <a href="{{ route('produk.create') }}" class="admin-sidebar-link {{ request()->routeIs('produk.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-square" aria-hidden="true"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="{{ route('produk.pdf') }}" target="_blank" rel="noopener noreferrer" class="admin-sidebar-link">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>

                <hr class="border-light border-opacity-25 my-3">

                <a href="{{ route('home.produk') }}" class="admin-sidebar-link">
                    <i class="bi bi-shop" aria-hidden="true"></i>
                    <span>Katalog Publik</span>
                </a>
            </nav>

            <div class="pt-3 border-top border-light border-opacity-25 small" style="color: #D7E4DC;">
                <div>UAS Rekayasa Web</div>
                <div>NIM: 251011700862</div>
            </div>
        </aside>

        {{-- Offcanvas Sidebar Mobile --}}
        <div class="offcanvas offcanvas-start admin-sidebar d-lg-none" tabindex="-1" id="adminMobileSidebar" aria-labelledby="adminMobileSidebarLabel">
            <div class="offcanvas-header border-bottom border-light border-opacity-25">
                <div class="d-flex align-items-center gap-2" id="adminMobileSidebarLabel">
                    <span class="brand-mark border border-light border-opacity-25" aria-hidden="true">
                        <i class="bi bi-box-seam"></i>
                    </span>
                    <span class="font-display fw-bold text-white">Panel Admin</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu admin" style="min-width: 44px; min-height: 44px;"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column gap-1">
                <a href="{{ route('dashboard') }}" class="admin-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('produk.index') }}" class="admin-sidebar-link {{ request()->routeIs('produk.index', 'produk.show', 'produk.edit') ? 'active' : '' }}">
                    <i class="bi bi-grid" aria-hidden="true"></i>
                    <span>Data Produk</span>
                </a>
                <a href="{{ route('produk.create') }}" class="admin-sidebar-link {{ request()->routeIs('produk.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-square" aria-hidden="true"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="{{ route('produk.pdf') }}" target="_blank" rel="noopener noreferrer" class="admin-sidebar-link">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>
                <hr class="border-light border-opacity-25 my-3">
                <a href="{{ route('home.produk') }}" class="admin-sidebar-link">
                    <i class="bi bi-shop" aria-hidden="true"></i>
                    <span>Katalog Publik</span>
                </a>
            </div>
        </div>

        <div class="admin-main">
            <header class="admin-topbar d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-pine d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar" aria-label="Buka menu navigasi">
                        <i class="bi bi-list" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>
                    <div>
                        <span class="fw-semibold text-dark">@yield('page_title', 'Panel Administrasi')</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold small lh-sm">{{ auth()->user()->name }}</div>
                        <div class="text-muted-warm" style="font-size: 0.78rem;">{{ '@'.auth()->user()->username }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-pine">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <main id="admin-content" class="p-3 p-md-4 flex-grow-1">
                @hasSection('breadcrumb')
                    <nav aria-label="Breadcrumb" class="mb-3">
                        <ol class="breadcrumb mb-0 small">
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
