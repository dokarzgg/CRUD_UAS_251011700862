<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Mengisi data awal produk toko ritel umum di berbagai kategori beserta gambar produknya.
     */
    public function run(): void
    {
        $produks = [
            [
                'nama_produk' => 'Lampu Meja Belajar LED Lipat',
                'kategori' => 'Elektronik',
                'harga' => 145000,
                'stok' => 18,
                'deskripsi' => 'Lampu meja LED tiga tingkat kecerahan dengan baterai isi ulang USB dan leher fleksibel.',
                'gambar' => 'produk/lampu-meja-led.jpg',
            ],
            [
                'nama_produk' => 'Kabel Data USB-C Fast Charging 1.5m',
                'kategori' => 'Elektronik',
                'harga' => 48000,
                'stok' => 42,
                'deskripsi' => 'Kabel pengisian daya cepat dengan pelapis nilon anyaman yang tahan tekukan.',
                'gambar' => 'produk/kabel-usb-c.jpg',
            ],
            [
                'nama_produk' => 'Kemeja Flanel Kotak Lengan Panjang',
                'kategori' => 'Fashion',
                'harga' => 185000,
                'stok' => 14,
                'deskripsi' => 'Kemeja katun flanel berpotongan reguler yang nyaman dipakai untuk aktivitas harian.',
                'gambar' => 'produk/kemeja-flanel.jpg',
            ],
            [
                'nama_produk' => 'Tas Ransel Kanvas Harian 20L',
                'kategori' => 'Fashion',
                'harga' => 235000,
                'stok' => 4,
                'deskripsi' => 'Tas ransel kanvas tebal dengan kompartemen laptop 14 inci dan saku botol samping.',
                'gambar' => 'produk/tas-ransel-kanvas.jpg',
            ],
            [
                'nama_produk' => 'Biskuit Gandum Panggang 250g',
                'kategori' => 'Makanan',
                'harga' => 24000,
                'stok' => 35,
                'deskripsi' => 'Camilan biskuit gandum renyah rendah gula kemasan kedap udara.',
                'gambar' => 'produk/biskuit-gandum.jpg',
            ],
            [
                'nama_produk' => 'Kacang Mete Panggang Original 200g',
                'kategori' => 'Makanan',
                'harga' => 58000,
                'stok' => 0,
                'deskripsi' => 'Kacang mete utuh hasil sangrai tanpa penggorengan berlebih dengan rasa gurih alami.',
                'gambar' => 'produk/kacang-mete.jpg',
            ],
            [
                'nama_produk' => 'Teh Hijau Melati Celup Isi 25',
                'kategori' => 'Minuman',
                'harga' => 19500,
                'stok' => 50,
                'deskripsi' => 'Seduhan daun teh hijau pilihan berpadu aroma bunga melati dalam kemasan kotak.',
                'gambar' => 'produk/teh-hijau-melati.jpg',
            ],
            [
                'nama_produk' => 'Kopi Arabika Gayo Bubuk 250g',
                'kategori' => 'Minuman',
                'harga' => 76000,
                'stok' => 5,
                'deskripsi' => 'Biji kopi arabika sangrai tingkat medium dengan gilingan halus untuk seduh tubruk atau V60.',
                'gambar' => 'produk/kopi-arabika-gayo.jpg',
            ],
            [
                'nama_produk' => 'Buku Catatan Hardcover A5 Dotted',
                'kategori' => 'Alat Tulis',
                'harga' => 42000,
                'stok' => 27,
                'deskripsi' => 'Buku tulis 160 halaman kertas 100gsm berpola titik halus untuk catatan kerja dan kuliah.',
                'gambar' => 'produk/buku-catatan-a5.jpg',
            ],
            [
                'nama_produk' => 'Pulpen Gel Hitam 0.5mm (Pak Isi 6)',
                'kategori' => 'Alat Tulis',
                'harga' => 28000,
                'stok' => 60,
                'deskripsi' => 'Set enam pulpen tinta gel cepat kering dengan pegangan karet ergonomis.',
                'gambar' => 'produk/pulpen-gel-hitam.jpg',
            ],
            [
                'nama_produk' => 'Botol Minum Stainless Termos 500ml',
                'kategori' => 'Perlengkapan Rumah',
                'harga' => 115000,
                'stok' => 16,
                'deskripsi' => 'Tumbler dinding ganda penahan suhu panas dan dingin hingga 8 jam dengan tutup ulir rapat.',
                'gambar' => 'produk/botol-minum-termos.jpg',
            ],
            [
                'nama_produk' => 'Kotak Penyimpanan Serbaguna Lipat 30L',
                'kategori' => 'Perlengkapan Rumah',
                'harga' => 89000,
                'stok' => 11,
                'deskripsi' => 'Wadah penyimpanan plastik kokoh dengan tutup pengunci samping untuk merapikan perlengkapan rumah.',
                'gambar' => 'produk/kotak-penyimpanan.jpg',
            ],
        ];

        foreach ($produks as $item) {
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}
