<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoVisibilityTest extends TestCase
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

    public function test_customer_profile_photo_saves_to_public_images_and_appears_in_header_and_admin_list(): void
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'Pelanggan PP Test',
            'alamat' => 'Indramayu',
            'email' => 'pp-test-' . uniqid() . '@example.com',
            'no_hp' => '081234567890',
            'password' => Hash::make('Password123!'),
        ]);

        $this->withSession([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'nama_pelanggan' => $pelanggan->nama,
        ]);

        $response = $this->postJson(route('profil.photo'), [
            'foto_profil' => UploadedFile::fake()->image('avatar-user.jpg', 300, 300),
        ]);

        $response->assertOk();

        $pelanggan->refresh();
        $this->assertNotNull($pelanggan->foto_profil);
        $this->assertStringStartsWith('images/profil-', $pelanggan->foto_profil);
        $this->createdFiles[] = $pelanggan->foto_profil;
        $this->assertFileExists(public_path($pelanggan->foto_profil));

        // Tampil di header pelanggan di samping keranjang (halaman katalog/produk & profil)
        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee($pelanggan->foto_profil);

        // Tampil di halaman daftar pelanggan admin
        $admin = Admin::create([
            'name' => 'Admin PP Test',
            'email' => 'admin-pp-' . uniqid() . '@tacfloristry.com',
            'phone' => '0812' . random_int(10000000, 99999999),
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users.index', ['search' => 'Pelanggan PP Test']))
            ->assertOk()
            ->assertSee($pelanggan->foto_profil);
    }

    public function test_admin_avatar_is_isolated_per_admin_and_store_logo_saves_to_public_images(): void
    {
        Storage::fake('local');

        $adminA = Admin::create([
            'name' => 'Admin A',
            'email' => 'admin-a-' . uniqid() . '@tacfloristry.com',
            'phone' => '0812' . random_int(10000000, 99999999),
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $adminB = Admin::create([
            'name' => 'Admin B',
            'email' => 'admin-b-' . uniqid() . '@tacfloristry.com',
            'phone' => '0813' . random_int(10000000, 99999999),
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $this->actingAs($adminA, 'admin');

        $this->postJson(route('admin.profil.avatar'), [
            'admin_avatar' => UploadedFile::fake()->image('admin-a.png', 300, 300),
        ])->assertOk();

        $logoRes = $this->postJson(route('admin.profil.logo'), [
            'store_logo' => UploadedFile::fake()->image('logo.png', 300, 300),
        ]);
        $logoRes->assertOk();

        $adminA->refresh();
        $adminB->refresh();
        $store = \App\Support\StoreProfileConfig::load();

        $this->assertNotNull($adminA->foto_profil);
        $this->assertStringStartsWith('images/admin-avatar-', (string) $adminA->foto_profil);
        $this->assertNull($adminB->foto_profil);
        $this->assertStringStartsWith('images/store-logo-', (string) $store['store_logo']);

        $this->createdFiles[] = $adminA->foto_profil;
        $this->createdFiles[] = $store['store_logo'];

        $this->assertFileExists(public_path($adminA->foto_profil));
        $this->assertFileExists(public_path($store['store_logo']));

        // Admin B upload avatarnya sendiri, tidak menimpa avatar Admin A
        $this->actingAs($adminB, 'admin');
        $this->postJson(route('admin.profil.avatar'), [
            'admin_avatar' => UploadedFile::fake()->image('admin-b.png', 300, 300),
        ])->assertOk();

        $adminA->refresh();
        $adminB->refresh();
        $this->createdFiles[] = $adminB->foto_profil;

        $this->assertNotSame($adminA->foto_profil, $adminB->foto_profil);
        $this->assertFileExists(public_path($adminA->foto_profil));
        $this->assertFileExists(public_path($adminB->foto_profil));

        // Header dashboard Admin B hanya menampilkan foto Admin B, bukan Admin A
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($adminB->foto_profil)
            ->assertDontSee($adminA->foto_profil)
            ->assertSee($store['store_logo']);

        // Header dashboard Admin A tetap menampilkan foto Admin A
        $this->actingAs($adminA, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($adminA->foto_profil)
            ->assertDontSee($adminB->foto_profil);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($store['store_logo']);
    }
}
