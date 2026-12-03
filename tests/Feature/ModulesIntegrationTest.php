<?php

namespace Tests\Feature;

use App\Models\Merek;
use App\Models\Pengiriman;
use App\Models\User;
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
}
