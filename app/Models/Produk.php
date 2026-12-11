<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Produk extends Model
{
    protected $table = 'produks';

    protected $primaryKey = 'id_produk';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'gambar',
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    /**
     * Format kode produk yang konsisten untuk tampilan.
     */
    public function getKodeProdukAttribute(): string
    {
        return 'PRD-'.str_pad((string) $this->id_produk, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Format harga dalam mata uang Rupiah.
     */
    public function getHargaRupiahAttribute(): string
    {
        $nilai = (float) $this->harga;
        $desimal = fmod($nilai, 1.0) > 0 ? 2 : 0;

        return 'Rp '.number_format($nilai, $desimal, ',', '.');
    }

    /**
     * Cek apakah produk memiliki berkas gambar yang valid di penyimpanan publik.
     */
    public function getHasGambarAttribute(): bool
    {
        if (empty($this->gambar)) {
            return false;
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return true;
        }

        return Storage::disk('public')->exists($this->gambar);
    }

    /**
     * URL gambar produk atau placeholder default jika kosong.
     */
    public function getGambarUrlAttribute(): string
    {
        if (! $this->has_gambar) {
            return asset('images/placeholder-produk.svg');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        if (is_file(public_path('storage/'.$this->gambar))) {
            return asset('storage/'.$this->gambar);
        }

        return route('produk.gambar', $this);
    }

    /**
     * Path absolut gambar lokal untuk kebutuhan render PDF.
     */
    public function getGambarAbsolutePathAttribute(): ?string
    {
        if (empty($this->gambar) || Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return null;
        }

        if (! Storage::disk('public')->exists($this->gambar)) {
            return null;
        }

        return Storage::disk('public')->path($this->gambar);
    }

    /**
     * Ringkasan status stok agar konsisten di frontend publik dan panel admin.
     *
     * @return array{label: string, tone: string}
     */
    public function getStatusStokAttribute(): array
    {
        if ($this->stok <= 0) {
            return ['label' => 'Habis', 'tone' => 'danger'];
        }

        if ($this->stok <= 5) {
            return ['label' => 'Stok Menipis', 'tone' => 'warning'];
        }

        return ['label' => 'Tersedia', 'tone' => 'success'];
    }
}
