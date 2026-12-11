<article class="produk-card">
    <div class="produk-card-media">
        <img src="{{ $produk->gambar_url }}" alt="Foto {{ $produk->nama_produk }}" loading="lazy">
    </div>
    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            <span class="tag-kategori">{{ $produk->kategori }}</span>
            <span class="badge-stok badge-stok-{{ $produk->status_stok['tone'] }} tabular-nums">
                @if ($produk->stok > 0)
                    {{ $produk->status_stok['label'] }} ({{ $produk->stok }})
                @else
                    {{ $produk->status_stok['label'] }}
                @endif
            </span>
        </div>

        <h3 class="h6 fw-bold mb-1" style="color: var(--ink-900);">
            {{ $produk->nama_produk }}
        </h3>

        <p class="small text-muted-warm mb-3 flex-grow-1">
            {{ $produk->deskripsi ? \Illuminate\Support\Str::limit($produk->deskripsi, 78) : 'Produk tersedia di katalog toko dengan kode '.$produk->kode_produk.'.' }}
        </p>

        <div class="pt-2 border-top d-flex justify-content-between align-items-center gap-2" style="border-color: var(--border-warm) !important;">
            <div class="fw-bold text-accent tabular-nums">
                {{ $produk->harga_rupiah }}
            </div>
            <a href="{{ route('home.show', $produk) }}" class="btn btn-sm btn-outline-pine" style="min-height: 44px;">
                Lihat Detail
            </a>
        </div>
    </div>
</article>
