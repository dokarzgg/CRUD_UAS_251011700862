<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Beranda publik dengan hero toko, ringkasan kategori, dan pratinjau produk terbaru.
     */
    public function index(): View
    {
        $totalProduk = Produk::count();
        $produkTersediaCount = Produk::query()->where('stok', '>', 0)->count();

        $kategoriRingkasan = Produk::query()
            ->selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $totalKategori = $kategoriRingkasan->count();

        $spotlightProduk = Produk::query()
            ->where('stok', '>', 0)
            ->latest('id_produk')
            ->first() ?? Produk::query()->latest('id_produk')->first();

        $produkTerbaru = Produk::query()
            ->latest('id_produk')
            ->limit(4)
            ->get();

        return view('home.index', compact(
            'totalProduk',
            'totalKategori',
            'produkTersediaCount',
            'kategoriRingkasan',
            'spotlightProduk',
            'produkTerbaru'
        ));
    }

    /**
     * Menampilkan halaman khusus Katalog Produk dengan pencarian, filter kategori, dan pagination.
     */
    public function produk(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $produks = Produk::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('nama_produk', 'like', '%'.$q.'%')
                        ->orWhere('kategori', 'like', '%'.$q.'%')
                        ->orWhere('deskripsi', 'like', '%'.$q.'%');
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori) {
                $query->where('kategori', $kategori);
            })
            ->latest('id_produk')
            ->paginate(8)
            ->withQueryString();

        $kategoris = Produk::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('home.produk', compact('produks', 'kategoris', 'q', 'kategori'));
    }

    /**
     * Menampilkan halaman detail produk publik.
     */
    public function show(Produk $produk): View
    {
        $produkTerkait = Produk::query()
            ->where('kategori', $produk->kategori)
            ->where('id_produk', '!=', $produk->id_produk)
            ->latest('id_produk')
            ->limit(3)
            ->get();

        return view('home.show', compact('produk', 'produkTerkait'));
    }

    /**
     * Menyajikan gambar produk dari disk publik ketika symlink public/storage tidak tersedia.
     */
    public function gambar(Produk $produk): BinaryFileResponse|RedirectResponse
    {
        if (empty($produk->gambar)) {
            abort(404);
        }

        if (Str::startsWith($produk->gambar, ['http://', 'https://'])) {
            return redirect()->away($produk->gambar);
        }

        abort_unless(Storage::disk('public')->exists($produk->gambar), 404);

        return response()->file(
            Storage::disk('public')->path($produk->gambar),
            ['Cache-Control' => 'public, max-age=86400']
        );
    }
}
