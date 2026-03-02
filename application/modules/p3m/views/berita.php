<?php if($page != 'home') { ?>
    <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Berita</h2>
          <ol>
            <li><a href="<?php echo base_url('p3m');?>">Beranda</a></li>
            <li>Berita</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->
<?php } ?>
    <!-- ======= Berita Section ======= -->
    <section id="blog" class="blog">
      <div class="container">

        <div class="row">

          <div class="col-lg-8 entries">

          <?php if ($beritas != null){
            foreach ($beritas as $berita) { ?>
          <article class="entry" data-aos="fade-up">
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

            </article><!-- End blog entry -->
          <?php }} ?>

            <div class="blog-pagination">
              <ul class="justify-content-center">
                <li class="<?php if ($hal == 1) {echo 'disabled';} ?>"><?php if ($hal != 1){?><a href="<?php echo base_url('p3m/P3m/berita?hal='.$prev.'&search='.$search);?>"><?php } ?><i class="icofont-rounded-left"></i></a></li>
                <?php for ($i=1; $i<=$halaman ; $i++){ ?>
                <li class="<?php if ($hal == $i) {echo 'active';} ?>"><a href="<?php echo base_url('p3m/P3m/berita?hal='.$i.'&search='.$search);?>"><?=$i;?></a></li>
                <?php } ?>
                <li class="<?php if ($hal == $halaman) {echo 'disabled';} ?>"><?php if (($hal != $halaman)){?><a href="<?php echo base_url('p3m/P3m/berita?hal='.$next.'&search='.$search);?>"><?php } ?><i class="icofont-rounded-right"></i></a></li>
              </ul>
            </div>

          </div><!-- End blog entries list -->

          <div class="col-lg-4">

            <div class="sidebar" data-aos="fade-left">

              <h3 class="sidebar-title">Search</h3>
              <div class="sidebar-item search-form">
                <form action="<?php echo base_url('p3m/P3m/berita');?>" method="post">
                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                 value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                  <input type="text" name="search">
                  <button type="submit"><i class="icofont-search"></i></button>
                </form>

              </div><!-- End sidebar search formn-->

              <h3 class="sidebar-title">Berita Terbaru</h3>
              <div class="sidebar-item recent-posts">
              <?php if ($recents != null) {
                      foreach ($recents as $recent) { ?>
                <div class="post-item clearfix">
                  <img src="<?php echo base_url()?>upload/berita/<?= $recent->gambar;?>" alt="">
                  <h4><a href="<?php echo base_url('p3m/P3m/detail?id='.$recent->id);?>"><?= substr($recent->judul,0,35)."...";?></a></h4>
                  <time datetime="2020-01-01"><?= $recent->created_at;?></time>
                </div>
              <?php } } ?>

              </div><!-- End sidebar recent posts-->

            </div><!-- End sidebar -->

          </div><!-- End berita sidebar -->

        </div>

      </div>
    </section><!-- End Berita Section -->