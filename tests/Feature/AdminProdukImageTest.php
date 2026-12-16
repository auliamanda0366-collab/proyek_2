<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProdukImageTest extends TestCase
{
    use DatabaseTransactions;

    /** @var array<int, string> */
    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $relativePath) {
            $fullPath = public_path($relativePath);
            if (File::isFile($fullPath)) {
                File::delete($fullPath);
            }
        }

        parent::tearDown();
    }

    private function actingAsAdmin(): Admin
    {
        $admin = Admin::create([
            'name' => 'Admin Test',
            'email' => 'admin-test-' . uniqid() . '@tacfloristry.com',
            'phone' => '0812' . random_int(10000000, 99999999),
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin, 'admin');

        return $admin;
    }

    public function test_admin_store_and_update_product_saves_image_to_public_images_and_visible_to_users(): void
    {
        Storage::fake('local');
        $this->actingAsAdmin();

        $kategori = Kategori::create([
            'nama_kategori' => 'Buket Uji ' . uniqid(),
            'deskripsi_kategori' => 'Fresh Floral',
        ]);

        $storeResponse = $this->post(route('admin.produk.store'), [
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Buket Uji Deploy',
            'deskripsi_produk' => 'Buket mawar segar',
            'harga_small' => 100000,
            'harga_medium' => 150000,
            'harga_large' => 200000,
            'status_produk' => 'tersedia',
            'gambar' => UploadedFile::fake()->image('buket-uji.jpg', 400, 400),
        ]);

        $storeResponse->assertRedirect(route('admin.produk.index'));

        $produk = Produk::where('nama_produk', 'Buket Uji Deploy')->latest('id_produk')->firstOrFail();
        $firstImagePath = $produk->gambar;
        $this->createdFiles[] = $firstImagePath;

        $this->assertStringStartsWith('images/produk-', $firstImagePath);
        $this->assertFileExists(public_path($firstImagePath));

        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee($firstImagePath);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($firstImagePath);

        $updateResponse = $this->put(route('admin.produk.update', $produk->id_produk), [
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Buket Uji Deploy Baru',
            'deskripsi_produk' => 'Buket mawar segar edisi baru',
            'harga_small' => 110000,
            'harga_medium' => 160000,
            'harga_large' => 210000,
            'status_produk' => 'tersedia',
            'gambar' => UploadedFile::fake()->image('buket-baru.png', 400, 400),
        ]);

        $updateResponse->assertRedirect(route('admin.produk.index'));

        $produk->refresh();
        $secondImagePath = $produk->gambar;
        $this->createdFiles[] = $secondImagePath;

        $this->assertNotSame($firstImagePath, $secondImagePath);
        $this->assertStringStartsWith('images/produk-', $secondImagePath);
        $this->assertFileExists(public_path($secondImagePath));
        $this->assertFileDoesNotExist(public_path($firstImagePath));

        $this->delete(route('admin.produk.destroy', $produk->id_produk))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertFileDoesNotExist(public_path($secondImagePath));
    }
}
