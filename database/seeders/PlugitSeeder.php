<?php

namespace Database\Seeders;

use App\Models\GameCase;
use App\Models\Material;
use App\Models\PlayerProgress;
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

        $materials = [
            [
                'category' => 'belajar',
                'title' => 'Mekanisme Pembekuan Darah (4 Tahap)',
                'content' => "1. Pembuluh menyempit (Vaso mengerut sekitar 30 menit untuk mengurangi darah keluar).\n2. Sumbat sementara (Sekitar 15 detik hingga 3 menit, Lemi/vWF menempelkan Plug/trombosit ke dinding luka).\n3. Jaring penguat (Trombin mengubah benang menjadi Fibrin untuk mengunci sumbat luka).\n4. Pengerutan dan perbaikan (Tepi pembuluh mendekat, sel memperbaiki dinding, dan luka menutup).",
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'belajar',
                'title' => 'Kenalan dengan Tokoh Pembekuan Darah',
                'content' => "Plug: keping penambal luka (trombosit) yang dibuat di sumsum tulang.\nVaso: dinding pembuluh darah yang mengerut saat terluka.\nLemi: lem darah (vWF) yang menempelkan Plug ke dinding luka.\nTiri: pemicu luka dari jaringan yang rusak.\nTrombin: pemberi aba-aba yang membentuk benang penguat.\nFibrin: benang penguat yang menjalin jaring pengunci sumbat luka.",
                'image_path' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'category' => 'belajar',
                'title' => 'Penyakit Dalam Darah: Hemofilia, Trombosis, dan Efek Obat',
                'content' => "Hemofilia: penyakit darah bawaan karena kekurangan faktor penguat darah (Faktor VIII), sehingga darah lebih lama membeku (gejala: sendi bengkak, memar besar, mimisan).\nTrombosis: gumpalan darah yang terbentuk di tempat yang tidak seharusnya (misal di kaki; gejala: kaki bengkak dan nyeri di satu sisi, berisiko menyumbat pembuluh lain).\nEfek Obat Pengencer Darah: Aspirin dan obat pereda nyeri NSAID dapat membuat trombosit (Plug) kurang bekerja baik sehingga memar dan mimisan lebih mudah muncul.",
                'image_path' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'category' => 'kartu',
                'title' => 'Panduan Marker Buku AR PLUG IT!',
                'content' => 'Cari halaman buku yang bertanda ikon tetesan darah dengan tanda +. Arahkan kamera aplikasi PLUG IT! ke gambar marker untuk memunculkan objek 3D pembekuan darah. Halaman dengan tanda centang hijau menandakan langkah belum selesai atau tidak memakai scan AR.',
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'tutorial',
                'title' => 'Cara Menggunakan Fitur 360°, Informasi, dan Foto AR',
                'content' => "1. Scan halaman kasus bertanda tetesan darah + hingga objek 3D muncul.\n2. Tekan tombol 360° untuk melihat sekeliling objek 3D dari buku.\n3. Tekan tombol Informasi untuk membaca penjelasan medis dari objek 3D tersebut.\n4. Tekan tombol Foto dan pilih Frame untuk menyimpan gambar ke galeri HP Android.",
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

        $sixEndings = [
            'Ending Baik 1 - Sembuh bersih (Penolong Cepat)',
            'Ending Baik 2 - Sadar dan memperbaiki (Penolong Teliti)',
            'Ending Netral 1 - Sembuh lebih lambat (Penolong Sabar)',
            'Ending Netral 2 - Pemeriksaan tertunda (Penolong Sabar)',
            'Ending Buruk 1 - Luka bengkak dan bernanah (Penolong Belajar)',
            'Ending Buruk 2 - Tetanus atau perdarahan tidak berhenti (Penolong Waspada)',
        ];

        $cases = [
            [
                'case_code' => 'KASUS-01',
                'page_number' => 10,
                'marker_name' => 'Marker_Bab_1',
                'title' => 'Bab 1: Pisau di Dapur',
                'object_3d_name' => 'Objek 3D Pembekuan Darah - Luka Gores Lutut',
                'description' => 'Rafi membantu Ibu memotong sayur lalu pisau jatuh menggores lututnya. Pemain membantu keputusan membersihkan luka dengan air mengalir, menutup kasa tepat di atas luka, dan kontrol setelah dua hari.',
                'info_text' => 'Penjelasan 3D Bab 1 (Pisau di Dapur): Saat lutut Rafi tergores pisau, Vaso (dinding pembuluh) langsung mengerut sekitar 30 menit untuk mengurangi darah keluar. Sekitar 15 detik kemudian, Lemi (vWF) menempelkan Plug (trombosit) membentuk sumbat dalam 1-3 menit, lalu Trombin dan Fibrin menjalin jaring penguat. Mencuci luka dengan air kotor atau menutup kasa tidak tepat membuat kuman masuk dan memperlambat penyembuhan.',
                'available_endings' => $sixEndings,
                'is_active' => true,
            ],
            [
                'case_code' => 'KASUS-02',
                'page_number' => 20,
                'marker_name' => 'Marker_Bab_2',
                'title' => 'Bab 2: Paku di Halaman',
                'object_3d_name' => 'Objek 3D Kuman Tetanus - Luka Tusuk Paku Berkarat',
                'description' => 'Rafi menginjak paku berkarat saat bermain bola bersama Ayah di halaman. Pemain memilih tindakan mencuci dengan air mengalir dan segera ke puskesmas untuk suntik tetanus.',
                'info_text' => 'Penjelasan 3D Bab 2 (Paku di Halaman): Meskipun lukanya tampak kecil, paku berkarat membawa kuman tetanus yang masuk ke dalam luka tusuk dan menyerang saraf serta otot (gejalanya bisa berupa rahang kaku dan sulit membuka mulut). Luka harus dicuci dengan air bersih mengalir dan segera diperiksakan ke puskesmas untuk mendapatkan suntikan tetanus.',
                'available_endings' => $sixEndings,
                'is_active' => true,
            ],
            [
                'case_code' => 'KASUS-03',
                'page_number' => 27,
                'marker_name' => 'Marker_Bab_3',
                'title' => 'Bab 3: Kawat di Pagar',
                'object_3d_name' => 'Objek 3D Tekanan & Jahitan - Luka Robek Lengan',
                'description' => 'Lengan Rafi tersangkut kawat tajam saat membantu Kak Dina membersihkan kebun sehingga darah keluar cukup banyak. Pemain memilih menekan luka dengan kain bersih, menjahit di puskesmas, dan merawat luka.',
                'info_text' => 'Penjelasan 3D Bab 3 (Kawat di Pagar): Pada luka robek besar dengan perdarahan deras, luka harus ditekan dengan kain bersih dan dibebat terlebih dahulu agar darah berkurang sebelum bekuan sempat terbentuk. Setelah itu, luka perlu segera dibersihkan dan dijahit oleh perawat di puskesmas agar tepi luka menyatu, bekuan darah bertahan kokoh, dan terhindar dari kuman.',
                'available_endings' => $sixEndings,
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
                'ending_achieved' => 'Ending Baik 1 - Sembuh bersih (Penolong Cepat)',
                'notes' => 'Membersihkan luka dengan air mengalir, menutup kasa tepat di atas luka, dan rutin merawat luka.',
                'played_at' => now(),
            ]
        );

        PlayerScan::updateOrCreate(
            ['user_id' => $player->id, 'game_case_id' => $caseModels['KASUS-01']->id],
            [
                'first_scanned_at' => now()->subMinutes(10),
                'last_scanned_at' => now(),
                'scan_count' => 1,
            ]
        );
    }
}
