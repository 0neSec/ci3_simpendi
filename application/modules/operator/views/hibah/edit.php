<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="m-t-0 header-title">Form Edit Data Hibah</h4>
                <p class="text-muted m-b-30 font-14">
                    edit data penelitian dan pengabdian kepada masyarakat pendanaan institusi
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="p-20">
                            <form class="form-horizontal row" role="form" action="<?php echo base_url('operator/Hibah/update'); ?>" data-parsley-validate novalidate method="post" enctype="multipart/form-data">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
                                <input type="hidden" name="id" value="<?= $data->id; ?>" style="display: none">
                                <div class="col-9">
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tahun Akademik</label>
                                        <div class="col-10">
                                            <select class="form-control" name="tahun">
                                                <option value="<?= $data->tahun; ?>"><?= $data->tahun; ?></option>
                                                <?php foreach ($tahuns as $tahun) { ?>
                                                    <option value="<?= $tahun->tahun; ?>"><?= $tahun->tahun; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Ketua</label>
                                        <div class="col-10">
                                            <select class="form-control" name="ketua">
                                                <option value="<?= $this->M_user->ketua($data->user_id)->id; ?>"><?= $this->M_user->ketua($data->user_id)->name; ?></option>
                                                <?php foreach ($anggotas as $anggota) { ?>
                                                    <option value="<?= $anggota->id; ?>"><?= $anggota->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Anggota</label>
                                        <div class="col-10">
                                            <select class="select2 select2-multiple" multiple="multiple" multiple name="anggotas[]">
                                                <?php foreach ($this->M_anggota->anggota($data->id) as $angg) { ?>
                                                    <option value="<?= $angg->user_id ?>" selected><?= $this->M_user->anggota($angg->user_id)->name; ?></option>
                                                <?php } ?>
                                                <optgroup label="Dosen">
                                                    <?php foreach ($anggotas as $anggota) { ?>
                                                        <option value="<?= $anggota->id; ?>"><?= $anggota->name; ?></option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 1</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="mahasiswa1" value="<?= $data->mahasiswa1; ?>">
                                            <span class="help-block"><small>*Isi jika pkm melibatkan mahasiswa</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Mahasiswa 2</label>
                                        <div class="col-10"> 
                                            <input type="text" class="form-control" name="mahasiswa2" value="<?= $data->mahasiswa2; ?>">
                                            <span class="help-block"><small>*Isi jika pkm melibatkan mahasiswa.</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Reviewer 1</label>
                                        <div class="col-10">
                                            <select class="form-control" name="reviewer1">
                                                <option value="<?= $data->reviewer1_id; ?>"><?= $this->M_user->reviewer($data->reviewer1_id)->name; ?></option>
                                                <?php foreach ($reviewers as $reviewer) { ?>
                                                    <option value="<?= $reviewer->id; ?>"><?= $reviewer->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Reviewer 2</label>
                                        <div class="col-10">
                                            <select class="form-control" name="reviewer2">
                                                <option value="<?= $data->reviewer2_id; ?>"><?= $this->M_user->reviewer($data->reviewer2_id)->name; ?></option>
                                                <?php foreach ($reviewers as $reviewer) { ?>
                                                    <option value="<?= $reviewer->id; ?>"><?= $reviewer->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Judul</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="judul" value="<?= $data->judul; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Bidang Keilmuan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="keilmuan">
                                                <option value="<?= $data->keilmuan; ?>"><?= $data->keilmuan; ?></option>
                                                <option value="teknik">Teknik</option>
                                                <option value="ekonomi">Ekonomi</option>
                                                <option value="kesehatan">Kesehatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nominal</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" name="nominal" value="<?= $data->nominal; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Lokasi</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="lokasi" value="<?= $data->lokasi; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Waktu Pelaksanaan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="waktu" value="<?= $data->waktu; ?>">
                                            <span class="help-block"><small>*Isi jika kategori pkm</small></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Luaran</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="luaran" value="<?= $data->luaran; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Kontrak</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="kontrak" value="<?= $data->kontrak; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nilai P 1</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" name="nilai1" value="<?= $data->nilai1; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nilai P 2</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" name="nilai2" value="<?= $data->nilai2; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nilai L 1</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" name="nilai3" value="<?= $data->nilai3; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Nilai L 2</label>
                                        <div class="col-10">
                                            <input type="number" class="form-control" name="nilai4" value="<?= $data->nilai4; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Kategori</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="kategori" value="<?= $data->kategori; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Status Proposal</label>
                                        <div class="col-10">
                                            <select class="form-control" name="status_p">
                                                <option value="<?= $data->status_p; ?>"><?= $this->M_status->getOne($data->status_p)->status; ?></option>
                                                <?php foreach ($statuss as $status) { ?>
                                                    <option value="<?= $status->id; ?>"><?= $status->status; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Status Laporan</label>
                                        <div class="col-10">
                                            <select class="form-control" name="status_l">
                                                <option value="<?= $data->status_l; ?>"><?= $this->M_status->getOne($data->status_l)->status; ?></option>
                                                <?php foreach ($statuss as $status) { ?>
                                                    <option value="<?= $status->id; ?>"><?= $status->status; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tanggal acc Proprosal</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="date_proposal" value="<?= $data->date_proposal; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Tanggal acc Laporan</label>
                                        <div class="col-10">
                                            <input type="text" class="form-control" name="date_laporan" value="<?= $data->date_laporan; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-2 col-form-label">Comment</label>
                                        <div class="col-10">
                                            <textarea name="comment" rows="4" cols="83"><?= $data->comment; ?></textarea>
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
                                        file word [doc | docx | rtf] max 5Mb
                                    </p>
                                    <input type="file" class="dropify" data-height="200" name="proposal" />
                                    <br>
                                    <h4 class="header-title m-t-0 m-b-30">Proposal review 1</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf] max 5Mb
                                    </p>
                                    <input type="file" class="dropify" data-height="200" name="proposal_review1" />
                                    <br>
                                    <h4 class="header-title m-t-0 m-b-30">Proposal review 2</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf] max 5Mb
                                    </p>
                                    <input type="file" class="dropify" data-height="200" name="proposal_review2" />
                                    <br>
                                    <h4 class="header-title m-t-0 m-b-30">Laporan</h4>
                                    <p class="text-muted m-b-30 font-14">
                                        file word [doc | docx | rtf] max 50Mb
                                    </p>
                                    <input type="file" class="dropify" data-height="200" name="laporan" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->



</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/adminto/assets/plugins/multiselect/js/jquery.multi-select.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/select2/js/select2.min.js" type="text/javascript"></script>
<!-- file uploads js -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/fileuploads/js/dropify.min.js"></script>
<script>
    jQuery(document).ready(function() {
        // Select2
        $(".select2").select2();
    });

    $('.dropify').dropify({
        messages: {
            'default': 'Drag and drop a file here or click ',
            'replace': 'Drag and drop or click to replace',
            'remove': 'Remove',
            'error': 'Ooops, something wrong appended.'
        },
        error: {
            'fileSize': 'The file size is too big .'
        }
    });
</script>
