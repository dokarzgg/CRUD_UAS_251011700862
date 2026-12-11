@php
    $isEdit = isset($produk);
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
            <input
                type="text"
                id="nama_produk"
                name="nama_produk"
                value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
                class="form-control @error('nama_produk') is-invalid @enderror"
                placeholder="Contoh: Lampu Meja Belajar LED Lipat"
                maxlength="150"
            >
            @error('nama_produk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="kategori"
                    name="kategori"
                    list="kategori-options"
                    value="{{ old('kategori', $produk->kategori ?? '') }}"
                    class="form-control @error('kategori') is-invalid @enderror"
                    placeholder="Pilih atau ketik kategori"
                    maxlength="100"
                >
                <datalist id="kategori-options">
                    @foreach ($kategoriOptions as $kat)
                        <option value="{{ $kat }}"></option>
                    @endforeach
                </datalist>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    id="harga"
                    name="harga"
                    value="{{ old('harga', isset($produk) ? (float) $produk->harga : '') }}"
                    class="form-control tabular-nums @error('harga') is-invalid @enderror"
                    placeholder="50000"
                    min="0"
                    step="any"
                >
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                <input
                    type="number"
                    id="stok"
                    name="stok"
                    value="{{ old('stok', $produk->stok ?? '') }}"
                    class="form-control tabular-nums @error('stok') is-invalid @enderror"
                    placeholder="10"
                    min="0"
                    step="1"
                >
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk (Opsional)</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="4"
                class="form-control @error('deskripsi') is-invalid @enderror"
                placeholder="Ringkasan spesifikasi, ukuran, atau keunggulan singkat produk..."
                maxlength="1000"
            >{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="surface-warm p-3 rounded">
            <label for="gambar" class="form-label fw-semibold">
                Gambar Produk
                @if (! $isEdit)
                    <span class="text-danger">*</span>
                @else
                    <span class="text-muted-warm fw-normal small">(Opsional)</span>
                @endif
            </label>

            <div class="produk-card-media rounded mb-3 border" style="border-color: var(--border-warm) !important;">
                <img
                    id="previewGambar"
                    src="{{ $isEdit ? $produk->gambar_url : asset('images/placeholder-produk.svg') }}"
                    alt="Pratinjau gambar produk"
                >
            </div>

            <input
                type="file"
                id="gambar"
                name="gambar"
                accept="image/jpeg,image/png,image/webp"
                class="form-control @error('gambar') is-invalid @enderror"
            >
            @error('gambar')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

            <div class="form-text text-muted-warm mt-2">
                Format yang diterima: JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                @if ($isEdit)
                    Biarkan kosong jika tidak ingin mengganti gambar saat ini.
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top" style="border-color: var(--border-warm) !important;">
    <button type="submit" id="produkSubmitBtn" class="btn btn-accent">
        <span class="btn-label d-inline-flex align-items-center gap-2">
            <i class="bi bi-check-lg" aria-hidden="true"></i>
            <span>{{ $submitLabel }}</span>
        </span>
        <span class="btn-loading d-none align-items-center gap-2">
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            <span>Menyimpan...</span>
        </span>
    </button>
    <a href="{{ route('produk.index') }}" class="btn btn-outline-pine">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Batal / Kembali</span>
    </a>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('gambar');
    const previewImg = document.getElementById('previewGambar');

    if (fileInput && previewImg) {
        fileInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                return;
            }
            if (!file.type.startsWith('image/')) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                if (e.target && typeof e.target.result === 'string') {
                    previewImg.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    const form = fileInput ? fileInput.closest('form') : null;
    const submitBtn = document.getElementById('produkSubmitBtn');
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
    if (form && submitBtn) {
        form.addEventListener('submit', function () {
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
