<?php

namespace Tests\Feature;

use App\Models\GameCase;
use App\Models\Material;
use App\Models\PlayerProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlugitIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_can_register_login_fetch_materials_and_save_progress_via_api(): void
    {
        $this->seed(\Database\Seeders\PlugitSeeder::class);

        // Register player baru dari Unity
        $registerResponse = $this->postJson('/api/plugit/register', [
            'name' => 'Player Baru',
            'username' => 'playerbaru',
            'password' => 'rahasia123',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.username', 'playerbaru')
            ->assertJsonPath('data.user.role', 'player');

        $token = $registerResponse->json('data.token');
        $this->assertNotEmpty($token);

        // Login ulang
        $loginResponse = $this->postJson('/api/plugit/login', [
            'login' => 'playerbaru',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true);
        $token = $loginResponse->json('data.token');

        // Ambil materi tab belajar
        $materialsResponse = $this->getJson('/api/plugit/materials?category=belajar');
        $materialsResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');

        // Ambil kasus aktif (3 kasus buku AR)
        $casesResponse = $this->getJson('/api/plugit/cases');
        $casesResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(3, 'data');

        // Ambil detail 1 kasus untuk Button Informasi 3D
        $caseDetailResponse = $this->getJson('/api/plugit/cases/KASUS-01');
        $caseDetailResponse->assertStatus(200)
            ->assertJsonPath('data.marker_name', 'Marker_Kasus_1');

        // Simpan progres kasus
        $saveProgressResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/plugit/progress', [
                'case_code' => 'KASUS-01',
                'ending_achieved' => 'Ending Aman',
                'notes' => 'Selesai via test',
            ]);

        $saveProgressResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.ending_achieved', 'Ending Aman');

        // Ambil progres pemain
        $progressResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/plugit/progress');

        $progressResponse->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_admin_can_login_manage_materials_cases_and_delete_player(): void
    {
        $this->seed(\Database\Seeders\PlugitSeeder::class);

        $player = User::where('username', 'pemain1')->firstOrFail();

        // Player biasa tidak boleh masuk panel admin
        $this->post('/plugit/login', [
            'login' => 'pemain1',
            'password' => 'pemain123',
        ])->assertSessionHas('error');

        // Admin login
        $this->post('/plugit/login', [
            'login' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/plugit');

        // Dashboard
        $this->get('/plugit')->assertStatus(200)->assertSee('Admin PLUG IT');

        // Tambah materi
        $this->post('/plugit/materials', [
            'category' => 'kartu',
            'title' => 'Kartu Uji Baru',
            'content' => 'Konten kartu uji.',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect('/plugit/materials');

        $material = Material::where('title', 'Kartu Uji Baru')->firstOrFail();
        $this->assertEquals('kartu', $material->category);

        // Update materi
        $this->put('/plugit/materials/' . $material->id, [
            'category' => 'tutorial',
            'title' => 'Tutorial Uji Update',
            'content' => 'Konten diupdate.',
            'sort_order' => 3,
            'is_active' => '1',
        ])->assertRedirect('/plugit/materials');

        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'category' => 'tutorial',
            'title' => 'Tutorial Uji Update',
        ]);

        // Tambah & hapus kasus
        $this->post('/plugit/cases', [
            'case_code' => 'KASUS-99',
            'marker_name' => 'Marker_Kasus_99',
            'title' => 'Kasus Uji',
            'object_3d_name' => 'Objek 3D Uji',
            'description' => 'Deskripsi kasus uji',
            'info_text' => 'Penjelasan lengkap untuk Button Informasi 3D.',
            'available_endings_text' => 'Ending A, Ending B',
            'is_active' => '1',
        ])->assertRedirect('/plugit/cases');

        $case = GameCase::where('case_code', 'KASUS-99')->firstOrFail();
        $this->assertEquals(['Ending A', 'Ending B'], $case->available_endings);
        $this->assertEquals('Penjelasan lengkap untuk Button Informasi 3D.', $case->info_text);

        // Hapus pemain beserta progresnya
        $this->assertDatabaseHas('player_progress', ['user_id' => $player->id]);
        $this->delete('/plugit/players/' . $player->id)->assertRedirect('/plugit/players');
        $this->assertDatabaseMissing('users', ['id' => $player->id]);
        $this->assertDatabaseMissing('player_progress', ['user_id' => $player->id]);
    }
}
