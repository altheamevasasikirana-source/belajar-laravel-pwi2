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

        // 24 halaman buku sesuai Target Name Vuforia pada scene ScanAR.unity (hal15 .. hal58)
        $pages = [
            [
                'page' => 15,
                'title' => 'Halaman 15 — Kebersihan Luka Benda Tajam',
                'info_text' => 'Luka akibat terkena benda tajam perlu diperhatikan kebersihannya. Cara membersihkan dengan cara yang salah dapat menyebabkan kuman masuk dan menimbulkan risiko infeksi.',
            ],
            [
                'page' => 16,
                'title' => 'Halaman 16 — Menenangkan Anak Saat Terluka',
                'info_text' => 'Saat anak terluka, tetaplah tenang untuk memberi rasa aman. Sikap seperti itu dapat membantu anak agar tidak merasa takut.',
            ],
            [
                'page' => 18,
                'title' => 'Halaman 18 — Kuman Menghambat Penyembuhan',
                'info_text' => 'Kuman yang masuk ke dalam luka dapat menghambat proses penyembuhan akibat sudah terinfeksi. Oleh karena itu, kebersihan luka harus diperhatikan agar tidak semakin parah.',
            ],
            [
                'page' => 20,
                'title' => 'Halaman 20 — Posisi Kasa Steril dan Plester',
                'info_text' => 'Hampir benar, tetapi masih ada yang perlu diperhatikan. Meskipun plester sudah ditempel, tapi posisi kasa yang tidak tepat membuat sebagian luka masih terbuka. Akibatnya, luka tetap berisiko terkena kuman. Pastikan seluruh bagian luka tertutup kasa steril sebelum merekatkan plester.',
            ],
            [
                'page' => 22,
                'title' => 'Halaman 22 — Pemeriksaan Luka Lama Mengering',
                'info_text' => 'Luka yang lama mengering dan sulit sembuh perlu diperiksa lebih lanjut. Hal ini penting untuk memastikan bahwa luka ditangani dengan tepat.',
            ],
            [
                'page' => 28,
                'title' => 'Halaman 28 — Risiko Luka Saat Bermain di Luar',
                'info_text' => 'Bermain di luar rumah adalah hal yang menyenangkan untuk anak-anak. Namun aktivitas fisik seperti bermain bola juga memiliki risiko terjadinya cedera atau luka.',
            ],
            [
                'page' => 29,
                'title' => 'Halaman 29 — Kewaspadaan Saat Bermain Bola',
                'info_text' => 'Saat terlalu bersemangat mengejar bola, anak bisa kurang memperhatikan kondisi sekitarnya. Hal ini lah yang dapat meningkatkan kemungkinan anak tersandung atau mengalami cedera saat bermain.',
            ],
            [
                'page' => 30,
                'title' => 'Halaman 30 — Bahaya Paku Berkarat Tersembunyi',
                'info_text' => 'Benda tajam yang tersembunyi di area bermain dapat membahayakan anak. Terlebih lagi, paku berkarat yang menusuk dapat menyebabkan luka terbuka dan berisiko menimbulkan infeksi.',
            ],
            [
                'page' => 31,
                'title' => 'Halaman 31 — Risiko Luka Tusuk Dalam',
                'info_text' => 'Walaupun luka terlihat kecil, tetapi tetap berisiko bahaya jika menembus kulit cukup dalam. Kondisi ini dapat berisiko infeksi, terutama jika benda tersebut mengandung kuman.',
            ],
            [
                'page' => 33,
                'title' => 'Halaman 33 — Penanganan Luka Tusuk & Tetanus',
                'info_text' => 'Luka tusukan seperti pada kasus ini berisiko menyebabkan infeksi tetanus. Bersihkan luka dengan air mengalir dan segera periksa ke fasilitas kesehatan untuk mendapatkan penanganan yang tepat.',
            ],
            [
                'page' => 35,
                'title' => 'Halaman 35 — Bakteri pada Luka Tusukan Dalam',
                'info_text' => 'Luka tusukan yang dalam sering kali sulit dibersihkan hingga ke bagian dalam jaringan kulit. Kondisi ini membuat bakteri lebih mudah berkembang dan meningkatkan risiko komplikasi jika penanganannya tidak tepat.',
            ],
            [
                'page' => 39,
                'title' => 'Halaman 39 — Menjaga Kebersihan Halaman',
                'info_text' => 'Menjaga kebersihan halaman dapat membantu menciptakan lingkungan yang nyaman dan juga dapat mengurangi penumpukan sampah organik.',
            ],
            [
                'page' => 40,
                'title' => 'Halaman 40 — Risiko Tersangkut & Terjatuh',
                'info_text' => 'Tindakan ini cukup berisiko yang dapat menyebabkan anak kehilangan keseimbangan sehingga bisa terjatuh akibat tersangkut.',
            ],
            [
                'page' => 41,
                'title' => 'Halaman 41 — Luka Terbuka Akibat Kawat Tajam',
                'info_text' => 'Kawat tajam dapat merobek jaringan kulit sehingga menimbulkan luka terbuka dan pendarahan.',
            ],
            [
                'page' => 42,
                'title' => 'Halaman 42 — Kerusakan Pembuluh Darah Kecil',
                'info_text' => 'Pendarahan tersebut terjadi akibat rusaknya pembuluh darah kecil di bawah kulit. Jika penanganannya tidak tepat, luka berisiko mengalami infeksi akibat adanya kuman.',
            ],
            [
                'page' => 45,
                'title' => 'Halaman 45 — Menekan Perdarahan dengan Kain Bersih',
                'info_text' => 'Pendarahan pada luka tidak boleh dibiarkan begitu saja. Sebaiknya dibersihkan dan setelah itu tekan bagian yang berdarah dengan kain atau kasa bersih untuk membantu menghentikan perdarahan. Jika tidak kunjung berhenti, segera cari pertolongan medis.',
            ],
            [
                'page' => 49,
                'title' => 'Halaman 49 — Fungsi Jahitan pada Luka Robek',
                'info_text' => 'Pilihan yang tepat! Jahitan membantu menyatukan kembali tepi kulit yang terpisah sehingga jaringan dapat pulih dan membentuk lapisan kulit baru selama proses penyembuhan.',
            ],
            [
                'page' => 51,
                'title' => 'Halaman 51 — Bahaya Membuka Luka Jahitan',
                'info_text' => 'Membuka luka jahitan tanpa perawatan dapat meningkatkan risiko kontaminasi bakteri. Luka yang tidak terlindungi juga lebih rentan mengalami iritasi sehingga proses penyembuhan dapat terganggu.',
            ],
            [
                'page' => 53,
                'title' => 'Halaman 53 — Risiko Air Ember Bekas Rendaman',
                'info_text' => 'Menggunakan air dari ember bekas rendaman dapat menyebabkan luka terpapar bakteri dan kotoran. Air yang tidak bersih berisiko membawa mikroorganisme masuk ke jaringan kulit yang terluka sehingga meningkatkan kemungkinan iritasi.',
            ],
            [
                'page' => 54,
                'title' => 'Halaman 54 — Bahaya Menutup Luka dengan Kain Kotor',
                'info_text' => 'Menutup luka dengan kain kotor dapat memindahkan bakteri dan kotoran ke area yang terluka. Hal ini dapat memicu infeksi, peradangan, serta memperlambat proses penyembuhan luka.',
            ],
            [
                'page' => 55,
                'title' => 'Halaman 55 — Pemeriksaan & Vaksin Tetanus di Puskesmas',
                'info_text' => 'Segera membawa anak ke Puskesmas adalah tindakan yang tepat. Petugas kesehatan akan memeriksa luka dan riwayat imunisasi untuk menentukan apakah anak memerlukan vaksin tetanus untuk mencegah infeksi.',
            ],
            [
                'page' => 56,
                'title' => 'Halaman 56 — Bahaya Menunda Pemeriksaan Luka',
                'info_text' => 'Menunda pemeriksaan luka bukanlah tindakan yang tepat. Bakteri penyebab tetanus dapat masuk melalui luka dan menimbulkan infeksi serius.',
            ],
            [
                'page' => 57,
                'title' => 'Halaman 57 — Mengganti Kasa Bersih & Kontrol Rutin',
                'info_text' => 'Menjaga luka tetap tertutup dengan kain atau kasa bersih dan menggantinya secara rutin merupakan langkah yang tepat dan jangan lupa untuk membawa anak kontrol agar kondisi luka dapat dipantau.',
            ],
            [
                'page' => 58,
                'title' => 'Halaman 58 — Kontrol Luka Setelah Dijahit',
                'info_text' => 'Luka yang sudah dijahit tetap perlu diperiksa secara rutin. Kontrol ke dokter penting untuk memantau penyembuhan dan mencegah komplikasi.',
            ],
        ];

        $firstPage = null;
        foreach ($pages as $item) {
            $num = $item['page'];
            $model = GameCase::updateOrCreate(
                ['case_code' => 'HAL-' . $num],
                [
                    'page_number' => $num,
                    'marker_name' => 'hal' . $num,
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
