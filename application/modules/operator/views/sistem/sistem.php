<div class="content">
    <div class="container-fluid">
    <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Tabel Kontrol Penerimaan Hibah</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Penentuan semester aktif dan penerimaan usulan hibah institusi.
                                    </p>

                                    <table id="datatable-buttons3" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Semester Aktif</th>
                                            <th>Penerimaan Usulan</th>
                                            <th>Tanggal Awal</th>
                                            <th>Tanggal Akhir</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($kontrols != ''){ ?>
                                        <tr>
                                            <td><?=$kontrols->semester_aktif; ?></td>
                                            <td><?=$kontrols->penerimaan_usulan; ?></td>
                                            <td><?=$kontrols->awal; ?></td>
                                            <td><?=$kontrols->akhir; ?></td>
                                            <td>
                                                <a href="#edit-kontrol-<?php echo $kontrols->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-kontrol-<?php echo $kontrols->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Variabel Kontrol</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update_kontrol');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $kontrols->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="prodi">Semester Aktif</label>
                                                            <select class="form-control" name="semester_aktif">
                                                                <option value="<?=$kontrols->semester_aktif;?>"><?=$kontrols->semester_aktif;?></option>
                                                                <?php foreach ($tahuns as $tahun) { ?>
                                                                <option value="<?=$tahun->tahun;?>"><?=$tahun->tahun;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tanggal_awal">Tanggal Awal</label>
                                                            <input type="date" class="form-control" name="tanggal_awal">
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tanggal_akhir">Tanggal Akhir</label>
                                                            <input type="date" class="form-control" name="tanggal_akhir">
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
                                        <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- <div class="col-6">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Tabel Kontrol Penerimaan Reward</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Penentuan penerimaan usulan reward.
                                    </p>

                                    <table id="datatable-buttons32" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Batch</th>
                                            <th>Penerimaan Usulan</th>
                                            <th>Tanggal Awal</th>
                                            <th>Tanggal Akhir</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($kontrols2 != ''){ ?>
                                        <tr>
                                            <td><?=$kontrols2->semester_aktif; ?></td>
                                            <td><?=$kontrols2->penerimaan_usulan; ?></td>
                                            <td><?=$kontrols2->awal; ?></td>
                                            <td><?=$kontrols2->akhir; ?></td>
                                            <td>
                                                <a href="#edit-kontrol-<?php echo $kontrols2->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                            </td>
                                             Modal -->
                                           <!-- <div id="edit-kontrol-<?php echo $kontrols2->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Variabel Kontrol</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update_kontrol');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $kontrols2->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="prodi">Batch</label>
                                                            <select class="form-control" name="semester_aktif">
                                                                <option value="<?=$kontrols2->semester_aktif;?>"><?=$kontrols2->semester_aktif;?></option>                                                               
                                                                <option value="Batch 1">Batch 1</option>
                                                                <option value="Batch 2">Batch 2</option>
                                                                <option value="Batch 3">Batch 3</option>
                                                                <option value="Batch 4">Batch 4</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tanggal_awal">Tanggal Awal</label>
                                                            <input type="date" class="form-control" name="tanggal_awal">
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="tanggal_akhir">Tanggal Akhir</label>
                                                            <input type="date" class="form-control" name="tanggal_akhir">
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
                                        <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div> -->
    </div>
    <div class="row">
                            <div class="col-6">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Tahun Ajaran</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data semester yang akan tampil pada sistem.
                                        <a href="#tambah-modal" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Semester</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($tahuns != ''){$i=1;
                                        foreach ($tahuns as $tahun) { ?>
                                        <tr>
                                            <td><?=$i++; ?></td>
                                            <td><?=$tahun->tahun; ?></td>
                                            <td>
                                                <a href="#edit-tahun-<?php echo $tahun->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('operator/Sistem/delete?id='.$tahun->id.'&tabel=tahuns');?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $tahun->tahun; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-tahun-<?php echo $tahun->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Jurnal</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $tahun->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="judul">Semester</label>
                                                            <input type="text" name="semester" parsley-trigger="change" required
                                                            value="<?=$tahun->tahun;?>" class="form-control" >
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
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Reward </h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data reward untuk dosen publikasi.
                                        <a href="#tambah-hadiah" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons2" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Kategori</th>
                                            <th>Reward</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($hadiahs != ''){$i=1;
                                        foreach ($hadiahs as $hadiah) { ?>
                                        <tr>
                                            <td><?=$i++; ?></td>
                                            <td><?=$hadiah->kategori; ?></td>
                                            <td><?=$hadiah->reward; ?></td>
                                            <td>
                                                <a href="#edit-hadiah-<?php echo $hadiah->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('operator/Sistem/delete?id='.$hadiah->id.'&tabel=hadiah');?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $tahun->tahun; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-hadiah-<?php echo $hadiah->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Reward</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update_hadiah');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $hadiah->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="judul">Kategori</label>
                                                            <input type="text" name="kategori" parsley-trigger="change" required
                                                            value="<?=$hadiah->kategori;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="judul">Reward</label>
                                                            <input type="text" name="reward" parsley-trigger="change" required
                                                            value="<?=$hadiah->reward;?>" class="form-control" >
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
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Status </h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data kode status yang digunakan dalam pengelolaan hibah institusi.
                                    </p>

                                    <table id="datatable-buttons6" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Kode</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($statuss != ''){
                                        foreach ($statuss as $status) { ?>
                                        <tr>
                                            <td><?=$status->id; ?></td>
                                            <td><?=$status->status; ?></td>
                                            <td>
                                                <a href="#edit-status-<?php echo $status->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-status-<?php echo $status->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Status</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update_status');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $status->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="judul">Status</label>
                                                            <input type="text" name="status" parsley-trigger="change" required
                                                            value="<?=$status->status;?>" class="form-control" >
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

                            <div class="col-6">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Program Studi</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data prodi yang akan tampil pada sistem.
                                        <a href="#tambah-prodi" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons1" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Prodi</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php if ($prodis != ''){$i=1;
                                        foreach ($prodis as $prodi) { ?>
                                        <tr>
                                            <td><?=$i++; ?></td>
                                            <td><?=$prodi->prodi; ?></td>
                                            <td>
                                                <a href="#edit-prodi-<?php echo $prodi->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('operator/Sistem/delete?id='.$prodi->id.'&tabel=prodis');?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $prodi->prodi; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-prodi-<?php echo $prodi->id; ?>" class="modal-demo">
                                                <button type="button" class="close" onclick="Custombox.close();">
                                                    <span>&times;</span><span class="sr-only">Close</span>
                                                </button>
                                                <h4 class="custom-modal-title">Edit Prodi</h4>
                                                <div class="custom-modal-text">
                                                    <form action="<?php echo base_url('operator/Sistem/update_prodi');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $prodi->id; ?>">

                                                        <div class="form-group text-left">
                                                            <label for="prodi">Prodi</label>
                                                            <input type="text" name="prodi" parsley-trigger="change" required
                                                                value="<?=$prodi->prodi;?>" class="form-control">
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="fakultas">Fakultas</label>
                                                            <input type="text" name="fakultas" parsley-trigger="change" required
                                                                value="<?=$prodi->fakultas;?>" class="form-control">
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
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Pejabat</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data pejabat yang akan tampil pada lembar pengesahan dan persetujuan.
                                        <a href="#tambah-pejabat" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons4" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>NIDN</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($pejabats != ''){
                                        foreach ($pejabats as $pejabat) { ?>
                                        <tr>
                                            <td><?=$pejabat->nama; ?></td>
                                            <td><?=$pejabat->jabatan; ?></td>
                                            <td><?=$pejabat->nipy; ?></td>
                                            <td>
                                                <a href="#edit-pejabat-<?php echo $pejabat->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('operator/Sistem/delete?id='.$pejabat->id.'&tabel=pejabats');?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $prodi->prodi; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-pejabat-<?php echo $pejabat->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Pejabat</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update_pejabat');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $pejabat->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="prodi">Nama</label>
                                                            <input type="text" name="nama" parsley-trigger="change" required
                                                            value="<?=$pejabat->nama;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="prodi">Jabatan</label>
                                                            <select name="jabatan" id="" class="form-control">
                                                                <option value="<?=$pejabat->jabatan;?>" selected><?=$pejabat->jabatan;?></option>
                                                                <option value="wadir1">Wakil Direktur 1</option>
                                                                <option value="Ketua P3M">Ketua P3M</option>
                                                                <option value="Dekan">Dekan</option>
                                                                <?php foreach ($prodis as $prodi) {?>
                                                                <option value="<?=$prodi->prodi;?>"><?=$prodi->prodi;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="fakultas">Fakultas</label>
                                                            <input type="text" name="fakultas" parsley-trigger="change" required
                                                                value="<?=$pejabat->fakultas;?>" class="form-control">
                                                        </div>

                                                        <div class="form-group text-left">
                                                            <label for="prodi">NIPY</label>
                                                            <input type="text" name="nipy" parsley-trigger="change" required
                                                            value="<?=$pejabat->nipy;?>" class="form-control" >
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
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Jenis HKI</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data Jenis HKI yang terdaftar.
                                        <a href="#tambah-jenis" class="btn btn-success btn-rounded w-md waves-effect waves-light m-b-5" 
                                         data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                        <i class="fa fa-user-plus"></i>&nbsp;Tambah</a>
                                    </p>

                                    <table id="datatable-buttons5" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Jenis HKI</th>
                                            <th>Berkas Pendukung</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($jenises != ''){
                                        foreach ($jenises as $jenis) { ?>
                                        <tr>
                                            <td><?=$jenis->jenis; ?></td>
                                            <td><?=$jenis->berkas_pendukung; ?></td>
                                            <td>
                                                <a href="#edit-jenis-<?php echo $jenis->id; ?>" class="btn btn-warning btn-rounded waves-effect waves-light" 
                                                    data-animation="door" data-plugin="custommodal" data-overlaySpeed="100" data-overlayColor="#36404a">
                                                    <i class="fa fa-edit"></i></a>
                                                <a href="<?php echo base_url('operator/Sistem/delete?id='.$jenis->id.'&tabel=jenis_hkis');?>" class="btn btn-danger btn-rounded waves-effect waves-light"
                                                onclick="return confirm('Beneran hapus <?php echo $jenis->jenis; ?> ?')"><i class="fa fa-user-times"></i></a>
                                            </td>
                                            <!-- Modal -->
                                            <div id="edit-jenis-<?php echo $jenis->id; ?>" class="modal-demo">
                                                    <button type="button" class="close" onclick="Custombox.close();">
                                                        <span>&times;</span><span class="sr-only">Close</span>
                                                    </button>
                                                    <h4 class="custom-modal-title">Edit Jenis HKI</h4>
                                                    <div class="custom-modal-text">
                                                        <form action="<?php echo base_url('operator/Sistem/update_jenis');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $jenis->id; ?>">

                                                        
                                                        <div class="form-group text-left">
                                                            <label for="prodi">Jenis HKI</label>
                                                            <input type="text" name="jenis" parsley-trigger="change" required
                                                            value="<?=$jenis->jenis;?>" class="form-control" >
                                                        </div>
                                                        <div class="form-group text-left">
                                                            <label for="prodi">Berkas Pendukung</label>
                                                            <input type="text" name="berkas_pendukung" parsley-trigger="change" required
                                                            value="<?=$jenis->berkas_pendukung;?>" class="form-control" >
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
                                    <div id="tambah-modal" class="modal-demo">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah Semester</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('operator/Sistem/store');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="tahun">Semester</label>
                                                    <input type="text" name="semester" parsley-trigger="change" required
                                                        placeholder="Masukan semester" class="form-control" id="semester">
                                                </div>

                                                <div class="form-group text-right m-b-0">
                                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                        Submit
                                                    </button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>

                                    <div id="tambah-prodi" class="modal-demo">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah Prodi</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('operator/Sistem/store_prodi');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="prodi">Prodi</label>
                                                    <input type="text" name="prodi" parsley-trigger="change" required
                                                        placeholder="Masukkan nama prodi" class="form-control" id="prodi">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="fakultas">Fakultas</label>
                                                    <input type="text" name="fakultas" parsley-trigger="change" required
                                                        placeholder="Masukkan nama fakultas" class="form-control" id="fakultas">
                                                </div>

                                                <div class="form-group text-right m-b-0">
                                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                        Submit
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>


                                    <div id="tambah-hadiah" class="modal-demo">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah Reward</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('operator/Sistem/store_hadiah');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="tahun">Kategori</label>
                                                    <input type="text" name="kategori" parsley-trigger="change" required
                                                        placeholder="Masukan kategori" class="form-control" id="kategori">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="tahun">Reward</label>
                                                    <input type="text" name="reward" parsley-trigger="change" required
                                                        placeholder="Masukan Reward" class="form-control" id="kategori">
                                                </div>

                                                <div class="form-group text-right m-b-0">
                                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                        Submit
                                                    </button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>

                                    <div id="tambah-pejabat" class="modal-demo">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah Pejabat</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('operator/Sistem/store_pejabat');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="nama">Nama</label>
                                                    <input type="text" name="nama" parsley-trigger="change" required
                                                        placeholder="Masukan Nama Lengkap dan Gelar" class="form-control" id="kategori">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="jabatan">Jabatan</label>
                                                    <select name="jabatan" id="" class="form-control">
                                                        <option >--- Pilih Jabatan ---</option>
                                                        <option value="Direktur">Direktur</option>
                                                        <option value="Ketua P3M">Ketua P3M</option>
                                                        <option value="Dekan">Dekan</option>
                                                        <?php foreach ($prodis as $prodi) {?>
                                                        <option value="<?=$prodi->prodi;?>"><?=$prodi->prodi;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="fakultas">fakultas</label>
                                                    <input type="text" name="fakultas" parsley-trigger="change" required
                                                        placeholder="Masukan Nama Fakultas" class="form-control" id="kategori">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="nipy">NIPY</label>
                                                    <input type="text" name="nipy" parsley-trigger="change" required
                                                        placeholder="Masukan Nama Lengkap dan Gelar" class="form-control" id="kategori">
                                                </div>

                                                <div class="form-group text-right m-b-0">
                                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                                        Submit
                                                    </button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>

                                    <div id="tambah-jenis" class="modal-demo">
                                        <button type="button" class="close" onclick="Custombox.close();">
                                            <span>&times;</span><span class="sr-only">Close</span>
                                        </button>
                                        <h4 class="custom-modal-title">Tambah Jenis HKI</h4>
                                        <div class="custom-modal-text">
                                            <form action="<?php echo base_url('operator/Sistem/store_jenis');?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                            value="<?=$this->security->get_csrf_hash();?>" style="display: none">

                                                <div class="form-group text-left">
                                                    <label for="jenis">Jenis HKI</label>
                                                    <input type="text" name="jenis" parsley-trigger="change" required
                                                        placeholder="Masukan Jenis HKI" class="form-control" id="jenis">
                                                </div>
                                                <div class="form-group text-left">
                                                    <label for="berkas_pendukung">Berkas Pendukung</label>
                                                    <input type="text" name="berkas_pendukung" parsley-trigger="change" required
                                                        placeholder="Masukan Berkas Pendukung" class="form-control" id="berkas_pendukung">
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

                //Buttons examples
                var table = $('#datatable-buttons').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                //Buttons examples1
                var table = $('#datatable-buttons1').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                //Buttons examples2
                var table = $('#datatable-buttons2').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                //Buttons examples3
                var table = $('#datatable-buttons3').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });
                //Buttons examples3
                var table = $('#datatable-buttons32').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                //Buttons examples4
                var table = $('#datatable-buttons4').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                //Buttons examples5
                var table = $('#datatable-buttons5').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                //Buttons examples6
                var table = $('#datatable-buttons6').DataTable({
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
