# Panduan Koneksi Game AR Unity (PLUG IT) <-> Web Laravel (PWI 2)

Arsitektur proyek ini menghubungkan **Game AR Unity (Mobile)** dan **Web Admin Laravel** ke **satu database yang sama** melalui **REST API (JSON)**, persis seperti skema tugas PWI 2:

- **Web Admin (`/plugit`)**: Tempat admin/dosen login, melihat tabel progres pemain, mengelola CRUD materi (tab **Belajar**, **Kartu**, **Tutorial**), mengelola CRUD kasus, dan menghapus data pemain tertentu.
- **REST API (`/api/plugit/*`)**: Jembatan JSON antara Unity dan database Laravel.
- **Unity (`unity-scripts/`)**: Script C# siap pakai menggunakan `UnityWebRequest` untuk Register/Login pemain, mengambil materi & gambar dari server, mengambil daftar kasus, serta mengirim progres kasus & ending ke server.

---

## 1. Setup Laravel di Lokal

1. Buat database baru di MySQL (misalnya `plugit_db`) dan pastikan di `.env` sudah terpasang `DB_DATABASE=plugit_db` agar terpisah dari database praktikum (`belajar_laravel`).
2. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate
   php artisan db:seed --class=PlugitSeeder
   ```
3. Jalankan server Laravel (tambahkan `--host=0.0.0.0` jika ingin diakses dari HP dalam 1 Wi-Fi):
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
4. Buka panel admin web di browser:
   - URL: `http://127.0.0.1:8000/plugit/login`
   - Akun Admin default: username `admin` | password `admin123`
   - Akun Pemain contoh: username `pemain1` | password `pemain123`

---

## 2. Daftar Endpoint REST API PLUG IT

Base URL lokal: `http://127.0.0.1:8000/api/plugit`

| Method | Endpoint | Auth | Fungsi |
|---|---|---|---|
| `POST` | `/register` | Publik | Daftar akun pemain baru (`name`, `username`, `email` opsional, `password`) |
| `POST` | `/login` | Publik | Login pemain (`login` atau `username`/`email`, `password`), mengembalikan Bearer `token` |
| `GET` | `/materials` | Publik | Ambil semua materi aktif (filter optional `?category=belajar\|kartu\|tutorial`) |
| `GET` | `/materials/{id}` | Publik | Detail 1 materi |
| `GET` | `/cases` | Publik | Ambil semua kasus aktif (`case_code`, `title`, `description`, `available_endings`) |
| `GET` | `/me` | Bearer Token | Profil pemain & daftar progresnya |
| `POST` | `/logout` | Bearer Token | Menghapus token sesi pemain |
| `GET` | `/progress` | Bearer Token | Daftar kasus yang sudah dimainkan & ending-nya |
| `POST` | `/progress` | Bearer Token | Simpan/update progres (`case_code` atau `game_case_id`, `ending_achieved`, `notes` opsional) |

---

## 3. Cara Pasang di Unity

1. Salin 3 file C# dari folder `unity-scripts/` ke folder `Assets/Scripts/PlugIt/` di project Unity Anda:
   - `PlugitModels.cs`
   - `PlugitApiClient.cs`
   - `PlugitExampleController.cs` (referensi pemakaian UI)
2. Buat GameObject kosong bernama `PlugitApiManager`, lalu pasang komponen `PlugitApiClient`.
3. Di Inspector `PlugitApiClient`, atur `Base Url`:
   - Testing di Unity Editor (laptop yang sama): `http://127.0.0.1:8000/api/plugit`
   - Testing di HP Android lewat Wi-Fi yang sama: `http://<IP-LAPTOP>:8000/api/plugit`
   - Setelah deploy ke VPS: `https://domain-kamu.com/api/plugit` (atau `http://<IP-VPS>/api/plugit`)
4. **Catatan Android HTTP (Non-HTTPS)**: Jika saat testing masih memakai `http://` (belum HTTPS), aktifkan **Allow downloads over HTTP** di `Project Settings > Player > Android > Other Settings > Configuration`.

---

## 4. Checklist Deploy ke VPS

1. Upload project Laravel ke VPS, atur `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-atau-ip-vps`, dan koneksi MySQL VPS).
2. Jalankan `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --force`, dan `php artisan db:seed --class=PlugitSeeder --force`.
3. Pastikan folder `public/uploads/materials` writable oleh web server (`www-data`) agar upload gambar materi dari web admin berjalan lancar.
4. Ganti `baseUrl` di `PlugitApiClient` Unity ke URL VPS, lalu build APK.
