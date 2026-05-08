<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hotel Makmur Jaya | Pemesanan Kamar</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="assets/dist/css/hotel.css">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="navbar-inner">
      <a href="index.php" class="nav-brand">
        <i class="fas fa-hotel"></i>
        Hotel Makmur Jaya
      </a>
      <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="kamar.php">Kamar</a>
        <a href="fasilitas.php">Fasilitas</a>
      </div>
      <a href="#booking"><button class="btn-nav">Pesan Sekarang</button></a>
    </div>
  </nav>

  <!-- HERO -->
<!-- HERO SLIDER -->
<section class="hero-slider">

  <!-- SLIDE 1: VIDEO -->
  <div class="slide active" data-type="video">
    <video class="slide-video" autoplay muted loop playsinline>
      <source src="assets/gambar/15765293_3840_2160_30fps.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <span class="hero-badge">Sejak 2005 &middot; Bandung</span>
      <h1 class="hero-title">Kenyamanan Setara<br>Rumah Sendiri</h1>
      <p class="hero-sub">Nikmati pengalaman menginap premium dengan layanan terbaik<br>di jantung kota Bandung.</p>
      <div class="hero-actions">
        <a href="#kamar"><button class="btn-hero-primary">Lihat Kamar</button></a>
        <a href="#tentang"><button class="btn-hero-outline">Tentang Kami</button></a>
      </div>
    </div>
  </div>

  <!-- CONTROLS -->
  <button class="slider-btn slider-prev" aria-label="Sebelumnya">
    <i class="fas fa-chevron-left"></i>
  </button>
  <button class="slider-btn slider-next" aria-label="Berikutnya">
    <i class="fas fa-chevron-right"></i>
  </button>

  <!-- DOTS -->
  <div class="slider-dots">
    <button class="dot active" data-index="0" aria-label="Slide 1"></button>
    <button class="dot" data-index="1" aria-label="Slide 2"></button>
    <button class="dot" data-index="2" aria-label="Slide 3"></button>
  </div>

</section>

  <!-- ALERT -->
  <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
  <div class="container">
    <div class="alert alert-warning" style="margin-top:1.5rem">
      <i class="fas fa-exclamation-triangle"></i>
      Mohon maaf, Anda tidak bisa mengakses halaman ini.
    </div>
  </div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-num">48</div>
      <div class="stat-label">Tipe Kamar Tersedia</div>
    </div>
    <div class="stat-card">
      <div class="stat-num">4.8 <i class="fas fa-star"></i></div>
      <div class="stat-label">Rating Rata-rata Tamu</div>
    </div>
    <div class="stat-card">
      <div class="stat-num">20+</div>
      <div class="stat-label">Tahun Berpengalaman</div>
    </div>
  </div>

  <!-- KAMAR -->
  <section id="kamar">
    <div class="container">
      <p class="section-label">Pilihan Kamar</p>
      <h2 class="section-title">Kamar Kami</h2>
      <p class="section-sub">Dari kamar standar hingga suite premium, setiap ruangan dirancang untuk kenyamanan maksimal.</p>
      <div class="rooms-grid">

        <?php
          $data = mysqli_query($koneksi, "SELECT * FROM kamar LIMIT 3");
          $gambar = ['assets/gambar/g1.jpg', 'assets/gambar/g2.jpg', 'assets/gambar/g3.jpg'];
          $types  = ['Standar', 'Deluxe', 'Suite'];
          $i = 0;
          while ($d = mysqli_fetch_array($data)):
        ?>
        <div class="room-card">
          <div class="room-img" style="background-image: url('<?= $gambar[$i % 3] ?>')"></div>
          <div class="room-body">
            <div class="room-type"><?= $types[$i % 3] ?></div>
            <div class="room-name">Kamar <?= htmlspecialchars($d['no_kamar']) ?></div>
            <div class="room-price">
              Mulai <span>Rp <?= number_format($d['harga_kamar'] ?? 350000, 0, ',', '.') ?></span>/malam
            </div>
            <div class="room-features">
              <span><i class="fas fa-wifi"></i> WiFi</span>
              <span><i class="fas fa-snowflake"></i> AC</span>
              <span><i class="fas fa-tv"></i> TV</span>
            </div>
          </div>
        </div>
        <?php $i++; endwhile; ?>

      </div>
    </div>
  </section>

  <!-- FASILITAS -->
  <section id="fasilitas" style="background: var(--white);">
    <div class="container">
      <p class="section-label">Fasilitas</p>
      <h2 class="section-title">Lengkap untuk Anda</h2>
      <p class="section-sub">Semua yang Anda butuhkan tersedia di satu tempat.</p>
      <div class="fac-grid">
        <div class="fac-item"><i class="fas fa-wifi"></i><div class="fac-label">WiFi Gratis</div></div>
        <div class="fac-item"><i class="fas fa-car"></i><div class="fac-label">Area Parkir</div></div>
        <div class="fac-item"><i class="fas fa-swimming-pool"></i><div class="fac-label">Kolam Renang</div></div>
        <div class="fac-item"><i class="fas fa-utensils"></i><div class="fac-label">Restoran</div></div>
        <div class="fac-item"><i class="fas fa-spa"></i><div class="fac-label">Spa & Relaksasi</div></div>
        <div class="fac-item"><i class="fas fa-dumbbell"></i><div class="fac-label">Pusat Kebugaran</div></div>
        <div class="fac-item"><i class="fas fa-chalkboard"></i><div class="fac-label">Ruang Meeting</div></div>
        <div class="fac-item"><i class="fas fa-concierge-bell"></i><div class="fac-label">Layanan 24 Jam</div></div>
      </div>
    </div>
  </section>

  <!-- BOOKING -->
  <section id="booking" class="booking-section">
    <div class="container">
      <p class="section-label">Reservasi</p>
      <h2 class="section-title">Pesan Kamar</h2>
      <p class="section-sub">Isi form di bawah dan tim kami akan segera mengkonfirmasi pesanan Anda.</p>
      <div class="booking-card">
        <form action="proses_pesan.php" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label>Tanggal Cek In</label>
              <input type="date" name="cek_in" required>
            </div>
            <div class="form-group">
              <label>Tanggal Cek Out</label>
              <input type="date" name="cek_out" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Nama Pemesan</label>
              <input type="text" name="nama_pemesan" placeholder="Nama lengkap Anda" required>
            </div>
            <div class="form-group">
              <label>Email Pemesan</label>
              <input type="email" name="email_pemesan" placeholder="email@contoh.com" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>No. Handphone</label>
              <input type="text" name="hp_pemesan" placeholder="+62 ..." required>
            </div>
            <div class="form-group">
              <label>Nama Tamu</label>
              <input type="text" name="nama_tamu" placeholder="Nama tamu yang menginap" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Pilih Kamar</label>
              <select name="id_kamar" required>
                <option value="">— Pilih Kamar —</option>
                <?php
                  $kamar = mysqli_query($koneksi, "SELECT * FROM kamar");
                  while ($k = mysqli_fetch_array($kamar)):
                ?>
                <option value="<?= $k['id_kamar'] ?>"><?= htmlspecialchars($k['no_kamar']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Jumlah Kamar</label>
              <input type="number" name="jml_kamar" placeholder="1" min="1" required>
            </div>
          </div>
          <button type="submit" class="btn-book">
            <i class="fas fa-check-circle" style="margin-right:8px"></i>Konfirmasi Pesanan
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- TESTIMONIAL -->
  <section id="tentang">
    <div class="container">
      <p class="section-label">Ulasan Tamu</p>
      <h2 class="section-title">Kata Mereka</h2>
      <div class="testi-grid">
        <div class="testi-card">
          <div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p class="testi-text">"Pelayanan sangat ramah dan kamarnya bersih. Lokasi strategis dan fasilitas lengkap. Pasti balik lagi!"</p>
          <div class="testi-author">— Rizki Pratama, Jakarta</div>
        </div>
        <div class="testi-card">
          <div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p class="testi-text">"Harga terjangkau dengan kualitas bintang lima. Sarapan paginya lezat dan view dari kamarnya cantik sekali."</p>
          <div class="testi-author">— Sari Dewi, Surabaya</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2025 <span>Hotel Makmur Jaya</span>. Hak cipta dilindungi.</p>
  </footer>

  <script src="assets/plugins/jquery/jquery.min.js"></script>
  <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
(function () {
  const slides = document.querySelectorAll('.slide');
  const dots   = document.querySelectorAll('.dot');
  let current  = 0;
  let timer;

  function goTo(idx) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = (idx + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current].classList.add('active');

    // pause / play video jika ada
    slides.forEach((s, i) => {
      const v = s.querySelector('video');
      if (v) i === current ? v.play() : v.pause();
    });
  }

  function startAuto() {
    timer = setInterval(() => goTo(current + 1), 6000);
  }
  function resetAuto() {
    clearInterval(timer);
    startAuto();
  }

  document.querySelector('.slider-prev').addEventListener('click', () => { goTo(current - 1); resetAuto(); });
  document.querySelector('.slider-next').addEventListener('click', () => { goTo(current + 1); resetAuto(); });
  dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.index); resetAuto(); }));

  startAuto();
})();
</script>
</body>
</html>