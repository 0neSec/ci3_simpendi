<div class="content">
    <div class="container-fluid">
    <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data HKI</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data HKI yang dimiliki Dosen.
                                        <a href="#tambah-modal" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Berkas</th>
                                            <th>Sertifikat</th>
                                            <th>Tahun</th>
                                            <th>Jenis HKI</th>
                                            <th>Judul</th>
                                            <th>Pencipta</th>
                                            <th>NIDN</th>
                                            <th>Nomor Pendaftaran</th>
                                            <th>Nomor HKI</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($datas != ''){
                                        foreach ($datas as $data) { ?>
                                        <tr>
                                            <td><a href="<?php echo base_url('publikasi/Hki/download?file='.$data->dokumen);?>" class="btn btn-danger btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-pdf-o"></i></a>
                                            </td>
                                            <td><a href="<?php echo base_url('publikasi/Hki/download?file='.$data->sertifikat);?>" class="btn btn-danger btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-pdf-o"></i></a>
                                            </td>
                                            <td><?=$data->tahun;?></td>
                                            <td><?=$data->jenis;?></td>
                                            <td><?=$data->judul;?></td>
                                            <td><?php foreach ($this->M_pencipta->pencipta($data->id) as $pencipta) { 
                                                echo $pencipta->nama.', ';
                                            } ?>
                                            </td>
                                            <td><?php foreach ($this->M_pencipta->pencipta($data->id) as $pencipta) { 
                                                echo $pencipta->nidn.', ';
                                            } ?>
                                            </td>
                                            <td><?=$data->nomor_pendaftaran;?></td>
                                            <td><?=$data->nomor_hki;?></td>
                                            <td><?=$data->keterangan;?></td>
                                            <td>
                                                <a href="#edit-modal-<?php echo $data->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('publikasi/Hki/delete?id='.$data->id);?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $data->judul; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-modal-<?php echo $data->id; ?>" class="modal-demo" style="width:70%;">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit HKI</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('publikasi/Hki/update');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $data->id; ?>">

                                                        <div class="form-group text-left">
                                                            <label for="tahun">Tahun</label>
                                                            <input type="number" name="tahun" parsley-trigger="change" required
                                                                value="<?=$data->tahun;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="jenis">Jenis HKI</label>
                                                            <select class="custom-select" name="jenis" >
                                                                <option value="<?=$data->jenis;?>" selected > <?=$data->jenis;?> </option>
                                                                <?php foreach ($jenises as $jenis){ ?>
                                                                <option value="<?=$jenis->jenis;?>"><?=$jenis->jenis;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="judul">Rupa HKI</label>
                                                            <input type="text" name="rupa" parsley-trigger="change" required
                                                            value="<?=$data->rupa;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="judul">Judul HKI</label>
                                                            <input type="text" name="judul" parsley-trigger="change" required
                                                            value="<?=$data->judul;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="judul">Pencipta</label>
                                                            <?php $i=1; foreach ($this->M_pencipta->pencipta($data->id) as $pencipta) { ?>
                                                                <div class="row">
                                                                    <input type="text" name="nidn<?=$i;?>" value="<?=$pencipta->nidn;?>" placeholder="NIDN">
                                                                    <input type="text" name="nama<?=$i;?>" value="<?=$pencipta->nama;?>" placeholder="Nama">
                                                                    <input type="text" name="kewarganegaraan<?=$i;?>" value="<?=$pencipta->kewarganegaraan;?>" placeholder="Kewarganegaraan">
                                                                    <input type="text" name="alamat<?=$i;?>" value="<?=$pencipta->alamat;?>" placeholder="Alamat">
                                                                    <select  name="prodi<?=$i;?>" >
                                                                        <option value="<?=$pencipta->prodi;?>" selected > <?=$pencipta->prodi;?> </option>
                                                                        <option value="DIII Teknik Komputer">Komputer</option>
                                                                        <option value="DIII Farmasi">Farmasi</option>
                                                                        <option value="DIII Kebidanan">Kebidanan</option>
                                                                        <option value="DIII Akuntansi">Akuntansi</option>
                                                                        <option value="DIV Akuntansi Sektor Publik">ASP</option>
                                                                        <option value="DIV Teknik Informatika">Informatika</option>
                                                                        <option value="DIII Perhotelan">Perhotelan</option>
                                                                        <option value="DIII Teknik Mesin">Mesin</option>
                                                                        <option value="DIII Teknik Elektronika">Elektronika</option>
                                                                        <option value="DIII Desain Komunikasi Visual">DKV</option>
                                                                    </select>
                                                            </div>
                                                            <?php $i++;} ?>
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="issn">No Pendaftaran</label>
                                                            <input type="text" name="nomor_pendaftaran" parsley-trigger="change" required
                                                            value="<?=$data->nomor_pendaftaran;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="volume">No HKI</label>
                                                            <input type="text" name="nomor_hki" parsley-trigger="change" required
                                                            value="<?=$data->nomor_hki;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="volume">Keterangan</label>
                                                            <input type="text" name="keterangan" parsley-trigger="change" required
                                                            value="<?=$data->keterangan;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="url">File ( pdf ) max [5Mb]</label>
                                                            <input type="file" data-height="300" name="file"/>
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
                                        <?php } }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                                    <!-- Modal -->
                                    <div id="tambah-modal" class="modal-demo" style="width:70%;">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah HKI</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('publikasi/Hki/store');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="tahun">Tahun</label>
                                                    <input type="number" name="tahun" parsley-trigger="change" required
                                                        placeholder="Masukan tahun" class="form-control" id="tahun">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="jenis">Jenis HKI</label>
                                                    <select class="custom-select" name="jenis" id="jenis">
                                                        <option selected > - Pilih Jenis HKI - </option>
                                                        <?php foreach ($jenises as $jenis){ ?>
                                                        <option value="<?=$jenis->jenis;?>"><?=$jenis->jenis;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="judul">Rupa HKI</label>
                                                    <input type="text" name="rupa" parsley-trigger="change" required
                                                        placeholder="Masukan rupa HKI" class="form-control" id="judul">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="judul">Judul HKI</label>
                                                    <input type="text" name="judul" parsley-trigger="change" required
                                                        placeholder="Masukan judul HKI" class="form-control" id="judul">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="judul">Pencipta</label>
                                                    <table>
                                                        <thead>
                                                            <tr>
                                                                <th>NIDN</th>
                                                                <th>Nama</th>
                                                                <th>Kewarganegaraan</th>
                                                                <th>Alamat</th>
                                                                <th>Prodi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php for ($i=1; $i < 6; $i++) { ?>
                                                            <tr>
                                                                <td><input type="text" name="nidn<?=$i;?>"></td>
                                                                <td><input type="text" name="nama<?=$i;?>"></td>
                                                                <td><input type="text" name="kewarganegaraan<?=$i;?>"></td>
                                                                <td><input type="text" name="alamat<?=$i;?>"></td>
                                                                <td>
                                                                <select class="custom-select" name="prodi<?=$i;?>" >
                                                                    <option selected > - Pilih Prodi / Unit - </option>
                                                                    <option value="DIII Teknik Komputer">Komputer</option>
                                                                    <option value="DIII Farmasi">Farmasi</option>
                                                                    <option value="DIII Kebidanan">Kebidanan</option>
                                                                    <option value="DIII Akuntansi">Akuntansi</option>
                                                                    <option value="DIV Akuntansi Sektor Publik">ASP</option>
                                                                    <option value="DIV Teknik Informatika">Informatika</option>
                                                                    <option value="DIII Perhotelan">Perhotelan</option>
                                                                    <option value="DIII Teknik Mesin">Mesin</option>
                                                                    <option value="DIII Teknik Elektronika">Elektronika</option>
                                                                    <option value="DIII Desain Komunikasi Visual">DKV</option>
                                                                </select>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="url">Dokumen Pendukung ( rar / zip ) max 30Mb</label>
                                                    <input type="file" data-height="300" name="file"/>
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
                    'default': 'Drag and drop a file here or click max [5Mb]',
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
