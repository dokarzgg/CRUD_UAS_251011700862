@extends('layouts.public')

@section('title', $produk->nama_produk.' - Toko SerbaAda')

@section('content')
<div class="container py-4 py-lg-5">
    <nav aria-label="Breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-accent fw-medium">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('home.produk') }}" class="text-decoration-none text-accent fw-medium">Produk</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama_produk }}</li>
        </ol>
    </nav>

    <div class="surface-card p-3 p-md-4 p-lg-5 mb-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="produk-card-media rounded border" style="border-color: var(--border-warm) !important;">
                    <img src="{{ $produk->gambar_url }}" alt="Foto {{ $produk->nama_produk }}">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="tag-kategori">{{ $produk->kategori }}</span>
                    <span class="badge-stok badge-stok-{{ $produk->status_stok['tone'] }} tabular-nums">
                        {{ $produk->status_stok['label'] }} ({{ $produk->stok }} unit)
                    </span>
                    <span class="small text-muted-warm fw-semibold ms-auto tabular-nums">{{ $produk->kode_produk }}</span>
                </div>

                <h1 class="h2 fw-bold mb-3" style="color: var(--pine-900);">{{ $produk->nama_produk }}</h1>

                <div class="fs-3 fw-bold text-accent mb-4 tabular-nums">
                    {{ $produk->harga_rupiah }}
                </div>

                <div class="surface-warm p-3 rounded mb-4">
                    <h2 class="h6 fw-bold mb-2">Keterangan Produk</h2>
                    <p class="mb-0 text-muted-warm">
                        {{ $produk->deskripsi ?: 'Belum ada deskripsi tambahan untuk produk ini.' }}
                    </p>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr>
                                <th scope="row" class="text-muted-warm fw-medium" style="width: 170px;">ID Produk</th>
                                <td class="fw-semibold tabular-nums">{{ $produk->id_produk }} ({{ $produk->kode_produk }})</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted-warm fw-medium">Kategori</th>
                                <td>{{ $produk->kategori }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted-warm fw-medium">Ketersediaan Stok</th>
                                <td class="tabular-nums">{{ $produk->stok }} unit</td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-muted-warm fw-medium">Terakhir Diperbarui</th>
                                <td>{{ $produk->updated_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home.produk') }}" class="btn btn-pine">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali ke Katalog</span>
                    </a>
                    @auth
                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-outline-pine">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            <span>Edit Produk di Admin</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @if ($produkTerkait->isNotEmpty())
        <section aria-labelledby="produk-terkait-heading">
            <h2 id="produk-terkait-heading" class="h4 fw-bold mb-3" style="color: var(--pine-900);">Produk Lain dalam Kategori {{ $produk->kategori }}</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($produkTerkait as $item)
                    <div class="col">
                        @include('home.partials.product-card', ['produk' => $item])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
