

<script src="<?php echo base_url()?>assets/adminto/assets/js/modernizr.min.js"></script>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Total Penelitian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-pink badge-pill pull-left m-t-20">Semester ini  </span>
                            <h2 class="mb-0"> <?=$semester;?> </h2>
                            <p class="text-muted m-b-25">Pendanaan</p>
                        </div>
                        <div class="progress progress-bar-pink-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-pink" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
                                <span class="sr-only">77% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Proposal ACC</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-success badge-pill pull-left m-t-20">Semester ini  </span>
                            <h2 class="mb-0"> <?=$proposal;?> </h2>
                            <p class="text-muted m-b-25">Proposal</p>
                        </div>
                        <div class="progress progress-bar-success-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: <?= ($semester > 0) ? (float)$proposal/$semester*100 : 0;?>%;">
                                <span class="sr-only"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
              <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Laporan ACC</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-danger badge-pill pull-left m-t-20">Semester ini </span>
                            <h2 class="mb-0"> <?=$laporan;?> </h2>
                            <p class="text-muted m-b-25">Laporan</p>
                        </div>
                        <div class="progress progress-bar-danger-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: <?= ($semester > 0) ? (float)$laporan/$semester*100 : 0;?>%;">
                                <span class="sr-only"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Total Penelitian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-info badge-pill pull-left m-t-20">Keseluruhan </span>
                            <h2 class="mb-0"><?=$keseluruhan;?> </h2>
                            <p class="text-muted m-b-25">Pendanaan</p>
                        </div>
                        <div class="progress progress-bar-info-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
                                <span class="sr-only">77% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
        </div>
        <!-- end row -->
        <div class="row">
            
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Total Pengabdian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-pink badge-pill pull-left m-t-20">Semester ini  </span>
                            <h2 class="mb-0"> <?=$semester2;?> </h2>
                            <p class="text-muted m-b-25">Pendanaan</p>
                        </div>
                        <div class="progress progress-bar-pink-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-pink" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
                                <span class="sr-only">77% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Proposal ACC</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-success badge-pill pull-left m-t-20">Semester ini  </span>
                            <h2 class="mb-0"> <?=$proposal2;?> </h2>
                            <p class="text-muted m-b-25">Proposal</p>
                        </div>
                        <div class="progress progress-bar-success-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: <?= ($semester2 > 0) ? (float)$proposal2/$semester2*100 : 0;?>%;">
                                <span class="sr-only"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
              <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Laporan ACC</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-danger badge-pill pull-left m-t-20">Semester ini </span>
                            <h2 class="mb-0"> <?=$laporan2;?> </h2>
                            <p class="text-muted m-b-25">Laporan</p>
                        </div>
                        <div class="progress progress-bar-danger-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: <?= ($semester2 > 0) ? (float)$laporan2/$semester2*100 : 0;?>%;">
                                <span class="sr-only"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Total Pengabdian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-info badge-pill pull-left m-t-20">Keseluruhan </span>
                            <h2 class="mb-0"><?=$keseluruhan2;?> </h2>
                            <p class="text-muted m-b-25">Pendanaan</p>
                        </div>
                        <div class="progress progress-bar-info-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
                                <span class="sr-only">77% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
        </div>
        <!-- end row -->

        <!-- end row -->

        <!-- end row -->
        <div class="row">
            <div class="col-xl-3">
                <div class="text-center card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <!-- item-->
                            <a href="#edit-foto" class="dropdown-item" data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">Edit Foto</a> 
                            <a href="#edit-modal" class="dropdown-item" data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">Edit Profil</a> 
                        </div>
                    </div>
                    <div>
                        <img src="<?php echo $this->foto;?>" class="rounded-circle thumb-xl img-thumbnail m-b-10" alt="profile-image">
                        <p class="text-muted font-13 m-b-30">
                           Data Diri
                        </p>
                        <div class="text-left">
                            <p class="text-muted font-13"><strong>Nama :</strong> <span class="m-l-15"><?php echo $user->name;?></span></p>

                            <p class="text-muted font-13 m-b-5"><strong>Prodi :</strong> <span class="m-l-15"><?php echo $user->prodi;?></span></p>

                            <p class="text-muted font-13"><strong>Kontak :</strong><span class="m-l-15"><?php echo $user->kontak;?></span></p>

                            <p class="text-muted font-13"><strong>NIDN :</strong><span class="m-l-15"><?php echo $user->nidn;?></span></p>

                            <p class="text-muted font-13 m-b-5"><strong>NIPY :</strong> <span class="m-l-15"><?php echo $user->nipy;?></span></p>
                        </div>
                    </div>
                                                <div id="edit-foto" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Foto</h4>
                                                    <div class="custom-modal-text">
                                                        <div class="row">
                                                            <div class="col-sm-6 offset-sm-3">
                                                                <div class="form-group">
                                                                    <label>Pilih Foto Profil</label><br>
                                                                    <input type="file" name="upload_image" id="upload_image" accept="image/*" />
                                                                </div>
                                                                    
                                                                <div id="uploaded_image"></div>
                                                            </div>
                                                        </div>

                                                        <div id="uploadimageModal" class="modal" role="dialog">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title" id="myModalLabel">Edit foto profil</h4>
                                                                    <button type="button" class="close" data-dismiss="modal" >
                                                                        <span aria-hidden="true">&times;</span>
                                                                        <span class="sr-only">Close</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                    <div class="col-md-12 text-center">
                                                                        <div id="image_demo"></div>
                                                                    </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <div class="card card-body bg-success crop_image">Simpan</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="edit-modal" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Profil</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('dpenelitian/Dpenelitian/update_profil');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $this->id; ?>">

                                                        <div class="form-group text-left">
                                                            <label for="tahun">Nama</label>
                                                            <input type="text" name="nama" parsley-trigger="change" required
                                                                value="<?php echo $user->name;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tahun">Kontak</label>
                                                            <input type="text" name="kontak" parsley-trigger="change" required
                                                                value="<?php echo $user->kontak;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tahun">NIDN</label>
                                                            <input type="text" name="nidn" parsley-trigger="change" required
                                                                value="<?php echo $user->nidn;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tahun">NIPY</label>
                                                            <input type="text" name="nipy" parsley-trigger="change" required
                                                                value="<?php echo $user->nipy;?>" class="form-control" >
                                                        </div>
                                                            <div class="form-group text-right m-b-0">
                                                                <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                                    Submit
                                                                </button>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>

                </div>
            </div><!-- end col -->
            <div class="col-xl-9">
            <?php $this->load->view('chart-chartjs') ?>
            </div><!-- end col -->
        </div>
        <!-- end row -->
    </div> <!-- container -->
</div>

<script src="<?php echo base_url()?>assets/adminto/assets/js/croppie.js"></script>
<script>  
$(document).ready(function(){
  $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:228,
      height:228,
      type:'circle'  //square
    },
    boundary:{
      width:300,
      height:300
    }
  });

  $('#upload_image').on('change', function(){
    var reader = new FileReader();
    reader.onload = function (event) {
      $image_crop.croppie('bind', {
        url: event.target.result
      }).then(function(){
        console.log('jQuery bind complete');
      });
    }
    reader.readAsDataURL(this.files[0]);
    $('#uploadimageModal').modal('show');
  });

  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){
      $.ajax({
        url:"<?php echo base_url()?>dpenelitian/Dpenelitian/foto/",
        type: "POST",
        data:{"image": response, 
			"<?=$this->security->get_csrf_token_name();?>" : "<?=$this->security->get_csrf_hash();?>" },
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image').html(data);
        }
      });
    })
  });
});  
</script>

       
