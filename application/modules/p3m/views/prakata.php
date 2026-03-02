<?php if($page != 'home') { ?>
    <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Prakata</h2>
          <ol>
            <li><a href="<?php echo base_url('p3m');?>">Beranda</a></li>
            <li>Prakata</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->
<?php } ?>
    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials section-bg">
      <div class="container">

        <div class="row">
        <?php if ($prakatas != null) {
          foreach ($prakatas as $prakata) { ?>
          <div class="col-lg-6" data-aos="fade-up">
            <div class="testimonial-item">
              <img src="<?php echo base_url()?>upload/prakata/<?=$prakata->gambar;?>" class="testimonial-img" alt="">
              <h3><?=$prakata->nama;?></h3>
              <h4><?=$prakata->jabatan;?></h4>
              <p>
                <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                <?=$prakata->prakata;?>
                <i class="bx bxs-quote-alt-right quote-icon-right"></i>
              </p>
            </div>
          </div>
        <?php } } ?>

        </div>

      </div>
    </section><!-- End Testimonials Section -->