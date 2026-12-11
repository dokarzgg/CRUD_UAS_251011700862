<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Toko SerbaAda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex flex-column justify-content-center py-4">
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="surface-card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5 bg-pine p-4 p-lg-5 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-4">
                                    <span class="brand-mark border border-light border-opacity-25" aria-hidden="true">
                                        <i class="bi bi-shop-window"></i>
                                    </span>
                                    <span class="font-display fs-5 fw-bold text-white">Toko SerbaAda</span>
                                </div>
                                <h1 class="h3 fw-bold text-white mb-3">Panel Administrasi Produk</h1>
                                <p class="small mb-0" style="color: #D7E4DC;">
                                    Masuk menggunakan akun administrator untuk mengelola data barang, memperbarui stok, mengunggah gambar produk, dan mencetak laporan PDF.
                                </p>
                            </div>

                            <div class="pt-4 mt-4 border-top border-light border-opacity-25">
                                <a href="{{ route('home') }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-2 small fw-semibold py-2">
                                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                    <span>Kembali ke Katalog Publik</span>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-lg-5 bg-white">
                            <h2 class="h4 fw-bold mb-1" style="color: var(--pine-900);">Login Admin</h2>
                            <p class="small text-muted-warm mb-4">Masukkan username dan password Anda.</p>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger small" role="alert">
                                    <i class="bi bi-exclamation-circle-fill me-1" aria-hidden="true"></i>
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form id="loginForm" action="{{ route('login.process') }}" method="POST" novalidate>
                                @csrf

                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold small">Username</label>
                                    <input
                                        type="text"
                                        id="username"
                                        name="username"
                                        value="{{ old('username') }}"
                                        class="form-control @error('username') is-invalid @enderror"
                                        placeholder="Masukkan username"
                                        autocomplete="username"
                                        autofocus
                                    >
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold small">Password</label>
                                    <div class="input-group has-validation">
                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Masukkan password"
                                            autocomplete="current-password"
                                        >
                                        <button
                                            type="button"
                                            id="togglePasswordBtn"
                                            class="btn btn-outline-secondary"
                                            aria-label="Tampilkan atau sembunyikan password"
                                            style="min-width: 44px; min-height: 44px; border-color: #C9BFA9;"
                                        >
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                                    <label class="form-check-label small text-muted-warm" for="remember">
                                        Ingat sesi login saya
                                    </label>
                                </div>

                                <button type="submit" id="loginSubmitBtn" class="btn btn-accent w-100">
                                    <span class="btn-label">Masuk ke Panel Admin</span>
                                    <span class="btn-loading d-none align-items-center gap-2">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        <span>Memeriksa akun...</span>
                                    </span>
                                </button>
                            </form>

                            <div class="text-center mt-4 pt-3 border-top small text-muted-warm" style="border-color: var(--border-warm) !important;">
                                Rekayasa Web | SI UNPAM &middot; NIM 251011700862
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                const icon = toggleBtn.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                }
            });
        }

        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('loginSubmitBtn');
        const resetSubmitState = function () {
            if (!submitBtn) return;
            const label = submitBtn.querySelector('.btn-label');
            const loading = submitBtn.querySelector('.btn-loading');
            if (label && loading) {
                label.classList.remove('d-none');
                loading.classList.add('d-none');
                loading.classList.remove('d-inline-flex');
            }
        };
        window.addEventListener('pageshow', resetSubmitState);
        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function () {
                const label = submitBtn.querySelector('.btn-label');
                const loading = submitBtn.querySelector('.btn-loading');
                if (label && loading) {
                    label.classList.add('d-none');
                    loading.classList.remove('d-none');
                    loading.classList.add('d-inline-flex');
                }
            });
        }
    });
    </script>
</body>
</html>
