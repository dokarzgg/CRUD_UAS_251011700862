<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat berkas gambar PNG valid berukuran 1x1 piksel tanpa memerlukan ekstensi GD.
     */
    private function fakePngFile(string $filename = 'produk.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBytes);
    }

    public function test_database_seeder_menghasilkan_admin_dan_produk_awal(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('admin123', $admin->password));
        $this->assertGreaterThanOrEqual(8, Produk::count());
    }

    public function test_halaman_publik_dapat_diakses_tanpa_login_dan_mendukung_pencarian_serta_filter(): void
    {
        $this->seed(DatabaseSeeder::class);

        $berandaResponse = $this->get('/');
        $berandaResponse->assertOk();
        $berandaResponse->assertSee('Toko SerbaAda');
        $berandaResponse->assertSee('Telusuri Berdasarkan Kategori');
        $berandaResponse->assertSee(route('home.produk'), false);
        $berandaResponse->assertDontSee(route('login'), false);
        $berandaResponse->assertDontSee('Login Admin');

        $produkResponse = $this->get(route('home.produk'));
        $produkResponse->assertOk();
        $produkResponse->assertSee('Katalog Produk Toko');
        $produkResponse->assertSee('Kotak Penyimpanan Serbaguna Lipat 30L');
        $produkResponse->assertDontSee('pagination.next');
        $produkResponse->assertDontSee(route('login'), false);
        $produkResponse->assertDontSee('Login Admin');

        $pageTwoResponse = $this->get('/produk?page=2');
        $pageTwoResponse->assertOk();
        $pageTwoResponse->assertSee('Lampu Meja Belajar LED Lipat');

        $searchResponse = $this->get('/produk?q=Arabika&kategori=Minuman');
        $searchResponse->assertOk();
        $searchResponse->assertSee('Kopi Arabika Gayo Bubuk 250g');
        $searchResponse->assertDontSee('Lampu Meja Belajar LED Lipat');

        $emptyResponse = $this->get('/produk?q=BarangTidakAdaSamaSekali');
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Produk Tidak Ditemukan');

        $produk = Produk::firstOrFail();
        $detailResponse = $this->get(route('home.show', $produk));
        $detailResponse->assertOk();
        $detailResponse->assertSee($produk->nama_produk);
    }

    public function test_route_admin_mengalihkan_pengguna_belum_login_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/produk')->assertRedirect(route('login'));
        $this->get('/admin/produk/create')->assertRedirect(route('login'));
        $this->get('/admin/produk/export-pdf')->assertRedirect(route('login'));
    }

    public function test_login_berhasil_dan_gagal_serta_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/login')->assertOk();

        $badLogin = $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'salah-password',
        ]);
        $badLogin->assertRedirect('/login');
        $badLogin->assertSessionHasErrors('username');
        $this->assertGuest();

        $goodLogin = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
        $goodLogin->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('@admin');
        $dashboard->assertDontSee('auth()->user()->username', false);

        $logout = $this->post('/logout');
        $logout->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_crud_produk_lengkap_validasi_dan_hapus_file_gambar(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        // 1. Validasi form kosong
        $emptySubmit = $this->from(route('produk.create'))->post(route('produk.store'), []);
        $emptySubmit->assertRedirect(route('produk.create'));
        $emptySubmit->assertSessionHasErrors(['nama_produk', 'kategori', 'harga', 'stok', 'gambar']);

        // 2. Validasi harga/stok non-numerik dan file bukan gambar
        $invalidSubmit = $this->from(route('produk.create'))->post(route('produk.store'), [
            'nama_produk' => 'Tes Produk',
            'kategori' => 'Elektronik',
            'harga' => 'abc',
            'stok' => 'xyz',
            'gambar' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
        ]);
        $invalidSubmit->assertRedirect(route('produk.create'));
        $invalidSubmit->assertSessionHasErrors(['harga', 'stok', 'gambar']);

        // 3. Create produk valid + gambar
        $firstImage = $this->fakePngFile('speaker.png');
        $createResponse = $this->post(route('produk.store'), [
            'nama_produk' => 'Speaker Bluetooth Portable',
            'kategori' => 'Elektronik',
            'harga' => 275000,
            'stok' => 12,
            'deskripsi' => 'Speaker ringkas dengan baterai tahan lama.',
            'gambar' => $firstImage,
        ]);
        $createResponse->assertRedirect(route('produk.index'));
        $createResponse->assertSessionHas('success');

        $created = Produk::where('nama_produk', 'Speaker Bluetooth Portable')->firstOrFail();
        $this->assertNotNull($created->gambar);
        Storage::disk('public')->assertExists($created->gambar);
        $oldImagePath = $created->gambar;

        // 4. Read index & detail
        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee('Speaker Bluetooth Portable')
            ->assertSee('Rp 275.000');

        $this->get(route('produk.show', $created))
            ->assertOk()
            ->assertSee('Speaker Bluetooth Portable');

        // 5. Update tanpa mengganti gambar
        $updateWithoutImg = $this->put(route('produk.update', $created), [
            'nama_produk' => 'Speaker Bluetooth Portable V2',
            'kategori' => 'Elektronik',
            'harga' => 295000,
            'stok' => 15,
            'deskripsi' => 'Versi terbaru dengan koneksi stabil.',
        ]);
        $updateWithoutImg->assertRedirect(route('produk.index'));
        $created->refresh();
        $this->assertSame('Speaker Bluetooth Portable V2', $created->nama_produk);
        $this->assertSame($oldImagePath, $created->gambar);
        Storage::disk('public')->assertExists($oldImagePath);

        // 6. Update dengan gambar baru (gambar lama terhapus)
        $newImage = $this->fakePngFile('speaker-baru.png');
        $updateWithImg = $this->put(route('produk.update', $created), [
            'nama_produk' => 'Speaker Bluetooth Portable V2',
            'kategori' => 'Elektronik',
            'harga' => 295000,
            'stok' => 15,
            'deskripsi' => 'Versi terbaru dengan koneksi stabil.',
            'gambar' => $newImage,
        ]);
        $updateWithImg->assertRedirect(route('produk.index'));
        $created->refresh();
        $this->assertNotSame($oldImagePath, $created->gambar);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($created->gambar);
        $secondImagePath = $created->gambar;

        // 7. Delete data + file gambar ikut terhapus
        $deleteResponse = $this->delete(route('produk.destroy', $created));
        $deleteResponse->assertRedirect(route('produk.index'));
        $this->assertDatabaseMissing('produks', ['id_produk' => $created->id_produk]);
        Storage::disk('public')->assertMissing($secondImagePath);
    }

    public function test_export_pdf_menghasilkan_file_pdf_valid(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $response = $this->get(route('produk.pdf'));
        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('inline', (string) $response->headers->get('content-disposition'));
        $this->assertStringContainsString('laporan-data-produk.pdf', (string) $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_route_gambar_produk_menyajikan_gambar_saat_symlink_tidak_tersedia_dan_mendukung_proxy_https(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('produk.store'), [
            'nama_produk' => 'Produk Gambar Route',
            'kategori' => 'Elektronik',
            'harga' => 99000,
            'stok' => 5,
            'gambar' => $this->fakePngFile('uji-route.png'),
        ])->assertRedirect(route('produk.index'));

        $produk = Produk::where('nama_produk', 'Produk Gambar Route')->firstOrFail();

        $gambarResponse = $this->get(route('produk.gambar', $produk));
        $gambarResponse->assertOk();
        $this->assertStringStartsWith('image/', (string) $gambarResponse->headers->get('content-type'));

        $proxyHome = $this->withHeaders([
            'Host' => 'crud-uas.wasmer.app',
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'crud-uas.wasmer.app',
        ])->get(route('home.produk'));
        $proxyHome->assertOk();
        $proxyHome->assertSee('https://crud-uas.wasmer.app/gambar-produk/'.$produk->id_produk, false);
        $proxyHome->assertSee('https://crud-uas.wasmer.app/css/toko.css', false);
    }
}
