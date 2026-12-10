<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProdukPhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_dapat_disimpan_dengan_foto(): void
    {
        $user = User::create([
            'nama' => 'Admin Test',
            'email' => 'admin@test.com',
            'role' => '0',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);
        $kategori = Kategori::create([
            'nama_kategori' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        $file = UploadedFile::fake()->image('produk.jpg', 600, 600);

        $response = $this->actingAs($user)->post(route('backend.produk.store'), [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Produk Test',
            'detail' => 'Detail produk test',
            'harga' => 100000,
            'berat' => 1,
            'stok' => 10,
            'foto' => $file,
        ]);

        $response->assertRedirect(route('backend.produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Produk Test',
            'kategori_id' => $kategori->id,
        ]);

        $produk = Produk::where('nama_produk', 'Produk Test')->first();
        $this->assertNotEmpty($produk->foto);
        $this->assertFileExists(public_path('storage/img-produk/' . $produk->foto));
        $this->assertFileExists(public_path('storage/img-produk/thumb_lg_' . $produk->foto));
        $this->assertFileExists(public_path('storage/img-produk/thumb_md_' . $produk->foto));
        $this->assertFileExists(public_path('storage/img-produk/thumb_sm_' . $produk->foto));
    }
}
