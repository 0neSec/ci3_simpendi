<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 header-title">Data Nilai Laporan</h4>
                    <p class="text-muted font-14 m-b-30">
                        Data nilai laporan semester ini (skala 1 - 5).
                    </p>

                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Jenis Penelitian</th>
                                <th>Ketua</th>
                                <th>NIDN</th>
                                <th>Prodi</th>
                                <th>Nominal</th>
                                <th>Reviewer</th>
                                <th>Jenis Penelitian</th>
                                <th>a1</th>
                                <th>b1</th>
                                <th>c1</th>
                                <th>d1</th>
                                <th>e1</th>
                                <th>f1</th>
                                <th>g1</th>
                                <th>h1</th>
                                <th>i1</th>
                                <th>j1</th>
                                <th>k1</th>
                                <th>l1</th>
                                <th>m1</th>
                                <th>Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($hibahs != '') {
                                foreach ($hibahs as $hibah) { ?>
                                    <tr>
                                        <td><?= $hibah->judul; ?></td>
                                        <td>
                                            <?php
                                            if (strtolower($hibah->kategori) == 'penelitian') {
                                                if ($hibah->jenis_penilaian == 'dasar_pdp') {
                                                    echo "Penelitian Dosen Pemula";
                                                } else if ($hibah->jenis_penilaian == 'dasar_lain') {
                                                    echo "Penelitian Fundamental";
                                                } else if ($hibah->jenis_penilaian == 'terapan') {
                                                    echo "Penelitian Terapan";
                                                } else {
                                                    echo ucfirst($hibah->jenis_penilaian);
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td><?= $this->M_user->ketua($hibah->user_id)->name; ?></td>
                                        <td><?= $this->M_user->ketua($hibah->user_id)->nidn; ?></td>
                                        <td><?= $hibah->prodi; ?></td>
                                        <td>Rp. <?= number_format($hibah->nominal); ?></td>
                                        <td><?= $this->M_user->reviewer($hibah->reviewer_id)->name; ?></td>
                                        <td>
                                            <?php 
                                                if ($hibah->jenis_penilaian == 'dasar_pdp') {
                                                    echo "Penelitian Dosen Pemula";
                                                } else if ($hibah->jenis_penilaian == 'dasar_lain') {
                                                    echo "Penelitian Fundamental";
                                                } else if ($hibah->jenis_penilaian == 'terapan') {
                                                    echo "Penelitian Terapan";
                                                } else {
                                                    echo ucfirst($hibah->jenis_penilaian); 
                                                }
                                            ?>
                                        </td>
                                        <td><?= $hibah->a1; ?></td>
                                        <td><?= $hibah->b1; ?></td>
                                        <td><?= $hibah->c1; ?></td>
                                        <td><?= $hibah->d1; ?></td>
                                        <td><?= $hibah->e1; ?></td>
                                        <td><?= $hibah->f1; ?></td>
                                        <td><?= $hibah->g1; ?></td>
                                        <td><?= $hibah->h1; ?></td>
                                        <td><?= $hibah->i1; ?></td>
                                        <td><?= $hibah->j1; ?></td>
                                        <td><?= $hibah->k1; ?></td>
                                        <td><?= $hibah->l1; ?></td>
                                        <td><?= $hibah->m1; ?></td>
                                        <td><?php if ($hibah->reviewer_id == $hibah->reviewer1_id) {
                                                echo $hibah->nilai3;
                                            } else {
                                                echo $hibah->nilai4;
                                            } ?></td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container -->
</div>

<!-- Required datatable js -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/jszip.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/pdfmake.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/vfs_fonts.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/buttons.html5.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/buttons.print.min.js"></script>
<!-- file uploads js -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/fileuploads/js/dropify.min.js"></script>
<script type="text/javascript">
    // Dropify
    $('.dropify').dropify({
        messages: {
            'default': 'Drag and drop a file here or click',
            'replace': 'Drag and drop or click to replace',
            'remove': 'Remove',
            'error': 'Ooops, something wrong appended.'
        },
        error: {
            'fileSize': 'The file size is too big (1M max).'
        }
    });

    $(document).ready(function() {

        // Default Datatable
        $('#datatable').DataTable();

        //Buttons examples
        var table = $('#datatable-buttons').DataTable({
            lengthChange: false,
            buttons: ['copy', 'excel', 'pdf']
        });

        // Key Tables

        $('#key-table').DataTable({
            keys: true
        });

        // Responsive Datatable
        $('#responsive-datatable').DataTable();

        // Multi Selection Datatable
        $('#selection-datatable').DataTable({
            select: {
                style: 'multi'
            }
        });

        table.buttons().container()
            .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    });
</script>