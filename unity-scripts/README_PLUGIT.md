# Panduan Koneksi Game AR Unity (PLUG IT) <-> Web Laravel

**Game (Unity)** dan **Web Admin (Laravel)** berbagi **satu database yang sama**:
- **Game (Unity, HP pemain)**:
  - Pemain cukup mengetik **nama** di layar Login → `POST /api/plugit/quick-register` membuat username `pemain_xxxxxxxx` otomatis dan token disimpan di HP (`PlayerPrefs`).
  - Saat pemain **scan halaman buku** (marker Vuforia), game mengambil **teks Informasi** dari server (`GET /api/plugit/cases/{marker_name}`) dan **mencatat scan** ke server (`POST /api/plugit/scan`, 1x per halaman per sesi; jika offline ditampung di HP lalu dikirim saat koneksi kembali).
  - Pop-up Cara Pakai, About, objek 3D, tekstur, tombol 360°, foto + frame ke galeri, dan marker tetap di dalam Unity.
- **Web Admin (`/plugit`)**:
  - **Dashboard**: ringkasan halaman buku dan halaman mana yang teks Informasinya belum diisi.
  - **Halaman Buku**: admin mengatur kode halaman, **nomor halaman**, **nama marker** (harus sama persis dengan Target Name di Vuforia), judul, dan **teks Informasi**.
  - **Pemain**: daftar akun dengan username otomatis, jumlah halaman yang sudah dibuka, *"terakhir di halaman"*, dan halaman **Riwayat** (satu baris per halaman, urut dari nomor halaman terkecil).

---

## Endpoint REST API PLUG IT

Base URL lokal (testing): `http://127.0.0.1:8000/api/plugit`  
Base URL VPS kelompok 23 (nanti saat deploy): `https://kelompok23.202.10.47.91.sslip.io/api/plugit`

| Method | Endpoint | Auth | Fungsi |
|---|---|---|---|
| `POST` | `/quick-register` | Publik | Buat akun pemain cukup dengan `name`, mengembalikan `token` & username `pemain_xxxxxxxx` |
| `GET` | `/cases` | Publik | Ambil semua halaman buku aktif |
| `GET` | `/cases/{marker_name}` | Publik | Ambil teks Informasi (`info_text`) untuk marker Vuforia tertentu (misal `Hal15`) |
| `POST` | `/scan` | Bearer Token | Catat scan halaman buku (`marker_name`, `scanned_at` opsional) ke riwayat pemain |

---

## Cara Pasang di Unity (Scene `ScanAR`)

1. Salin file C# dari `unity-scripts/` ke `Assets/Scripts/PlugIt/` di Unity:
   - `PlugitModels.cs`
   - `PlugitApiClient.cs`
   - `PlugitExampleController.cs` (untuk Login nama saja)
   - `PlugitVuforiaAutoBinder.cs` (otomatis mendeteksi seluruh `ImageTarget` `Hal15` .. `Hal58` di scene `ScanAR` tanpa perlu drag event satu per satu!)
2. Buat 1 GameObject `PlugitManager`, pasang `PlugitApiClient` (set `Base Url` ke `http://127.0.0.1:8000/api/plugit` untuk tes lokal) dan `PlugitVuforiaAutoBinder` (hubungkan `infoPanel`, `infoTitleText`, `infoDetailText`).
3. Hubungkan tombol **Informasi** di UI ke `PlugitVuforiaAutoBinder.OnClickInfoButton()`.
4. **Penting:** Pastikan **Nama Marker (Vuforia)** di Web Admin (`Hal15` .. `Hal58`) sama persis dengan **Target Name** di Vuforia Unity.
