<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Website Desa segunung</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">


  <style>
    /* General Styles */
body {
  margin: 0;
  font-family: 'Inter', sans-serif;
}

header {
  background: linear-gradient(to right, #2E8B57, #3cb371);
  color: white;
  margin-bottom: 0;
  padding: 15px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  transition: background 0.3s ease;
}

.logo-container {
  display: flex;
  align-items: center;
}

.logo-container img {
  height: 55px;
  margin-right: 15px;
  border-radius: 6px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.site-name {
  font-size: 1.7rem;
  font-weight: bold;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
}

nav {
  flex: 1;
  display: flex;
  justify-content: flex-end;
  margin-left: 10px;
}

nav ul {
  display: flex;
  gap: 6px;
  list-style: none;
  padding: 0;
  margin: 0;
}

nav ul li a {
  text-decoration: none;
  color: white;
  font-weight: 600;
  padding: 8px 14px;
  border-radius: 6px;
  transition: background-color 0.3s ease;
}

nav ul li a:hover {
  background-color: rgba(255, 255, 255, 0.2);
  text-decoration: none;
}

.toggle-darkmode {
  margin-left: 20px;
}

.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.card-berita:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 128, 0, 0.15);
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 34px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 20px;
  width: 20px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: #2E8B57;
}

input:checked + .slider:before {
  transform: translateX(24px);
}

/* Dark Mode Styles */
body.dark-mode {
  background-color: #1e1e1e;
  color: #ffffff;
}

body.dark-mode header {
  background: linear-gradient(to right, #1c1c1c, #2e2e2e);
}

body.dark-mode nav ul li a {
  color: #ffffff;
}

body.dark-mode nav ul li a:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

body.dark-mode .statistik-box,
body.dark-mode .card-berita,
body.dark-mode .card-kegiatan,
body.dark-mode .panel,
body.dark-mode .struktur-section,
body.dark-mode .tentang-konten-section,
body.dark-mode .tentang-desa-section,
body.dark-mode .berita-section,
body.dark-mode footer {
  background-color: #2a2a2a !important;
  color: #ffffff;
}

body.dark-mode .berita-caption p,
body.dark-mode .tentang-desa-text,
body.dark-mode .struktur-section p {
  color: #ccc !important;
}

body.dark-mode .berita-caption h4,
body.dark-mode .card-kegiatan h4,
body.dark-mode .panel-body h4 {
  color: #90ee90 !important;
}

body.dark-mode .panel-heading {
  background-color: #3cb371 !important;
}
body.dark-mode header {
  background: linear-gradient(to right, #1c1c1c, #2e2e2e);
  color: #ffffff;
}

body.dark-mode .nav-link {
  color: #ffffff !important;
}

body.dark-mode .nav-link:hover {
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 5px;
}


body.dark-mode .card-berita {
  background: #333;
  color: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

body.dark-mode .card-berita:hover {
  transform: translateY(-5px);
}

body.dark-mode .img-berita {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

body.dark-mode .struktur-img {
  max-width: 100%;
  height: auto;
  border-radius: 10px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.12);
}

body.dark-mode hr {
  border-top: 4px solid #2E8B57;
  width: 100%;
  margin: 40px 0;
}

/* Dark Mode for Carousel */
body.dark-mode .carousel-wrapper {
  background: #2a2a2a;
}

body.dark-mode .carousel-caption-fixed {
  color: #fff;
}

body.dark-mode .statistik-wrapper {
  background: #444;
}

body.dark-mode .section-title h3 {
  color: #90ee90;
}

body.dark-mode .struktur-section {
  background: #444;
}

body.dark-mode .tentang-desa-section {
  background: #2E8B57;
}

body.dark-mode .tentang-desa-text {
  color: #ccc;
}

body.dark-mode .tentang-desa-divider {
  border-top: 3px solid #90ee90;
}

body.dark-mode .tentang-konten-section {
  background-color: #333;
}

body.dark-mode .struktur-section p {
  color: #ccc;
}

body.dark-mode footer {
  background: #333;
  color: #fff;
}
/* Dark mode untuk statistik */
body.dark-mode .statistik-wrapper {
  background-color: #2a2a2a !important;
}

body.dark-mode .statistik-box {
  background-color: #3a3a3a;
  color: #ffffff;
  border-radius: 10px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
   border: 3px solid ;
}

body.dark-mode .statistik-box h4,
body.dark-mode .statistik-box p {
  color: #ffffff;
}


body.dark-mode .statistik-box i {
  color: #90ee90 !important;
}


/* General Section Styling */
.carousel-wrapper {
  position: relative;
  padding: 0;
  margin-top: 70px; /* agar tidak tertutup header */
}

.carousel-inner > .item > img {
  width: 100%;
  height: 100vh;
  object-fit: cover;
}

.carousel-caption-fixed {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: white;
  text-align: center;
  z-index: 10;
}

.carousel-caption-fixed h2 {
  font-size: 3rem;
  font-weight: bold;
}

.carousel-caption-fixed p {
  font-size: 1.2rem;
  margin-top: 10px;
}

.statistik-wrapper {
  background: #f4fff8;
  padding: 80px 20px;
  text-align: center;
}

.statistik-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.statistik-box {
  background-color: #fff;
  border-radius: 12px;
  padding: 25px 20px;
  width: 180px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.statistik-box:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 18px rgba(0,0,0,0.15);
}

.statistik-box i {
  font-size: 2.5rem;
  color: #2E8B57;
  margin-bottom: 10px;
   border: 3px solid #2E8B57;
}

.statistik-box h4 {
  font-size: 15px;
  color: #444;
  margin-bottom: 6px;
  font-weight: 600;
}

.statistik-box p {
  font-size: 22px;
  color: #2E8B57;
  font-weight: bold;
  margin: 0;
}

.section-title {
  text-align: center;
  margin-bottom: 40px;
}

.section-title h3 {
  font-weight: bold;
  color: #2E8B57;
}

.section-divider {
  width: 60px;
  border-top: 3px solid #2E8B57;
  margin: 0 auto 20px auto;
}

.card-berita {
  height: 100%;
  display: flex;
  flex-direction: column;
}

.card-berita img {
  height: 200px;
  object-fit: cover;
}

.card-berita .card-body {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.tentang-desa-section {
  background: linear-gradient(to right, #2E8B57, #3cb371);
  color: white;
  padding: 100px 20px 60px 20px;
}

.tentang-desa-text {
  font-size: 18px;
  max-width: 800px;
  margin: 0 auto;
  color: #333;
}

.tentang-desa-divider {
  width: 60px;
  border-top: 3px solid #2E8B57;
  margin: 20px auto;
}

.switch-button-group .btn {
  padding: 10px 25px;
  font-weight: 600;
  margin: 10px;
  border-radius: 30px;
  transition: all 0.3s ease;
}

.switch-button-group .btn-default:hover {
  background-color: #2E8B57;
  color: white;
  border-color: #2E8B57;
}

.tentang-konten-section {
  background-color: #ecffef;
  padding: 80px 20px;
}

.content-box {
  margin-top: 40px;
}

.img-rounded {
  border-radius: 10px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

.struktur-section {
   margin-bottom: 50px; /* Menambahkan jarak bawah */
}

.struktur-divider {
  width: 30px;
  border-top: 3px solid #2E8B57;
  margin: 10px auto 30px auto;
}

.struktur-image-container {
  margin-top: 30px;
  max-width: 100%;
  overflow-x: auto;
}

.struktur-img {
  max-width: 100%;
  height: auto;
  border-radius: 10px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.12);
}

.berita-section {
  background: linear-gradient(to right, #2E8B57, #3cb371);
  padding: 100px 20px;
  color: #fff;
}

.berita-divider {
  width: 60px;
  border-top: 3px solid white;
  margin: 10px auto 30px auto;
}

.card-berita {
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
  transition: transform 0.3s ease;
}

.card-berita:hover {
  transform: translateY(-5px);
}

.img-berita {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.berita-caption {
  padding: 20px;
  color: #333;
  text-align: center;
}

.berita-caption h4 {
  font-weight: bold;
  margin-bottom: 10px;
}

.berita-caption p {
  font-size: 14px;
  color: #666;
}

.card-kegiatan:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 16px rgba(0,0,0,0.15);
}

/* Mobile Styles */
@media (max-width: 768px) {
  nav ul {
    flex-direction: column;
    background: #2E8B57;
    position: absolute;
    top: 70px;
    right: 20px;
    padding: 10px;
    display: none;
  }

  nav ul.active {
    display: flex;
  }

  .menu-toggle {
    display: block;
    cursor: pointer;
    color: white;
    font-size: 22px;
  }
  
  .statistik-box {
    width: 100%;
    max-width: 300px;
  }
  .btn-masuk {
  background: linear-gradient(to right, #ffffff, #f4fff8);
  color: #2E8B57;
  font-weight: 600;
  padding: 8px 20px;
  border: 2px solid #ffffff;
  border-radius: 8px;
  font-size: 16px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  transition: all 0.3s ease-in-out;
  display: flex;
  align-items: center;
  gap: 6px;
}

.btn-masuk:hover {
  background: #2E8B57;
  color: #fff;
  border-color: #ffffff;
}



}

  </style>
</head>
<body>

<header style="background: linear-gradient(to right, #2E8B57, #3cb371); padding: 10px 30px; color: white; display: flex; justify-content: space-between; align-items: center;">
  <div class="logo-container d-flex align-items-center">
    @php
        use App\Models\Logo;
        $logo = \App\Models\Logo::latest()->first();
    @endphp

    <a href="/" class="d-flex align-items-center text-white text-decoration-none">
    @if($logo)
        <img src="{{ asset('storage/' . $logo->foto) }}" alt="Logo Saat Ini" style="max-height: 100px;">
    @else
        <img src="{{ asset('images/default-logo.png') }}" alt="Logo Default" style="max-height: 100px;">
    @endif
   
</a>
 <span class="fw-bold fs-4 ms-2">Desa Segunung</span>
  </div>

  <nav>
    <ul class="nav">
      <li class="nav-item"><a class="nav-link text-white" href="#beranda">Beranda</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#profil">Profil</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#struktur">Struktur</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#berita">Berita</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#pengumuman">Pengumuman</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#kegiatan">Kegiatan</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#video">Video</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#kontak">Kontak</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#peta">peta</a></li>
    </ul>
  </nav>

  <div class="toggle-darkmode">
    <label class="switch">
      <input type="checkbox" id="darkModeToggle">
      <span class="slider round"></span>
    </label>
  </div>
<a href="{{ route('login') }}" class="btn btn-outline-light fw-semibold rounded px-4 py-2">
  Masuk
</a>



  
</header>





<!-- Carousel -->
<section id="beranda" class="carousel-wrapper" style="margin-top: 0; padding: 0;">
  <div class="carousel-caption-fixed">
    <h2>Desa Segunung</h2>
    <p>Selamat datang di website resmi desa kami</p>
  </div>

  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner">
      <div class="item active">
        <img src="{{ asset('images/desa.png') }}" alt="Gambar 1">
      </div>
      <div class="item">
        <img src="{{ asset('images/desa.png') }}" alt="Gambar 2">
      </div>
      <div class="item">
        <img src="{{ asset('images/desa.png') }}" alt="Gambar 3">
      </div>
    </div>
  </div>
</section>



<!-- Statistik -->
<section class="statistik-wrapper py-5" style="background-color: #f4fff8;" data-aos="zoom-in" data-aos-duration="1000" data-aos-easing="ease-in-out">
  <div class="container statistik-container d-flex flex-wrap justify-content-center gap-4">
    
    <div class="statistik-box text-center">
      <i class="fas fa-users fa-2x mb-2 text-success"></i>
      <h4>Jumlah Warga</h4>
      <p>{{ number_format($statistik->jumlah_warga ?? 0) }}</p>
    </div>

    <div class="statistik-box text-center">
      <i class="fas fa-female fa-2x mb-2 text-danger"></i>
      <h4>Perempuan</h4>
      <p>{{ number_format($statistik->perempuan ?? 0) }}</p>
    </div>

    <div class="statistik-box text-center">
      <i class="fas fa-male fa-2x mb-2 text-primary"></i>
      <h4>Laki-laki</h4>
      <p>{{ number_format($statistik->laki_laki ?? 0) }}</p>
    </div>

    <div class="statistik-box text-center">
      <i class="fas fa-house-user fa-2x mb-2 text-warning"></i>
      <h4>Keluarga</h4>
      <p>{{ number_format($statistik->keluarga ?? 0) }}</p>
    </div>

    <div class="statistik-box text-center">
      <i class="fas fa-blind fa-2x mb-2 text-secondary"></i>
      <h4>Lansia</h4>
      <p>{{ number_format($statistik->lansia ?? 0) }}</p>
    </div>

  </div>
</section>




<!-- Tentang Desa -->
<section id="profil" class="tentang-desa-section py-5" style="background-color: #f4fff8;">
  <div class="container text-center" data-aos="fade-up" data-aos-duration="1000">
    <p class="tentang-desa-text mb-3">
      Desa Segunung adalah desa yang berada di Kabupaten Mojokerto, dengan visi membangun masyarakat mandiri, sejahtera dan berbudaya.
    </p>
    <hr class="tentang-desa-divider mb-4">
    <div class="btn-group switch-button-group mb-5">
      <a href="#content-profil" class="btn btn-success">Profil Desa</a>
      <a href="#content-visi" class="btn btn-default">Visi & Misi</a>
    </div>

    <div class="row content-box align-items-center" id="content-profil">
      <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-left" data-aos-duration="1200" data-aos-easing="ease-in-out">
        <img src="{{ asset('images/des1.jpg') }}" class="img-fluid img-rounded shadow-sm" alt="Profil Desa" style="width: 100%; max-height: 350px; object-fit: cover;">
      </div>
      <div class="col-md-6 text-start" data-aos="fade-right" data-aos-duration="1200">
        <h3 class="mb-3">Profil Desa</h3>
        <p>
          Desa Segunung terletak di daerah perbukitan yang subur dan kaya budaya. Penduduk hidup rukun dan menjunjung nilai gotong royong.
        </p>
      </div>
    </div>

    <div class="row content-box align-items-center mt-5" id="content-visi" style="display: none;">
      <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-left" data-aos-duration="1200" data-aos-easing="ease-in-out">
        <img src="{{ asset('images/des2.jpg') }}" class="img-fluid img-rounded shadow-sm" alt="Visi Misi" style="width: 100%; max-height: 350px; object-fit: cover;">
      </div>
      <div class="col-md-6 text-start" data-aos="fade-right" data-aos-duration="1200">
        <h3 class="mb-3">Visi & Misi</h3>
        <p>
          <strong>Visi:</strong> Desa mandiri, sejahtera, dan berdaya.<br><br>
          <strong>Misi:</strong> Pelayanan prima, pembangunan berkelanjutan, dan pemberdayaan potensi lokal.
        </p>
      </div>
    </div>
  </div>
</section>



   



<!-- Struktur Desa -->
<section id="struktur" class="struktur-section py-5" style="background-color: #f4fff8;" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out">
  <div class="container text-center">
    <h3 class="mb-3">Struktur Pemerintahan Desa</h3>
    <hr class="struktur-divider mb-4">
    <p class="mb-4">Berikut adalah struktur organisasi pemerintahan Desa Segunung yang menjalankan tugas dan fungsinya sesuai aturan.</p>

    <div class="struktur-image-container">
      @if($struktur && $struktur->foto)
        <img src="{{ asset('storage/' . $struktur->foto) }}" alt="Struktur Desa" class="struktur-img img-fluid rounded shadow-sm" style="max-width: 100%; height: auto;">
      @else
        <img src="{{ asset('images/struk.jpg') }}" alt="Struktur Desa" class="struktur-img img-fluid rounded shadow-sm" style="max-width: 100%; height: auto;">
      @endif
    </div>
  </div>
</section>



<!-- Section Berita -->
<section id="berita" class="py-5" style="background-color: #ffffff;" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="ease-in-out">
  <div class="container">
    <div class="section-title mb-4 text-center">
      <h3>Berita Desa</h3>
      <div class="section-divider"></div>
    </div>

    <div class="row">
      @foreach($berita->take(3) as $item)
      <div class="col-md-4 mb-4">
        <div class="card card-berita border border-success shadow-sm h-100" style="transition: 0.3s;">
          <img src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('images/default-news.jpg') }}" class="card-img-top" alt="{{ $item->judul }}" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title text-success">{{ \Illuminate\Support\Str::limit($item->judul, 50) }}</h5>

            <!-- Tanggal -->
            <small class="text-muted mb-2">
              <i class="fas fa-calendar-alt"></i>
              {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}
            </small>

            <p class="card-text">{{ \Illuminate\Support\Str::limit(strip_tags($item->konten), 80) }}</p>
            <a href="{{ route('berita.show', $item->id) }}" class="btn btn-sm btn-outline-success mt-auto">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    @if($berita->count() > 3)
    <div class="text-center" style="margin-top: 60px; margin-bottom: 80px;">

      <button class="btn btn-success" data-toggle="modal" data-target="#modalBeritaLainnya">Lihat Berita Lainnya</button>
    </div>
    @endif
  </div>
</section>

<!-- Modal Berita Lainnya -->
<div class="modal fade" id="modalBeritaLainnya" tabindex="-1" role="dialog" aria-labelledby="beritaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="beritaModalLabel">Semua Berita Desa</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" style="background-color: #f9f9f9;">
        @foreach($berita as $item)
        <div class="media p-4 mb-4 shadow-sm bg-white rounded" style="min-height: 150px;">
          <img class="mr-4 rounded" src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('images/default-news.jpg') }}" alt="{{ $item->judul }}" style="width: 180px; height: 120px; object-fit: cover;">
          <div class="media-body">
            <h4 class="mt-0 text-success">{{ $item->judul }}</h4>

            <!-- Tanggal -->
            <small class="text-muted d-block mb-2">
              <i class="fas fa-calendar-alt"></i>
              {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}
            </small>

            <p class="text-muted" style="font-size: 16px;">{{ \Illuminate\Support\Str::limit(strip_tags($item->konten), 200) }}</p>
            <a href="{{ route('berita.show', $item->id) }}" class="btn btn-sm btn-outline-success mt-2">Baca Selengkapnya</a>
          </div>
        </div>
        @endforeach
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>












<!-- Section Pengumuman Terbaru -->
<section id="pengumuman" class="container" style="padding: 100px 20px 60px 20px;" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="ease-in-out">
  <h3 class="text-center" style="font-weight: bold; color: #2E8B57;">Pengumuman Terbaru</h3>
  <hr style="width: 60px; border-top: 3px solid #2E8B57; margin: 10px auto 30px auto;">

  <div class="row">
    @forelse ($pengumuman->take(4) as $item)
      <div class="col-sm-6 mb-4">
        <div class="panel" style="border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <div class="panel-heading" style="background-color: #2E8B57; color: white; border-top-left-radius: 10px; border-top-right-radius: 10px;">
            <i class="fas fa-bullhorn"></i> <strong>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</strong>
          </div>
          <div class="panel-body">
            <h4 style="font-weight: bold; color: #2E8B57;">{{ $item->judul }}</h4>
            <p style="color: #444;">{{ \Illuminate\Support\Str::limit($item->isi, 100) }}</p>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center">
        <p>Belum ada pengumuman.</p>
      </div>
    @endforelse
  </div>

  @if ($pengumuman->count() > 4)
  <div class="text-center" style="margin-top: 60px;">
    <button class="btn btn-success btn-lg px-4" data-toggle="modal" data-target="#modalPengumumanLainnya">
      Lihat Pengumuman Lainnya
    </button>
  </div>
  @endif
</section>

<!-- Modal Semua Pengumuman -->
<div class="modal fade" id="modalPengumumanLainnya" tabindex="-1" role="dialog" aria-labelledby="pengumumanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="pengumumanModalLabel">Semua Pengumuman</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" style="background-color: #f9f9f9;">
        @foreach($pengumuman as $item)
        <div class="media p-4 mb-4 shadow-sm bg-white rounded" style="min-height: 150px; border-left: 5px solid #2E8B57;">
          <div class="media-body">
            <h5 class="text-success mb-2">
              <i class="fas fa-bullhorn mr-2"></i>{{ $item->judul }}
            </h5>
            <small class="text-muted d-block mb-2">
              {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
            </small>
            <p class="text-muted" style="font-size: 16px;">
              {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 200) }}
            </p>
          </div>
        </div>
        @endforeach
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>





<!-- Garis Pemisah -->
<hr style="border-top: 3px solid #2E8B57; width: 533px; margin: 30px auto;">


<!-- Kegiatan Swipe Only -->
<section id="kegiatan" class="py-5 bg-white" data-aos="fade-up" data-aos-duration="1000">
  <div class="container">
    <div class="section-title text-center mb-4">
      <h3 class="fw-bold text-success">Kegiatan Desa</h3>
      <div class="section-divider" style="width: 60px; height: 3px; background-color: #2E8B57; margin: 0 auto 20px;"></div>
    </div>

    @if($kegiatan->count())
    <div class="swiper kegiatanSwiper">
      <div class="swiper-wrapper">
        @foreach($kegiatan as $item)
        <div class="swiper-slide">
          <div class="card shadow-sm border-5 h-100">
            <div style="position: relative; width: 100%; padding-top: 75%; overflow: hidden;">
              <img src="{{ asset('storage/kegiatan/' . $item->gambar) }}"
                   class="img-fluid"
                   style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;"
                   alt="{{ $item->judul }}">
            </div>
            <div class="card-body d-flex flex-column">
              <h6 class="card-title text-success">{{ $item->judul }}</h6>
              <small class="text-muted mt-auto">
                <i class="fas fa-calendar-alt"></i>
                {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}
              </small>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Pagination Bulat -->
      <div class="swiper-pagination mt-3"></div>
    </div>
    @else
    <p class="text-muted text-center">Tidak ada data kegiatan tersedia.</p>
    @endif
  </div>
</section>




<!-- Video Profil Desa -->
<section id="video" style="background-color: #e0ffe9; padding: 100px 20px 60px 20px; margin-top: 80px;" data-aos="zoom-in">
  <div class="container">
    <h3 class="text-center" style="font-weight: bold; color: #2E8B57;">Video Profil Desa</h3>
    <hr style="width: 60px; border-top: 3px solid #2E8B57; margin: 10px auto 30px auto;">

    <div class="mb-5">
      {{-- YouTube Video --}}
      <div style="position: relative; padding-bottom: 35%; height: 0; overflow: hidden; max-width: 700px; margin: 0 auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <iframe 
          src="https://www.youtube.com/embed/fAtFsQPxkPI"  
          frameborder="0" 
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
          allowfullscreen 
          style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: 12px;">
        </iframe>
      </div>
    </div>
  </div>
</section>



<!-- Peta Lokasi Desa -->
<section id="peta" style="padding: 80px 20px 40px 20px; background-color: #f4fff8;" data-aos="fade-up" >
  <div class="container">
    <h3 class="text-center" style="font-weight: bold; color: #2E8B57;">Peta Lokasi Desa Segunung</h3>
    <hr style="width: 60px; border-top: 3px solid #2E8B57; margin: 10px auto 30px auto;">

    <div style="position: relative; padding-bottom: 35%; height: 0; overflow: hidden; max-width: 700px; margin: 0 auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.3334163178593!2d112.4812989!3d-7.5851185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7873cb068131d5%3A0xbf9367839967c5fd!2sSegunung%2C%20Kec.%20Dlanggu%2C%20Kabupaten%20Mojokerto%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1720281749507!5m2!1sid!2sid" 
        width="100%" 
        height="100%" 
        style="border:0; position: absolute; top: 0; left: 0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>








<!-- Footer -->
<footer id="kontak" style=" background: linear-gradient(to right, #2E8B57, #3cb371); color: white; padding: 100px 20px 40px 20px;  text-align: center; font-family: 'Inter', sans-serif;">
  <div class="container">
    <p style="font-size: 22px; font-weight: bold; margin-bottom: 8px; letter-spacing: 1px;">Desa Segunung</p>
    <p style="margin: 5px 0; font-size: 16px;">Jl. Raya Segunung No. 123, Kabupaten Mojokerto</p>
    <p style="margin: 5px 0; font-size: 16px;">
      Email: <a href="mailto:info@desasegunung.id" style="color: #ffffff; text-decoration: underline;">info@desasegunung.id</a> |
      Telp: <a href="tel:02112345678" style="color: #ffffff; text-decoration: underline;">(021) 12345678</a>
    </p>

    <!-- Social Media Icons (optional) -->
    <div style="margin: 20px 0;">
      <a href="#" style="margin: 0 10px; color: white;"><i class="fab fa-facebook fa-lg"></i></a>
      <a href="#" style="margin: 0 10px; color: white;"><i class="fab fa-instagram fa-lg"></i></a>
      <a href="#" style="margin: 0 10px; color: white;"><i class="fab fa-whatsapp fa-lg"></i></a>
    </div>

    <hr style="border-top: 1px solid #ffffff55; width: 60%; margin: 20px auto;">

    <p style="font-size: 14px; margin-top: 10px; color: #e0e0e0;">&copy; 2025 Desa Segunung. Hak cipta dilindungi undang-undang.</p>
  </div>
</footer>




<!-- Script -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
  $(document).ready(function () {
    // Carousel auto-slide
    $('#myCarousel').carousel({
      interval: 3000,
      pause: false,
      wrap: true
    });

    // Tombol Profil & Visi
    $('.btn-group a').click(function (e) {
      e.preventDefault();
      var target = $(this).attr('href');
      $('#content-profil, #content-visi').hide();
      $(target).fadeIn(300);
      $('.btn-group a').removeClass('btn-success').addClass('btn-default');
      $(this).removeClass('btn-default').addClass('btn-success');
    });

    // Dark Mode Toggle
    if (localStorage.getItem('dark-mode') === 'enabled') {
      $('body').addClass('dark-mode');
      $('#darkModeToggle').prop('checked', true);
    }

    $('#darkModeToggle').on('change', function () {
      if ($(this).is(':checked')) {
        $('body').addClass('dark-mode');
        localStorage.setItem('dark-mode', 'enabled');
      } else {
        $('body').removeClass('dark-mode');
        localStorage.setItem('dark-mode', 'disabled');
      }
    });

    // Init AOS
    AOS.init({
      duration: 1000,
      once: false
    });
  });

  const swiper = new Swiper('.kegiatanSwiper', {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: false,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    breakpoints: {
      576: { slidesPerView: 2 },
      768: { slidesPerView: 3 },
      992: { slidesPerView: 4 },
      1200: { slidesPerView: 5 },
    }
  });
</script>

 
  




</body>
</html>
