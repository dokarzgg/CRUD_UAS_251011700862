<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProdukController extends Controller
{
    /**
     * Kategori default yang ditawarkan sebagai saran pada input formulir.
     *
     * @var list<string>
     */
    private const DEFAULT_KATEGORI = [
        'Elektronik',
        'Fashion',
        'Makanan',
        'Minuman',
        'Alat Tulis',
        'Perlengkapan Rumah',
    ];

    /**
     * Menampilkan ringkasan dashboard admin berbasis data produk aktual.
     */
    public function dashboard(): View
    {
        $totalProduk = Produk::count();
        $totalStok = (int) Produk::sum('stok');
        $stokMenipisCount = Produk::query()->where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $stokHabisCount = Produk::query()->where('stok', '<=', 0)->count();
        $totalKategori = Produk::query()->distinct()->count('kategori');
        $produkTerbaru = Produk::query()->latest('id_produk')->limit(5)->get();
        $produkPerluPerhatian = Produk::query()->where('stok', '<=', 5)->orderBy('stok')->limit(5)->get();

        return view('dashboard', compact(
            'totalProduk',
            'totalStok',
            'stokMenipisCount',
            'stokHabisCount',
            'totalKategori',
            'produkTerbaru',
            'produkPerluPerhatian'
        ));
    }

    /**
     * Menampilkan daftar seluruh produk pada tabel DataTables admin.
     */
    public function index(): View
    {
        $produks = Produk::query()->latest('id_produk')->get();

        return view('produk.index', compact('produks'));
    }

    /**
     * Menampilkan formulir tambah data produk baru.
     */
    public function create(): View
    {
        $kategoriOptions = $this->kategoriOptions();

        return view('produk.create', compact('kategoriOptions'));
    }

    /**
     * Memvalidasi dan menyimpan produk baru beserta gambar ke penyimpanan publik.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduk($request, isUpdate: false);
        $validated['gambar'] = $request->file('gambar')->store('produk', 'public');

        Produk::create($validated);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail lengkap satu produk untuk admin.
     */
    public function show(Produk $produk): View
    {
        return view('produk.show', compact('produk'));
    }

    /**
     * Menampilkan formulir ubah data produk.
     */
    public function edit(Produk $produk): View
    {
        $kategoriOptions = $this->kategoriOptions();

        return view('produk.edit', compact('produk', 'kategoriOptions'));
    }

    /**
     * Memperbarui data produk dan mengganti gambar lama jika ada unggahan baru.
     */
    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $this->validateProduk($request, isUpdate: true);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($produk->gambar);
            $validated['gambar'] = $request->file('gambar')->store('produk', 'public');
        } else {
            unset($validated['gambar']);
        }

        $produk->update($validated);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Menghapus data produk beserta berkas gambarnya dari disk publik.
     */
    public function destroy(Produk $produk): RedirectResponse
    {
        $this->deleteImage($produk->gambar);
        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    /**
     * Menampilkan laporan PDF seluruh data produk secara inline di browser.
     */
    public function exportPdf(): Response
    {
        $produks = Produk::query()->orderBy('id_produk')->get();
        $totalProduk = $produks->count();
        $totalStok = (int) $produks->sum('stok');
        $totalNilaiStok = (float) $produks->sum(fn (Produk $item) => (float) $item->harga * $item->stok);
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i');
        $canEmbedImages = extension_loaded('gd');

        $pdf = Pdf::loadView(
            'produk.pdf',
            compact('produks', 'totalProduk', 'totalStok', 'totalNilaiStok', 'tanggalCetak', 'canEmbedImages')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-produk.pdf');
    }

    /**
     * Validasi terpadu untuk penyimpanan dan pembaruan produk dengan pesan Indonesia.
     *
     * @return array<string, mixed>
     */
    private function validateProduk(Request $request, bool $isUpdate): array
    {
        $gambarRule = $isUpdate
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $request->validate(
            [
                'nama_produk' => ['required', 'string', 'max:150'],
                'kategori' => ['required', 'string', 'max:100'],
                'harga' => ['required', 'numeric', 'min:0'],
                'stok' => ['required', 'integer', 'min:0'],
                'deskripsi' => ['nullable', 'string', 'max:1000'],
                'gambar' => $gambarRule,
            ],
            [
                'nama_produk.required' => 'Nama produk wajib diisi.',
                'nama_produk.max' => 'Nama produk maksimal 150 karakter.',
                'kategori.required' => 'Kategori produk wajib diisi.',
                'kategori.max' => 'Kategori produk maksimal 100 karakter.',
                'harga.required' => 'Harga produk wajib diisi.',
                'harga.numeric' => 'Harga harus berupa angka.',
                'harga.min' => 'Harga tidak boleh kurang dari 0.',
                'stok.required' => 'Jumlah stok wajib diisi.',
                'stok.integer' => 'Stok harus berupa bilangan bulat.',
                'stok.min' => 'Stok tidak boleh kurang dari 0.',
                'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
                'gambar.required' => 'Gambar produk wajib diunggah.',
                'gambar.image' => 'Berkas yang diunggah harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
                'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );
    }

    /**
     * Menghapus berkas gambar lokal jika ada agar tidak meninggalkan sampah file.
     */
    private function deleteImage(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Menggabungkan daftar kategori bawaan dan kategori unik di database.
     *
     * @return Collection<int, string>
     */
    private function kategoriOptions(): Collection
    {
        $existing = Produk::query()
            ->select('kategori')
            ->distinct()
            ->pluck('kategori');

        return collect(self::DEFAULT_KATEGORI)
            ->merge($existing)
            ->unique()
            ->sort()
            ->values();
    }
}
