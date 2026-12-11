@extends('layouts.public')

@section('title', 'Beranda - Toko SerbaAda')

@section('content')
    {{-- Hero Section (Asymmetric 7/5 layout dengan data etalase nyata dari database) --}}
    <section class="py-4 py-lg-5 border-bottom" style="border-color: var(--border-warm) !important;">
        <div class="container py-2 py-lg-3">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <p class="small fw-semibold text-uppercase mb-2 text-accent" style="letter-spacing: 0.08em;">
                        Toko Ritel Kebutuhan Harian
                    </p>
                    <h1 class="display-5 fw-bold mb-3" style="color: var(--pine-900);">
                        Daftar Produk Toko Terdata Jelas dari Harga hingga Stok
                    </h1>
                    <p class="fs-6 text-muted-warm mb-4" style="max-width: 58ch;">
                        Telusuri kebutuhan elektronik, pakaian, makanan, minuman, alat tulis, dan perlengkapan rumah tangga yang tercatat langsung pada inventaris toko kami.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('home.produk') }}" class="btn btn-accent">
                            <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                            <span>Buka Halaman Produk</span>
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-pine">
                                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                <span>Kelola di Panel Admin</span>
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="surface-card p-3 p-md-4">
                        @if ($spotlightProduk)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="small fw-semibold text-uppercase text-muted-warm" style="letter-spacing: 0.06em;">Produk Terbaru di Etalase</span>
                                <span class="badge-stok badge-stok-{{ $spotlightProduk->status_stok['tone'] }}">
                                    {{ $spotlightProduk->status_stok['label'] }}
                                </span>
                            </div>

                            <div class="produk-card-media rounded mb-3 border" style="border-color: var(--border-warm) !important;">
                                <img src="{{ $spotlightProduk->gambar_url }}" alt="Foto {{ $spotlightProduk->nama_produk }}">
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="tag-kategori mb-1">{{ $spotlightProduk->kategori }}</span>
                                    <h2 class="h5 fw-bold mb-1" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                        {{ $spotlightProduk->nama_produk }}
                                    </h2>
                                </div>
                                <div class="fw-bold fs-5 text-accent tabular-nums">
                                    {{ $spotlightProduk->harga_rupiah }}
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: var(--border-warm) !important;">
                                <span class="small text-muted-warm tabular-nums">
                                    {{ $totalProduk }} produk &middot; {{ $totalKategori }} kategori &middot; {{ $produkTersediaCount }} siap tersedia
                                </span>
                                <a href="{{ route('home.show', $spotlightProduk) }}" class="btn btn-sm btn-pine">
                                    Detail
                                </a>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-inbox fs-2 text-muted-warm d-block mb-2" aria-hidden="true"></i>
                                <h2 class="h6 fw-bold mb-1">Etalase Belum Terisi</h2>
                                <p class="small text-muted-warm mb-0">
                                    Belum ada produk yang ditambahkan ke database toko.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Direktori Kategori Produk --}}
    <section class="py-5 border-bottom" style="border-color: var(--border-warm) !important; background-color: var(--linen-100);">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1" style="color: var(--pine-900);">Telusuri Berdasarkan Kategori</h2>
                    <p class="text-muted-warm mb-0 small">Pilih kategori untuk langsung menyaring daftar di halaman produk.</p>
                </div>
                <a href="{{ route('home.produk') }}" class="fw-semibold text-accent text-decoration-none small py-2">
                    Lihat seluruh katalog ({{ $totalProduk }} produk) &raquo;
                </a>
            </div>

            @if ($kategoriRingkasan->isEmpty())
                <div class="surface-card p-4 text-center text-muted-warm small">
                    Belum ada kategori produk tercatat.
                </div>
            @else
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
                    @foreach ($kategoriRingkasan as $kat)
                        <div class="col">
                            <a href="{{ route('home.produk', ['kategori' => $kat->kategori]) }}" class="category-tile">
                                <span class="fw-bold d-block text-dark">{{ $kat->kategori }}</span>
                                <span class="small text-muted-warm tabular-nums">{{ $kat->total }} produk</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Pratinjau 4 Produk Terbaru --}}
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <h2 class="h2 fw-bold mb-1" style="color: var(--pine-900);">Produk Terbaru</h2>
                    <p class="text-muted-warm mb-0">Cuplikan empat barang terbaru dari etalase toko. Buka halaman produk untuk pencarian dan daftar lengkap.</p>
                </div>
                <a href="{{ route('home.produk') }}" class="btn btn-pine">
                    <i class="bi bi-box-seam" aria-hidden="true"></i>
                    <span>Lihat Semua Produk</span>
                </a>
            </div>

            @if ($produkTerbaru->isEmpty())
                <div class="surface-card p-5 text-center">
                    <i class="bi bi-box2 fs-1 text-muted-warm d-block mb-3" aria-hidden="true"></i>
                    <h3 class="h5 fw-bold mb-2">Belum Ada Produk Tersedia</h3>
                    <p class="text-muted-warm mb-0 mx-auto" style="max-width: 46ch;">
                        Data produk belum ditambahkan. Masuk sebagai administrator untuk mengisi inventaris toko.
                    </p>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    @foreach ($produkTerbaru as $produk)
                        <div class="col">
                            @include('home.partials.product-card', ['produk' => $produk])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
