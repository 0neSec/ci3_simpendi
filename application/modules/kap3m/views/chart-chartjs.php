    <head>
        <link rel="shortcut icon" href="<?php echo base_url()?>assets/adminto/assets/images/favicon.ico">
        <!-- App css -->
        <link href="<?php echo base_url()?>assets/adminto/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url()?>assets/adminto/assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url()?>assets/adminto/assets/css/style.css" rel="stylesheet" type="text/css" />

        <script src="<?php echo base_url()?>assets/adminto/assets/js/modernizr.min.js"></script>
    </head>
                <!-- Start content -->

                        <div class="row">

                            <div class="col-xl-6">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Sebaran jumlah pengabdian per prodi semester ini</h4>

                                    <canvas id="pie2" height="200"></canvas>

                                </div>
                            </div><!-- end col-->

                            
                            <div class="col-xl-6">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Sebaran jumlah penelitian per prodi semester ini</h4>

                                    <canvas id="pie" height="200"></canvas>

                                </div>
                            </div><!-- end col-->
                        </div>
                        <!-- end row -->
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Pertumbuhan jumlah penelitian dan pengabdian per semester</h4>

                                    <canvas id="line" height="100"></canvas>

                                </div>
                            </div><!-- end col-->
                        </div>
                        <div class="row">

                            
                            <div class="col-xl-6">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Sebaran dana pengabdian per prodi semester ini</h4>

                                    <canvas id="pie3" height="200"></canvas>

                                </div>
                            </div><!-- end col-->

                            <div class="col-xl-6">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Sebaran dana penelitian per prodi semester ini</h4>

                                    <canvas id="pie4" height="200"></canvas>

                                </div>
                            </div><!-- end col-->
                        </div>
                        <!-- end row -->
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Pertumbuhan dana penelitian dan pengabdian per semester</h4>

                                    <canvas id="line2" height="100"></canvas>

                                </div>
                            </div><!-- end col-->
                        </div>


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

        <!-- Chart JS -->
        <script src="<?php echo base_url()?>assets/adminto/assets/plugins/chart.js/Chart.bundle.min.js"></script>
        <script src="<?php echo base_url()?>assets/adminto/assets/pages/jquery.chartjs.init.js"></script>

        <!-- App js -->
        <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.core.js"></script>

        <script>
            var ctx = document.getElementById('line').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [<?php foreach ($labels as $label){ echo "'".$label->tahun."',";}?>],
                    datasets: [{
                        label: 'Penelitian',
                        data: [<?php foreach ($labels as $label){echo $this->M_hibah->jumlah_semester('penelitian',$label->tahun).",";} ?>],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    },
                    {
                        label: 'Pengabdian',
                        data: [<?php foreach ($labels as $label){echo $this->M_hibah->jumlah_semester('pengabdian',$label->tahun).",";} ?>],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.2)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    }
                }
            });
        </script>
            <script>
                var ctx = document.getElementById('pie').getContext('2d');
                var myChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: [<?php foreach ($prodis as $prodi){ echo "'".$prodi->prodi."',";}?>],
                        datasets: [{
                            data: [<?php foreach ($prodis as $prodi){echo $this->M_hibah->jumlah_prodi('penelitian',$prodi->prodi).",";} ?>],
                            backgroundColor: [
                                'rgba(255, 255, 26, 0.2)',
                                'rgba(255, 255, 128, 0.2)',
                                'rgba(51, 153, 255, 0.2)',
                                'rgba(102, 0, 255, 0.2)',
                                'rgba(204, 0, 153, 0.2)',
                                'rgba(77, 38, 0, 0.2)',
                                'rgba(214, 214, 194, 0.2)',
                                'rgba(0, 179, 0, 0.2)',
                                'rgba(230, 0, 0, 0.2)',
                                'rgba(0, 179, 179, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 255, 26, 1)',
                                'rgba(255, 255, 128, 1)',
                                'rgba(51, 153, 255, 1)',
                                'rgba(102, 0, 255, 1)',
                                'rgba(204, 0, 153, 1)',
                                'rgba(77, 38, 0, 1)',
                                'rgba(214, 214, 194, 1)',
                                'rgba(0, 179, 0, 1)',
                                'rgba(230, 0, 0, 1)',
                                'rgba(0, 179, 179, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                        }
                    }
                });
            </script>
            <script>
                var ctx = document.getElementById('pie2').getContext('2d');
                var myChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: [<?php foreach ($prodis as $prodi){ echo "'".$prodi->prodi."',";}?>],
                        datasets: [{
                            data: [<?php foreach ($prodis as $prodi){echo $this->M_hibah->jumlah_prodi('pengabdian',$prodi->prodi).",";} ?>],
                            backgroundColor: [
                                'rgba(255, 255, 26, 0.2)',
                                'rgba(255, 255, 128, 0.2)',
                                'rgba(51, 153, 255, 0.2)',
                                'rgba(102, 0, 255, 0.2)',
                                'rgba(204, 0, 153, 0.2)',
                                'rgba(77, 38, 0, 0.2)',
                                'rgba(214, 214, 194, 0.2)',
                                'rgba(0, 179, 0, 0.2)',
                                'rgba(230, 0, 0, 0.2)',
                                'rgba(0, 179, 179, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 255, 26, 1)',
                                'rgba(255, 255, 128, 1)',
                                'rgba(51, 153, 255, 1)',
                                'rgba(102, 0, 255, 1)',
                                'rgba(204, 0, 153, 1)',
                                'rgba(77, 38, 0, 1)',
                                'rgba(214, 214, 194, 1)',
                                'rgba(0, 179, 0, 1)',
                                'rgba(230, 0, 0, 1)',
                                'rgba(0, 179, 179, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                        }
                    }
                });
            </script>

<script>
            var ctx = document.getElementById('line2').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [<?php foreach ($labels as $label){ echo "'".$label->tahun."',";}?>],
                    datasets: [{
                        label: 'Penelitian',
                        data: [<?php foreach ($labels as $label){echo $this->M_hibah->nominal_semester('penelitian',$label->tahun).",";} ?>],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    },
                    {
                        label: 'Pengabdian',
                        data: [<?php foreach ($labels as $label){echo $this->M_hibah->nominal_semester('pengabdian',$label->tahun).",";} ?>],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.2)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    }
                }
            });
        </script>
            <script>
                var ctx = document.getElementById('pie4').getContext('2d');
                var myChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: [<?php foreach ($prodis as $prodi){ echo "'".$prodi->prodi."',";}?>],
                        datasets: [{
                            data: [<?php foreach ($prodis as $prodi){echo $this->M_hibah->nominal_prodi('penelitian',$prodi->prodi).",";} ?>],
                            backgroundColor: [
                                'rgba(255, 255, 26, 0.2)',
                                'rgba(255, 255, 128, 0.2)',
                                'rgba(51, 153, 255, 0.2)',
                                'rgba(102, 0, 255, 0.2)',
                                'rgba(204, 0, 153, 0.2)',
                                'rgba(77, 38, 0, 0.2)',
                                'rgba(214, 214, 194, 0.2)',
                                'rgba(0, 179, 0, 0.2)',
                                'rgba(230, 0, 0, 0.2)',
                                'rgba(0, 179, 179, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 255, 26, 1)',
                                'rgba(255, 255, 128, 1)',
                                'rgba(51, 153, 255, 1)',
                                'rgba(102, 0, 255, 1)',
                                'rgba(204, 0, 153, 1)',
                                'rgba(77, 38, 0, 1)',
                                'rgba(214, 214, 194, 1)',
                                'rgba(0, 179, 0, 1)',
                                'rgba(230, 0, 0, 1)',
                                'rgba(0, 179, 179, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                        }
                    }
                });
            </script>
            <script>
                var ctx = document.getElementById('pie3').getContext('2d');
                var myChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: [<?php foreach ($prodis as $prodi){ echo "'".$prodi->prodi."',";}?>],
                        datasets: [{
                            data: [<?php foreach ($prodis as $prodi){echo $this->M_hibah->nominal_prodi('pengabdian',$prodi->prodi).",";} ?>],
                            backgroundColor: [
                                'rgba(255, 255, 26, 0.2)',
                                'rgba(255, 255, 128, 0.2)',
                                'rgba(51, 153, 255, 0.2)',
                                'rgba(102, 0, 255, 0.2)',
                                'rgba(204, 0, 153, 0.2)',
                                'rgba(77, 38, 0, 0.2)',
                                'rgba(214, 214, 194, 0.2)',
                                'rgba(0, 179, 0, 0.2)',
                                'rgba(230, 0, 0, 0.2)',
                                'rgba(0, 179, 179, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 255, 26, 1)',
                                'rgba(255, 255, 128, 1)',
                                'rgba(51, 153, 255, 1)',
                                'rgba(102, 0, 255, 1)',
                                'rgba(204, 0, 153, 1)',
                                'rgba(77, 38, 0, 1)',
                                'rgba(214, 214, 194, 1)',
                                'rgba(0, 179, 0, 1)',
                                'rgba(230, 0, 0, 1)',
                                'rgba(0, 179, 179, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                        }
                    }
                });
            </script>