<?php if($page != 'home') { ?>
    <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Tim</h2>
          <ol>
            <li><a href="<?php echo base_url('p3m');?>">Beranda</a></li>
            <li>Tim</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->
<?php } ?>
    <!-- ======= Our Team Section ======= -->
    <section id="team" class="team section-bg">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>Tim<strong> Kami</strong></h2>
          <p>Anggota tim luar biasa kami</p>
        </div>

        <div class="row">
        <?php if ($tims != null) {
          foreach ($tims as $tim) { ?>
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <div class="member" data-aos="fade-up">
              <div class="member-img">
                <img src="<?php echo base_url()?>upload/tim/<?= $tim->gambar;?>" class="img-fluid" alt="">
                <div class="social">
                <?= $tim->wa;?>
                  <a href=""><i class="icofont-whatsapp"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4><?= $tim->nama;?></h4>
                <span><?= $tim->jabatan;?></span>
              </div>
            </div>
          </div>
        <?php } } ?>

        </div>

      </div>
    </section><!-- End Our Team Section -->