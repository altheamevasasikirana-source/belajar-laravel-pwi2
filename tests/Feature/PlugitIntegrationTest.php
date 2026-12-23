<?php

namespace Tests\Feature;

use App\Models\GameCase;
use App\Models\PlayerScan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlugitIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_quick_register_fetch_info_and_record_scan_via_api(): void
    {
        $this->seed(\Database\Seeders\PlugitSeeder::class);

        // Quick register hanya dengan nama
        $quickResponse = $this->postJson('/api/plugit/quick-register', [
            'name' => 'Rafi Kecil',
        ]);

        $quickResponse->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.name', 'Rafi Kecil')
            ->assertJsonPath('data.user.role', 'player');

        $username = $quickResponse->json('data.user.username');
        $this->assertStringStartsWith('pemain_', $username);

        $token = $quickResponse->json('data.token');
        $this->assertNotEmpty($token);

        // Ambil daftar halaman buku dan detail berdasarkan marker_name
        $this->getJson('/api/plugit/cases')
            ->assertStatus(200)
            ->assertJsonCount(24, 'data');

        $this->getJson('/api/plugit/cases/hal16')
            ->assertStatus(200)
            ->assertJsonPath('data.case_code', 'HAL-16')
            ->assertJsonPath('data.marker_name', 'hal16')
            ->assertJsonPath('data.page_number', 16);

        // Catat scan halaman (termasuk dengan scanned_at dari antrean offline)
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/plugit/scan', [
                'marker_name' => 'hal15',
                'scanned_at' => '2026-12-23T08:00:00Z',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.page_number', 15)
            ->assertJsonPath('data.scan_count', 1);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/plugit/scan', [
                'marker_name' => 'hal16',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.page_number', 16)
            ->assertJsonPath('data.scan_count', 1);

        $player = User::where('username', $username)->firstOrFail();
        $this->assertEquals(2, PlayerScan::where('user_id', $player->id)->count());
    }

    public function test_admin_can_manage_book_pages_and_view_player_scan_history(): void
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

        $this->get('/plugit')->assertStatus(200)->assertSee('Dashboard');
        $this->get('/plugit/players')->assertStatus(200)->assertSee('Akun Pemain');
        $this->get('/plugit/players/' . $player->id . '/riwayat')
            ->assertStatus(200)
            ->assertSee('Riwayat Scan')
            ->assertSee('15');

        // Tambah & edit halaman buku beserta nomor halaman
        $this->post('/plugit/cases', [
            'case_code' => 'HAL-43',
            'page_number' => 43,
            'marker_name' => 'Marker_Hemofilia',
            'title' => 'Hemofilia',
            'info_text' => 'Penjelasan Hemofilia untuk tombol Informasi.',
            'is_active' => '1',
        ])->assertRedirect('/plugit/cases');

        $case = GameCase::where('case_code', 'HAL-43')->firstOrFail();
        $this->assertEquals(43, $case->page_number);

        $this->put('/plugit/cases/' . $case->id, [
            'case_code' => 'HAL-43',
            'page_number' => 44,
            'marker_name' => 'Marker_Hemofilia',
            'title' => 'Hemofilia Update',
            'info_text' => 'Teks informasi terbaru.',
            'is_active' => '1',
        ])->assertRedirect('/plugit/cases');

        $this->assertDatabaseHas('game_cases', [
            'id' => $case->id,
            'page_number' => 44,
            'info_text' => 'Teks informasi terbaru.',
        ]);

        // Hapus pemain beserta riwayat scannya
        $this->assertDatabaseHas('player_scans', ['user_id' => $player->id]);
        $this->delete('/plugit/players/' . $player->id)->assertRedirect('/plugit/players');
        $this->assertDatabaseMissing('users', ['id' => $player->id]);
        $this->assertDatabaseMissing('player_scans', ['user_id' => $player->id]);
    }
}
