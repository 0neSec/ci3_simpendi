<div class="container-fluid">
    <?php 
    if ($part=='input'){?>
    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="m-t-0 header-title">Form Proposal Baru</h4>
                <p class="text-muted m-b-30 font-14">
                    Usulan pengajuan pengabdian kepada masyarakat pendanaan institusi
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <form class="form-horizontal row" role="form"
                                action="<?php echo base_url('pengusul/Pengabdian/store');?>" data-parsley-validate
                                novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?= $this->semester;?>"
                                                readonly>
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
                                            <select class="select2 select2-multiple" multiple="multiple" multiple
                                                data-placeholder=" Pilih Anggota" name="anggotas[]">
                                                <optgroup label="Dosen">
                                                    <?php foreach ($anggotas as $anggota) { ?>
                                                    <option value="<?=$anggota->id;?>"><?=$anggota->name;?></option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 1</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="nama mahasiswa"
                                                name="mahasiswa1">
                                            <span class="help-block"><small>*Isi jika pkm melibatkan
                                                    mahasiswa</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 2</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="nama mahasiswa"
                                                name="mahasiswa2">
                                            <span class="help-block"><small>*Isi jika pkm melibatkan
                                                    mahasiswa.</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="hidden" class="form-control" value="Jurnal" name="luarans[]">
                                            <input type="text" class="form-control" placeholder="Judul" name="judul">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Jenis Pengabdian</label>
                                        <div class="col-10">
                                            <select class="form-control" name="jenis_pengabdian" required>
                                                <option value="" selected>- Pilih Jenis Pengabdian -</option>
                                                <option value="pkm">Pemberdayaan Kemitraan Masyarakat</option>
                                                <option value="pmp">Pemberdayaan Masyarakat Pemula</option>
                                                <option value="pw"> Pemberdayaan Wilayah</option>
                                                <option value="pdb">Pemberdayaan Desa Binaan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option>---</option>
                                                <option value="sosisal humaniora">Sosial Humaniora</option>
                                                <option value="engineering">Engineering</option>
                                                <option value="kesehatan">Kesehatan</option>
                                                <option value="ilmu komputer">Ilmu Komputer</option>
                                                <option value="ilmu komunikasi">Ilmu Komunikasi</option>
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
                                            <input type="text" class="form-control" placeholder="lokasi pelaksanaan pkm"
                                                name="lokasi">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control"
                                                placeholder="jangka waktu pelaksanaan pkm" name="waktu">
                                        </div>
                                    </div>
                                    <!-- <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran Wajib</label>
                                        <div class="col-10">
                                            <select class="select2 select2-multiple" multiple="multiple"
                                                multiple data-placeholder=" Masukan Luaran" name="luarans[]">
                                                <optgroup label="Publikasi">
                                                    <option value="Jurnal" selected>Jurnal</option>
                                                    <option value="HKI">HKI</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div> -->
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Target Luaran Wajib</label>
                                        <div class="col-5">
                                            <input type="text" class="form-control" placeholder="Masukan Nama Jurnal"
                                                name="nama_jurnal">
                                        </div>
                                        <div class="col-5">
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
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran Tambahan</label>
                                        <div class="col-10">
                                            <input type="text" data-role="tagsinput" placeholder="Masukan Luaran"
                                                name="luaran" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label"></label>
                                        <div class="col-10">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 float-right">
                                    <h4 class="header-title m-t-0 m-b-30">Proposal</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf]
                                    </p>
                                    <input type="file" class="dropify" data-height="250" name="proposal" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <?php }else if($part=='edit') {
                $proposal = $this->M_hibah->getHibah_id($idh);
                if ($proposal != ''){
                foreach ($proposal as $p) { 
                    if('0' == $p['status_p'])
                { ?>
    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="m-t-0 header-title">Edit Proposal</h4>
                <p class="text-muted m-b-30 font-14">
                    Usulan pengajuan pengabdian pendanaan institusi
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <form class="form-horizontal row" role="form"
                                action="<?php echo base_url('pengusul/Pengabdian/update');?>" data-parsley-validate
                                novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <input type="hidden" class="form-control" value="<?= $idh;?>" name="id">
                                            <input type="text" class="form-control" value="<?= $this->semester;?>"
                                                readonly>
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
                                            <select class="select2 select2-multiple" multiple="multiple" multiple
                                                data-placeholder=" Pilih Anggota" name="anggotas[]">
                                                <optgroup label="Dosen">
                                                    <?php $dosen = $this->M_anggota->getMany($idh);
                                                    foreach ($dosen as $d) { 
                                                    $nama = $this->M_user->getbyId($d['user_id'])->name?>
                                                    <option value="<?=$d['user_id'];?>" selected><?=$nama?></option>
                                                    <?php } ?>
                                                    <!-- <option value="Adjie" selected>Adjie</option>
                                                                <option value="Ratono" selected>Ratono</option> -->
                                                    <?php foreach ($anggotas as $anggota) { ?>
                                                    <option value="<?=$anggota->id;?>"><?=$anggota->name;?></option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 1</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="nama mahasiswa"
                                                name="mahasiswa1">
                                            <span class="help-block"><small>*Isi jika pengabdian melibatkan
                                                    mahasiswa</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 2</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="nama mahasiswa"
                                                name="mahasiswa2">
                                            <span class="help-block"><small>*Isi jika pengabdian melibatkan
                                                    mahasiswa.</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Judul"
                                                value="<?=$p['judul']?>" name="judul">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Jenis Pengabdian</label>
                                        <div class="col-10">
                                            <select class="form-control" name="jenis_pengabdian" required>
                                                <option value="" disabled <?= $p['jenis_pengabdian'] == '' ? 'selected' : '' ?>>- Pilih Jenis Pengabdian -</option>
                                                <option value="pkm" <?= $p['jenis_pengabdian'] == 'pkm' ? 'selected' : '' ?>>Pemberdayaan Kemitraan Masyarakat</option>
                                                <option value="pmp" <?= $p['jenis_pengabdian'] == 'pmp' ? 'selected' : '' ?>>Pemberdayaan Masyarakat Pemula</option>
                                                <option value="pw" <?= $p['jenis_pengabdian'] == 'pw' ? 'selected' : '' ?>>Pemberdayaan Wilayah</option>
                                                <option value="pdb" <?= $p['jenis_pengabdian'] == 'pdb' ? 'selected' : '' ?>>Pemberdayaan Desa Binaan</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option value="<?=$p['keilmuan'];?>" selected>
                                                    <?=ucfirst($p['keilmuan'])?></option>
                                                <option value="sosisal humaniora">Sosial Humaniora</option>
                                                <option value="engineering">Engineering</option>
                                                <option value="kesehatan">Kesehatan</option>
                                                <option value="ilmu komputer">Ilmu Komputer</option>
                                                <option value="ilmu komunikasi">Ilmu Komunikasi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nominal</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" placeholder="Rp. "
                                                value="<?=$p['nominal']?>" name="nominal">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Lokasi</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?=$p['lokasi']?>"
                                                placeholder="lokasi pelaksanaan pkm" name="lokasi">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?=$p['waktu']?>"
                                                placeholder="jangka waktu pelaksanaan pkm" name="waktu">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran</label>
                                        <div class="col-10">
                                            <input type="text" value="<?=$p['luaran']?>" data-role="tagsinput"
                                                placeholder="Masukan Luaran" name="luaran" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label"></label>
                                        <div class="col-10">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                            <a href="<?php echo base_url('pengusul/Pengabdian');?>"
                                                class="btn btn-secondary">Kembali</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 float-right">
                                    <h4 class="header-title m-t-0 m-b-30">Proposal</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf]
                                    </p>
                                    <input type="file" class="dropify" data-height="300" name="proposal" />

                                    File Sebelumnya: <br>
                                    <a href="<?php echo base_url('pengusul/Pengabdian/download?file='.$p['proposal']);?>"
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
                <h4 class="m-t-0 header-title">Perbaikan Usulan</h4>
                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <table class="table mb-3">
                                <tbody>
                                    <tr style="background-color: #dddddd;">
                                        <td width="20%">Catatan untuk revisi usulan</td>
                                        <td width="2%">:</td>
                                        <td><?=$p['comment'];?></td>
                                    </tr>
                                </tbody>
                            </table>
                            <form class="form-horizontal row" role="form"
                                action="<?php echo base_url('pengusul/Pengabdian/perbaikan');?>" data-parsley-validate
                                novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                    value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <input type="hidden" class="form-control" value="<?= $idh;?>" name="id">
                                            <input type="text" class="form-control" value="<?= $this->semester;?>"
                                                readonly>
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
                                            <select class="select2 select2-multiple" multiple="multiple" multiple
                                                data-placeholder=" Pilih Anggota" name="anggotas[]">
                                                <optgroup label="Dosen">
                                                    <?php 
                                                                    $dosen = $this->M_anggota->getMany($idh);
                                                                    foreach ($dosen as $d) { 
                                                                        $nama = $this->M_user->getbyId($d['user_id'])->name?>
                                                    <option value="<?=$d['user_id'];?>" selected><?=$nama?></option>
                                                    <?php } ?>
                                                    <!-- <option value="Adjie" selected>Adjie</option>
                                                                <option value="Ratono" selected>Ratono</option> -->
                                                    <?php foreach ($anggotas as $anggota) { ?>
                                                    <option value="<?=$anggota->id;?>"><?=$anggota->name;?></option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 1</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="nama mahasiswa"
                                                name="mahasiswa1">
                                            <span class="help-block"><small>*Isi jika pengabdian melibatkan
                                                    mahasiswa</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 2</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="nama mahasiswa"
                                                name="mahasiswa2">
                                            <span class="help-block"><small>*Isi jika pengabdian melibatkan
                                                    mahasiswa.</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" placeholder="Judul"
                                                value="<?=$p['judul']?>" name="judul">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option value="<?=$p['keilmuan'];?>" selected>
                                                    <?=ucfirst($p['keilmuan'])?></option>
                                                <option value="sosisal humaniora">Sosial Humaniora</option>
                                                <option value="engineering">Engineering</option>
                                                <option value="kesehatan">Kesehatan</option>
                                                <option value="ilmu komputer">Ilmu Komputer</option>
                                                <option value="ilmu komunikasi">Ilmu Komunikasi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nominal</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" placeholder="Rp. "
                                                value="<?=$p['nominal']?>" name="nominal" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Lokasi</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?=$p['lokasi']?>"
                                                placeholder="lokasi pelaksanaan pkm" name="lokasi">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" value="<?=$p['waktu']?>"
                                                placeholder="jangka waktu pelaksanaan pkm" name="waktu">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran</label>
                                        <div class="col-10">
                                            <!-- <input type="text" class="form-control" placeholder="luaran"
                                                value="<?=$p['luaran']?>" name="luaran"> -->
                                            <input type="text" value="<?=$p['luaran']?>" data-role="tagsinput"
                                                placeholder="Masukan Luaran" name="luaran" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label"></label>
                                        <div class="col-10">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                            <a href="<?php echo base_url('pengusul/Pengabdian');?>"
                                                class="btn btn-secondary">Kembali</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 float-right">
                                    <h4 class="header-title m-t-0 m-b-30">Proposal</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf]
                                    </p>
                                    <input type="file" class="dropify" data-height="300" name="proposal" />

                                    <b>Upload proposal perbaikan <br> (word) [doc | docx | rtf] [max 5Mb]</b>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <?php } } }?>
    <?php }else if($part=='show') {
                                if ($hibahs != ''){
                                    $status_p = '';
                                    foreach ($hibahs as $hibah) { 
                                    if(empty($this->M_hibah->getOne($hibah->id)->proposal_review1)){
                                        $exist1='btn-warning disabled';
                                    }else{
                                        $exist1='btn-info';
                                    }
                                    if(empty($this->M_hibah->getOne($hibah->id)->proposal_review2)){
                                        $exist2='btn-warning disabled';
                                    }else{
                                        $exist2='btn-info';
                                    }
                                    if('0' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-secondary text-light">Draft</span>';
                                        $display_draft = '';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }else if('1' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-primary">Submit</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }else if('2' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-warning">Revisi</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = '';
                                        $display_pengesahan = 'display:none';
                                    }else if('3' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-info">Sudah Perbaikan</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }else if('4' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-warning">Revisi Ulang</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = '';
                                        $display_pengesahan = 'display:none';
                                    }else if('5' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-success">ACC</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = '';
                                    }else if('6' == $hibah->status_p){
                                        $status_p = '<span class="badge bg-danger">Tidak Didanai</span>';
                                        $display_draft = 'display:none';
                                        $display_revisi = 'display:none';
                                        $display_pengesahan = 'display:none';
                                    }
                                ?>
    <div class="row">
        <div class="col-12">
            <div class="card-box table-responsive">
                <h4 class="m-t-0 mb-3 header-title">Data Proposal</h4>

                <table class="table">
                    <tbody>
                        <tr>
                            <td width="20%">Judul</td>
                            <td width="2%">:</td>
                            <td><b><?=$hibah->judul;?></b> <?=$status_p?></td>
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
                            <td>Jenis Pengabdian</td>
                            <td>:</td>
                            <td>
                                <?php
                                    $jenis_pengabdian_nama = '';
                                    switch ($hibah->jenis_pengabdian) {
                                        case 'pkm':
                                            $jenis_pengabdian_nama = 'Pemberdayaan Kemitraan Masyarakat';
                                            break;
                                        case 'pmp':
                                            $jenis_pengabdian_nama = 'Pemberdayaan Masyarakat Pemula';
                                            break;
                                        case 'pw':
                                            $jenis_pengabdian_nama = 'Pemberdayaan Wilayah';
                                            break;
                                        case 'pdb':
                                            $jenis_pengabdian_nama = 'Pemberdayaan Desa Binaan';
                                            break;
                                        default:
                                            $jenis_pengabdian_nama = '-';
                                            break;
                                    }
                                ?>
                                <?= $jenis_pengabdian_nama; ?>
                            </td>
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
                            <td>Tanggal Usulan</td>
                            <td>:</td>
                            <td><?=$hibah->created_at;?></td>
                        </tr>
                        <tr>
                            <td>File Usulan</td>
                            <td>:</td>
                            <td>
                                <a href="<?php echo base_url('pengusul/Pengabdian/download?file='.$hibah->proposal);?>"
                                    class="btn btn-info btn-sm waves-effect waves-light">
                                    <i class="fa fa-file-word-o"></i>&nbsp; Download</a>
                            </td>
                        </tr>
                        <tr>
                            <td>File Revisi</td>
                            <td>:</td>
                            <td>
                                <a href="<?php echo base_url('pengusul/Pengabdian/download?file='.$hibah->proposal_review1);?>"
                                    class="btn <?=$exist1?> btn-sm waves-effect waves-light">
                                    <i class="fa fa-file-word-o"> Download 1</i></a>
                                <a href="<?php echo base_url('pengusul/Pengabdian/download?file='.$hibah->proposal_review2);?>"
                                    class="btn <?=$exist2?> btn-sm waves-effect waves-light">
                                    <i class="fa fa-file-word-o"> Download 2</i></a>
                            </td>
                        </tr>
                        <tr style="<?=$display_draft?>">
                            <td colspan="3">
                                <a href="<?php echo base_url('pengusul/Pengabdian/submit?id='.$hibah->id);?>"
                                    class="btn btn-primary btn-sm waves-effect waves-light">
                                    <i class="fa fa-send"></i>&nbsp; Submit</a> &nbsp;
                                <a href="<?php echo base_url('pengusul/Pengabdian?id='.$hibah->id);?>"
                                    class="btn btn-secondary btn-sm waves-effect waves-light">
                                    <i class="fa fa-edit"></i>&nbsp; Edit</a> &nbsp;
                                <a href="<?php echo base_url('pengusul/Pengabdian/hapus?id='.$hibah->id);?>"
                                    onclick="return delFunction('<?= $hibah->judul ?>')"
                                    class="btn btn-danger btn-sm waves-effect waves-light">
                                    <i class="fa fa-trash-o"></i>&nbsp; Delete</a>
                            </td>
                        </tr>
                        <?php if ($hibah->acc_kaprodi == 'tolak') : ?>
                        <tr>
                            <td colspan="3">
                                <a href="<?php echo base_url('pengusul/Pengabdian?id='.$hibah->id.'&reset_acc=true');?>"
                                    class="btn btn-warning btn-sm waves-effect waves-light">
                                    <i class="fa fa-edit"></i>&nbsp; Edit
                                </a>
                                <a href="<?php echo base_url('pengusul/Pengabdian/hapus?id='.$hibah->id);?>"
                                    onclick="return delFunction('<?= $hibah->judul ?>')"
                                    class="btn btn-danger btn-sm waves-effect waves-light">
                                    <i class="fa fa-trash-o"></i>&nbsp; Delete
                                </a>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <tr style="<?=$display_revisi?>;background-color: #dddddd;">
                            <td>Catatan untuk revisi usulan</td>
                            <td>:</td>
                            <td><?=$hibah->comment;?></td>
                        </tr>
                        <tr style="<?=$display_revisi?>">
                            <td colspan="3" style="">
                                <a href="<?php echo base_url('pengusul/Pengabdian?id='.$hibah->id);?>"
                                    class="btn btn-warning btn-sm waves-effect waves-light">
                                    <i class="fa fa-edit"></i>&nbsp; Perbaiki</a>

                            </td>
                        </tr>
                        <tr style="<?=$display_pengesahan?>">
                            <td>Halaman Pengesahan</td>
                            <td>:</td>
                            <td>
                                <a href="<?php echo base_url('pengusul/Pengabdian/pengesahan?id='.$hibah->id);?>"
                                    target="_blank" class="text-success"><b>GENERATE</b></a>
                            </td>
                        </tr>

                    </tbody>
                </table>

                <!-- <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Download</th>
                                            <th>Judul</th>
                                            <th>Ketua</th>
                                            <th>Anggota</th>
                                            <th>Nominal</th>
                                            <th>Luaran</th>
                                            <th>Tanggal Unggah</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if ($hibahs != ''){
                                            foreach ($hibahs as $hibah) { ?>
                                        <tr>
                                            <td>
                                                <a href="<?php echo base_url('pengusul/Penelitian/download?file='.$hibah->proposal);?>" class="btn btn-info btn-rounded waves-effect waves-light">
                                                <i class="fa fa-file-word-o"></i></a>
                                            </td>
                                            <td><?=$hibah->judul; ?></td>
                                            <td><?= $this->M_user->ketua($hibah->user_id)->name;?></td>
                                            <td><?php
                                            foreach ($this->M_anggota->anggota($hibah->id) as $anggota){
                                                echo $this->M_user->anggota($anggota->user_id)->name.', ';
                                            }
                                            ?></td>
                                            <td>Rp. <?=number_format($hibah->nominal);?></td>
                                            <td><?=$hibah->luaran;?></td>
                                            <td><?=$hibah->created_at;?></td>
                                        </tr>
                                        <?php } }?>
                                        </tbody>
                                    </table> -->
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card-box table-responsive">
                <h4 class="m-t-0 mb-3 header-title">Log Proposal</h4>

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
                                                $log_proposal = $this->M_hibah->logHibah($hibah->id,'proposal');
                                                if ($log_proposal != ''){
                                                    $no = 0; $status_lp;
                                                    foreach ($log_proposal as $lp) { 
                                                    $no++;
                                                    if('0' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-secondary text-light">Draft</span>';
                                                    }else if('1' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-primary">Submit</span>';
                                                    }else if('2' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-warning">Revisi</span>';
                                                    }else if('3' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-info">Sudah Perbaikan</span>';
                                                    }else if('4' == $lp['status']){
                                                        $status_lp = '<span class="badge bg-warning">Revisi Ulang</span>';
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

    <?php } else {
                            echo 'No Data';
                        }?>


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