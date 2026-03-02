<div class="content">
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Penelitian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-pink badge-pill pull-left m-t-20">Semester ini</span>
                            <h2 class="mb-0"><?=$penelitian;?> </h2>
                            <p class="text-muted m-b-25">Pengajuan</p>
                        </div>
                        <div class="progress progress-bar-pink-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-pink" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
                                <span class="sr-only">77% Complete</span>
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
                            <span class="badge badge-success badge-pill pull-left m-t-20">Keseluruhan</i> </span>
                            <h2 class="mb-0"><?=$total;?> </h2>
                            <p class="text-muted m-b-25">Pengajuan</p>
                        </div>
                        <div class="progress progress-bar-success-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
                                <span class="sr-only">77% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
              <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Pengabdian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-danger badge-pill pull-left m-t-20">Semester ini</span>
                            <h2 class="mb-0"><?=$pengabdian;?> </h2>
                            <p class="text-muted m-b-25">Pengajuan</p>
                        </div>
                        <div class="progress progress-bar-danger-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
                                <span class="sr-only">77% Complete</span>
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
                            <h2 class="mb-0"><?=$total2;?> </h2>
                            <p class="text-muted m-b-25">Pengajuan</p>
                        </div>
                        <div class="progress progress-bar-info-alt progress-sm mb-0">
                            <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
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
            <div class="col-xl-12">
            <?php $this->load->view('chart-chartjs') ?>
            </div><!-- end col -->
        </div>
        <!-- end row -->
    </div> <!-- container -->
</div>
