<?php

namespace Tests\Feature;

use App\Models\Alamat;
use App\Models\Merek;
use App\Models\Pengiriman;
use App\Models\Produk;
use App\Models\User;
use App\Models\Varian;
use App\Models\Voucher;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulesIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_and_navigation_routes_render(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Nusacart');
        $this->get('/login')->assertStatus(200)->assertSee('Login sebagai Admin');
    }

    public function test_rbac_admin_and_staff_access(): void
    {
        $this->seed(UserSeeder::class);

        $this->get('/modul')->assertRedirect('/login');

        $this->get('/login-staff')->assertRedirect('/modul');
        $this->get('/modul')->assertStatus(200)->assertSee('staff');
        $this->delete('/modul/1')->assertStatus(403);

        $this->post('/logout')->assertRedirect('/login');

        $this->get('/login-admin')->assertRedirect('/modul');
        $this->get('/modul')->assertStatus(200)->assertSee('admin');
        $this->delete('/modul/1')->assertRedirect('/modul');
    }

    public function test_users_api_crud(): void
    {
        $createResponse = $this->postJson('/api/users', [
            'name' => 'Test API User',
            'email' => 'apiuser@example.com',
            'password' => 'secret123',
        ]);
        $createResponse->assertStatus(201);
        $userId = $createResponse->json('data.id');

        $this->getJson('/api/users')->assertStatus(200);
        $this->getJson("/api/users/{$userId}")->assertStatus(200);

        $this->putJson("/api/users/{$userId}", [
            'name' => 'Updated User',
            'email' => 'apiuser@example.com',
        ])->assertStatus(200);

        $this->deleteJson("/api/users/{$userId}")->assertStatus(204);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_merek_api_crud(): void
    {
        $createResponse = $this->postJson('/api/merek', [
            'nama_merek' => 'Nusantara Brand',
        ]);
        $createResponse->assertStatus(201);
        $merekId = $createResponse->json('data.id');

        $this->getJson('/api/merek')->assertStatus(200)->assertJsonFragment(['nama_merek' => 'Nusantara Brand']);
        $this->getJson("/api/merek/{$merekId}")->assertStatus(200);

        $this->putJson("/api/merek/{$merekId}", [
            'nama_merek' => 'Nusantara Pro',
        ])->assertStatus(200);

        $this->deleteJson("/api/merek/{$merekId}")->assertStatus(204);
        $this->assertNull(Merek::find($merekId));
    }

    public function test_pengiriman_crud(): void
    {
        $this->get('/pengiriman')->assertStatus(200);
        $this->get('/layanan')->assertStatus(200);

        $this->post('/layanan', [
            'kurir' => 'JNE',
            'layanan' => 'reguler',
            'zona' => 'jabodetabek',
            'status' => 'aktif',
        ])->assertRedirect('/layanan');

        $pengiriman = Pengiriman::firstOrFail();

        $this->get('/pengiriman')->assertStatus(200)->assertSee('JNE');
        $this->get("/pengiriman/{$pengiriman->id}/edit")->assertStatus(200);

        $this->put("/pengiriman/{$pengiriman->id}", [
            'kurir' => 'JNE Express',
            'layanan' => 'express',
            'zona' => 'nasional',
            'status' => 'aktif',
        ])->assertRedirect('/pengiriman');

        $this->assertDatabaseHas('pengiriman', ['kurir' => 'JNE Express']);

        $this->delete("/pengiriman/{$pengiriman->id}")->assertRedirect('/pengiriman');
        $this->assertDatabaseMissing('pengiriman', ['id' => $pengiriman->id]);
    }

    public function test_profil_and_alamat_crud(): void
    {
        $this->seed(UserSeeder::class);

        $this->get('/profil')->assertStatus(200)->assertSee('Claudia Azzahra');
        $this->get('/alamat')->assertStatus(200)->assertSee('Daftar Alamat Tersimpan');

        $this->post('/alamat', [
            'nama' => 'Claudia',
            'alamat' => 'Jl. Telekomunikasi No. 1 Bandung',
            'telepon' => '081234567890',
        ])->assertRedirect('/alamat');

        $alamat = Alamat::firstOrFail();

        $this->get('/alamat')->assertStatus(200)->assertSee('Jl. Telekomunikasi No. 1 Bandung');
        $this->get("/alamat?edit={$alamat->id}")->assertStatus(200)->assertSee('Edit Alamat');

        $this->put("/alamat/{$alamat->id}", [
            'nama' => 'Claudia Azzahra',
            'alamat' => 'Jl. Bojongsoang No. 10 Bandung',
            'telepon' => '081299998888',
        ])->assertRedirect('/alamat');

        $this->assertDatabaseHas('tb_alamat', ['nama' => 'Claudia Azzahra']);

        $this->delete("/alamat/{$alamat->id}")->assertRedirect('/alamat');
        $this->assertDatabaseMissing('tb_alamat', ['id' => $alamat->id]);
    }

    public function test_rio_merek_produk_varian_web_crud(): void
    {
        $this->get('/merek')->assertStatus(200);
        $this->get('/merek/create')->assertStatus(200);

        $this->post('/merek', ['nama_merek' => 'Erigo'])->assertRedirect('/merek');
        $merek = Merek::firstOrFail();

        $this->get("/merek/{$merek->id}/edit")->assertStatus(200);
        $this->put("/merek/{$merek->id}", ['nama_merek' => 'Erigo Indonesia'])->assertRedirect('/merek');

        $this->get('/produk')->assertStatus(200);
        $this->get('/produk/create')->assertStatus(200);

        $this->post('/produk', [
            'nama_produk' => 'Kaos Polos',
            'merek_id' => $merek->id,
            'harga' => 99000,
            'berat_gram' => 250,
            'panjang_cm' => 30,
            'lebar_cm' => 25,
            'tinggi_cm' => 3,
        ])->assertRedirect('/produk');

        $produk = Produk::firstOrFail();
        $this->get("/produk/{$produk->id}/edit")->assertStatus(200);
        $this->put("/produk/{$produk->id}", [
            'nama_produk' => 'Kaos Oversize',
            'merek_id' => $merek->id,
            'harga' => 119000,
            'berat_gram' => 300,
            'panjang_cm' => 32,
            'lebar_cm' => 26,
            'tinggi_cm' => 4,
        ])->assertRedirect('/produk');

        $this->get('/varian')->assertStatus(200);
        $this->get('/varian/create')->assertStatus(200);
        $this->post('/varian', [
            'produk_id' => $produk->id,
            'warna' => 'Hitam',
            'ukuran' => 'L',
            'stok' => 25,
        ])->assertRedirect('/varian');

        $varian = Varian::firstOrFail();
        $this->delete("/varian/{$varian->id}")->assertRedirect('/varian');
        $this->delete("/produk/{$produk->id}")->assertRedirect('/produk');
        $this->delete("/merek/{$merek->id}")->assertRedirect('/merek');

        $this->assertDatabaseMissing('varian', ['id' => $varian->id]);
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
        $this->assertDatabaseMissing('merek', ['id' => $merek->id]);
    }

    public function test_rahma_voucher_crud(): void
    {
        $this->get('/voucher')->assertStatus(200);
        $this->get('/voucher/create')->assertStatus(200);

        $this->post('/voucher', [
            'kode_voucher' => 'NUSACART10',
            'jenis_diskon' => 'persen',
            'nilai_diskon' => 10,
            'syarat_min_belanja' => 100000,
        ])->assertRedirect('/voucher');

        $voucher = Voucher::firstOrFail();
        $this->get('/voucher')->assertStatus(200)->assertSee('NUSACART10');
        $this->get("/voucher/{$voucher->id}/edit")->assertStatus(200);

        $this->put("/voucher/{$voucher->id}", [
            'kode_voucher' => 'NUSACART20K',
            'jenis_diskon' => 'nominal',
            'nilai_diskon' => 20000,
            'syarat_min_belanja' => 150000,
        ])->assertRedirect('/voucher');

        $this->assertDatabaseHas('vouchers', ['kode_voucher' => 'NUSACART20K']);

        $this->delete("/voucher/{$voucher->id}")->assertRedirect('/voucher');
        $this->assertDatabaseMissing('vouchers', ['id' => $voucher->id]);
    }

    public function test_email_password_login_and_logout_flow(): void
    {
        $this->seed(UserSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('Login');

        $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'password123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        $this->get('/')->assertStatus(200)->assertSee('Administrator')->assertSee('Logout');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
