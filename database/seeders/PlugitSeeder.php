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
                'title' => 'Panduan Halaman Marker Buku AR',
                'content' => 'Setiap halaman kasus pada buku memiliki marker AR. Scan halaman buku untuk memunculkan objek 3D, gunakan tombol 360° untuk memutar objek, tombol Informasi untuk membaca penjelasan, dan tombol Foto untuk menyimpan momen dengan frame ke galeri HP.',
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'tutorial',
                'title' => 'Cara Menggunakan Fitur 360°, Informasi, dan Foto',
                'content' => '1. Arahkan kamera ke halaman buku kasus. 2. Setelah objek 3D muncul, tekan tombol 360° untuk melihat sekeliling objek. 3. Tekan tombol Informasi untuk membaca penjelasan 3D. 4. Tekan tombol Foto + pilih Frame untuk menyimpan gambar ke galeri Android.',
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

        $cases = [
            [
                'case_code' => 'KASUS-01',
                'marker_name' => 'Marker_Kasus_1',
                'title' => 'Kasus 1: Stop Kontak Overload',
                'object_3d_name' => 'Objek 3D Stop Kontak Bertumpuk',
                'description' => 'Halaman buku 1 menampilkan simulasi 3D stop kontak dengan beban steker berlebih.',
                'info_text' => 'Penjelasan 3D Kasus 1: Menumpuk banyak steker pada satu stop kontak dapat menyebabkan panas berlebih (overload) dan memicu korsleting. Gunakan tombol 360° untuk mengamati titik panas di sekitar terminal dan cabut perangkat yang tidak digunakan.',
                'available_endings' => ['Sudah Scan 3D', 'Sudah Baca Informasi', 'Sudah Foto AR'],
                'is_active' => true,
            ],
            [
                'case_code' => 'KASUS-02',
                'marker_name' => 'Marker_Kasus_2',
                'title' => 'Kasus 2: Kabel Terkelupas di Ruang Tamu',
                'object_3d_name' => 'Objek 3D Kabel Listrik Terkelupas',
                'description' => 'Halaman buku 2 menampilkan objek 3D kabel listrik yang isolasinya rusak.',
                'info_text' => 'Penjelasan 3D Kasus 2: Kabel yang terkelupas memperlihatkan inti tembaga bertegangan listrik sehingga berisiko menyebabkan sengatan listrik maupun percikan api. Putar objek 360° untuk melihat bagian isolasi yang rusak dan segera ganti atau lapisi dengan isolasi listrik yang aman.',
                'available_endings' => ['Sudah Scan 3D', 'Sudah Baca Informasi', 'Sudah Foto AR'],
                'is_active' => true,
            ],
            [
                'case_code' => 'KASUS-03',
                'marker_name' => 'Marker_Kasus_3',
                'title' => 'Kasus 3: Panel MCB & Pemutus Arus',
                'object_3d_name' => 'Objek 3D Panel MCB Rumah',
                'description' => 'Halaman buku 3 menampilkan objek 3D panel MCB beserta jalur pengaman arus.',
                'info_text' => 'Penjelasan 3D Kasus 3: MCB (Miniature Circuit Breaker) berfungsi memutus aliran listrik secara otomatis saat terjadi beban berlebih atau hubungan singkat. Putar tampilan 360° untuk melihat posisi saklar MCB dan jalur distribusi listrik di dalam panel.',
                'available_endings' => ['Sudah Scan 3D', 'Sudah Baca Informasi', 'Sudah Foto AR'],
                'is_active' => true,
            ],
        ];

        $caseModels = [];
        foreach ($cases as $caseData) {
            $caseModels[$caseData['case_code']] = GameCase::updateOrCreate(
                ['case_code' => $caseData['case_code']],
                $caseData
            );
        }

        PlayerProgress::updateOrCreate(
            ['user_id' => $player->id, 'game_case_id' => $caseModels['KASUS-01']->id],
            [
                'ending_achieved' => 'Sudah Foto AR',
                'notes' => 'Berhasil scan 3D, cek 360°, baca informasi, dan simpan foto frame ke galeri.',
                'played_at' => now(),
            ]
        );
    }
}
