  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-ride="carousel">

      <div class="carousel-inner" role="listbox">

        <?php $i=0; foreach ($balihos as $baliho) { $i++;?>
        <!-- Slide -->
        <div class="carousel-item <?php if ($i == 1) echo "active";?>" style="background-image: url(<?php echo base_url()?>upload/slide/<?= $baliho->gambar; ?>);">
          <div class="carousel-container">
            <div class="carousel-content animate__animated animate__fadeInUp">
              <h2><?= $baliho->judul; ?></h2>
              <p><?= $baliho->deskripsi; ?></p>
            </div>
          </div>
        </div>
        <?php } ?>

        

      </div>

      <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon icofont-simple-left" aria-hidden="true"></span>
        <span class="sr-only">Sebelumnya</span>
      </a>

      <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon icofont-simple-right" aria-hidden="true"></span>
        <span class="sr-only">Selanjutnya</span>
      </a>

      <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Terkini</h2>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Blog Section ======= -->
    <section id="blog" class="blog ">
      <div class="container">

        <div class="row">

          <div class="col-lg-8 entries">

            <article class="entry" data-aos="fade-up">
            <?php foreach ($beritas as $berita) { ?>
              <div class="entry-img">
                <img src="<?php echo base_url()?>upload/berita/<?= $berita->gambar;?>" alt="" class="img-fluid">
              </div>

              <h2 class="entry-title">
                <a href="blog-single.html"><?= $berita->judul;?></a>
              </h2>

              <div class="entry-meta">
                <ul>
                  <li class="d-flex align-items-center"><i class="icofont-user"></i> <a href="<?php echo base_url()?>p3m">P3M</a></li>
                  <li class="d-flex align-items-center"><i class="icofont-wall-clock"></i> <a href="#"><time datetime="2020-01-01"><?= $berita->created_at;?></time></a></li>
                </ul>
              </div>

              <div class="entry-content">
                <p>
                <?= $berita->highlight;?>
                </p>
                <div class="read-more">
                  <a href="<?php echo base_url('p3m/P3m/detail?id='.$berita->id);?>">Lanjut Baca</a>
                </div>
              </div>
            <?php } ?>

            </article><!-- End blog entry -->

            <div class="selengkapnya"><a href="<?php echo base_url('p3m/P3m/berita');?>">Selengkapnya</a></div>

          </div><!-- End blog entries list -->

          <div class="col-lg-4">

            <div class="sidebar" data-aos="fade-left">

              <h3 class="sidebar-title">Pengumuman</h3>
              <div class="sidebar-item recent-posts">
              <?php foreach ($pengumumans as $pengumuman) { ?>
                <div class="post-item clearfix">
                  <h4 style="margin-left: 0px"><a href="<?= $pengumuman->link;?>"><?= $pengumuman->judul;?></a></h4>
                  <time style="margin-left: 0px"><?= $pengumuman->created_at;?></time>
                </div>
              <?php } ?>

                <br>
                <div class="selengkapnya">
                  <a href="<?php echo base_url('p3m/P3m/pengumuman');?>">Selengkapnya</a>
                </div>

              </div><!-- End sidebar recent posts-->

            </div><!-- End sidebar -->

          </div><!-- End blog sidebar -->

        </div>

      </div>
    </section><!-- End Blog Section -->
 
    <!-- ======= Infografis ======= -->
    <section id="portfolio" class="portfolio section-bg">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>Infografis</h2>
        </div>

        <div class="row" data-aos="fade-up">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul id="portfolio-flters">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-dikti">Dikti</li>
              <li data-filter=".filter-institusi">Institusi</li>
              <li data-filter=".filter-lain">Lain</li>
            </ul>
          </div>
        </div>

        <div class="row portfolio-container" data-aos="fade-up">
        <?php if ($infografis != null) {
          foreach ($infografis as $infografis) { ?>
          <div class="col-lg-4 col-md-6 portfolio-item filter-<?=$infografis->filter;?>">
            <img src="<?php echo base_url()?>upload/infografis/<?=$infografis->gambar;?>" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4><?=$infografis->judul;?></h4>
              <p><?=$infografis->deskripsi;?></p>
              <a href="<?php echo base_url()?>upload/infografis/<?=$infografis->gambar;?>" data-gall="portfolioGallery" class="venobox preview-link" title="<?=$infografis->judul;?>"><i class="bx bx-plus"></i></a>
            </div>
          </div>
        <?php } } ?>

        </div>

      </div>
    </section><!-- End Portfolio Section -->

    <!-- ======= owl corousel =======-->
    <section id="e-journal" class="e-journal">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>E - JOURNAL</strong></h2>
        </div>
        <div class="owl-carousel owl-theme">
        <?php foreach ($ejurnals as $ejurnal) { ?>
          <div class="item"><a href="<?= $ejurnal->link;?>"><img src="<?php echo base_url()?>upload/jurnal/<?= $ejurnal->gambar;?>" alt="<?= $ejurnal->jurnal;?>"></a></div>
        <?php } ?>
        </div>
      </div>
      
    </section>

  </main><!-- End #main -->