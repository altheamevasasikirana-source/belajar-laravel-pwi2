<?php

namespace Database\Seeders;

use App\Models\GameCase;
use App\Models\PlayerScan;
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

        // 24 marker halaman buku sesuai scene ScanAR di Unity (Hal15 .. Hal58)
        $pages = [
            [
                'page' => 15,
                'title' => 'Halaman 15 — Pembuluh Menyempit & Sumbat Awal',
                'info_text' => 'Saat luka terjadi, pembuluh darah (Vaso) langsung mengerut untuk mengurangi darah yang keluar. Setelah itu trombosit (Plug) mulai berkumpul membentuk sumbat awal.',
            ],
            [
                'page' => 16,
                'title' => 'Halaman 16 — Menutup Luka dengan Kasa',
                'info_text' => 'Bantalan kasa harus diletakkan tepat di atas luka dan ditutup bersih agar kotoran serta kuman tidak masuk ke dalam luka.',
            ],
            [
                'page' => 18,
                'title' => 'Halaman 18 — Sumbat Trombosit & Jaring Fibrin',
                'info_text' => 'Sekitar 15 detik setelah luka, lem darah (Lemi/vWF) menempelkan Plug di dinding luka, lalu Trombin mengubah benang menjadi Fibrin yang menjalin jaring penguat.',
            ],
            ['page' => 20, 'title' => 'Halaman 20 — Pengantar Luka Paku Berkarat', 'info_text' => null],
            ['page' => 22, 'title' => 'Halaman 22 — Membersihkan Luka Tusuk', 'info_text' => null],
            ['page' => 28, 'title' => 'Halaman 28 — Menekan Perdarahan Luka Besar', 'info_text' => null],
            ['page' => 29, 'title' => 'Halaman 29 — Dampak Luka Tidak Ditekan', 'info_text' => null],
            ['page' => 30, 'title' => 'Halaman 30 — Penanganan di Fasilitas Kesehatan', 'info_text' => null],
            ['page' => 31, 'title' => 'Halaman 31 — Pentingnya Jahitan Luka', 'info_text' => null],
            ['page' => 33, 'title' => 'Halaman 33 — Perawatan Luka di Rumah', 'info_text' => null],
            ['page' => 35, 'title' => 'Halaman 35 — Penentuan Hasil Cerita', 'info_text' => null],
            ['page' => 39, 'title' => 'Halaman 39 — Ending Baik 2', 'info_text' => null],
            ['page' => 40, 'title' => 'Halaman 40 — Ending Netral 2', 'info_text' => null],
            ['page' => 41, 'title' => 'Halaman 41 — Ending Baik 1', 'info_text' => null],
            ['page' => 42, 'title' => 'Halaman 42 — Kamus Pembekuan Darah', 'info_text' => null],
            ['page' => 45, 'title' => 'Halaman 45 — Efek Obat Pengencer Darah', 'info_text' => null],
            ['page' => 49, 'title' => 'Halaman 49 — Pengetahuan Tambahan Darah', 'info_text' => null],
            ['page' => 51, 'title' => 'Halaman 51 — Marker Halaman 51', 'info_text' => null],
            ['page' => 53, 'title' => 'Halaman 53 — Marker Halaman 53', 'info_text' => null],
            ['page' => 54, 'title' => 'Halaman 54 — Marker Halaman 54', 'info_text' => null],
            ['page' => 55, 'title' => 'Halaman 55 — Marker Halaman 55', 'info_text' => null],
            ['page' => 56, 'title' => 'Halaman 56 — Marker Halaman 56', 'info_text' => null],
            ['page' => 57, 'title' => 'Halaman 57 — Marker Halaman 57', 'info_text' => null],
            ['page' => 58, 'title' => 'Halaman 58 — Marker Halaman 58', 'info_text' => null],
        ];

        $firstPage = null;
        foreach ($pages as $item) {
            $num = $item['page'];
            $model = GameCase::updateOrCreate(
                ['case_code' => 'HAL-' . $num],
                [
                    'page_number' => $num,
                    'marker_name' => 'Hal' . $num,
                    'title' => $item['title'],
                    'info_text' => $item['info_text'],
                    'is_active' => true,
                ]
            );

            if ($firstPage === null) {
                $firstPage = $model;
            }
        }

        if ($firstPage !== null) {
            PlayerScan::updateOrCreate(
                ['user_id' => $player->id, 'game_case_id' => $firstPage->id],
                [
                    'first_scanned_at' => now()->subMinutes(10),
                    'last_scanned_at' => now(),
                    'scan_count' => 1,
                ]
            );
        }
    }
}
