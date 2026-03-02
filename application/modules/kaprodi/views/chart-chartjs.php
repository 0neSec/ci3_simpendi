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
                        <!-- CHART LINE: full width -->
                        <div class="col-xl-12">
                            <div class="card-box">
                                <h4 class="header-title m-t-0 m-b-30 text-center">
                                    Pertumbuhan Jumlah Penelitian dan Pengabdian per Semester
                                </h4>
                                <canvas id="line" height="120"></canvas>
                            </div>
                        </div><!-- end col -->

                        <!-- CHART PIE: side by side -->
                        <div class="col-xl-6">
                            <div class="card-box text-center">
                                <h4 class="mt-3">Jumlah Penelitian Semester Ini</h4>
                                <canvas id="chartPenelitian" height="200"></canvas>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="card-box text-center">
                                <h4 class="mt-3">Jumlah Pengabdian Semester Ini</h4>
                                <canvas id="chartPengabdian" height="200"></canvas>
                            </div>
                        </div>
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
                    datasets: [
                        {
                            label: 'Penelitian',
                            data: [<?php foreach ($labels as $label){echo $this->M_hibah->jumlah_semester('penelitian', $label->tahun).",";} ?>],
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 2,
                            tension: 0.3, 
                            fill: false
                        },
                        {
                            label: 'Pengabdian',
                            data: [<?php foreach ($labels as $label){echo $this->M_hibah->jumlah_semester('pengabdian', $label->tahun).",";} ?>],
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Pertumbuhan Jumlah Penelitian dan Pengabdian per Semester'
                        },
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        yAxes: [{
                            ticks: { beginAtZero: true }
                        }],
                        xAxes: [{
                            gridLines: { display: false }
                        }]
                    }
                }
            });
            </script>


            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const ctx = document.getElementById('chartLaporan');
                const chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: <?= json_encode(array_column($laporan_per_user ?? [], 'name')) ?>,
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: <?= json_encode(array_column($laporan_per_user ?? [], 'total')) ?>,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            </script>

            <script>
                // PIE PENELITIAN
                const ctxP = document.getElementById('chartPenelitian');
                new Chart(ctxP, {
                    type: 'pie',
                    data: {
                        labels: <?= json_encode(array_column($laporan_per_user_penelitian ?? [], 'name')) ?>,
                        datasets: [{
                            data: <?= json_encode(array_column($laporan_per_user_penelitian ?? [], 'total')) ?>,
                            backgroundColor: [
                                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
                                '#9966FF', '#FF9F40', '#FFB6C1', '#66FF66'
                            ]
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { position: 'right' },
                            title: { display: true, text: 'Distribusi Laporan Penelitian per Pengusul' }
                        }
                    }
                });

                // PIE PENGABDIAN
                const ctxA = document.getElementById('chartPengabdian');
                new Chart(ctxA, {
                    type: 'pie',
                    data: {
                        labels: <?= json_encode(array_column($laporan_per_user_pengabdian ?? [], 'name')) ?>,
                        datasets: [{
                            data: <?= json_encode(array_column($laporan_per_user_pengabdian ?? [], 'total')) ?>,
                            backgroundColor: [
                                '#36A2EB', '#FF6384', '#FFCE56', '#9966FF',
                                '#FF9F40', '#4BC0C0', '#99FF99', '#FF9999'
                            ]
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { position: 'right' },
                            title: { display: true, text: 'Distribusi Laporan Pengabdian per Pengusul' }
                        }
                    }
                });
            </script>