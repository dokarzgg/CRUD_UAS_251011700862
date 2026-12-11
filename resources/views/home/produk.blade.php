@extends('layouts.public')

@section('title', 'Katalog Produk - Toko SerbaAda')

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container">
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-accent fw-medium">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Produk</li>
                </ol>
            </nav>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <h1 class="h2 fw-bold mb-1" style="color: var(--pine-900);">Katalog Produk Toko</h1>
                    <p class="text-muted-warm mb-0">
                        Menampilkan {{ $produks->total() }} produk{{ $kategori !== '' ? ' pada kategori '.$kategori : '' }}{{ $q !== '' ? ' untuk pencarian "'.$q.'"' : '' }}.
                    </p>
                </div>
            </div>

            {{-- Form Pencarian & Filter --}}
            <div class="surface-warm p-3 p-md-4 mb-4">
                <form id="katalogFilterForm" action="{{ route('home.produk') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="searchInput" class="form-label fw-semibold small mb-1">Cari Nama atau Deskripsi Produk</label>
                        <input
                            type="search"
                            id="searchInput"
                            name="q"
                            value="{{ $q }}"
                            class="form-control"
                            placeholder="Contoh: lampu meja, kemeja, kopi..."
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="kategoriSelect" class="form-label fw-semibold small mb-1">Filter Kategori</label>
                        <select id="kategoriSelect" name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $itemKategori)
                                <option value="{{ $itemKategori }}" @selected($kategori === $itemKategori)>
                                    {{ $itemKategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" id="filterSubmitBtn" class="btn btn-pine flex-grow-1">
                            <span class="btn-label d-inline-flex align-items-center gap-2">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <span>Cari</span>
                            </span>
                            <span class="btn-loading d-none align-items-center gap-2">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span>Memuat...</span>
                            </span>
                        </button>
                        @if ($q !== '' || $kategori !== '')
                            <a href="{{ route('home.produk') }}" class="btn btn-outline-pine" title="Reset filter">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                @if ($kategoris->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top" style="border-color: var(--border-warm) !important;" aria-label="Pintasan kategori produk">
                        <a href="{{ route('home.produk', array_filter(['q' => $q])) }}"
                           class="chip-filter {{ $kategori === '' ? 'active' : '' }}">
                            Semua
                        </a>
                        @foreach ($kategoris as $itemKategori)
                            <a href="{{ route('home.produk', array_filter(['kategori' => $itemKategori, 'q' => $q])) }}"
                               class="chip-filter {{ $kategori === $itemKategori ? 'active' : '' }}">
                                {{ $itemKategori }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Grid Kartu Produk / Empty State --}}
            @if ($produks->isEmpty())
                <div class="surface-card p-5 text-center">
                    <i class="bi bi-box2 fs-1 text-muted-warm d-block mb-3" aria-hidden="true"></i>
                    <h2 class="h5 fw-bold mb-2">Produk Tidak Ditemukan</h2>
                    <p class="text-muted-warm mb-4 mx-auto" style="max-width: 46ch;">
                        @if ($q !== '' || $kategori !== '')
                            Tidak ada data produk yang sesuai dengan filter pencarian saat ini. Silakan ubah kata kunci atau tampilkan seluruh katalog.
                        @else
                            Belum ada data produk di database toko. Silakan masuk sebagai admin untuk menambahkan produk.
                        @endif
                    </p>
                    @if ($q !== '' || $kategori !== '')
                        <a href="{{ route('home.produk') }}" class="btn btn-accent">
                            Tampilkan Semua Produk
                        </a>
                    @endif
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                    @foreach ($produks as $produk)
                        <div class="col">
                            @include('home.partials.product-card', ['produk' => $produk])
                        </div>
                    @endforeach
                </div>

                @if ($produks->hasPages())
                    <div class="mt-4">
                        {{ $produks->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('katalogFilterForm');
    const submitBtn = document.getElementById('filterSubmitBtn');

    const resetSubmitState = function () {
        if (!filterForm || !submitBtn) return;
        filterForm.removeAttribute('aria-busy');
        const label = submitBtn.querySelector('.btn-label');
        const loading = submitBtn.querySelector('.btn-loading');
        if (label && loading) {
            label.classList.remove('d-none');
            loading.classList.add('d-none');
            loading.classList.remove('d-inline-flex');
        }
    };
    window.addEventListener('pageshow', resetSubmitState);

    if (filterForm && submitBtn) {
        filterForm.addEventListener('submit', function () {
            filterForm.setAttribute('aria-busy', 'true');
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
@endpush
