<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <div>
                            <h4 class="m-t-0 header-title">Data Perbaikan Laporan <?= substr_replace($semester, '/', 4, 1); ?></h4>
                            <p class="text-muted font-14 m-b-30">
                                Data Perbaikan Laporan pengabduan kepada masyarakat pendanaan institusi.
                            </p>
                        </div>

                        <select class="form-control w-auto" onchange="location = 'pl_tahun?tahun='+this.value;">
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
                                <th></th>
                                <th>Judul</th>
                                <th>Jenis Pengabdian</th>
                                <th>Ketua</th>
                                <th>Anggota</th>
                                <th>Prodi</th>
                                <th>Nominal</th>
                                <th>Luaran</th>
                                <th>Kontrak</th>
                                <th>Status</th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php if ($hibahs != '') {
                                foreach ($hibahs as $hibah) { ?>
                                    <tr>
                                        <td><a href="<?php echo base_url('operator/Pengabdian/download2?file=' . $hibah->laporan); ?>" class="btn btn-info btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-word-o"></i></a>
                                        </td>
                                        <td><?= $hibah->judul; ?></td>
                                        <td>
                                            <?php
                                            if (strtolower($hibah->kategori) == 'pengabdian') {
                                                if ($hibah->jenis_pengabdian == 'pkm') {
                                                    echo "Pemberdayaan Kemitraan Masyarakat";
                                                } else if ($hibah->jenis_pengabdian == 'pmp') {
                                                    echo "Pemberdayaan Masyarakat Pemula";
                                                } else if ($hibah->jenis_pengabdian == 'pw') {
                                                    echo "Pemberdayaan Wilayah";
                                                } else if ($hibah->jenis_pengabdian == 'pdb') {
                                                    echo "Pemberdayaan Desa Binaan";
                                                } else {
                                                    echo ucfirst($hibah->jenis_pengabdian);
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td><?= $this->M_user->ketua($hibah->user_id)->name; ?></td>
                                        <td><?php
                                            foreach ($this->M_anggota->anggota($hibah->id) as $anggota) {
                                                echo $this->M_user->anggota($anggota->user_id)->name . ', ';
                                            }
                                            ?></td>
                                        <td><?= $hibah->prodi; ?></td>
                                        <td>Rp. <?= number_format($hibah->nominal); ?></td>
                                        <td><?= $hibah->luaran; ?></td>
                                        <td><?php if ($hibah->kontrak != '') {
                                                echo $hibah->kontrak;
                                            } ?>
                                        </td>
                                        <td>
                                            <div class="card bg-pink text-white text-center">
                                                <div class="card-body">
                                                    <?php switch ($hibah->status_l) {
                                                        case 2:
                                                            echo "revisi";
                                                            break;
                                                        case 3:
                                                            echo "sudah perbaikan";
                                                            break;
                                                        case 5:
                                                            echo "acc";
                                                            break;
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </td>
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