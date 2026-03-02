<div class="content">
    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Usulan Baru</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data usulan baru penelitian pendanaan institusi.
                                    </p>

                                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Download</th>
                                            <th>Judul</th>
                                            <th>Jenis Penelitian</th></th>
                                            <th>Ketua</th>
                                            <th>NIDN</th>
                                            <th>Anggota</th>
                                            <th>Prodi</th>
                                            <th>Nominal</th>
                                            <th>Luaran</th>
                                            <th>Status</th>
                                            <th>Review</th>
                                            <th>Tanggal Unggah</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        <?php if ($usulan != ''){
                                        foreach ($usulan as $hibah) { ?>
                                        <tr>
                                            <td><a href="<?php echo base_url('kaprodi/Penelitian/download?file='.$hibah->proposal);?>" class="btn btn-info btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-word-o"></i> 1</a>
                                            </td>
                                            <td><?=$hibah->judul; ?></td>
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
                                            <td><?= $this->M_user->ketua($hibah->user_id)->name;?></td>
                                            <td><?= $this->M_user->ketua($hibah->user_id)->nidn;?></td>
                                            <td><?php
                                            foreach ($this->M_anggota->anggota($hibah->id) as $anggota){
                                                echo $this->M_user->anggota($anggota->user_id)->name.', ';
                                            }
                                            ?></td>
                                            <td><?= $hibah->prodi;?></td>
                                            <td>Rp. <?=number_format($hibah->nominal);?></td>
                                            <td><?=$hibah->luaran;?></td>
                                            <td>
                                                <?php
                                                if (strtolower($hibah->kategori) == 'penelitian') {
                                                    if ($hibah->acc_kaprodi == 'acc') {
                                                        echo "ACC";
                                                    } else if ($hibah->acc_kaprodi == 'pending') {
                                                        echo "Pending";
                                                    } else if ($hibah->acc_kaprodi == 'tolak') {
                                                        echo "Tolak";
                                                    } else {
                                                        echo ucfirst($hibah->acc_kaprodi);
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td>
                                            <a href="#edit-modal-<?php echo $hibah->id; ?>-1" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i>
                                            </a>
                                            </td>
                                            <td><?=$hibah->created_at;?></td>
                                            <div id="edit-modal-<?php echo $hibah->id; ?>-1" class="modal-demo">
                                                <button type="button" class="close" onclick="Custombox.close();">
                                                    <span>&times;</span><span class="sr-only">Close</span>
                                                </button>

                                                <h4 class="custom-modal-title">Verifikasi Proposal Penelitian</h4>

                                                <div class="custom-modal-text">
                                                    <form method="post" action="<?php echo base_url('kaprodi/Penelitian/acc_kaprodi'); ?>" data-parsley-validate novalidate>
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">

                                                        <div class="form-group">
                                                            <label><strong>Judul Penelitian:</strong></label>
                                                            <div class="alert alert-secondary"><?php echo $hibah->judul; ?></div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="aksi"><strong>Status Verifikasi</strong></label>
                                                            <select class="form-control" name="aksi" id="aksi" required>
                                                                <option value="">-- Pilih Keputusan --</option>
                                                                <option value="acc" <?= ($hibah->acc_kaprodi == 'acc') ? 'selected' : ''; ?>>ACC</option>
                                                                <option value="tolak" <?= ($hibah->acc_kaprodi == 'tolak') ? 'selected' : ''; ?>>Tolak</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><strong>Ketentuan Komentar (Berdasarkan Roadmaps Proposal Penelitian):</strong></label>
                                                            <div class="alert alert-info small text-left" style="text-align: left;">
                                                                <ul class="mb-0">
                                                                    <li>1. Komentar harus disesuaikan dengan peta jalan (roadmap) penelitian program studi.</li>
                                                                    <li>2. Berikan penilaian apakah topik penelitian selaras dengan arah pengembangan keilmuan.</li>
                                                                    <li>3. Jika tidak sesuai roadmap, berikan saran untuk penyelarasan topik.</li>
                                                                    <li>4. Gunakan bahasa yang sopan dan konstruktif.</li>
                                                                    <li>5. Jika tidak ada perbaikan atau revisi, tuliskan komentar <strong>"ACC"</strong>.</li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label><strong>Komentar Kaprodi:</strong></label>
                                                            <textarea name="komentar" class="form-control" rows="5" placeholder="Tuliskan komentar anda berdasarkan roadmap penelitian..."><?php echo $hibah->comment_kaprodi; ?></textarea>
                                                        </div>

                                                        <div class="form-group text-right">
                                                            <button type="submit" class="btn btn-primary btn-rounded waves-effect waves-light">
                                                                <i class="mdi mdi-send"></i> Submit
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                        </tr>
                                        <?php } }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>           
        <!-- end row -->
    </div> <!-- container -->
</div>

<!-- Required datatable js -->
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/jszip.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/pdfmake.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/vfs_fonts.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.html5.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.print.min.js"></script>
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

            $(document).ready(function () {

                // Default Datatable
                $('#datatable').DataTable();

                $('#datatable2').DataTable();

                //Buttons examples
                var table = $('#datatable-buttons').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                var table2 = $('#datatable2-buttons').DataTable({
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

                table2.buttons().container()
                    .appendTo('#datatable2-buttons_wrapper .col-md-6:eq(0)');
            });

        </script>
