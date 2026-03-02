<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 header-title">Data Usulan Baru</h4>
                    <p class="text-muted font-14 m-b-30">
                        Data usulan baru pendanaan institusi.
                        <a href="#tambah-modal" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5"
                            data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                            <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                    </p>
                    <div class="row">
                        <div class="col-md-3" style="margin-bottom: 10px;">
                            <select class="form-control" id="" name="tt" onchange="location = 'Jurnal?tahun='+this.value;">
                                <option value="">Semua</option>
                                <?php foreach ($tahun as $t) { ?>
                                    <option value="<?= $t->tahun ?>" <?= ($t->tahun == $param) ? 'selected' : ''; ?>><?= $t->tahun ?></option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>
                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Unduh</th>
                                <th>Tahun Publikasi</th>
                                <th>Jenis Publikasi</th>
                                <th>Judul</th>
                                <th>Penelitian Terkait</th>
                                <th>Nama Jurnal</th>
                                <th>ISSN</th>
                                <th>Vol. No. hal.</th>
                                <th>Penulis</th>
                                <th>Url Artikel</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php if ($datas != '') {
                                foreach ($datas as $data) {
                                    $judul = empty($this->M_hibah->getOne($data->hibah_id)->judul) ? 'Tidak ada penelitian terkait' : $this->M_hibah->getOne($data->hibah_id)->judul;
                                    $status = '';
                                    if ($data->status == 0) {
                                        $status = "Status belum diisi";
                                    } elseif ($data->status == 1) {
                                        $status = "Draft";
                                    } elseif ($data->status == 2) {
                                        $status = "Submit";
                                    } elseif ($data->status == 3) {
                                        $status = "Accepted";
                                    } elseif ($data->status == 5) {
                                        $status = "Publish";
                                    }
                                    // $verifikasi = '';
                                    // if ($data->verifikasi == 0){$verifikasi = "<span class='badge badge-warning pull-left m-t-20'>Belum Verifikasi</span>";}
                                    // elseif ($data->verifikasi == 1){$verifikasi = "<span class='badge badge-success pull-left m-t-20'>Terverifikasi</span>";}
                                    // elseif ($data->verifikasi == 2){$verifikasi = "<span class='badge badge-danger pull-left m-t-20'>Tidak Terverifikasi</span>";}
                            ?>
                                    <tr>
                                        <td><a href="<?php echo base_url('operator/Jurnal/download?file=' . $data->file); ?>" class="btn btn-danger btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-pdf-o"></i></a>
                                        </td>
                                        <td><?= $data->tahun . '<br><span class="badge badge-success pull-left m-t-20">' . $status . '</span> <br>'; ?></td>
                                        <td><?= $data->jenis; ?></td>
                                        <td><?= $data->judul; ?></td>
                                        <td><?= $judul; ?></td>
                                        <td><?= $data->nama; ?></td>
                                        <td><?= $data->issn; ?></td>
                                        <td>Vol. <?= $data->volume; ?> No. <?= $data->nomor; ?> hal. <?= $data->halaman; ?></td>
                                        <td><?= $this->M_user->ketua($data->user_id)->name; ?>(
                                            <?= $this->M_user->ketua($data->user_id)->username; ?>),&nbsp;
                                            <?php if ($data->user_id2 > 0) {
                                                echo $this->M_user->ketua($data->user_id2)->name;;
                                            } ?>,&nbsp;
                                            <?php if ($data->user_id3 > 0) {
                                                echo $this->M_user->ketua($data->user_id3)->name;;
                                            } ?>
                                        </td>
                                        <td><a href="<?= $data->url; ?>">Link Jurnal</a></td>
                                        <td>
                                            <a href="#edit-modal-<?php echo $data->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light"
                                                data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                <i class="fa fa-edit"></i></a>
                                            <a href="<?php echo base_url('operator/Jurnal/delete?id=' . $data->id); ?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $data->judul; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            <!-- <a href="<?php echo base_url('operator/Jurnal/verifikasi?id=' . $data->id); ?>" class="btn btn-success btn-rounded waves-effect waves-light"
                                                data-toggle="tooltip" data-placement="left" title="Verifikasi"><i class="fa fa-check-square-o"></i></a>
                                                <a href="<?php echo base_url('operator/Jurnal/tVerifikasi?id=' . $data->id); ?>" class="btn btn-primary btn-rounded waves-effect waves-light"
                                                data-toggle="tooltip" data-placement="left" title="Tidak Verifikasi"><i class="fa fa-recycle"></i></a> -->
                                        </td>
                                        <!-- Modal -->
                                        <div id="edit-modal-<?php echo $data->id; ?>" class="modal-demo">
                                            <button type="button" class="close" onclick="Custombox.close();">
                                                <span>&times;</span><span class="sr-only">Close</span>
                                            </button>
                                            <h4 class="custom-modal-title">Edit Jurnal</h4>
                                            <div class="custom-modal-text">
                                                <form action="<?php echo base_url('operator/Jurnal/update'); ?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                                    <input type="hidden" name="id" value="<?php echo $data->id; ?>">

                                                    <div class="form-group text-left">
                                                        <label for="tahun">Tahun publikasi</label>
                                                        <input type="number" name="tahun" parsley-trigger="change" required
                                                            value="<?= $data->tahun; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="jenis">Jenis Publikasi</label>
                                                        <select class="custom-select" name="jenis">
                                                            <option value="<?= $data->jenis; ?>" selected> <?= $data->jenis; ?> </option>
                                                            <option value="internasional">Internasional</option>
                                                            <option value="nasional terakreditasi">Nasional Terakreditasi</option>
                                                            <option value="nasional tidak terakreditasi">Nasional Tidak Terakreditasi</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="judul">Judul Artikel</label>
                                                        <input type="text" name="judul" parsley-trigger="change" required
                                                            value="<?= $data->judul; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="nama">Nama Jurnal</label>
                                                        <input type="text" name="nama" parsley-trigger="change" required
                                                            value="<?= $data->nama; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="issn">ISSN Jurnal</label>
                                                        <input type="text" name="issn" parsley-trigger="change" required
                                                            value="<?= $data->issn; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="volume">Volume Jurnal</label>
                                                        <input type="number" name="volume" parsley-trigger="change" required
                                                            value="<?= $data->volume; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="nomor">Nomor Jurnal</label>
                                                        <input type="number" name="nomor" parsley-trigger="change" required
                                                            value="<?= $data->nomor; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="halaman">Halaman Artikel</label>
                                                        <div class="row">
                                                            <input type="number" name="halamana" parsley-trigger="change" required
                                                                class="form-control" id="halamana" style="width : 75px;" value="<?= explode('-', $data->halaman)[0]; ?>"> &nbsp; sampai &nbsp;
                                                            <input type="number" name="halamanz" parsley-trigger="change" required
                                                                class="form-control" id="halamanz" style="width : 75px;" value="<?= explode('-', $data->halaman)[1]; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="name">Nama Penulis 1</label>
                                                        <select class="form-control" name="user_id">
                                                            <option value="<?= $this->M_user->ketua($data->user_id)->id; ?>" selected><?= $this->M_user->ketua($data->user_id)->name; ?></option>
                                                            <?php if ($users != '') {
                                                                foreach ($users as $user) { ?>
                                                                    <option value="<?= $user->id; ?>"><?= $user->name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="halaman">Co Author</label>
                                                        <select class="form-control" name="penulis2">
                                                            <option value="<?= $this->M_user->ketua($data->user_id2)->id; ?>" selected><?= $this->M_user->ketua($data->user_id2)->name; ?></option>
                                                            <?php if ($users != '') {
                                                                foreach ($users as $user) { ?>
                                                                    <option value="<?= $user->id; ?>"><?= $user->name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                        <select class="form-control" name="penulis3">
                                                            <?php if ($data->user_id3 > 0) { ?>
                                                                <option value="<?= $this->M_user->ketua($data->user_id3)->id; ?>" selected><?= $this->M_user->ketua($data->user_id3)->name; ?></option>
                                                            <?php } else { ?>
                                                                <option value="">---</option>
                                                            <?php } ?>
                                                            <?php if ($users != '') {
                                                                foreach ($users as $user) { ?>
                                                                    <option value="<?= $user->id; ?>"><?= $user->name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="url">Url Artikel</label>
                                                        <input type="text" name="url" parsley-trigger="change" required
                                                            value="<?= $data->url; ?>" class="form-control">
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="status">Status Publikasi</label>
                                                        <select class="form-control" name="status">
                                                            <option value="<?= $data->status; ?>"><?= $status ?> </option>
                                                            <option value="1">Draft</option>
                                                            <option value="2">Submit</option>
                                                            <option value="3">Accepted</option>
                                                            <option value="5">Publish</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group text-left">
                                                        <label for="url">File Artikel ( pdf ) max 5Mb</label>
                                                        <input type="file" data-height="300" name="file" />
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
        <!-- Modal -->
        <div id="tambah-modal" class="modal-demo">
            <button type="button" class="close" onclick="Custombox.close();">
                <span>&times;</span><span class="sr-only">Close</span>
            </button>
            <h4 class="custom-modal-title">Tambah Jurnal</h4>
            <div class="custom-modal-text">
                <form action="<?php echo base_url('operator/Jurnal/store'); ?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                        value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">

                    <div class="form-group text-left">
                        <label for="tahun">Tahun publikasi</label>
                        <input type="number" name="tahun" parsley-trigger="change" required
                            placeholder="Masukan tahun publikasi" class="form-control" id="tahun">
                    </div>
                    <div class="form-group text-left">
                        <label for="jenis">Jenis Publikasi</label>
                        <select class="custom-select" name="jenis" id="jenis">
                            <option selected> - Pilih Jenis Publikasi - </option>
                            <option value="internasional">Internasional</option>
                            <option value="nasional terakreditasi">Nasional Terakreditasi</option>
                            <option value="nasional tidak terakreditasi">Nasional Tidak Terakreditasi</option>
                        </select>
                    </div>
                    <div class="form-group text-left">
                        <label for="judul">Judul Artikel</label>
                        <input type="text" name="judul" parsley-trigger="change" required
                            placeholder="Masukan judul artikel" class="form-control" id="judul">
                    </div>
                    <div class="form-group text-left">
                        <label for="nama">Nama Jurnal</label>
                        <input type="text" name="nama" parsley-trigger="change" required
                            placeholder="Masukan nama jurnal" class="form-control" id="nama">
                    </div>
                    <div class="form-group text-left">
                        <label for="issn">ISSN Jurnal</label>
                        <input type="text" name="issn" parsley-trigger="change" required
                            placeholder="Masukan issn jurnal" class="form-control" id="issn">
                    </div>
                    <div class="form-group text-left">
                        <label for="volume">Volume Jurnal</label>
                        <input type="number" name="volume" parsley-trigger="change" required
                            placeholder="Masukan volume jurnal" class="form-control" id="volume">
                    </div>
                    <div class="form-group text-left">
                        <label for="nomor">Nomor Jurnal</label>
                        <input type="number" name="nomor" parsley-trigger="change" required
                            placeholder="Masukan nomor jurnal" class="form-control" id="nomor">
                    </div>
                    <div class="form-group text-left">
                        <label for="halaman">Halaman Artikel</label>
                        <div class="row">
                            <input type="number" name="halamana" parsley-trigger="change" required
                                class="form-control" id="halamana" style="width : 75px;"> &nbsp; sampai &nbsp;
                            <input type="number" name="halamanz" parsley-trigger="change" required
                                class="form-control" id="halamanz" style="width : 75px;">
                        </div>
                    </div>
                    <div class="form-group text-left">
                        <label for="name">Nama Penulis 1</label>
                        <select class="form-control" name="user_id">
                            <option>---</option>
                            <?php if ($users != '') {
                                foreach ($users as $user) { ?>
                                    <option value="<?= $user->id; ?>"><?= $user->name; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="form-group text-left">
                        <label for="halaman">Co Author</label>
                        <select class="form-control" name="penulis2">
                            <option>---</option>
                            <?php if ($users != '') {
                                foreach ($users as $user) { ?>
                                    <option value="<?= $user->id; ?>"><?= $user->name; ?></option>
                            <?php }
                            } ?>
                        </select>
                        <select class="form-control" name="penulis3">
                            <option>---</option>
                            <?php if ($users != '') {
                                foreach ($users as $user) { ?>
                                    <option value="<?= $user->id; ?>"><?= $user->name; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="form-group text-left">
                        <label for="url">Url Artikel</label>
                        <input type="text" name="url" parsley-trigger="change" required
                            placeholder="http://" class="form-control" id="url">
                    </div>
                    <div class="form-group text-left">
                        <label for="status">Status Publikasi</label>
                        <select class="form-control" name="status">
                            <option value="<?= $data->status; ?>"><?= $status ?> </option>
                            <option value="1">Draft</option>
                            <option value="2">Submit</option>
                            <option value="3">Accepted</option>
                            <option value="5">Publish</option>
                        </select>
                    </div>
                    <div class="form-group text-left">
                        <label for="url">File Artikel ( pdf ) 5Mb</label>
                        <input type="file" data-height="300" name="file" />
                    </div>

                    <div class="form-group text-right m-b-0">
                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                            Submit
                        </button>
                    </div>

                </form>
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
            'default': 'Drag and drop a file here or click max 5Mb',
            'replace': 'Drag and drop or click to replace',
            'remove': 'Remove',
            'error': 'Ooops, something wrong appended.'
        },
        error: {
            'fileSize': 'The file size is too big (5Mb max).'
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