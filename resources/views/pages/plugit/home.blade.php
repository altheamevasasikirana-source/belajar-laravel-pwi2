<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
<title>PLUG IT! — Buku AR pertolongan pertama pada luka</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
<style>
/* 1. Warna dan dasar */
:root{--biru:#0166b3;--navy:#1f3a5f;--merah:#e0413c;--krem:#fdf5e7;--garis:#f0dfc2;--teks:#1f2a44}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font:17px/1.65 Nunito,sans-serif;background:var(--krem);color:var(--teks);overflow-x:hidden}
h1,h2,h3,.btn,footer b{font-family:Fredoka,sans-serif;line-height:1.2}
h2{color:var(--biru);font-size:34px;margin-bottom:14px}
body:before,body:after{content:"";position:fixed;border-radius:50%;z-index:-1;width:300px;height:300px}
body:before{left:-110px;top:160px;background:#e3f0fa}
body:after{right:-100px;bottom:60px;background:#fde3e1}

/* 2. Bar atas dan footer */
header{position:sticky;top:0;z-index:10;height:68px;display:flex;justify-content:space-between;align-items:center;padding:0 32px;background:var(--biru);box-shadow:0 2px 8px rgba(31,42,68,.2)}
.logo{height:44px}
.kanan{display:flex;align-items:center;gap:14px}
.lunalta{height:30px}
footer{margin-top:32px;padding:24px 20px;text-align:center;font-size:14px;color:#6b7388;background:#fffdf8;border-top:1px solid var(--garis)}
footer b{color:var(--biru)}

/* 3. Tombol */
.btn{display:block;text-align:center;text-decoration:none;font-weight:700;border:2px solid var(--biru);color:var(--biru);border-radius:99px;padding:10px 22px}
.btn-merah{background:var(--merah);border-color:var(--merah);color:#fff}
.btn-login{background:#fff;border-color:#fff;padding:5px 16px;font-size:15px}

/* 4. Bagian pembuka */
.bagian{max-width:1140px;margin:0 auto;padding:32px 20px;min-height:calc(85vh - 68px);display:flex;flex-direction:column;justify-content:center;scroll-margin-top:68px}
.pembuka{display:grid;grid-template-columns:1.2fr 1fr;gap:40px;align-items:center;align-content:center}
.judul{display:block;width:100%;max-width:520px}
.pembuka p{max-width:34em;margin:16px 0 24px}
.pembuka .btn{width:300px;max-width:100%;margin-bottom:12px}
.sampul{justify-self:center;width:100%;max-width:min(440px,52vh);border:8px solid #fff;border-radius:18px;transform:rotate(2deg);box-shadow:0 18px 40px rgba(31,42,68,.25)}

/* 5. Tentang buku */
.tentang{display:grid;grid-template-columns:1fr 1.2fr;gap:40px;align-items:center;align-content:center}
.fitur{display:grid;grid-template-columns:1fr 1fr;gap:16px}

/* 6. Cara memakai */
.tengah{text-align:center;margin-bottom:28px}
.langkah{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;list-style:none}

/* 7. Kartu (dipakai di bagian 5 dan 6) */
.kartu{background:#fff;border:1px solid var(--garis);border-radius:24px;padding:22px;transition:transform .2s,box-shadow .2s}
.kartu:hover{transform:translateY(-6px);box-shadow:0 14px 28px rgba(31,42,68,.12)}
.angka{display:inline-block;width:46px;height:46px;line-height:46px;text-align:center;border-radius:14px;color:#fff;background:var(--biru);font:700 20px/46px Fredoka,sans-serif;margin-bottom:12px}
.kartu:nth-child(even) .angka{background:var(--merah)}
.kartu h3{font-size:19px;margin-bottom:6px}
.kartu p{font-size:15px;line-height:1.55}
.ikon{display:block;width:76px;height:76px;margin-top:10px}

/* 8. Tablet dan HP */
@media(max-width:900px){
  .bagian{min-height:0}
  .pembuka,.tentang{grid-template-columns:1fr;text-align:center}
  .judul,.pembuka p,.pembuka .btn{margin-left:auto;margin-right:auto}
  .sampul{max-width:min(360px,80%)}
  .langkah{grid-template-columns:1fr 1fr}
}
@media(max-width:520px){
  header{padding:0 14px}
  .lunalta{height:22px}
  .fitur,.langkah{grid-template-columns:1fr}
}
</style>
</head>
<body>
<header>
    <img class="logo" src="{{ asset('images/plugit-logo.png') }}" alt="PLUG IT!">
    <div class="kanan">
        <a class="btn btn-login" href="{{ url('/plugit/login') }}">Login Admin</a>
        <img class="lunalta" src="{{ asset('images/beranda-lunalta.png') }}" alt="Lunalta">
    </div>
</header>

<main>
<section class="bagian pembuka">
    <div>
        <h1><img class="judul" src="{{ asset('images/beranda-judul.png') }}" alt="PLUG IT! Stop the Bleeding, Save the Body"></h1>
        <p>Buku cerita dengan Augmented Reality (AR). Arahkan kamera HP ke halaman buku, lalu objek 3D muncul di layar.</p>
        <a class="btn btn-merah" href="#cara-main">Lihat cara memainkannya</a>
        
        @php($linkDrive = '')
        <a class="btn" href="{{ $linkDrive ?: 'https://drive.google.com/drive/folders/1quFJy_Dwks8Ok34xMW53fjxn7z5TL4Gv?usp=sharing' }}" target="_blank" rel="noopener">Download Aplikasi &amp; Buku</a>
    </div>
    <img class="sampul" src="{{ asset('images/beranda-sampul.jpg') }}" alt="Sampul buku PLUG IT!">
</section>

<section class="bagian tentang">
    <div>
        <h2>Tentang buku</h2>
        <p>Rafi selalu ditemani Plug, keping penambal luka di dalam darahnya. Dari pisau dapur sampai kawat pagar, setiap luka membawa Rafi ke pilihan yang harus diambil.</p>
    </div>
    <div class="fitur">
        <div class="kartu"><span class="angka">🩸</span><p>Mengenal cara darah berhenti saat terluka.</p></div>
        <div class="kartu"><span class="angka">🩹</span><p>Mengenali jenis luka dan cara menanganinya.</p></div>
        <div class="kartu"><span class="angka">🔬</span><p>Mengenali penyakit darah yang sering terjadi.</p></div>
        <div class="kartu"><span class="angka">💡</span><p>Berlatih mengambil keputusan yang tepat.</p></div>
    </div>
</section>

<section class="bagian" id="cara-main">
    <h2 class="tengah">Cara memakai aplikasi dan scan buku</h2>
    <ol class="langkah">
        <li class="kartu"><span class="angka">1</span><h3>Pasang aplikasi</h3><p>Pasang aplikasi PLUG IT! di HP, lalu buka.</p></li>
        <li class="kartu"><span class="angka">2</span><h3>Isi nama</h3><p>Isi namamu, lalu tekan Mulai.</p></li>
        <li class="kartu"><span class="angka">3</span><h3>Scan halaman</h3><p>Buka halaman buku yang bertanda ikon karakter Plug. Arahkan kamera ke seluruh gambar di tempat yang terang.</p><img class="ikon" src="{{ asset('images/beranda-ikon-plug.png') }}" alt="Ikon karakter Plug"></li>
        <li class="kartu"><span class="angka">4</span><h3>Lihat objek 3D</h3><p>Tunggu objek 3D muncul. Cubit dengan 2 jari untuk memperbesar atau memperkecil.</p></li>
        <li class="kartu"><span class="angka">5</span><h3>Informasi dan 360</h3><p>Tekan tombol Informasi untuk membaca penjelasannya, dan tombol 360 untuk melihat sekelilingnya.</p></li>
        <li class="kartu"><span class="angka">6</span><h3>Ambil gambar</h3><p>Tekan tombol Frame jika ingin memakai bingkai, lalu tekan tombol Kamera untuk mengambil gambar.</p></li>
    </ol>
</section>
</main>

<footer><b>PLUG IT!</b> &nbsp;•&nbsp; Stop the Bleeding, Save the Body</footer>
</body>
</html>
