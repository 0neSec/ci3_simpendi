    <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Panduan</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data Panduan dan Pedoman P3M
                                        <a href="#tambah-panduan" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons-panduan" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                            <th>Link</th>
                                            <th>Warna</th>
                                            <th>Icon</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($panduans != ''){
                                        foreach ($panduans as $panduan) { ?>
                                        <tr>
                                            <td><?=$panduan->judul; ?></td>
                                            <td><?=$panduan->deskripsi; ?></td>
                                            <td><?=$panduan->link; ?></td>
                                            <td><?=$panduan->warna; ?></td>
                                            <td><?=$panduan->icon; ?></td>
                                            <td>
                                                <a href="#edit-modal-<?php echo $panduan->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('operator/Frontend/delete_panduan?id='.$panduan->id);?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $panduan->judul; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-modal-<?php echo $panduan->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Panduan</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Frontend/update_panduan');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $panduan->id; ?>">

                                                        <div class="form-group text-left">
                                                            <label for="judul">Judul</label>
                                                            <input type="text" name="judul" parsley-trigger="change" required
                                                                value="<?=$panduan->judul;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="deskripsi">Deskripsi</label>
                                                            <input type="text" name="deskripsi" parsley-trigger="change" required
                                                            value="<?=$panduan->deskripsi;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="link">Link</label>
                                                            <input type="text" name="link" parsley-trigger="change" required
                                                            value="<?=$panduan->link;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="warna">Warna</label>
                                                            <input type="text" name="warna" parsley-trigger="change" required
                                                            value="<?=$panduan->warna;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="icon">Icon</label>
                                                            <input type="text" name="icon" parsley-trigger="change" required
                                                            value="<?=$panduan->icon;?>" class="form-control" >
                                                        </div>
                                                            <div class="form-group text-right m-b-0">
                                                                <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                                    Submit
                                                                </button>
                                                                <button type="reset" class="btn btn-secondary waves-effect waves-light m-l-5">
                                                                    Cancel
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
                                    <!-- Modal -->
                                    <div id="tambah-panduan" class="modal-demo">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah Panduan</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('operator/Frontend/store_panduan');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="judul">Judul Panduan</label>
                                                    <input type="text" name="judul" parsley-trigger="change" required
                                                        placeholder="Masukan judul Panduan" class="form-control" >
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="deskripsi">Deskripsi</label>
                                                    <input type="text" name="deskripsi" parsley-trigger="change" required
                                                        placeholder="Masukan deskripsi panduan" class="form-control">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="link">Link</label>
                                                    <input type="text" name="link" parsley-trigger="change" required
                                                        placeholder="Masukan Link upload panduan" class="form-control" >
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="warna">Warna</label>
                                                    <input type="text" name="warna" parsley-trigger="change" required
                                                        placeholder="Masukan Warna Tampilan" class="form-control" >
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="icon">Icon</label>
                                                    <input type="text" name="icon" parsley-trigger="change" required
                                                        placeholder="Masukan Icon Tampilan" class="form-control" >
                                                </div>

                                                <div class="form-group text-right m-b-0">
                                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                        Submit
                                                    </button>
                                                    <button type="reset" class="btn btn-secondary waves-effect waves-light m-l-5">
                                                        Cancel
                                                    </button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
        <!-- end row -->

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
                    'default': 'Drag and drop a file here or click max 5Mb',
                    'replace': 'Drag and drop or click to replace',
                    'remove': 'Remove',
                    'error': 'Ooops, something wrong appended.'
                },
                error: {
                    'fileSize': 'The file size is too big (5Mb max).'
                }
            });

            $(document).ready(function () {

                // Default Datatable
                $('#datatable').DataTable();

                //Buttons examples
                var table = $('#datatable-buttons-panduan').DataTable({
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
