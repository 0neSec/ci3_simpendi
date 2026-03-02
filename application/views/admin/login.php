<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="simpendi - sistem informasi managemen penelitian dan pengabdian">
    <meta name="author" content="ratono | dairoh">
    <meta name="keywords" content="simpendi, poltek, poltektegal, poltek tegal, phb, tegal">
    <meta name="robots" content="none">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="noindex">
    <link rel="shortcut icon" href="<?php echo base_url()?>assets/adminto/assets/images/favicon.ico">
    <title>Simpendi : Sistem Informasi Manajemen Penelitian dan Pengabdian PHB </title>
    <!-- App css -->
    <link href="<?php echo base_url()?>assets/adminto/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/css/style.css" rel="stylesheet" type="text/css" />
    <script src="<?php echo base_url()?>assets/adminto/assets/js/modernizr.min.js"></script>
</head>
<body>
    <div class="account-pages"></div>
    <div class="clearfix"></div>
    <div class="wrapper-page">
        <div class="text-center">
            <a href="index.html" class="logo"><span>SIMPENDI<span class="ml-2">PHB</span></span></a>
        </div>
        <div class="m-t-40 card-box">
            <div class="text-center">
                <h4 class="text-uppercase font-bold m-b-0">Sign In</h4>
            </div>
            <div class="p-20">
                <form class="form-horizontal m-t-20" method="post" action="<?php echo base_url('Login/proses');?>">
                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                    <div class="form-group">
                        <div class="col-xs-12">
                            <input class="form-control" type="text" required=""  name="username" placeholder="Username">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12">
                            <input class="form-control" type="password" name="password" required="" placeholder="Password">
                        </div>
                    </div>
                    <div class="form-group text-center m-t-30">
                        <div class="col-xs-12">
                            <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light" type="submit">Log In</button>
                        </div>
                    </div>
                    <div class="form-group m-t-30 m-b-0">
                        <div class="col-sm-12 row">
                            <!-- <a href="<?php echo base_url('p3m');?>" class="text-muted"><i class="fa fa-arrow-left"></i> Kembali</a>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; -->
                            <a href="#" class="text-muted" onclick="return confirm('Hubungi Operator P3M untuk bantuan')"><i class="fa fa-lock m-r-5"></i> Lupa password?</a>
                            
                        </div>
                    </div>
                </form>
                
            </div>
        </div>
        <!-- end card-box-->
    </div>
    <!-- end wrapper page -->
    <!-- jQuery  -->
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.min.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/popper.min.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/detect.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/fastclick.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.blockUI.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/waves.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.nicescroll.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.slimscroll.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.scrollTo.min.js"></script>
    <!-- App js -->
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.core.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.app.js"></script>
</body>
</html>