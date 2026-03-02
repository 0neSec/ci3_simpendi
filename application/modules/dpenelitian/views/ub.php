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
                                            <th>Review</th>
                                            <th>Tanggal Unggah</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        <?php if ($usulan != ''){
                                        foreach ($usulan as $hibah) { ?>
                                        <tr>
                                            <td><a href="<?php echo base_url('dpenelitian/Review/download?file='.$hibah->proposal_review1);?>" class="btn btn-info btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-word-o"></i> 1</a>
                                                <a href="<?php echo base_url('dpenelitian/Review/download?file='.$hibah->proposal_review2);?>" class="btn btn-info btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-word-o"></i> 2</a>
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
                                            <a href="#edit-modal-<?php echo $hibah->id; ?>-1" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i>
                                            </a>
                                            </td>
                                            <td><?=$hibah->created_at;?></td>
                                            
                                            <!-- Modal set reviewer 1-->
                                            <div id="edit-modal-<?php echo $hibah->id; ?>-1" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Review</h4>
                                                    <div class="custom-modal-text">
                                                        <?php if(($hibah->reviewer1_id <= 0) || ($hibah->reviewer2_id <= 0)) { 
                                                            $function = 'set_reviewer';} else {$function = 'penilaian';} ?>
                                                        <form method="post" action="<?php echo base_url('dpenelitian/Review/'.$function);?>" data-parsley-validate novalidate enctype="multipart/form-data">
                                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                            <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">

                                                            <?php if(($hibah->reviewer1_id <= 0) || ($hibah->reviewer2_id <= 0)) { ?>
                                                            <!-- <div class="form-group text-left">
                                                                <label for="jenis_penilaian">Jenis Penelitian</label>
                                                                <select class="custom-select" name="jenis_penilaian" required>
                                                                    <option value="" selected>- Pilih Jenis Penelitian -</option>
                                                                    <option value="dasar_pdp">Penelitian Dosen Pemula</option>
                                                                    <option value="dasar_lain">Penelitian Fundamental</option>
                                                                    <option value="terapan"> Penelitian Terapan</option>
                                                                </select>
                                                            </div> -->
                                                            <div class="form-group text-left">
                                                                <label for="prodi">Pilih Reviewer</label>
                                                                <select class="custom-select" name="reviewer1" >
                                                                    <option value="" selected > - Pilih Reviewer A - </option>
                                                                    <?php foreach ($reviewers as $reviewer) {?>
                                                                    <option value="<?= $reviewer->id;?>"><?= $reviewer->name;?></option>
                                                                    <?php } ?>
                                                                </select>
                                                                <select class="custom-select" name="reviewer2" >
                                                                    <option value="" selected > - Pilih Reviewer B - </option>
                                                                    <?php foreach ($reviewers as $reviewer) {?>
                                                                    <option value="<?= $reviewer->id;?>"><?= $reviewer->name;?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <?php } else { ?>
                                                            <label for="com"><strong>Comment Reviewer</strong></label>
                                                            <div class="card-box">
                                                            <?= $hibah->comment;?>
                                                            </div>
                                                            <label for="comment" class="col-sm-12 col-form-label text-left"><strong>Comment</strong></label>
                                                            <div class="form-group row">
                                                                <textarea class="col-sm-12 float-left" name="comment" rows="6"></textarea>
                                                            </div>
                                                            <?php } ?>

                                                            <div class="form-group text-right m-b-0">
                                                                <button class="btn btn-primary btn-rounded waves-effect waves-light" type="submit">
                                                                    Submit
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
                        <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Perbaikan Usulan</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data perbaikan usulan penelitian pendanaan institusi.
                                    </p>

                                    <table id="datatable2-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Download</th>
                                            <th>Judul</th>
                                            <th>Jenis Penelitian</th>
                                            <th>Ketua</th>
                                            <th>NIDN</th>
                                            <th>Anggota</th>
                                            <th>Prodi</th>
                                            <th>Nominal</th>
                                            <th>Luaran</th>
                                            <th>ReviewerA</th>
                                            <th>ReviewerB</th>
                                            <th>Review</th>
                                            <th>Tanggal Unggah</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($perbaikan != ''){
                                        foreach ($perbaikan as $hibah) { 
                                            if($hibah->acc_reviewer1 == '1'){
                                                $rev1 = 'ACC';
                                            }else if($hibah->acc_reviewer1 == '0'){
                                                $rev1 = 'Revisi';
                                            }else{
                                                $rev1 = '';
                                            }

                                            if($hibah->acc_reviewer2 == '1'){
                                                $rev2 = 'ACC';
                                            }else if($hibah->acc_reviewer2 == '0'){
                                                $rev2 = 'Revisi';
                                            }else{
                                                $rev2 = '';
                                            }
                                            ?>
                                        <tr>
                                            <td>
                                                <a href="<?php echo base_url('dpenelitian/Review/download?file='.$hibah->proposal);?>" class="btn btn-info btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-word-o"></i></a>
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
                                            <td><center><?=$rev1?></center></td>
                                            <td><center><?=$rev2?></center></td>
                                            <td>
                                            <?php if ($hibah->status_p != 5){?>
                                            <a href="#edit-modal-<?php echo $hibah->id; ?>-1" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i>
                                            </a> 
                                            <?php } else {?>
                                            <a href="#" class="btn btn-success btn-rounded waves-effect waves-light">ACC</a>
                                            <?php } ?>
                                            </td>
                                            <td><?=$hibah->updated_at;?></td>
                                            
                                            <!-- Modal set reviewer 1-->
                                            <div id="edit-modal-<?php echo $hibah->id; ?>-1" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Review</h4>
                                                    <div class="custom-modal-text">
                                                        <form method="post" action="<?php echo base_url('dpenelitian/Review/perbaikan');?>" data-parsley-validate novalidate enctype="multipart/form-data">
                                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                            <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">
                                                            <label for="com"><strong>Comment Sebelumnya</strong></label>
                                                            <div class="card-box">
                                                            <?= $hibah->comment;?>
                                                            </div>
                                                            
                                                            <label for="comment" class="col-sm-12 col-form-label text-left"><strong>Comment</strong></label>
                                                            <div class="form-group row">
                                                                <textarea class="col-sm-12 float-left" name="comment" rows="6"></textarea>
                                                            </div>
                                                            <div class="form-group row">
                                                            <label for="comment" class="col-sm-2 col-form-label text-left"><strong>status</strong></label>
                                                            <select name="status" id="" class="form-control col-sm-10">
                                                                <option value="4">---</option>
                                                                <option value="4">Revisi ulang</option>
                                                                <option value="5">ACC</option>
                                                            </select>
                                                            </div>

                                                            <div class="form-group text-right m-b-0">
                                                                <button class="btn btn-primary btn-rounded waves-effect waves-light" type="submit">
                                                                    Submit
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
