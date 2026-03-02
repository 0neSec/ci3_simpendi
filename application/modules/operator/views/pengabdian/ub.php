<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <div>
                            <h4 class="m-t-0 header-title">Data Usulan Baru <?= substr_replace($semester, '/', 4, 1); ?></h4>
                            <p class="text-muted font-14 m-b-30">
                                Data usulan baru pengabdian kepada masyarakat pendanaan institusi.
                            </p>
                        </div>

                        <select class="form-control w-auto" onchange="location = 'pengabdian_tahun?tahun='+this.value;">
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
                                <th>Download</th>
                                <th>Judul</th>
                                <th>Jenis Pengabdian</th>
                                <th>Ketua</th>
                                <th>NIDN</th>
                                <th>Anggota</th>
                                <th>Prodi</th>
                                <th>Nominal</th>
                                <th>Luaran</th>
                                <th>Reviewer A</th>
                                <th>Reviewer B</th>
                                <th>Tanggal Unggah</th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php if ($hibahs != '') {
                                foreach ($hibahs as $hibah) { ?>
                                    <tr>
                                        <td><a href="<?php echo base_url('operator/Pengabdian/download?file=' . $hibah->proposal); ?>" class="btn btn-info btn-rounded waves-effect waves-light">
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
                                        <td><?= $this->M_user->ketua($hibah->user_id)->nidn; ?></td>
                                        <td><?php
                                            foreach ($this->M_anggota->anggota($hibah->id) as $anggota) {
                                                echo $this->M_user->anggota($anggota->user_id)->name . ', ';
                                            }
                                            ?></td>
                                        <td><?= $hibah->prodi; ?></td>
                                        <td>Rp. <?= number_format($hibah->nominal); ?></td>
                                        <td><?= $hibah->luaran; ?></td>
                                        <td><?php if ($hibah->reviewer1_id != '' || $hibah->reviewer1_id != 0) {
                                                echo $this->M_user->reviewer($hibah->reviewer1_id)->name;
                                            } else {
                                                echo '';
                                            } ?>
                                            <a href="#edit-modal-<?php echo $hibah->id; ?>-1" class="btn btn-warning btn-rounded waves-effect waves-light"
                                                data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                        <td><?php if ($hibah->reviewer2_id != '' || $hibah->reviewer2_id != 0) {
                                                echo $this->M_user->reviewer($hibah->reviewer2_id)->name;
                                            } else {
                                                echo '';
                                            } ?>
                                            <a href="#edit-modal-<?php echo $hibah->id; ?>-2" class="btn btn-warning btn-rounded waves-effect waves-light"
                                                data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                        <td><?= $hibah->created_at; ?></td>
                                        <!-- Modal set reviewer 1-->
                                        <div id="edit-modal-<?php echo $hibah->id; ?>-1" class="modal-demo">
                                            <button type="button" class="close" onclick="Custombox.close();">
                                                <span>&times;</span><span class="sr-only">Close</span>
                                            </button>
                                            <h4 class="custom-modal-title">Set Reviewer</h4>
                                            <div class="custom-modal-text">
                                                <form action="<?php echo base_url('operator/Pengabdian/set_reviewer1'); ?>" data-parsley-validate novalidate method="post">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                                    <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">


                                                    <div class="form-group text-left">
                                                        <label for="prodi">Reviewer 1</label>
                                                        <select class="custom-select" name="reviewer1">
                                                            <option value="" selected> - Pilih Reviewer 1 - </option>
                                                            <?php foreach ($reviewers as $reviewer) { ?>
                                                                <option value="<?= $reviewer->id; ?>"><?= $reviewer->name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group text-right m-b-0">
                                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                            Submit
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>

                                        <!-- Modal set reviewer 2-->
                                        <div id="edit-modal-<?php echo $hibah->id; ?>-2" class="modal-demo">
                                            <button type="button" class="close" onclick="Custombox.close();">
                                                <span>&times;</span><span class="sr-only">Close</span>
                                            </button>
                                            <h4 class="custom-modal-title">Set Reviewer</h4>
                                            <div class="custom-modal-text">
                                                <form action="<?php echo base_url('operator/Pengabdian/set_reviewer2'); ?>" data-parsley-validate novalidate method="post">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                                    <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">


                                                    <div class="form-group text-left">
                                                        <label for="prodi">Reviewer 2</label>
                                                        <select class="custom-select" name="reviewer2">
                                                            <option value="" selected> - Pilih Reviewer 2 - </option>
                                                            <?php foreach ($reviewers as $reviewer) { ?>
                                                                <option value="<?= $reviewer->id; ?>"><?= $reviewer->name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group text-right m-b-0">
                                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                            Submit
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>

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