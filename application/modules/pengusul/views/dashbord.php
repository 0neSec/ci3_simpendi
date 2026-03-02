<div class="content">
    <div class="container-fluid">
        <div class="row">

            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Penelitian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-pink badge-pill pull-left m-t-20">institusi</span>
                            <h2 class="mb-0"> <?= $penelitian; ?> </h2>
                            <p class="text-muted m-b-25">Pendanaan</p>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Pengabdian</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-success badge-pill pull-left m-t-20">institusi</span>
                            <h2 class="mb-0"> <?= $pengabdian; ?> </h2>
                            <p class="text-muted m-b-25">Pendanaan</p>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Jurnal</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-info badge-pill pull-left m-t-20">didaftarkan</span>
                            <h2 class="mb-0"> <?= $jurnal; ?> </h2>
                            <p class="text-muted m-b-25">Jurnal</p>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
            <div class="col-xl-3 col-md-6">
                <div class="card-box">
                    <h4 class="header-title mt-0 m-b-30">Reward</h4>
                    <div class="widget-box-2">
                        <div class="widget-detail-2">
                            <span class="badge badge-purple badge-pill pull-left m-t-20">diterima</span>
                            <h2 class="mb-0"> <?= $reward; ?> </h2>
                            <p class="text-muted m-b-25">Reward</p>
                        </div>
                    </div>
                </div>
            </div><!-- end col -->
        </div>
        <!-- end row -->

        <!-- end row -->

        <!-- end row -->
        <div class="row">
            <div class="col-xl-3">
                <div class="text-center card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown"
                            aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <!-- item-->
                            <a href="#edit-foto" class="dropdown-item" data-animation="door" data-plugin="custommodal"
                                data-overlaySpeed="100" data-overlayColor="#36404a">Edit Foto</a>
                            <a href="#edit-modal" class="dropdown-item" data-animation="door" data-plugin="custommodal"
                                data-overlaySpeed="100" data-overlayColor="#36404a">Edit Profil</a>
                            <a href="#ubah-modal" class="dropdown-item" data-animation="door" data-plugin="custommodal"
                                data-overlaySpeed="100" data-overlayColor="#36404a">Ubah Password</a>
                        </div>
                    </div>
                    <div>
                        <img src="<?php echo $this->foto; ?>" class="rounded-circle thumb-xl img-thumbnail m-b-10"
                            alt="profile-image">

                        <p class="text-muted font-13 m-b-30">
                            Seorang dosen tetap dari program studi <?php echo $this->prodi; ?> Politeknik Harapan
                            bersama.
                        </p>

                        <div class="text-left">
                            <p class="text-muted font-13"><strong>Nama :</strong> <span
                                    class="m-l-15"><?php echo $user->name; ?></span></p>

                            <p class="text-muted font-13"><strong>No. HP :</strong><span
                                    class="m-l-15"><?php echo $user->kontak; ?></span></p>

                            <p class="text-muted font-13"><strong>NIDN :</strong><span
                                    class="m-l-15"><?php echo $user->nidn; ?></span></p>

                            <p class="text-muted font-13"><strong>NIPY :</strong> <span
                                    class="m-l-15"><?php echo $user->nipy; ?></span></p>

                            <p class="text-muted font-13 m-b-5"><strong>SINTA ID :</strong> <span
                                    class="m-l-15"><?php echo $user->id_sinta; ?></span></p>
                        </div>

                    </div>

                </div>
            </div><!-- end col -->
            <div class="col-xl-9">

                <div class="card-box table-responsive">
                    <h4 class="m-t-0 header-title">Riwayat Hibah Institusi</h4>
                    <p class="text-muted font-14 m-b-30">
                        Data penelitian dan Pengabdian pendanaan institusi yang pernah diperoleh sebagai ketua maupun
                        anggota.
                    </p>

                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0"
                        width="100%">
                        <thead>
                            <tr>
                                <th>Semester</th>
                                <th>Kategori</th>
                                <th>Judul</th>
                                <th>Ketua</th>
                                <th>Anggota</th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php if ($hibahs != '') {
                                foreach ($hibahs as $hibah) { ?>
                                    <tr>
                                        <?php $jurnal = $this->M_jurnal->luaran_wajib($hibah->id); ?>
                                        <td><?= $hibah->tahun; ?></td>
                                        <td><?= $hibah->kategori; ?>
                                            <?php if ($hibah->status_p == 6) { ?>
                                                <div class="card card-body">Tidak Di Danai</div>
                                            <?php } else { ?>
                                                <a href="<?php echo base_url('pengusul/Pengusul/download?file=' . $hibah->proposal . '&kategori=' . $hibah->kategori); ?>"
                                                    class="btn btn-info btn-rounded waves-effect waves-light"><i
                                                        class="fa fa-file-word-o"></i></a><br>
                                                <a href="<?php echo base_url('pengusul/Pengusul/download2?file=' . $hibah->laporan . '&kategori=' . $hibah->kategori); ?>"
                                                    class="btn btn-info btn-rounded waves-effect waves-light"><i
                                                        class="fa fa-file-word-o"></i></a>
                                            <?php } ?>
                                        </td>
                                        <td><?= $hibah->judul; ?><br><span class="badge badge-success pull-left m-t-20">Nomor
                                                Kontrak :<br><?= $hibah->kontrak; ?></span>
                                        </td>
                                        <td><?= $this->M_user->ketua($hibah->user_id)->name; ?><br>
                                            <?php if ($hibah->id > 873 && $jurnal == '') { ?>
                                                <span class="badge badge-danger pull-right m-t-20">Luaran Wajib<br>Belum Publish</span>
                                                <?php } else {
                                                if ($hibah->id > 873 && $jurnal->status != 5) { ?>
                                                    <span class="badge badge-danger pull-right m-t-20">Luaran Wajib<br>Belum Publish</span>
                                            <?php }
                                            } ?>
                                        </td>
                                        <td><?php
                                            foreach ($this->M_anggota->anggota($hibah->id) as $anggota) {
                                                echo $this->M_user->anggota($anggota->user_id)->name . ', ';
                                            } ?>
                                        </td>
                                    </tr>
                            <?php }
                            } ?>
                            <?php if ($anggotas != '') {
                                foreach ($anggotas as $anggota) {
                                    $hibah = $this->M_hibah->getOne($anggota->hibah_id); ?>
                                    <tr>
                                        <td><?= $hibah->tahun; ?></td>
                                        <td><?= $hibah->kategori; ?>
                                            <?php if ($hibah->status_p == 6) { ?>
                                                <div class="card card-body"> Tidak Didanai</div>
                                            <?php } else { ?>
                                                <a href="<?php echo base_url('pengusul/Pengusul/download?file=' . $hibah->proposal . '&kategori=' . $hibah->kategori); ?>"
                                                    class="btn btn-info btn-rounded waves-effect waves-light"><i
                                                        class="fa fa-file-word-o"></i></a><br>
                                                <a href="<?php echo base_url('pengusul/Pengusul/download2?file=' . $hibah->laporan . '&kategori=' . $hibah->kategori); ?>"
                                                    class="btn btn-info btn-rounded waves-effect waves-light"><i
                                                        class="fa fa-file-word-o"></i></a>
                                            <?php } ?>
                                        </td>
                                        <td><?= $hibah->judul; ?><br><span class="badge badge-success pull-left m-t-20">Nomor
                                                Kontrak :<br><?= $hibah->kontrak; ?></span>
                                        </td>
                                        <td><?= $this->M_user->ketua($hibah->user_id)->name; ?><br>
                                            <?php if ($hibah->id > 873 && $jurnal == '') { ?>
                                                <span class="badge badge-danger pull-right m-t-20">Luaran Wajib<br>Belum Publish</span>
                                                <?php } else {
                                                if ($hibah->id > 873 && $jurnal->status != 5) { ?>
                                                    <span class="badge badge-danger pull-right m-t-20">Luaran Wajib<br>Belum Publish</span>
                                            <?php }
                                            } ?>
                                        </td>
                                        <td><?php
                                            foreach ($this->M_anggota->anggota($hibah->id) as $anggota) {
                                                echo $this->M_user->anggota($anggota->user_id)->name . ', ';
                                            } ?>
                                        </td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
                <div id="edit-foto" class="modal-demo">
                    <button type="button" class="close" onclick="Custombox.close();">
                        <span>&times;</span><span class="sr-only">Close</span>
                    </button>
                    <h4 class="custom-modal-title">Edit Foto</h4>
                    <div class="custom-modal-text">
                        <div class="row">
                            <div class="col-sm-6 offset-sm-3">
                                <div class="form-group">
                                    <label>Pilih Foto Profil</label><br>
                                    <input type="file" name="upload_image" id="upload_image" accept="image/*" />
                                </div>

                                <div id="uploaded_image"></div>
                            </div>
                        </div>

                        <div id="uploadimageModal" class="modal" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="myModalLabel">Edit foto profil</h4>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span aria-hidden="true">&times;</span>
                                            <span class="sr-only">Close</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <div id="image_demo"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="card card-body bg-success crop_image">Simpan</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="edit-modal" class="modal-demo">
                    <button type="button" class="close" onclick="Custombox.close();">
                        <span>&times;</span><span class="sr-only">Close</span>
                    </button>
                    <h4 class="custom-modal-title">Edit Profil</h4>
                    <div class="custom-modal-text">
                        <form action="<?php echo base_url('pengusul/Pengusul/update_profil'); ?>" data-parsley-validate
                            novalidate method="post" enctype="multipart/form-data">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                            <input type="hidden" name="id" value="<?php echo $this->id; ?>">

                            <div class="form-group text-left">
                                <label for="tahun">Nama</label>
                                <input type="text" name="nama" parsley-trigger="change" required
                                    value="<?php echo $user->name; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">Kontak</label>
                                <input type="text" name="kontak" parsley-trigger="change" required
                                    value="<?php echo $user->kontak; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">NIDN</label>
                                <input type="text" name="nidn" parsley-trigger="change" required
                                    value="<?php echo $user->nidn; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">NIPY</label>
                                <input type="text" name="nipy" parsley-trigger="change" required
                                    value="<?php echo $user->nipy; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">SINTA ID</label>
                                <input type="text" name="id_sinta" parsley-trigger="change" required
                                    value="<?php echo $user->id_sinta; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">Disiplin Ilmu</label>
                                <input type="text" name="disiplin_ilmu" parsley-trigger="change" required
                                    value="<?php echo $user->disiplin_ilmu; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">Pangkat Golongan</label>
                                <input type="text" name="pangkat_golongan" parsley-trigger="change" required
                                    value="<?php echo $user->pangkat_golongan; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">Jabatan Fungsional</label>
                                <input type="text" name="jabatan_fungsional" parsley-trigger="change" required
                                    value="<?php echo $user->jabatan_fungsional; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">Jabatan Struktural</label>
                                <input type="text" name="jabatan_struktural" parsley-trigger="change" required
                                    value="<?php echo $user->jabatan_struktural; ?>" class="form-control">
                            </div>
                            <div class="form-group text-right m-b-0">
                                <button class="btn btn-primary waves-effect waves-light" type="submit">
                                    Submit
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <div id="ubah-modal" class="modal-demo">
                    <button type="button" class="close" onclick="Custombox.close();">
                        <span>&times;</span><span class="sr-only">Close</span>
                    </button>
                    <h4 class="custom-modal-title">Ubah Password</h4>
                    <div class="custom-modal-text">
                        <form action="<?php echo base_url('pengusul/Pengusul/ubah_password'); ?>" data-parsley-validate
                            novalidate method="post" enctype="multipart/form-data">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                            <input type="hidden" name="id" value="<?php echo $this->id; ?>">

                            <div class="form-group text-left">
                                <label for="tahun">Nama</label>
                                <input type="text" name="nama" parsley-trigger="change" readonly
                                    value="<?php echo $user->name; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="tahun">NIDN</label>
                                <input type="text" name="nidn" parsley-trigger="change" readonly
                                    value="<?php echo $user->nidn; ?>" class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="password_lama">Password Lama</label>
                                <input type="password" name="password_lama" parsley-trigger="change" required
                                    class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="password_baru">Password Baru</label>
                                <input type="password" name="password_baru" parsley-trigger="change" required
                                    class="form-control">
                            </div>
                            <div class="form-group text-left">
                                <label for="kon_password_baru">Konfirmasi Password Baru</label>
                                <input type="password" name="kon_password_baru" parsley-trigger="change"
                                    data-parsley-equalto="#password_baru" required class="form-control">
                            </div>
                            <div class="form-group text-right m-b-0">
                                <button class="btn btn-primary waves-effect waves-light" type="submit">
                                    Submit
                                </button>
                            </div>

                        </form>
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

    <script src="<?php echo base_url() ?>assets/adminto/assets/js/croppie.js"></script>
    <script>
        $(document).ready(function() {
            $image_crop = $('#image_demo').croppie({
                enableExif: true,
                viewport: {
                    width: 228,
                    height: 228,
                    type: 'circle' //square
                },
                boundary: {
                    width: 300,
                    height: 300
                }
            });

            $('#upload_image').on('change', function() {
                var reader = new FileReader();
                reader.onload = function(event) {
                    $image_crop.croppie('bind', {
                        url: event.target.result
                    }).then(function() {
                        console.log('jQuery bind complete');
                    });
                }
                reader.readAsDataURL(this.files[0]);
                $('#uploadimageModal').modal('show');
            });

            $('.crop_image').click(function(event) {
                $image_crop.croppie('result', {
                    type: 'canvas',
                    size: 'viewport'
                }).then(function(response) {
                    $.ajax({
                        url: "<?php echo base_url() ?>pengusul/Pengusul/foto/",
                        type: "POST",
                        data: {
                            "image": response,
                            "<?= $this->security->get_csrf_token_name(); ?>": "<?= $this->security->get_csrf_hash(); ?>"
                        },
                        success: function(data) {
                            $('#uploadimageModal').modal('hide');
                            $('#uploaded_image').html(data);
                            window.location.href =
                                "<?php echo base_url() ?>pengusul/Pengusul/";
                        }
                    });
                })
            });
        });
    </script>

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