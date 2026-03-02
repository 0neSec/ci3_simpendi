<div class="container-fluid">
    <?php 
    if ($part=='input'){?>
    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="m-t-0 header-title">Form Pengabdian Mandiri</h4>
                <p class="text-muted m-b-30 font-14">
                    Laporan pengabdian pendanaan mandiri
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <form class="form-horizontal row" role="form"
                                action="<?php echo base_url('pengusul/Mandiri/store2');?>" data-parsley-validate
                                novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="" placeholder="tahun <spasi> tahun <spasi> Semester" name="tahun">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nama</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->name;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">NIDN</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->nidn;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Anggota</label>
                                        <div class="col-10">
                                            <input type="text" value="" data-role="tagsinput" placeholder="Anggota 1, Anggota 2" name="anggota" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa </label>
                                        <div class="col-10">
                                        <input type="text" value="" data-role="tagsinput" placeholder="Mhs 1, Mhs 2" name="mahasiswa" />
                                            <span class="help-block"><small>*Isi jika pengabdian melibatkan
                                                    mahasiswa</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Judul" name="judul">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option>---</option>
                                                <option value="teknik">Teknik</option>
                                                <option value="ekonomi">Ekonomi</option>
                                                <option value="kesehatan">Kesehatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nominal</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" placeholder="Rp. " name="nominal">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Lokasi</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="lokasi PKM" name="lokasi">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Waktu pelaksanaan PKM" name="waktu">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran</label>
                                        <div class="col-10">
                                            <!-- <input type="text" class="form-control" placeholder="luaran" name="luaran"> -->
                                            <input type="text" value="" data-role="tagsinput" placeholder="Masukan Luaran" name="luaran" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label"></label>
                                        <div class="col-10">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 float-right">
                                    <h4 class="header-title m-t-0 m-b-30">Laporan</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf]
                                    </p>
                                    <input type="file" class="dropify" data-height="300" name="laporan" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <?php }else if($part=='edit') {
                if ($laporan != ''){
                
                    if('0' == $laporan->status)
                { ?>
    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="m-t-0 header-title">Edit pengabdian Mandiri</h4>
                <p class="text-muted m-b-30 font-14">
                    Laporan pengabdian pendanaan mandiri
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <form class="form-horizontal row" role="form"
                                action="<?php echo base_url('pengusul/Mandiri/update2');?>" data-parsley-validate
                                novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <input type="hidden" class="form-control" value="<?= $idh;?>" name="id">
                                            <input type="text" class="form-control" value="<?= $laporan->tahun;?>" name="tahun">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nama</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->name;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">NIDN</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->nidn;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Anggota</label>
                                        <div class="col-10">
                                            <input type="text" value="<?= $laporan->anggota;?>" data-role="tagsinput" placeholder="" name="anggota" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa</label>
                                        <div class="col-10">
                                            <input type="text" value="<?= $laporan->mahasiswa1;?>" data-role="tagsinput" placeholder="" name="mahasiswa" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Judul"
                                                value="<?=$laporan->judul?>" name="judul">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option value="<?=$laporan->keilmuan;?>" selected>
                                                    <?=ucfirst($laporan->keilmuan)?></option>
                                                <option value="teknik">Teknik</option>
                                                <option value="ekonomi">Ekonomi</option>
                                                <option value="kesehatan">Kesehatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nominal</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" placeholder="Rp. "
                                                value="<?=$laporan->nominal?>" name="nominal">
                                        </div>
                                    </div>                                    
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Lokasi</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Lokasi PKM"
                                                value="<?=$laporan->lokasi?>" name="lokasi">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="waktu pelaksanaan PKM"
                                                value="<?=$laporan->waktu?>" name="waktu">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran</label>
                                        <div class="col-10">
                                            <!-- <input type="text" class="form-control" placeholder="luaran"
                                                value="<?=$p['luaran']?>" name="luaran"> -->
                                            <input type="text" value="<?=$laporan->luaran?>" data-role="tagsinput" placeholder=" " name="luaran" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label"></label>
                                        <div class="col-10">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                            <a href="<?php echo base_url('pengusul/Mandiri/pengabdian?part=show');?>"
                                                class="btn btn-secondary">Kembali</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 float-right">
                                    <h4 class="header-title m-t-0 m-b-30">Laporan</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf]
                                    </p>
                                    <input type="file" class="dropify" data-height="300" name="laporan" />

                                    File Sebelumnya: <br>
                                    <a href="<?php echo base_url('pengusul/Mandiri/download?file='.$laporan->laporan);?>"
                                        class="btn btn-info btn-sm waves-effect waves-light">
                                        <i class="fa fa-file-word-o"></i>&nbsp; Download</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <?php } else {?>
    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="m-t-0 header-title">Perbaikan pengabdian Mandiri</h4>
                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <table class="table mb-3">
                                <tbody>
                                    <tr style="background-color: #dddddd;">
                                        <td width="20%">Catatan untuk revisi usulan</td>
                                        <td width="2%">:</td>
                                        <td><?=$laporan->comment;?></td>
                                    </tr>
                                </tbody>
                            </table>
                            <form class="form-horizontal row" role="form"
                                action="<?php echo base_url('pengusul/Mandiri/perbaikan2');?>" data-parsley-validate
                                novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <input type="hidden" class="form-control" value="<?= $idh;?>" name="id">
                                            <input type="text" class="form-control" value="<?= $laporan->tahun;?>" name="tahun">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nama</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->name;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">NIDN</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->nidn;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Anggota</label>
                                        <div class="col-10">                                           
                                            <input type="text" value="<?= $laporan->anggota;?>" data-role="tagsinput" placeholder="" name="anggota" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa</label>
                                        <div class="col-10">
                                            <input type="text" value="<?= $laporan->mahasiswa1;?>" data-role="tagsinput" placeholder="" name="mahasiswa" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Judul"
                                                value="<?=$laporan->judul?>" name="judul">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option value="<?=$laporan->keilmuan;?>" selected>
                                                    <?=ucfirst($laporan->keilmuan)?></option>
                                                <option value="teknik">Teknik</option>
                                                <option value="ekonomi">Ekonomi</option>
                                                <option value="kesehatan">Kesehatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nominal</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" placeholder="Rp. "
                                                value="<?=$laporan->nominal?>" name="nominal" readonly>
                                        </div>
                                    </div>                                    
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Lokasi</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Lokasi PKM"
                                                value="<?=$laporan->lokasi?>" name="lokasi">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="waktu pelaksanaan PKM"
                                                value="<?=$laporan->waktu?>" name="waktu">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran</label>
                                        <div class="col-10">
                                            <!-- <input type="text" class="form-control" placeholder="luaran"
                                                value="<?=$p['luaran']?>" name="luaran"> -->
                                            <input type="text" value="<?=$laporan->luaran?>" data-role="tagsinput"
                                                placeholder="Masukan Luaran" name="luaran" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label"></label>
                                        <div class="col-10">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                            <a href="<?php echo base_url('pengusul/Mandiri/pengabdian?part=show');?>"
                                                class="btn btn-secondary">Kembali</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 float-right">
                                    <h4 class="header-title m-t-0 m-b-30">Laporan</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf]
                                    </p>
                                    <input type="file" class="dropify" data-height="300" name="laporan" />

                                    <b>Upload proposal perbaikan <br> (word) [doc | docx | rtf] [max 5Mb]</b>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <?php }  }?>

    <?php }else if($part=='show') {
                                if ($laporan != ''){
                                    $status = '';                                    
                                    if('0' == $laporan->status){
                                        $status_p = '<span class="badge bg-secondary text-light">Draft</span>';
                                        $display_draft = '';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }else if('1' == $laporan->status){
                                        $status_p = '<span class="badge bg-primary">Submit</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }else if('2' == $laporan->status){
                                        $status_p = '<span class="badge bg-warning">Revisi</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = '';
                                        $display_pengesahan = 'display:none';
                                    }else if('3' == $laporan->status){
                                        $status_p = '<span class="badge bg-info">Sudah Perbaikan</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }else if('4' == $laporan->status){
                                        $status_p = '<span class="badge bg-warning">Revisi Ulang</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = '';
                                        $display_pengesahan = 'display:none';
                                    }else if('5' == $laporan->status){
                                        $status_p = '<span class="badge bg-success">ACC</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = '';
                                    }else if('6' == $laporan->status){
                                        $status_p = '<span class="badge bg-danger">Tidak Didanai</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }
                                } ?>
    <?php if ($laporan != ''){  ?>
    <div class="row">
        <div class="col-12">
            <div class="card-box table-responsive">
                <h4 class="m-t-0 mb-3 header-title">Data Laporan</h4>

                <table class="table">
                    <tbody>


                        <tr>
                            <td width="20%">Judul</td>
                            <td width="2%">:</td>
                            <td><b><?=$laporan->judul;?></b> <?=$status_p?></td>
                        </tr>
                        <tr>
                            <td>Ketua</td>
                            <td>:</td>
                            <td><?= $this->M_user->ketua($laporan->user_id)->name;?></td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>:</td>
                            <td>
                                <?php
                                            $A1 = explode(",", $laporan->anggota);
                                            $no = 0;
                                                foreach ($A1 as $anggota){$no++;
                                                    echo $no.' '.$anggota.'<br>';
                                                }
                                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Nominal</td>
                            <td>:</td>
                            <td>Rp. <?=number_format($laporan->nominal);?></td>
                        </tr>
                        <tr>
                            <td>Lokasi</td>
                            <td>:</td>
                            <td><?=$laporan->lokasi;?></td>
                        </tr>
                        <tr>
                            <td>Waktu Pelaksanaan</td>
                            <td>:</td>
                            <td><?=$laporan->waktu;?></td>
                        </tr>
                        <tr>
                            <td>Luaran</td>
                            <td>:</td>
                            <td><?=$laporan->luaran;?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Usulan</td>
                            <td>:</td>
                            <td><?=$laporan->created_at;?></td>
                        </tr>
                        <tr>
                            <td>File Laporan</td>
                            <td>:</td>
                            <td>
                                <a href="<?php echo base_url('pengusul/Mandiri/download?file='.$laporan->laporan);?>"
                                    class="btn btn-info btn-sm waves-effect waves-light">
                                    <i class="fa fa-file-word-o"></i>&nbsp; Download</a>
                            </td>
                        </tr>
                        <tr style="<?=$display_draft?>">
                            <td colspan="3">
                                <a href="<?php echo base_url('pengusul/Mandiri/submit2?id='.$laporan->id);?>"
                                    class="btn btn-primary btn-sm waves-effect waves-light">
                                    <i class="fa fa-send"></i>&nbsp; Submit</a> &nbsp;
                                <a href="<?php echo base_url('pengusul/Mandiri/pengabdian?part=edit&id='.$laporan->id);?>"
                                    class="btn btn-secondary btn-sm waves-effect waves-light">
                                    <i class="fa fa-edit"></i>&nbsp; Edit</a> &nbsp;
                                <a href="<?php echo base_url('pengusul/Mandiri/hapus?id='.$laporan->id);?>"
                                    onclick="return delFunction('<?= $laporan->judul ?>')"
                                    class="btn btn-danger btn-sm waves-effect waves-light">
                                    <i class="fa fa-trash-o"></i>&nbsp; Delete</a>
                            </td>
                        </tr>
                        <tr style="<?=$display_revisi?>;background-color: #dddddd;">
                            <td>Catatan untuk revisi usulan</td>
                            <td>:</td>
                            <td><?=$laporan->comment;?></td>
                        </tr>
                        <tr style="<?=$display_revisi?>">
                            <td colspan="3" style="">
                                <a href="<?php echo base_url('pengusul/Mandiri/pengabdian?part=edit&id='.$laporan->id);?>"
                                    class="btn btn-warning btn-sm waves-effect waves-light">
                                    <i class="fa fa-edit"></i>&nbsp; Perbaiki</a>

                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php } ?>
    <div class="row">
        <div class="col-12">
        <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Riwayat Pengabdian Mandiri</h4>
                                    <p class="text-muted font-14 m-b-30">
                                        Data pengabdian pendanaan mandiri yang pernah diperoleh sebagai ketua. 
                                        <?php if ($laporan == '') {?>
                                        <a href="<?php echo base_url('pengusul/Mandiri/pengabdian?part=input');?>"
                                            class="btn btn-success btn-sm waves-effect waves-light">
                                            <i class="fa fa-plus"></i>&nbsp; Tambah</a>
                                        <?php } ?>
                                    </p>

                                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Semester</th>
                                            <th>Judul</th>
                                            <th>Ketua</th>
                                            <th>Anggota</th>
                                            <th>Nominal</th>
                                            <th>Luaran</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($mandiris != ''){ 
                                            foreach ($mandiris as $mandiri){ ?>
                                        <tr>
                                            <td><?=$mandiri->tahun;?> <br><a href="<?php echo base_url('pengusul/Mandiri/download?file='.$mandiri->laporan.'&kategori='.$mandiri->kategori);?>" class="btn btn-info btn-rounded waves-effect waves-light"><i class="fa fa-file-word-o"></i></a></td>
                                            <td><?=$mandiri->judul;?></td>
                                            <td><?= $this->M_user->ketua($mandiri->user_id)->name;?></td>
                                            <td><?=$mandiri->anggota;?></td>
                                            <td><?=$mandiri->nominal;?></td>
                                            <td><?=$mandiri->luaran;?></td>
                                        </tr>
                                        <?php } }?>
                                        </tbody>
                                    </table>
                                </div>
        </div>
    </div>
    <?php }  ?>

    <!-- end row -->

</div>
<script type="text/javascript"
    src="<?php echo base_url() ?>assets/adminto/assets/plugins/multiselect/js/jquery.multi-select.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/select2/js/select2.min.js" type="text/javascript">
</script>
<!-- file uploads js -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/fileuploads/js/dropify.min.js"></script>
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
<script>
jQuery(document).ready(function() {
    // Select2
    $(".select2").select2();
});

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

<script>
function delFunction($a) {
    if (confirm("Yakin " + $a + " mau dihapus ?")) {
        return true;
    } else {
        return false;
    }
}
</script>