<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <h4 class="m-t-0 header-title">Data Rekapitulasi Luaran Wajib <?= substr_replace($semester, '/', 4, 1); ?></h4>

                        <select class="form-control w-auto" onchange="location = 'luaran_wajib_tahun?tahun='+this.value;">
                            <?php foreach ($tahuns as $item) { ?>
                                <option value="<?= $item->tahun; ?>" <?= ($item->tahun == $semester) ? 'selected' : ''; ?>>
                                    <?= substr_replace($item->tahun, '/', 4, 1); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <br>

                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Nama Ketua</th>
                                <th class="text-center">NIDN Ketua</th>
                                <th class="text-center">Luaran di janjikan</th>
                                <th class="text-center">Realisasi Luaran Wajib</th>
                                <th class="text-center">Status Publikasi</th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php foreach ($datas as $data) {
                            ?>
                                <tr>
                                    <td><?= $data->judul ?></td>
                                    <td class="text-center"><?= $data->kategori ?></td>
                                    <td><?= $this->M_user->ketua($data->user_id)->name; ?></td>
                                    <td><?= $this->M_user->ketua($data->user_id)->nidn; ?></td>
                                    <td><?= $data->luaran_wajib ?></td>
                                    <?php $jurnal = $this->M_jurnal->luaran_wajib($data->id); ?>
                                    <td><?= ($jurnal != '') ? (count(explode(";", $jurnal->nama)) > 1 ? explode(";", $jurnal->nama)[0] . ' - ' . explode(";", $jurnal->nama)[1] : explode(";", $jurnal->nama)[0]) : 'Belum ada Realisasi Luaran' ?></td>
                                    <td>
                                        <?php if ($data->status_p == 1): ?>
                                            <p class="bg-secondary text-white text-center rounded">Draft</p>
                                        <?php elseif ($data->status_p == 2): ?>
                                            <p class="bg-warning text-white text-center rounded">Submit</p>
                                        <?php elseif ($data->status_p == 3): ?>
                                            <p class="bg-info text-white text-center rounded">Accepted</p>
                                        <?php elseif ($data->status_p == 5): ?>
                                            <p class="bg-success text-white text-center rounded">Publish</p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php } ?>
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
<script type="text/javascript">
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