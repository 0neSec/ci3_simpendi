<?php if($page != 'home') { ?>
    <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Pengumuman</h2>
          <ol>
            <li><a href="<?php echo base_url('p3m');?>">Beranda</a></li>
            <li>Pengumuman</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->
<?php } ?>
    <!-- ======= Frequently Asked Questions Section ======= -->
    <section id="faq" class="faq section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Pengumuman</h2>
        </div>

        <div class="faq-list">
          <ul>
            <li data-aos="fade-up">
              <a data-toggle="collapse" class="collapse" href="#faq-list-1">Hibah Dikti <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-1" class="collapse show" data-parent=".faq-list">
              <?php foreach ($diktis as $dikti) { ?>
                <p><a href="<?= $dikti->link;?>" style="color:black;"><?= $dikti->judul;?></a></p>
              <?php } ?>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="100">
              <a data-toggle="collapse" href="#faq-list-2" class="collapsed">Hibah Institusi <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-2" class="collapse" data-parent=".faq-list">
              <?php foreach ($institusis as $institusi) { ?>
                <p><a href="<?= $institusi->link;?>" style="color:black;"><?= $institusi->judul;?></a></p>
              <?php } ?>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="200">
              <a data-toggle="collapse" href="#faq-list-3" class="collapsed">Pelatihan <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-3" class="collapse" data-parent=".faq-list">
              <?php foreach ($pelatihans as $pelatihan) { ?>
                <p><a href="<?= $pelatihan->link;?>" style="color:black;"><?= $pelatihan->judul;?></a></p>
              <?php } ?>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="300">
              <a data-toggle="collapse" href="#faq-list-4" class="collapsed">Lain lain <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-4" class="collapse" data-parent=".faq-list">
              <?php foreach ($lains as $lain) { ?>
                <p><a href="<?= $lain->link;?>" style="color:black;"><?= $lain->judul;?></a></p>
              <?php } ?>
              </div>
            </li>

          </ul>
        </div>

      </div>
    </section><!-- End Frequently Asked Questions Section -->