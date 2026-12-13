@extends('layouts.admin')

@section('title', 'Dashboard Admin - Toko SerbaAda')
@section('page_title', 'Dashboard Ringkasan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--pine-900);">Ringkasan Data Produk Toko</h1>
            <p class="text-muted-warm mb-0 small">Pantau jumlah produk, ketersediaan stok, dan akses cepat pengelolaan katalog.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('produk.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-circle" aria-hidden="true"></i>
                <span>Tambah Produk</span>
            </a>
            <a href="{{ route('produk.index') }}" class="btn btn-pine">
                <i class="bi bi-table" aria-hidden="true"></i>
                <span>Kelola Data Produk</span>
            </a>
            <a href="{{ route('produk.pdf') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-pine">
                <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="surface-card p-3 h-100">
                <div class="small text-muted-warm mb-1">Total Produk</div>
                <div class="h3 fw-bold mb-0 tabular-nums" style="color: var(--pine-900);">{{ $totalProduk }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="surface-card p-3 h-100">
                <div class="small text-muted-warm mb-1">Total Stok Unit</div>
                <div class="h3 fw-bold mb-0 tabular-nums" style="color: var(--pine-900);">{{ number_format($totalStok, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="surface-card p-3 h-100">
                <div class="small text-muted-warm mb-1">Kategori Terdata</div>
                <div class="h3 fw-bold mb-0 tabular-nums" style="color: var(--pine-900);">{{ $totalKategori }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="surface-card p-3 h-100">
                <div class="small text-muted-warm mb-1">Perlu Isi Ulang (Stok &le; 5)</div>
                <div class="h3 fw-bold mb-0 tabular-nums {{ ($stokMenipisCount + $stokHabisCount) > 0 ? 'text-accent' : '' }}">
                    {{ $stokMenipisCount + $stokHabisCount }}
                </div>
                <div class="small text-muted-warm mt-1 tabular-nums">
                    {{ $stokMenipisCount }} menipis &middot; {{ $stokHabisCount }} habis
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="surface-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0" style="color: var(--pine-900);">Produk Terbaru</h2>
                    <a href="{{ route('produk.index') }}" class="small fw-semibold text-accent text-decoration-none">Lihat Semua</a>
                </div>

                @if ($produkTerbaru->isEmpty())
                    <div class="text-center py-4 text-muted-warm small">
                        Belum ada produk tercatat. Tambahkan produk pertama Anda sekarang.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produkTerbaru as $item)
                                    <tr>
                                        <td class="small fw-semibold text-muted-warm tabular-nums text-nowrap">{{ $item->kode_produk }}</td>
                                        <td>
                                            <a href="{{ route('produk.show', $item) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $item->nama_produk }}
                                            </a>
                                        </td>
                                        <td><span class="tag-kategori">{{ $item->kategori }}</span></td>
                                        <td class="tabular-nums text-nowrap">{{ $item->harga_rupiah }}</td>
                                        <td class="tabular-nums">{{ $item->stok }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="surface-card p-3 p-md-4 h-100">
                <h2 class="h5 fw-bold mb-3" style="color: var(--pine-900);">Pemantauan Stok Rendah</h2>

                @if ($produkPerluPerhatian->isEmpty())
                    <div class="surface-warm p-4 text-center">
                        <i class="bi bi-check2-circle fs-3 text-success d-block mb-2" aria-hidden="true"></i>
                        <div class="fw-semibold small">Semua Stok Produk Aman</div>
                        <p class="small text-muted-warm mb-0">Tidak ada produk dengan stok 5 unit atau kurang.</p>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach ($produkPerluPerhatian as $item)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-semibold small">{{ $item->nama_produk }}</div>
                                    <div class="text-muted-warm" style="font-size: 0.78rem;">{{ $item->kategori }}</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge-stok badge-stok-{{ $item->status_stok['tone'] }} tabular-nums">
                                        {{ $item->stok }} unit
                                    </span>
                                    <a href="{{ route('produk.edit', $item) }}" class="btn btn-sm btn-edit-warm">Edit</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
