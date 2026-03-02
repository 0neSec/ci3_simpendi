<?php if($page != 'home') { ?>
    <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Tentang</h2>
          <ol>
            <li><a href="<?php echo base_url('p3m');?>">Beranda</a></li>
            <li>Tentang</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->
<?php } ?>
<!-- ======= Tentang ======= -->
<section id="about-us" class="about-us">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Tentang Kami</strong></h2>
        </div>

        <div class="row content">
          <div class="col-lg-7" data-aos="fade-right">
            <h2><?= $tentang->judul;?></h2>
            <h3><?= $tentang->sub_judul;?></h3>
          </div>
          <div class="col-lg-5 pt-4 pt-lg-0" data-aos="fade-left">
          <?= $tentang->deskripsi;?>
          </div>
        </div>

      </div>
    </section><!-- End About Us Section -->