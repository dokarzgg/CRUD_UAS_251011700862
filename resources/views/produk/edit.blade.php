@extends('layouts.admin')

@section('title', 'Edit Produk - Panel Admin')
@section('page_title', 'Edit Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-accent">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}" class="text-decoration-none text-accent">Data Produk</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit {{ $produk->kode_produk }}</li>
@endsection

@section('content')
    <div class="surface-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1" style="color: var(--pine-900);">Edit Produk Toko</h1>
                <p class="text-muted-warm small mb-0">Memperbarui data untuk <strong>{{ $produk->nama_produk }}</strong> ({{ $produk->kode_produk }}).</p>
            </div>
            <a href="{{ route('produk.show', $produk) }}" class="btn btn-sm btn-outline-pine">Lihat Detail</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Periksa kembali isian formulir:</strong>
                <ul class="mb-0 mt-1 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('produk.partials.form', ['submitLabel' => 'Perbarui Produk'])
        </form>
    </div>
@endsection
