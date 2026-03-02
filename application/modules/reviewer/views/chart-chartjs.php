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
                            <div class="col-xl-12">
                                <div class="card-box">

                                    <h4 class="header-title m-t-0 m-b-30">Pertumbuhan jumlah penelitian dan pengabdian tiap semester secara keseluruhan</h4>

                                    <canvas id="line" height="150"></canvas>

                                </div>
                            </div><!-- end col-->

                        </div>
                        <!-- end row -->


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
                        data: [<?php foreach ($labels as $label){echo $this->M_hibah->jumlah_hibah('penelitian',$label->tahun).",";} ?>],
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
                        data: [<?php foreach ($labels as $label){echo $this->M_hibah->jumlah_hibah('pengabdian',$label->tahun).",";} ?>],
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