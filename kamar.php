<?php 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kamar | Hotel Makmur Jaya</title>

  <!-- Google Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <!-- AdminLTE (for navbar/layout base) -->
  <link rel="stylesheet" href="assets/dist/css/hotel.css">
  <!-- Kamar Page Styles -->
  <link rel="stylesheet" href="assets/dist/css/kamar.css">
</head>

<body class="hold-transition layout-top-nav layout-navbar-fixed">
<div class="wrapper">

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

  <!-- ══ CONTENT WRAPPER ══ -->
  <div class="content-wrapper">

    <!-- PAGE HERO BANNER -->
    <div class="page-hero">
      <div class="hero-inner">
        <div class="hero-breadcrumb">
          <a href="index.php">Home</a>
          <span>›</span>
          Kamar
        </div>
        <h1>Pilihan <em>Kamar</em> Kami</h1>
        <p>Nikmati kenyamanan dan keeleganan di setiap sudut kamar kami — dirancang untuk memberikan pengalaman menginap terbaik.</p>
      </div>
      <div class="hero-decoration">
        <span></span><span></span><span></span>
      </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
      <div class="container">

        <?php
        /* ── Icon mapping & helper — didefinisikan SEKALI di luar loop ── */
        $icon_map = [
          'wifi'       => 'fa-wifi',
          'ac'         => 'fa-snowflake',
          'tv'         => 'fa-tv',
          'kolam'      => 'fa-swimming-pool',
          'renang'     => 'fa-swimming-pool',
          'kamar mandi'=> 'fa-bath',
          'mandi'      => 'fa-bath',
          'parkir'     => 'fa-parking',
          'restoran'   => 'fa-utensils',
          'makan'      => 'fa-utensils',
          'gym'        => 'fa-dumbbell',
          'fitness'    => 'fa-dumbbell',
          'spa'        => 'fa-spa',
          'bar'        => 'fa-glass-martini-alt',
          'balkon'     => 'fa-archway',
          'mini'       => 'fa-cube',
          'kulkas'     => 'fa-cube',
          'safe'       => 'fa-lock',
          'telepon'    => 'fa-phone',
          'sofa'       => 'fa-couch',
          'ruang tamu' => 'fa-couch',
        ];

        function getIcon($fac_name, $icon_map) {
          $lower = strtolower($fac_name);
          foreach ($icon_map as $keyword => $icon) {
            if (strpos($lower, $keyword) !== false) return $icon;
          }
          return 'fa-check-circle';
        }

        /* ── Query semua kamar ── */
        $query = "SELECT * FROM kamar ORDER BY id_kamar ASC";
        $result = mysqli_query($koneksi, $query);
        if (!$result) {
          die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
        }

        $total_kamar = mysqli_num_rows($result);
        ?>

        <!-- Section intro -->
        <div class="rooms-intro">
          <div class="rooms-intro-text">
            <div class="eyebrow">Akomodasi</div>
            <h2>Daftar Kamar Tersedia</h2>
            <p>Temukan kamar yang sesuai dengan kebutuhan Anda</p>
          </div>
          <div class="rooms-count">
            Total <strong><?php echo $total_kamar; ?></strong> tipe kamar
          </div>
        </div>

        <!-- Rooms list -->
        <?php if ($total_kamar > 0): ?>
        <div class="rooms-list">

          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)):
            /* ── Ambil fasilitas untuk kamar ini ── */
            $fac_query = mysqli_query($koneksi, "SELECT * FROM fasilitas_kamar WHERE id_kamar = " . (int)$row['id_kamar']);

            /* Kumpulkan fasilitas ke array */
            $fasilitas_list = [];
            while ($fac = mysqli_fetch_assoc($fac_query)) {
              if (!empty(trim($fac['fasilitas']))) {
                $fasilitas_list[] = trim($fac['fasilitas']);
              }
            }

          ?>

          <div class="room-card">

            <!-- Gambar Kamar -->
            <div class="room-image-wrap">
              <img src="admin/gambar/<?php echo htmlspecialchars($row['foto']); ?>"
                   alt="Kamar <?php echo htmlspecialchars($row['no_kamar']); ?>">
              <div class="room-badge">Tersedia</div>
              <div class="room-image-overlay"></div>
            </div>

            <!-- Info Kamar -->
            <div class="room-info">
              <div class="room-info-top">

                <div class="roomnumber - kamar.php:169">Kamar No. <?php echo $no; ?></div>
                <div class="roomname - kamar.php:170"><?php echo htmlspecialchars($row['no_kamar']); ?></div>
                <div class="divider"></div>

                <?php if (!empty($fasilitas_list)): ?>
                <div class="fac-title">Fasilitas Kamar</div>
                <div class="fac-list">
                  <?php foreach ($fasilitas_list as $fac): ?>
                  <span class="fac-tag">
                    <i class="fas <?php echo getIcon($fac, $icon_map); ?> - kamar.php:178"></i>
                    <?php echo htmlspecialchars($fac); ?>
                  </span>
                  <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="fac-empty">Informasi fasilitas belum tersedia.</p>
                <?php endif; ?>

              </div><!-- /.room-info-top -->

              <div class="room-info-bottom">
                <div class="room-status">
                  <span class="status-dot"></span>
                  <span class="status-text">Kamar siap dipesan</span>
                </div>
                <a href="pesan.php?id=<?php echo (int)$row['id_kamar']; ?> - kamar.php:194" class="btn-book">
                  <i class="fas fa-calendar-check"></i>
                  Pesan Sekarang
                </a>
              </div>

            </div><!-- /.room-info -->
          </div><!-- /.room-card -->

          <?php $no++; endwhile; ?>

        </div><!-- /.rooms-list -->

        <?php else: ?>
        <!-- Empty state -->
        <div class="empty-state">
          <i class="fas fa-bed"></i>
          <h3>Belum Ada Kamar</h3>
          <p>Data kamar belum tersedia. Silakan cek kembali nanti.</p>
        </div>
        <?php endif; ?>

      </div><!-- /.container -->
    </div><!-- /.content -->
  </div><!-- /.content-wrapper -->

  <!-- ══ FOOTER ══ -->
  <footer class="main-footer">
    <div>
      <strong>Copyright &copy; 2024 Hotel Makmur Jaya.</strong> All rights reserved.
    </div>
    <div class="float-right d-none d-sm-inline">
      Powered by <a href="#">AdminLTE</a>
    </div>
  </footer>

</div><!-- /.wrapper -->

<!-- Scripts -->
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>
</body>
</html>