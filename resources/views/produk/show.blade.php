@extends('layouts.admin')

@section('title', 'Detail Produk - Panel Admin')
@section('page_title', 'Detail Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-accent">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}" class="text-decoration-none text-accent">Data Produk</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $produk->kode_produk }}</li>
@endsection

@section('content')
    <div class="surface-card p-3 p-md-4">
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
                </div>

                <h1 class="h2 fw-bold mb-2" style="color: var(--pine-900);">{{ $produk->nama_produk }}</h1>
                <div class="fs-3 fw-bold text-accent mb-4 tabular-nums">{{ $produk->harga_rupiah }}</div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0">
                        <tbody>
                            <tr>
                                <th scope="row" class="bg-light" style="width: 180px;">ID Produk</th>
                                <td class="tabular-nums">{{ $produk->id_produk }} ({{ $produk->kode_produk }})</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Nama Produk</th>
                                <td>{{ $produk->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Kategori</th>
                                <td>{{ $produk->kategori }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Harga</th>
                                <td class="tabular-nums">{{ $produk->harga_rupiah }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Stok</th>
                                <td class="tabular-nums">{{ $produk->stok }} unit</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Deskripsi</th>
                                <td>{{ $produk->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Ditambahkan</th>
                                <td>{{ $produk->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="bg-light">Diperbarui</th>
                                <td>{{ $produk->updated_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('produk.edit', $produk) }}" class="btn btn-edit-warm" style="min-height: 44px; display: inline-flex; align-items: center; gap: 0.4rem;">
                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                        <span>Edit Produk</span>
                    </a>
                    <form
                        action="{{ route('produk.destroy', $produk) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk \'{{ addslashes($produk->nama_produk) }}\'?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete-tone" style="min-height: 44px;">
                            <i class="bi bi-trash" aria-hidden="true"></i>
                            <span>Hapus Produk</span>
                        </button>
                    </form>
                    <a href="{{ route('produk.index') }}" class="btn btn-outline-pine">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
