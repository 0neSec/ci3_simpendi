<div class="content">
    <div class="container-fluid">


        <?php
        if ($hibahs != ''){
            $status_p = '';
            foreach ($hibahs as $hibah) { 
            if(empty($this->M_hibah->getOne($hibah->id)->laporan_review1)){
                $exist1='btn-warning disabled';
            }else{
                $exist1='btn-info';
            }
            if(empty($this->M_hibah->getOne($hibah->id)->laporan_review2)){
                $exist2='btn-warning disabled';
            }else{
                $exist2='btn-info';
            }
            if('0' == $hibah->status_l){
                $status_l = '<span class="badge bg-secondary text-light">Tidak Ada Laporan</span>';
                $display_revisi = 'display:none';
                $display_pengesahan = 'display:none';
            }else if('1' == $hibah->status_l){
                $status_l = '<span class="badge bg-primary">Submit Laporan</span>';
                $display_revisi = 'display:none';
                $display_pengesahan = 'display:none';
            }else if('2' == $hibah->status_l){
                $status_l = '<span class="badge bg-warning">Revisi</span>';
                $display_revisi = '';
                $display_pengesahan = 'display:none';
            }else if('3' == $hibah->status_l){
                $status_l = '<span class="badge bg-info">Perbaikan Laporan</span>';
                $display_revisi = 'display:none';
                $display_pengesahan = 'display:none';
            }else if('4' == $hibah->status_l){
                $status_l = '<span class="badge bg-warning">Revisi Ulang</span>';
                $display_revisi = '';
                $display_pengesahan = 'display:none';
            }else if('5' == $hibah->status_l){
                $status_l = '<span class="badge bg-success">ACC</span>';
                $display_revisi = 'display:none';
                $display_pengesahan = '';
            }else if('6' == $hibah->status_l){
                $status_l = '<span class="badge bg-danger">Tidak Didanai</span>';
                $display_revisi = 'display:none';
                $display_pengesahan = 'display:none';
            }
            if ($hibah->laporan != ''){
                $display_LuaranWajib = '';
            } else {
                $display_LuaranWajib = 'display:none';
            }
        ?>
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 mb-3 header-title">Data Laporan</h4>

                    <table class="table">
                        <tbody>

                            <tr>
                                <td width="20%">Judul</td>
                                <td width="2%">:</td>
                                <td><b><?=$hibah->judul;?></b> <?=$status_l?></td>
                            </tr>
                            <tr>
                                <td>Ketua</td>
                                <td>:</td>
                                <td><?= $this->M_user->ketua($hibah->user_id)->name;?></td>
                            </tr>
                            <tr>
                                <td>Anggota</td>
                                <td>:</td>
                                <td>
                                    <?php
                                            $no = 0;
                                                foreach ($this->M_anggota->anggota($hibah->id) as $anggota){$no++;
                                                    echo $no.' '.$this->M_user->anggota($anggota->user_id)->name.'<br>';
                                                }
                                                ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Nominal</td>
                                <td>:</td>
                                <td>Rp. <?=number_format($hibah->nominal);?></td>
                            </tr>
                            <tr>
                                <td>Lokasi</td>
                                <td>:</td>
                                <td><?=$hibah->lokasi;?></td>
                            </tr>
                            <tr>
                                <td>Waktu Pelaksanaan</td>
                                <td>:</td>
                                <td><?=$hibah->waktu;?></td>
                            </tr>
                            <tr>
                                <td>Luaran</td>
                                <td>:</td>
                                <td><?=$hibah->luaran;?></td>
                            </tr>
                            <tr>
                                <td>Luaran Wajib</td>
                                <td>:</td>
                                <td><?=$hibah->luaran_wajib;?></td>
                            </tr>
                            <tr>
                                <td>Reviewer</td>
                                <td>:</td>
                                <td>1 <?php if ($hibah->reviewer1_id != '') {
                                            echo $this->M_user->reviewer($hibah->reviewer1_id)->name;
                                        } else {
                                            echo '';
                                        } ?> (Reviewer 1) &ensp;<a
                                        href="<?php echo base_url('pengusul/Pengabdian/download2?file='.$hibah->laporan_review1);?>"
                                        class="btn <?=$exist1?> btn-sm waves-effect waves-light mb-2">
                                        <i class="fa fa-file-word-o"> Download Review</i></a><br>
                                    2 <?php if ($hibah->reviewer2_id != '') {
                                            echo $this->M_user->reviewer($hibah->reviewer2_id)->name;
                                        } else {
                                            echo '';
                                        } ?>(Reviewer 2) &ensp;<a
                                        href="<?php echo base_url('pengusul/Pengabdian/download2?file='.$hibah->laporan_review2);?>"
                                        class="btn <?=$exist2?> btn-sm waves-effect waves-light mb-2">
                                        <i class="fa fa-file-word-o"> Download Review</i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>Laporan</td>
                                <td>:</td>
                                <td><?php if ($hibah->status_l == '' || $hibah->status_l == 0) { ?>
                                    <form action="<?php echo base_url('pengusul/Pengabdian/laporan'); ?>" method="post"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                            value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                        <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">
                                        <input type="file" class="dropify" data-height="100" name="laporan" />
                                        <button type="submit" class="btn btn-primary mt-2"
                                            style="width:100%;">Submit</button>
                                    </form>
                                    <?php }else if($hibah->status_l == 2){?>
                                    <form action="<?php echo base_url('pengusul/Pengabdian/rev_laporan'); ?>"
                                        method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                            value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                        <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">
                                        <input type="file" class="dropify" data-height="100" name="laporan" />
                                        <button type="submit" class="btn btn-primary mt-2"
                                            style="width:100%;">Submit</button>
                                    </form>
                                    <?php } else { ?>
                                    <a href="<?php echo base_url('dpengabdian/Review/download2?file='.$hibah->laporan);?>"
                                        class="btn btn-info btn-sm waves-effect waves-light">
                                        <i class="fa fa-file-word-o"></i>&nbsp; Download</a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <tr style="<?=$display_pengesahan?>">
                                <td>Halaman Pengesahan</td>
                                <td>:</td>
                                <td>
                                    <a href="<?php echo base_url('pengusul/Pengabdian/pengesahan2'); ?>" target="_blank"
                                        class="text-success"><b>GENERATE</b></a>
                                </td>
                            </tr>
                            <tr style="<?=$display_revisi?>;background-color: #dddddd;">
                                <td>Catatan untuk revisi usulan</td>
                                <td>:</td>
                                <td><?=$hibah->comment;?></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row" style="<?= $display_LuaranWajib;?>">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 mb-3 header-title">Data Realisasi Luaran Wajib</h4>
                    <?php $jurnal = $this->M_jurnal->luaran_wajib($hibah->id); ?>
                    <form action="<?php echo base_url('pengusul/Pengabdian/luaran_wajib'); ?>" method="post" enctype="multipart/form-data">
                    <table class="table">
                        <tbody>
                            
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                <input type="hidden" name="hibah_id" value="<?php echo $hibah->id; ?>">
                                <input type="hidden" name="user_id" value="<?php echo $hibah->user_id; ?>">
                            <tr>
                                <td width="20%">Nama Jurnal</td>
                                <td width="2%">:</td>
                                <td><?php if ($jurnal == '') {?>
                                    <input type="text" class="form-control" placeholder="Masukan Nama Jurnal" name="nama_jurnal">
                                    <?php } else { echo explode(";",$jurnal->nama)[0];}?>
                                </td>
                            </tr>
                            <tr>
                                <td>Akreditasi</td>
                                <td>:</td>
                                <td><?php if ($jurnal == '') {?>
                                    <select class="form-control" name="akre">
                                        <option>---</option>
                                        <option value="Internasional Q1">Internasional-Q1</option>
                                        <option value="Internasional Q2">Internasional-Q2</option>
                                        <option value="Internasional Q3">Internasional-Q3</option>
                                        <option value="Internasional Q4">Internasional-Q4</option>
                                        <option value="Internasional Non Q/ Prosiding Internasional">Internasional- Non Q/ Prosiding Internasional</option>
                                        <option value="Sinta 1">Sinta 1</option>
                                        <option value="Sinta 2">Sinta 2</option>
                                        <option value="Sinta 3">Sinta 3</option>
                                        <option value="Sinta 4">Sinta 4</option>
                                        <option value="Sinta 5">Sinta 5</option>
                                        <option value="Sinta 6">Sinta 6</option>
                                        <option value="Tidak Terakreditasi">Tidak Terakreditasi</option>
                                    </select>
                                    <?php } else { echo explode(";",$jurnal->nama)[1];}?>
                                </td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>:</td>
                                <td><?php if ($jurnal == '') {?>
                                    <select class="form-control" name="status">
                                        <option>---</option>
                                        <option value="0">Belum ada Draft</option>
                                        <option value="1">Draft</option>
                                        <option value="2">Submit</option>
                                        <option value="3">Accepted</option>
                                        <option value="5">Publish</option>
                                    </select>
                                    <?php } else { echo (($jurnal->status == 0)? 'Belum ada Draft':(($jurnal->status == 1)?'Draft':(($jurnal->status == 2)?'Submit':
                                        (($jurnal->status == 3)?'Accepted':(($jurnal->status == 5)?'Publish':'Status Tidak Diketahui')))));}?>
                                </td>
                            </tr>
                            <tr>
                                <td>Dokumen</td>
                                <td>:</td>
                                <td ><?php if ($jurnal == '') { ?>                                    
                                        <input type="file" class="dropify2" data-height="100" name="file_jurnal" />
                                        
                                    <?php } else { if ($jurnal->file == ''){?>
                                        <input type="hidden" name="jurnal_id" value="<?= $jurnal->id?>">
                                        <input type="file" class="dropify2" data-height="100" name="file_jurnal" />
                                        <button type="submit" class="btn btn-primary mt-2" style="width:100%;">Submit</button>
                                    <?php } else { ?>
                                    <a href="<?php echo base_url('pengusul/Pengabdian/download3?file='.$jurnal->file);?>"
                                        class="btn btn-info btn-sm waves-effect waves-light">
                                        <i class="fa fa-file-word-o"></i>&nbsp; Download</a>
                                    <?php } }?>
                                </td>
                            </tr>
                            <tr>
                                <td><?php if ($jurnal == '') { ?> 
                                    <button type="submit" class="btn btn-primary mt-2" style="width:100%;">Submit</button>
                                    <?php } ?>
                                </td>
                                <td></td>
                                <td><?php if ($jurnal != '') { ?>ada update data ? silahkan akses perubahan data melalui menu publikasi - jurnal.<?php } ?></td>
                            </tr>
                            </form>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 mb-3 header-title">Log Laporan</h4>

                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Catatan</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">User</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $log_laporan = $this->M_hibah->logHibah($hibah->id, 'laporan');
                                    if ($log_laporan != ''){
                                        $no = 0; $status_lp;
                                                    foreach ($log_laporan as $lp) { 
                                                    $no++;
                                                    if('0' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-secondary text-light">Draft</span>';
                                                    }else if('1' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-primary">Submit Laporan</span>';
                                                    }else if('2' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-warning">Revisi</span>';
                                                    }else if('3' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-info">Perbaikan Laporan</span>';
                                                    }else if('4' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-purple">Review</span>';
                                                    }else if('5' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-success">ACC</span>';
                                                    }else if('6' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-danger">Tidak Didanai</span>';
                                                    }
                                                    ?>
                                <tr>
                                    <th scope="row" class="text-center"><?=$no?></th>
                                    <td class="text-center" width="25%"><?=$lp['created_at']?></td>
                                    <td width="25%"><?=$lp['comment']?></td>
                                    <td class="text-center" width="20%"><?=$status_lp?></td>
                                    <td><?=$lp['nama']?></td>
                                </tr>
                                <?php }
                                                }?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        <?php } } ?>


        <!-- <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 header-title">Laporan pendahuluan</h4>
                    <p class="text-muted font-14 m-b-30">
                        Data laporan pendahuluan pengabdian kepada masyarakat pendanaan institusi.
                    </p>

                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0"
                        width="100%">
                        <thead>
                            <?php if ($hibah != '') { ?>
                            <tr>
                                <th><?php if ($hibah->status_l == 5) {
                                            echo 'Lembar Pengesahan';
                                        } else {
                                            echo 'Upload laporan';
                                        } ?></th>
                                <th>Judul</th>
                                <th>Ketua</th>
                                <th>Anggota</th>
                                <th>Nominal</th>
                                <th>Luaran</th>
                                <th>Reviewer 1</th>
                                <th>Reviewer 2</th>
                            </tr>
                        </thead>


                        <tbody>
                            <tr>

                                <td><?php if ($hibah->status_l == '' || $hibah->status_l == 0) { ?>
                                    <form action="<?php echo base_url('pengusul/Pengabdian/laporan'); ?>" method="post"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                            value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                        <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">
                                        <input type="file" class="dropify" data-height="90" name="laporan" />
                                        <button type="submit" class="btn btn-primary "
                                            style="width:100%;">Submit</button>
                                    </form><?php } else { ?>
                                    <div class="card card-body"><strong>Sudah upload</strong></div><?php } ?>
                                </td>
                                <td><?php if ($hibah->status_l == 5) { ?> <a
                                        href="<?php echo base_url('pengusul/Pengabdian/download2?file=' . $hibah->laporan); ?>"><?= $hibah->judul; ?></a>
                                    <?php } else {
                                        echo $hibah->judul;
                                    } ?></td>
                                <td><?= $this->M_user->ketua($hibah->user_id)->name; ?></td>
                                <td><?php
                                    foreach ($this->M_anggota->anggota($hibah->id) as $anggota) {
                                        echo $this->M_user->anggota($anggota->user_id)->name . ', ';
                                    }
                                    ?></td>
                                <td>Rp. <?= number_format($hibah->nominal); ?></td>
                                <td><?= $hibah->luaran; ?></td>
                                <td><?php if ($hibah->reviewer1_id != '') {
                                        echo $this->M_user->reviewer($hibah->reviewer1_id)->name;
                                    } else {
                                        echo '';
                                    } ?>
                                </td>
                                <td><?php if ($hibah->reviewer2_id != '') {
                                        echo $this->M_user->reviewer($hibah->reviewer2_id)->name;
                                    } else {
                                        echo '';
                                    } ?>
                                </td>

                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> -->

        <!-- end col -->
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
$('.dropify').dropify({
    messages: {
        'default': 'Drag and drop a file [doc | docx | rtf] here or click max [50 Mb]',
        'replace': 'Drag and drop or click to replace',
        'remove': 'Remove',
        'error': 'Ooops, something wrong appended.'
    },
    error: {
        'fileSize': 'The file size is too big (50Mb max).'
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