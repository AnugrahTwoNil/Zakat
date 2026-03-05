<?php 
include ('config/config.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Masjid</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">


  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

        <h1 class="sitename">Masjid</h1><span>.</span>
      </a>
    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center gy-5">

          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
            <div class="hero-content">
              <div class="hero-tag" data-aos="fade-up" data-aos-delay="250">
                <span class="tag-dot"></span>
                <span class="tag-text">Zakat Sekarang!</span>
              </div>
              
              <h1 class="hero-headline" data-aos="fade-up" data-aos-delay="300">Sumbangan Zakat Mal dan Zakat Fitrah Masjid Tahun 2026</h1>

              <p class="hero-text" data-aos="fade-up" data-aos-delay="350"> Ayolah Bayar Zakat!</p>

              <div class="hero-cta" data-aos="fade-up" data-aos-delay="400">
                <a href="add_zakat.php" class="cta-button">
                  <span>Zakat Sekarang!</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">

              <div>
                <img src="zakat.jpg" alt="" class="rounded mb-4" style="width: 300px">
                <img src="zakat (1).jpg" alt="" class="rounded mb-4" style="width: 250px; height: 170px; margin-left:28px">
              </div>

            <div class="stats-grid">
              <div class="stat-card stat-card-primary" data-aos="zoom-in" data-aos-delay="350">
                <div class="stat-icon-wrap">
                  <i class="fa-solid fa-people-group"></i>
                </div>

                

                <div>
                  <img src="" alt="">
                </div>
                <div class="stat-info">
                  <span class="stat-value">
                    <?php $query = mysqli_query($koneksi, "SELECT COUNT(id_zakat) AS jumlah_zakat FROM tbl_zakat");
                    $jumlah = mysqli_fetch_assoc($query);
                    
                    echo $jumlah['jumlah_zakat'] . " Jiwa";
                    ?>  
                  </span>
                  <span class="stat-title">Yang Sudah Berzakat</span>
                </div>
              </div>

              <div class="stat-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="stat-icon-wrap">
                  <i class="bi bi-heart"></i>
                </div>
                <div class="stat-info">
                  <span class="stat-value">
                    <?php $query = mysqli_query($koneksi, "SELECT SUM(jumlah_uang) AS jumlah_uang FROM tbl_zakat");
                    $jumlah_uang = mysqli_fetch_assoc($query);
                    
                                            echo "Rp. " . number_format($jumlah_uang['jumlah_uang'], 0, ',', '.');
                    ?>
                  </span>
                  <span class="stat-title">Total Zakat</span>
                </div>
              </div>

            </div>
          </div>

        </div>

      </div>

    </section><!-- /Hero Section -->
    <!-- tentang -->
    <section id="services" class="services section"> 
      <h1 class="text-center mb-5 fw-bold">Tentang Kami</h1>
      <div class="container">
        <div class="row">
              <!-- Service Card 1 -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card">
              <div class="icon-wrapper">
                <i class="bi bi-lightbulb"></i>
              </div>
              <h3>Penyaluran Zakat</h3>
              <p>Kami menyalurkan zakat, infak, dan sedekah kepada masyarakat yang membutuhkan di sekitar masjid. Bantuan disalurkan secara amanah dan tepat sasaran selama bulan Ramadan.</p>
              <a href="service-details.html" class="service-link">
                <span>Pelajari Lebih Lanjut</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div><!-- End Service Card -->

          <!-- Service Card 2 -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
              <div class="icon-wrapper">
              <i class="fa-solid fa-mosque"></i>
              </div>
              <h3>Program Berbagi Ramadan</h3>
              <p>Donasi Anda membantu menyediakan paket makanan berbuka, sembako, dan kebutuhan pokok bagi keluarga kurang mampu selama bulan Ramadan.</p>
              <a href="service-details.html" class="service-link">
                <span>Pelajari Lebih Lanjut</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>  
          </div><!-- End Service Card -->
                    <!-- Service Card 1 -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card">
              <div class="icon-wrapper">
                <i class="fa-solid fa-chart-area"></i>
              </div>
              <h3>Transparansi Donasi</h3>
              <p>Kami berkomitmen menjaga amanah donatur dengan laporan penyaluran dana yang jelas dan transparan kepada seluruh jamaah.</p>
              <a href="service-details.html" class="service-link">
                <span>Pelajari Lebih Lanjut</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div><!-- End Service Card -->
    </section>
    <!-- END tentang -->

    <!-- TABEL -->
    <div class="container">
                    <div class="card mb-4" id="table" style="box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);">
                        <div class="card-header bg-info">
                            <h6 class="m-0 font-weight-bold text-white fw-bold text-center fs-4">Data Sudah Zakat</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Jenis Zakat</th>
                                            <th>Jumlah Zakat (Rp)</th>
                                            <th>Jumlah Zakat (Beras)</th>
                                            <th>Metode</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <?php 
                                    $no = 1;
                                    $data = mysqli_query($koneksi,"select * from tbl_zakat");
                                    ?>
                                    
                                    <?php foreach ($data as $row) { ?>
                                    <tbody>
                                        <tr>
                                            <td><p><?= $no++ ?></p></td>
                                            <td><?php echo $row['nama_pemberi']; ?></td>
                                            <td><?php echo $row['jenis_zakat']; ?></td>
                                            <td><?php echo "Rp. " . number_format($row['jumlah_uang'], 0, ',', '.'); ?></td>
                                            <td><?php echo $row['Jumlah_Beras']; ?></td>
                                            <td><?php echo $row['metode']; ?></td>
                                            <td><?php echo $row['tanggal']; ?></td>
                                        </tr>
                                        <tr>
                                          <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div></div>

                    <footer class="m-5">Copyright Muhammad Anugrah Ashri X-3 RPL </footer>
<!-- END TABLE -->

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>