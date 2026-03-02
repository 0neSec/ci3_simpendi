<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <link rel="shortcut icon" href="<?php echo base_url()?>assets/adminto/assets/images/favicon.ico">
  <title><?php echo $title;?> </title>
  <meta content="pusat penelitian dan pengabdian kepada masyarakat" name="description">
  <meta content="p3m, poltek, poltek tegal, pusat penelitian dan pengabdian" name="keywords">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo base_url()?>assets/company/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/owl.carousel/assets/owl.theme.default.min.css" rel="stylesheet" >
  <link href="<?php echo base_url()?>assets/company/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo base_url()?>assets/company/assets/vendor/remixicon/remixicon.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url()?>assets/company/assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Company - v2.2.1
  * Template URL: https://bootstrapmade.com/company-free-html-bootstrap-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

      <h1 class="logo mr-auto"><a href="<?php echo base_url('p3m');?>"><span>P3M</span>PHB</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo mr-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav class="nav-menu d-none d-lg-block">
        <ul>
          <li <?php if($page == "home") echo "class='active'";?>><a href="<?php echo base_url('p3m');?>">Beranda</a></li>

          <li class="drop-down <?php if($page == "prakata" || $page == "tim" || $page == "tentang") echo "active";?>"><a href="">Tentang</a>
            <ul>
              <li <?php if($page == "tentang") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/tentang');?>">Tentang Kami</a></li>
              <li <?php if($page == "tim") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/tim');?>">Tim Kami</a></li>
              <li <?php if($page == "prakata") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/prakata');?>">Prakata</a></li>
            </ul>
          </li>

          <li <?php if($page == "panduan") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/panduan');?>">Panduan</a></li>
          <li <?php if($page == "infografis") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/infografis');?>">Infografis</a></li>
          <li <?php if($page == "pengumuman") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/pengumuman');?>">Pengumuman</a></li>
          <li <?php if($page == "berita" || $page == "detail") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/berita');?>">Berita</a></li>
          <li <?php if($page == "kontak") echo "class='active'";?>><a href="<?php echo base_url('p3m/P3m/kontak');?>">Kontak</a></li>

        </ul>
      </nav><!-- .nav-menu -->

      <div class="header-social-links">
        <a href="https://www.youtube.com/channel/UCAPzT-GituUjf-mZfZvr2gw/featured" class="youtube"><i class="icofont-youtube-play"></i></i></a>
        <a href="https://www.instagram.com/p3m.phbtegal/" class="instagram"><i class="icofont-instagram"></i></a>
        <a href="<?php echo base_url('Login');?>" class="youtube"><strong>LOGIN</strong></i></i></a>
      </div>

    </div>
  </header><!-- End Header -->

    <?php $this->load->view($page); ?>

  <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-3 col-md-6 footer-contact">
            <h3>P3M Politeknik Harapan Bersama</h3>
            <p>
              <strong>Phone:</strong> <?= $this->kontak->telp; ?><br>
              <strong>Email:</strong> <?= $this->kontak->email; ?><br>
            </p>
          </div>

          <div class="col-lg-5 col-md-6 footer-contact">
            <p>
            <?= $this->kontak->lokasi; ?> </p>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Links</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="http://simlitabmas.ristekdikti.go.id/">Simlitabmas</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="https://lldikti6.kemdikbud.go.id/">LLDIKTI VI</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="https://sinta.ristekbrin.go.id/affiliations/detail?id=231&view=overview">SINTA</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="https://pddikti.kemdikbud.go.id/data_pt/MTY4OTA5QTYtOEU1Qy00QUI0LThDQTYtMzc2REY0QzdFREY2">PDDIKTI</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="https://ejournal.poltektegal.ac.id/">E Journal PHB</a></li>
            </ul>
          </div>

        </div>
      </div>
    </div>

    <div class="container d-md-flex py-4">

      <div class="mr-md-auto text-center text-md-left">
        <div class="copyright">
          &copy; tono<strong>2021</strong>
        </div>
        
      </div>
      <div class="social-links text-center text-md-right pt-3 pt-md-0">
        <a href="https://www.instagram.com/p3m.phbtegal/" class="instagram"><i class="bx bxl-instagram"></i></a>
        <a href="https://www.youtube.com/channel/UCAPzT-GituUjf-mZfZvr2gw/featured" class="youtube"><i class="bx bxl-youtube"></i></a>
      </div>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="<?php echo base_url()?>assets/company/assets/vendor/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/php-email-form/validate.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/jquery-sticky/jquery.sticky.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/venobox/venobox.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/waypoints/jquery.waypoints.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/owl.carousel/owl.carousel.min.js"></script>
  <script src="<?php echo base_url()?>assets/company/assets/vendor/aos/aos.js"></script>

  <!-- Template Main JS File -->
  <script src="<?php echo base_url()?>assets/company/assets/js/main.js"></script>
  <script>
    $('.owl-carousel').owlCarousel({
    center: true,
    items:3,
    loop:true,
    margin:20,
    autoplay:true,
    autoplayTimeout:3000,
    autoplayHoverPause:true,
    responsive:{
        600:{
            items:4
        }
    }
})
  </script>

</body>

</html>