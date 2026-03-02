<?php if($page != 'home') { ?>
    <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Infografis</h2>
          <ol>
            <li><a href="<?php echo base_url('p3m');?>">Beranda</a></li>
            <li>Infografis</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->
<?php } ?>

    <!-- ======= Portfolio Section ======= -->
    <section id="portfolio" class="portfolio">
      <div class="container">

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