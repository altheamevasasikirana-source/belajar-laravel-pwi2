<?php

namespace Database\Seeders;

use App\Models\GameCase;
use App\Models\Material;
use App\Models\PlayerProgress;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlugitSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin PLUG IT',
                'email' => 'admin@plugit.test',
                'role' => 'admin',
                'password' => 'admin123',
            ]
        );

        $player = User::updateOrCreate(
            ['username' => 'pemain1'],
            [
                'name' => 'Pemain Contoh',
                'email' => 'pemain1@plugit.test',
                'role' => 'player',
                'password' => 'pemain123',
            ]
        );

        $materials = [
            [
                'category' => 'belajar',
                'title' => 'Pengenalan Keamanan Kelistrikan & Stop Kontak',
                'content' => 'Pastikan tangan dalam kondisi kering sebelum menyentuh stop kontak dan jangan menumpuk terlalu banyak steker pada satu terminal.',
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'kartu',
                'title' => 'Kartu Marker AR - MCB & Panel Listrik',
                'content' => 'Arahkan kamera ke kartu marker MCB untuk melihat simulasi aliran arus dan cara memutus daya saat terjadi korsleting.',
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'tutorial',
                'title' => 'Cara Memindai Marker AR di PLUG IT',
                'content' => '1. Pilih tab Kamera AR. 2. Arahkan kamera ke kartu marker di permukaan datar dengan cahaya cukup. 3. Ikuti instruksi pada kasus.',
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($materials as $item) {
            Material::updateOrCreate(
                ['category' => $item['category'], 'title' => $item['title']],
                $item
            );
        }

        $case1 = GameCase::updateOrCreate(
            ['case_code' => 'KASUS-01'],
            [
                'title' => 'Kasus 1: Stop Kontak Overload',
                'description' => 'Simulasi penggunaan terminal listrik bertumpuk di ruang belajar.',
                'available_endings' => ['Ending Aman', 'Ending Korsleting'],
                'is_active' => true,
            ]
        );

        GameCase::updateOrCreate(
            ['case_code' => 'KASUS-02'],
            [
                'title' => 'Kasus 2: Kabel Terkelupas di Ruang Tamu',
                'description' => 'Identifikasi bahaya kabel rusak dan langkah penanganan pertama.',
                'available_endings' => ['Ending Tepat', 'Ending Kurang Tepat'],
                'is_active' => true,
            ]
        );

        PlayerProgress::updateOrCreate(
            ['user_id' => $player->id, 'game_case_id' => $case1->id],
            [
                'ending_achieved' => 'Ending Aman',
                'notes' => 'Berhasil mencabut beban berlebih sebelum MCB turun.',
                'played_at' => now(),
            ]
        );
    }
}
