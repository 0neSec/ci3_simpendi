<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="angkasa bahari software development tegal">
    <meta name="author" content="tono">
    <meta name="robots" content="none">
    <link rel="shortcut icon" href="<?php echo base_url()?>assets/adminto/assets/images/favicon.ico">
    <title><?php echo $title;?> </title>
    <!--Morris Chart CSS -->
    <link rel="stylesheet" href="<?php echo base_url()?>assets/adminto/assets/plugins/morris/morris.css">

    <!-- App css -->
    <link href="<?php echo base_url()?>assets/adminto/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/css/style.css" rel="stylesheet" type="text/css" />
    <!-- DataTables -->
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/dataTables.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />
    <!-- Custom box css -->
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/custombox/dist/custombox.min.css" rel="stylesheet"
        type="text/css" />
    <!-- Sweet Alert css -->
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/sweet-alert/sweetalert2.min.css" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/select2/css/select2.min.css" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/multiselect/css/multi-select.css" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.css"
        rel="stylesheet" />

    <!-- form Uploads -->
    <link href="<?php echo base_url()?>assets/adminto/assets/plugins/fileuploads/css/dropify.min.css" rel="stylesheet"
        type="text/css" />

    <link href="../assets/libs/selectize/css/selectize.bootstrap3.css" rel="stylesheet" type="text/css" />
    <!--croppie-->
    <link rel="stylesheet" href="<?php echo base_url()?>assets/adminto/assets/css/croppie.css">
    <script src="<?php echo base_url()?>assets/adminto/assets/js/modernizr.min.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.min.js">
    </script>

    <style>
    .disable {
        pointer-events: none;
        opacity: 0.2;
        background-color: #000;
    }
    </style>

</head>
<?php ini_set('date.timezone', 'Asia/Jakarta'); $today = date('Y-m-d H:i:s'); $awal = $this->M_kontrol->all()->awal; $akhir = $this->M_kontrol->all()->akhir; 
    $awal2 = $this->M_kontrol->reward()->awal; $akhir2 = $this->M_kontrol->reward()->akhir;
    $id=	1;
    if (($today <= $akhir) && ($today >= $awal)) {
        $data['penerimaan_usulan']=	'on';
        $this->M_kontrol->update($data, $id);
    } else {
        $data['penerimaan_usulan']=	'off';
        $this->M_kontrol->update($data, $id);
    }
    if (($today <= $akhir2) && ($today >= $awal2)) {
        $data['penerimaan_usulan']=	'on';
        $this->M_kontrol->update($data, 2);
    } else {
        $data['penerimaan_usulan']=	'off';
        $this->M_kontrol->update($data, 2);
    }
?>
<?php ($this->M_kontrol->all()->penerimaan_usulan == 'off')? $kontrol = 'disable': $kontrol ='' ;
    ($this->M_kontrol->reward()->penerimaan_usulan == 'off')? $kontrol2 = 'disable': $kontrol2 ='' ;?>

<body class="fixed-left">
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Top Bar Start -->
        <div class="topbar">
            <!-- LOGO -->
            <div class="topbar-left">
                <a href="<?php echo base_url('pengusul/Pengusul');?>"
                    class="logo"><span>Simpendi<span>Phb</span></span><i class="mdi mdi-layers"></i></a>
            </div>
            <!-- Button mobile view to collapse sidebar menu -->
            <div class="navbar navbar-default" role="navigation">
                <div class="container-fluid">
                    <!-- Page title -->
                    <ul class="nav navbar-nav list-inline navbar-left">
                        <li class="list-inline-item">
                            <button class="button-menu-mobile open-left">
                                <i class="mdi mdi-menu"></i>
                            </button>
                        </li>
                        <li class="list-inline-item">
                            <h4 class="page-title"><?php echo $title;?>
                            </h4>
                        </li>
                    </ul>
                    <nav class="navbar-custom">
                        <ul class="list-unstyled topbar-right-menu float-right mb-0">
                            <li>
                                <!-- Notification -->
                                <!-- <div class="notification-box">
                                    <ul class="list-inline mb-0">
                                        <li>
                                            <a href="javascript:void(0);" class="right-bar-toggle">
                                                <i class="mdi mdi-bell-outline noti-icon"></i>
                                            </a>
                                            <div class="noti-dot">
                                                <span class="dot"></span>
                                                <span class="pulse"></span>
                                            </div>
                                        </li>
                                    </ul>
                                </div> -->
                                <!-- End Notification bar -->
                            </li>
                            <!-- <li class="hide-phone">
                                <form class="app-search">
                                    <input type="text" placeholder="Search..." class="form-control">
                                    <button type="submit"><i class="fa fa-search"></i></button>
                                </form>
                            </li> -->
                        </ul>
                    </nav>
                </div><!-- end container -->
            </div><!-- end navbar -->
        </div>
        <!-- Top Bar End -->
        <!-- ========== Left Sidebar Start ========== -->
        <div class="left side-menu">
            <div class="sidebar-inner slimscrollleft">
                <!-- User -->
                <div class="user-box">
                    <div class="user-img">
                        <img src="<?php echo $this->foto;?>" alt="user-img" title="<?php echo $this->username;?>"
                            class="rounded-circle img-thumbnail img-responsive">
                        <div class="user-status offline"><i class="mdi mdi-adjust"></i></div>
                    </div>
                    <h5><a href="#"><?php echo $this->name;?></a>
                    </h5>
                    <ul class="list-inline">

                        <li class="list-inline-item">
                            <a href="<?php echo $this->logout;?>" class="text-danger">
                                <i class="mdi mdi-power" style="font-size:30px"></i>
                            </a>
                        </li>
                    </ul>
                    <?php if(empty($this->M_user->getOne($this->id)->ttd))
                    {?>
                    <center>
                        <button class="btn btn-primary btn-sm waves-effect waves-light" data-toggle="modal"
                            data-target=".bs-example-modal-sm">Upload TTD</button>
                    </center>
                    <?php }else {
                        echo '';
                    }?>
                </div>
                <!-- End User -->

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <ul>
                        <li class="text-muted menu-title">Navigation</li>
                        <li>
                            <a href="<?php echo base_url($this->role);?>" class="waves-effect"><i
                                    class="mdi mdi-view-dashboard"></i> <span> Dashboard </span> </a>
                        </li>
                        <li class="has_sub">
                            <a href="javascript:void(0);" class="waves-effect"><i
                                    class="fa fa-search"></i><span>Penelitian </span> <span
                                    class="menu-arrow"></span></a>
                            <ul class="list-unstyled">
                                <!-- <li><a href="<?php echo base_url('pengusul/Penelitian');?>"
                                        class="<?=$kontrol;?>">Proposal</a></li> -->
                                <li><a href="<?php echo base_url('pengusul/Penelitian');?>"
                                        class="">Proposal</a></li>
                                <!-- <li><a href="<?php echo base_url('pengusul/Penelitian/pu');?>">Perbaikan Usulan</a></li> -->
                                <li><a href="<?php echo base_url('pengusul/Penelitian/lp');?>">Laporan</a></li>
                                <!-- <li><a href="<?php echo base_url('pengusul/Penelitian/pl');?>">Perbaikan Laporan</a></li> -->
                            </ul>
                        </li>
                        <li class="has_sub">
                            <a href="javascript:void(0);" class="waves-effect"><i
                                    class="fa fa-spin fa-spinner"></i><span>Pengabdian </span> <span
                                    class="menu-arrow"></span></a>
                            <ul class="list-unstyled">
                                <!-- <li><a href="<?php echo base_url('pengusul/Pengabdian');?>"
                                        class="<?=$kontrol;?>">Proposal</a></li> -->
                                <li><a href="<?php echo base_url('pengusul/Pengabdian');?>"
                                        class="">Proposal</a></li>
                                <!-- <li><a href="<?php echo base_url('pengusul/Pengabdian/pu');?>">Perbaikan Usulan</a></li> -->
                                <li><a href="<?php echo base_url('pengusul/Pengabdian/lp');?>">Laporan</a></li>
                                <!-- <li><a href="<?php echo base_url('pengusul/Pengabdian/pl');?>">Perbaikan Laporan</a> -->
                        </li>
                    </ul>
                    </li>
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="fa fa-file-text"></i><span>SK
                            </span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo base_url('pengusul/Sk/');?>">Daftar SK</a></li>
                        </ul>
                    </li>
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i
                                class="fa fa-address-card"></i><span>MANDIRI
                            </span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo base_url('pengusul/mandiri/penelitian?part=show');?>">Penelitian</a>
                            </li>
                            <li><a href="<?php echo base_url('pengusul/mandiri/pengabdian?part=show');?>">Pengabdian</a>
                            </li>
                        </ul>
                    </li>
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i
                                class="fa fa-share-alt"></i><span>Publikasi </span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo base_url('pengusul/Jurnal/');?>">Jurnal</a></li>
                            <li><a href="<?php echo base_url('pengusul/Pemakalah');?>" class="disable">Pemakalah
                                    Forum Ilmiah</a></li>
                            <li><a href="<?php echo base_url('pengusul/Hki');?>">HKI</a></li>
                            <li><a href="<?php echo base_url('pengusul/Buku');?>" class="disable">Buku</a></li>
                            <li><a href="<?php echo base_url('pengusul/Media');?>" class="disable">Media Masa</a>
                            </li>
                        </ul>
                    </li>
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="fa fa-trophy"></i><span>Reward
                            </span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo base_url('pengusul/Reward/insert');?>"
                                    class="">Usulan Reward</a></li>
                            <li><a href="<?php echo base_url('pengusul/Reward/');?>">Perolehan Reward</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?php echo $this->logout;?>" class="waves-effect"><i class="fa fa-power-off"></i>
                            <span> Logout </span> </a>
                    </li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
                <!-- Sidebar -->
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- Left Sidebar End -->
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
                aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="mySmallModalLabel">Upload Tanda Tangan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        </div>
                        <div class="modal-body">

                            <?php echo form_open_multipart('pengusul/Pengusul/update_ttd');?>
                            <img src="<?php echo base_url(); ?>assets/default.jpg" alt="image" id="frame"
                                class="img-fluid rounded mb-2" />
                            <input type="file" id="formFile" onchange="preview()" name="scan_ttd" required>
                            <br><br>
                            <button type="submit" class="btn btn-sm btn-block btn-success waves-effect waves-light"><i
                                    class="mdi mdi-upload"></i> Upload</button>
                            </form>
                        </div>
                    </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
            <div class="content">
                <?php echo $this->session->flashdata('report'); ?>
                <?php echo $this->session->flashdata('notif'); ?>
                <?php $this->load->view($page);?>
            </div>
            <footer class="footer text-right">
                © dtono
            </footer>
        </div>
        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->
        <!-- Right Sidebar -->
        <div class="side-bar right-bar">
            <a href="javascript:void(0);" class="right-bar-toggle">
                <i class="mdi mdi-close-circle-outline"></i>
            </a>
            <h4 class="">Notifications</h4>
            <div class="notification-list nicescroll">
                <ul class="list-group list-no-border user-list">
                    <li class="list-group-item">
                        <a href="#" class="user-list-item">
                            <div class="avatar">
                                <img src="<?php echo base_url()?>assets/adminto/assets/images/users/avatar-2.jpg"
                                    alt="">
                            </div>
                            <div class="user-desc">
                                <span class="name">Michael Zenaty</span>
                                <span class="desc">There are new settings available</span>
                                <span class="time">2 hours ago</span>
                            </div>
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#" class="user-list-item">
                            <div class="icon bg-info">
                                <i class="mdi mdi-account"></i>
                            </div>
                            <div class="user-desc">
                                <span class="name">New Signup</span>
                                <span class="desc">There are new settings available</span>
                                <span class="time">5 hours ago</span>
                            </div>
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#" class="user-list-item">
                            <div class="icon bg-pink">
                                <i class="mdi mdi-comment"></i>
                            </div>
                            <div class="user-desc">
                                <span class="name">New Message received</span>
                                <span class="desc">There are new settings available</span>
                                <span class="time">1 day ago</span>
                            </div>
                        </a>
                    </li>
                    <li class="list-group-item active">
                        <a href="#" class="user-list-item">
                            <div class="avatar">
                                <img src="<?php echo base_url()?>assets/adminto/assets/images/users/avatar-3.jpg"
                                    alt="">
                            </div>
                            <div class="user-desc">
                                <span class="name">James Anderson</span>
                                <span class="desc">There are new settings available</span>
                                <span class="time">2 days ago</span>
                            </div>
                        </a>
                    </li>
                    <li class="list-group-item active">
                        <a href="#" class="user-list-item">
                            <div class="icon bg-warning">
                                <i class="mdi mdi-settings"></i>
                            </div>
                            <div class="user-desc">
                                <span class="name">Settings</span>
                                <span class="desc">There are new settings available</span>
                                <span class="time">1 day ago</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- /Right-bar -->
    </div>
    <!-- END wrapper -->
    <!-- jQuery  -->


    <script
        src="<?php echo base_url()?>assets/adminto/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/popper.min.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/bootstrap.min.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/detect.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/fastclick.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.blockUI.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/waves.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.nicescroll.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.slimscroll.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.scrollTo.min.js">
    </script>
    <!-- KNOB JS -->
    <!--[if IE]>
<script type="text/javascript" src="assets/plugins/jquery-knob/excanvas.js"></script>
<![endif]-->
    <script src="<?php echo base_url()?>assets/adminto/assets/plugins/jquery-knob/jquery.knob.js">
    </script>
    <!--Morris Chart-->
    <script src="<?php echo base_url()?>assets/adminto/assets/plugins/morris/morris.min.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/plugins/raphael/raphael-min.js">
    </script>
    <!-- Dashboard init -->
    <script src="<?php echo base_url()?>assets/adminto/assets/pages/jquery.dashboard.js">
    </script>
    <!-- App js -->
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.core.js">
    </script>
    <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.app.js">
    </script>
    <!-- Sweet Alert Js  -->
    <script src="<?php echo base_url()?>assets/adminto/assets/plugins/sweet-alert/sweetalert2.min.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/pages/jquery.sweet-alert.init.js"></script>
    <!-- Modal-Effect -->
    <script src="<?php echo base_url()?>assets/adminto/assets/plugins/custombox/dist/custombox.min.js"></script>
    <script src="<?php echo base_url()?>assets/adminto/assets/plugins/custombox/dist/legacy.min.js"></script>

    <script>
    function preview() {
        frame.src = URL.createObjectURL(event.target.files[0]);
    }

    function clearImage() {
        document.getElementById('formFile').value = null;
        frame.src = "";
    }
    const collection = document.getElementsByTagName("INPUT");
    for (let i = 0; i < collection.length; i++) {
        if (collection[i].getAttribute("type") == 'number') {
            collection[i].setAttribute("min", "0");
            collection[i].setAttribute("onkeyup", "validity.valid||(value='');");
        }
    }
    </script>
</body>

</html>