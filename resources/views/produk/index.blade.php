@extends('layouts.admin')

@section('title', 'Data Produk Toko - Panel Admin')
@section('page_title', 'Data Produk Toko')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-accent">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Data Produk</li>
@endsection

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet" crossorigin="anonymous">
@endpush

@section('content')
    <div class="surface-card p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1" style="color: var(--pine-900);">Data Produk Toko</h1>
                <p class="text-muted-warm small mb-0">Kelola daftar produk toko, perbarui stok dan harga, atau ekspor laporan dalam format PDF.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('produk.create') }}" class="btn btn-accent">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Data</span>
                </a>
                <a href="{{ route('produk.pdf') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-pine">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    <span>Export PDF</span>
                </a>
            </div>
        </div>

        @if ($produks->isEmpty())
            <div class="surface-warm p-5 text-center">
                <i class="bi bi-box-seam fs-1 text-muted-warm d-block mb-3" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-2">Belum Ada Data Produk</h2>
                <p class="text-muted-warm small mb-4">Daftar produk masih kosong. Tambahkan produk pertama untuk mulai mengelola katalog toko.</p>
                <a href="{{ route('produk.create') }}" class="btn btn-accent">
                    <i class="bi bi-plus-circle" aria-hidden="true"></i>
                    <span>Tambah Produk Pertama</span>
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table id="tabelProduk" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Produk</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center" style="min-width: 190px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $index => $produk)
                            <tr>
                                <td class="tabular-nums">{{ $index + 1 }}</td>
                                <td class="fw-semibold tabular-nums" data-order="{{ $produk->id_produk }}">
                                    {{ $produk->kode_produk }}
                                </td>
                                <td>
                                    <img
                                        src="{{ $produk->gambar_url }}"
                                        alt="Thumbnail {{ $produk->nama_produk }}"
                                        class="admin-thumb"
                                        loading="lazy"
                                    >
                                </td>
                                <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                                <td>
                                    <span class="tag-kategori">{{ $produk->kategori }}</span>
                                </td>
                                <td class="tabular-nums text-nowrap" data-order="{{ (float) $produk->harga }}">
                                    {{ $produk->harga_rupiah }}
                                </td>
                                <td class="tabular-nums" data-order="{{ $produk->stok }}">
                                    <span class="badge-stok badge-stok-{{ $produk->status_stok['tone'] }}">
                                        {{ $produk->stok }} ({{ $produk->status_stok['label'] }})
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center flex-wrap gap-1">
                                        <a href="{{ route('produk.show', $produk) }}" class="btn btn-sm btn-outline-pine" title="Lihat detail {{ $produk->nama_produk }}">
                                            Detail
                                        </a>
                                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-edit-warm" title="Edit {{ $produk->nama_produk }}">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('produk.destroy', $produk) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk \'{{ addslashes($produk->nama_produk) }}\'?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete-tone" title="Hapus {{ $produk->nama_produk }}">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    @if ($produks->isNotEmpty())
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js" crossorigin="anonymous"></script>
        <script>
        $(document).ready(function () {
            $('#tabelProduk').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                columnDefs: [
                    { orderable: false, targets: [2, 7] }
                ],
                language: {
                    search: 'Cari produk:',
                    lengthMenu: 'Tampilkan _MENU_ entri',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ produk',
                    infoEmpty: 'Menampilkan 0 sampai 0 dari 0 produk',
                    infoFiltered: '(disaring dari _MAX_ total produk)',
                    zeroRecords: 'Tidak ditemukan data produk yang sesuai.',
                    emptyTable: 'Belum ada data produk.',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        });
        </script>
    @endif
@endpush
