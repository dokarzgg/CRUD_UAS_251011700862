@extends('layouts.admin')

@section('title', 'Tambah Produk - Panel Admin')
@section('page_title', 'Tambah Produk Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-accent">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}" class="text-decoration-none text-accent">Data Produk</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah Produk</li>
@endsection

@section('content')
    <div class="surface-card p-3 p-md-4">
        <h1 class="h3 fw-bold mb-1" style="color: var(--pine-900);">Tambah Produk Toko</h1>
        <p class="text-muted-warm small mb-4">Lengkapi informasi produk di bawah ini. Kolom bertanda bintang merah wajib diisi.</p>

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

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('produk.partials.form', ['submitLabel' => 'Simpan Produk'])
        </form>
    </div>
@endsection
