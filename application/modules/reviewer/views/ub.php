<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <h4 class="m-t-0 header-title">Data Usulan Baru</h4>
                    <p class="text-muted font-14 m-b-30">
                        Data usulan baru pendanaan institusi.
                    </p>

                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0"
                        width="100%">
                        <thead>
                            <tr>
                                <th>Download</th>
                                <th>Kategori</th>
                                <th>Judul</th>
                                <th>Ketua</th>
                                <th>NIDN</th>
                                <th>Anggota</th>
                                <th>Prodi</th>
                                <th>Nominal</th>
                                <th>Luaran</th>
                                <th>Jenis</th>
                                <th>Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($hibahs != ''){
                                        foreach ($hibahs as $hibah) { ?>
                            <tr>
                                <td><a href="<?php echo base_url('reviewer/Review/download?file='.$hibah->proposal.'&id='.$hibah->id);?>"
                                        class="btn btn-info btn-rounded waves-effect waves-light">
                                        <i class="fa fa-file-word-o"></i></a>
                                </td>
                                <td><?=$hibah->kategori; ?></td>
                                <td><?=$hibah->judul; ?></td>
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
                                    } else if (strtolower($hibah->kategori) == 'pengabdian') {
                                        if ($hibah->jenis_pengabdian == 'pkm') {
                                            echo "Pemberdayaan Kemitraan Masyarakat";
                                        } else if ($hibah->jenis_pengabdian == 'pmp') {
                                            echo "Pemberdayaan Masyarakat Pemula";
                                        } else if ($hibah->jenis_pengabdian == 'pw') {
                                            echo "Pemberdayaan Wilayah";
                                        } else if ($hibah->jenis_pengabdian == 'pdb') {
                                            echo "Pemberdayaan Desa Binaan";
                                        } else {
                                            echo ucfirst($hibah->jenis_pengabdian);
                                        }
                                    } else {
                                        echo "-";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php $color = '';
                                            if ($hibah->reviewer1_id == $this->id){
                                                if ($hibah->nilai1 > 0){
                                                    $color = 'success';
                                                } else {
                                                    $color = 'warning';
                                                }
                                            } else if ($hibah->reviewer2_id == $this->id){
                                                if ($hibah->nilai2 > 0){
                                                    $color = 'success';
                                                } else {
                                                    $color = 'warning';
                                                }
                                            }

                                            ?>
                                    <a href="#edit-modal-<?php echo $hibah->id; ?>-1"
                                        class="btn btn-<?=$color;?> btn-rounded waves-effect waves-light"
                                        data-animation="door" data-plugin="custommodal" data-overlaySpeed="100"
                                        data-overlayColor="#36404a">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>

                                <!-- Modal set reviewer 1-->
                                <div id="edit-modal-<?php echo $hibah->id; ?>-1" class="modal-demo">
                                    <button type="button" class="close" onclick="Custombox.close();">
                                        <span>&times;</span><span class="sr-only">Close</span>
                                    </button>
                                    <h4 class="custom-modal-title">Review</h4>
                                    <div class="custom-modal-text">
                                        <form method="post" action="<?php echo base_url('reviewer/Review/penilaian');?>"
                                            data-parsley-validate novalidate enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                                value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                            <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">
                                            <?php if ($hibah->kategori == 'pengabdian') { ?>
                                                <?php if ($hibah->jenis_pengabdian == 'pkm') { ?>
                                                    <label class="col-sm-12 col-form-label text-left">
                                                        <strong>Skor Penilaian Pengabdian - Program Kemitraan Masyarakat (PKM)</strong>
                                                        <br>Setiap angka sudah memiliki deskripsi dan bobotnya.
                                                    </label>
                                                    <div class="alert alert-info py-2 mb-3">
                                                        <strong>Bagian 1: Rekam Jejak</strong><br>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">1. Kualitas dan kuantitas publikasi artikel di jurnal ilmiah</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj1" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Kurang dari 3 artikel (0)</option>
                                                                <option value="2">2 - Sebanyak 3-5 artikel (1)</option>
                                                                <option value="3">3 - Sebanyak 6-10 artikel (3)</option>
                                                                <option value="4">4 - Sebanyak > 10 artikel (6)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">2. Kualitas dan kuantitas publikasi dalam prosiding</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj2" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - kurang dari 2 artikel (0)</option>
                                                                <option value="2">2 - 2– 6 artikel (1)</option>
                                                                <option value="3">3 - 6 artikel (2)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">3. Kuantitas dan status perolehan KI</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj3" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Memiliki < 2 KI (0)</option>
                                                                <option value="2">2 - Memiliki 2 -4 KI (1)</option>
                                                                <option value="3">3 - Memiliki >4 KI (2)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="alert alert-success py-2 mb-3 mt-4">
                                                        <strong>Bagian 2: Substansi</strong><br>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            Penjelasan kondisi eksisting mitra seperti profil, potensi masyarakat dan wilayah
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="a" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak lengkap & tidak jelas (0)</option>
                                                                <option value="2">2 - Tidak lengkap tapi cukup jelas / lengkap tapi tidak jelas (2)</option>
                                                                <option value="3">3 - Lengkap & jelas (6)</option>
                                                                <option value="4">4 - Lengkap, jelas, runtut (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            2. Ketajaman analisis situasi permasalahan mitra sasaran
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="b" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Cukup jelas (2)</option>
                                                                <option value="3">3 - Jelas (6)</option>
                                                                <option value="4">4 - Sangat jelas (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            3. Rumusan masalah prioritas minimal 1 bidang permasalahan
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="c" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Cukup jelas (2)</option>
                                                                <option value="3">3 - Jelas (6)</option>
                                                                <option value="4">4 - Sangat jelas (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            4. Kesesuaian solusi dengan permasalahan mitra
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="d" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sangat sesuai (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            5. Metode dan rencana kegiatan yang ditawarkan
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="e" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sesuai & berkelanjutan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            6. Pelaksanaan pengabdian dan metode penyelesaian masalah
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="f" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak menggambarkan 5 tahapan (0)</option>
                                                                <option value="2">2 - Kurang menggambarkan 5 tahapan (2)</option>
                                                                <option value="3">3 - Menggambarkan 5 tahapan (6)</option>
                                                                <option value="4">4 - Lengkap, jelas & rasional (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            7. Partisipasi mitra sasaran
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="g" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak melibatkan mitra (0)</option>
                                                                <option value="2">2 - Kurang melibatkan (3)</option>
                                                                <option value="3">3 - Melibatkan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            8. Kesesuaian penugasan, kompetensi tim pelaksana dan mahasiswa
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="h" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sangat sesuai (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            9. Kualitas Ipteks yang ditawarkan (hasil penelitian)
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="i" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Kurang baik / tidak sesuai (0)</option>
                                                                <option value="2">2 - Cukup baik tapi kurang sesuai (3)</option>
                                                                <option value="3">3 - Baik tapi masih kurang sesuai (5)</option>
                                                                <option value="4">4 - Baik & sesuai kebutuhan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            10. Implementasi/Penerapan Teknologi dan Inovasi menggambarkan spesifikasi, ukuran, kebermanfaatan, kegunaan disertakan narasi
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="j" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - bukan dari hasil penelitian pelaksana dan tidak jelas gambaran (0)</option>
                                                                <option value="2">2 - bukan dari hasil penelitian pelaksana namun cukup jelas gambaran (1)</option>
                                                                <option value="3">3 - bukan dari hasil penelitian pelaksana namun telah sangat jelas gambaran (5)</option>
                                                                <option value="4">4 - merupakan hasil penelitian pelaksana dan jelas gambaran (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            11. Kewajaran tahapan target capaian luaran wajib dan penyelesaiannya
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="k" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak rasional / tidak jelas (0)</option>
                                                                <option value="2">2 - Kurang jelas (1)</option>
                                                                <option value="3">3 - Jelas (3)</option>
                                                                <option value="4">4 - Sangat jelas (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">12. Kesesuaian jadwal</label>
                                                        <div class="col-sm-3">
                                                            <select name="l" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">13. Rencana Anggaran Biaya</label>
                                                        <div class="col-sm-3">
                                                            <select name="m" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai / tidak rasional (0)</option>
                                                                <option value="2">2 - Beberapa belum rasional (2)</option>
                                                                <option value="3">3 - Cukup rasional & sesuai (20)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            14. Penjelasan Rencana Peningkatan level keberdayaan mitra sesuai permasalahan yang dihadapi Peningkatan level keberdayaan harus dari 2 aspek kegiatan
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="n" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai tapi tidak terkuantifikasi (1)</option>
                                                                <option value="3">3 - Sesuai & terkuantifikasi (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            15. Satu artikel ilmiah yang dipublikasikan melalui jurnal terakreditasi SINTA
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="o" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada / tidak terakreditasi (0)</option>
                                                                <option value="2">2 - Ada & terakreditasi SINTA (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">
                                                            16. Satu artikel pada media massa cetak/elektronik
                                                        </label>
                                                        <div class="col-sm-3">
                                                            <select name="p" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada / tidak sesuai (0)</option>
                                                                <option value="2">2 - Ada di media lokal (3)</option>
                                                                <option value="3">3 - Ada di media nasional (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">17. Video kegiatan</label>
                                                        <div class="col-sm-3">
                                                            <select name="q" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada / tidak sesuai (0)</option>
                                                                <option value="2">2 - Ada & sesuai ketentuan (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php } elseif ($hibah->jenis_pengabdian == 'pmp') { ?>
                                                    <label class="col-sm-12 col-form-label text-left">
                                                        <strong>Skor Penilaian Pengabdian - Pemberdayaan Masyarakat Pemula (PMP)</strong>
                                                        <br>Setiap angka sudah memiliki deskripsi dan bobotnya.
                                                    </label>
                                                    <div class="alert alert-info py-2 mb-3">
                                                        <strong>Bagian 1: Rekam Jejak</strong><br>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">1. Kualitas dan kuantitas publikasi artikel di jurnal ilmiah</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj1" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak memiliki publikasi artikel di jurnal terakreditasi SINTA (0)</option>
                                                                <option value="2">2 - Memiliki 1–3 artikel sebagai penulis pertama/corresponding (1)</option>
                                                                <option value="3">3 - Memiliki 4–6 artikel sebagai penulis pertama/corresponding (3)</option>
                                                                <option value="4">4 - Memiliki >6 artikel sebagai penulis pertama/corresponding (6)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">2. Kualitas dan kuantitas publikasi dalam prosiding</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj2" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak memiliki publikasi di prosiding (0)</option>
                                                                <option value="2">2 - Memiliki 1–3 artikel di prosiding (1)</option>
                                                                <option value="3">3 - Memiliki >3 artikel di prosiding (2)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">3. Kuantitas dan status perolehan Kekayaan Intelektual (KI)</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj3" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak memiliki KI (0)</option>
                                                                <option value="2">2 - Memiliki 1–3 KI (1)</option>
                                                                <option value="3">3 - Memiliki >3 KI (2)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="alert alert-success py-2 mb-3 mt-4">
                                                        <strong>Bagian 2: Substansi</strong><br>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">1. Penjelasan kondisi eksisting mitra (profil, potensi masyarakat, dan wilayah)</label>
                                                        <div class="col-sm-3">
                                                            <select name="a" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak lengkap & tidak jelas (0)</option>
                                                                <option value="2">2 - Tidak lengkap tapi cukup jelas / lengkap tapi tidak jelas (2)</option>
                                                                <option value="3">3 - Lengkap & jelas (6)</option>
                                                                <option value="4">4 - Lengkap, jelas, runtut (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">2. Ketajaman analisis situasi permasalahan mitra sasaran</label>
                                                        <div class="col-sm-3">
                                                            <select name="b" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Cukup jelas (2)</option>
                                                                <option value="3">3 - Jelas (6)</option>
                                                                <option value="4">4 - Sangat jelas (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">3. Rumusan masalah prioritas minimal 1 bidang permasalahan</label>
                                                        <div class="col-sm-3">
                                                            <select name="c" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Cukup jelas (2)</option>
                                                                <option value="3">3 - Jelas (6)</option>
                                                                <option value="4">4 - Sangat jelas (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">4. Kesesuaian solusi dengan permasalahan mitra</label>
                                                        <div class="col-sm-3">
                                                            <select name="d" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sangat sesuai (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">5. Metode dan rencana kegiatan yang ditawarkan</label>
                                                        <div class="col-sm-3">
                                                            <select name="e" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sesuai & berkelanjutan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">6. Pelaksanaan pengabdian dan metode penyelesaian masalah</label>
                                                        <div class="col-sm-3">
                                                            <select name="f" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak menggambarkan tahapan (0)</option>
                                                                <option value="2">2 - Kurang menggambarkan tahapan (2)</option>
                                                                <option value="3">3 - Menggambarkan tahapan (6)</option>
                                                                <option value="4">4 - Lengkap, jelas & rasional (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">7. Partisipasi mitra sasaran</label>
                                                        <div class="col-sm-3">
                                                            <select name="g" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak melibatkan mitra (0)</option>
                                                                <option value="2">2 - Kurang melibatkan (3)</option>
                                                                <option value="3">3 - Melibatkan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">8. Kesesuaian penugasan, kompetensi tim pelaksana dan mahasiswa</label>
                                                        <div class="col-sm-3">
                                                            <select name="h" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sangat sesuai (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">9. Kualitas Ipteks yang ditawarkan (hasil penelitian)</label>
                                                        <div class="col-sm-3">
                                                            <select name="i" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Kurang baik/tidak sesuai (0)</option>
                                                                <option value="2">2 - Cukup baik tapi kurang sesuai (3)</option>
                                                                <option value="3">3 - Baik tapi masih kurang sesuai (5)</option>
                                                                <option value="4">4 - Baik & sesuai kebutuhan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">10. Implementasi/Penerapan Teknologi dan Inovasi</label>
                                                        <div class="col-sm-3">
                                                            <select name="j" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas & bukan hasil penelitian (0)</option>
                                                                <option value="2">2 - Cukup jelas tapi bukan hasil penelitian / hasil penelitian tapi tidak jelas (1)</option>
                                                                <option value="3">3 - Sangat jelas tapi bukan hasil penelitian (5)</option>
                                                                <option value="4">4 - Jelas & hasil penelitian pelaksana (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">11. Kewajaran tahapan target capaian luaran wajib dan penyelesaiannya</label>
                                                        <div class="col-sm-3">
                                                            <select name="k" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak rasional / tidak jelas (0)</option>
                                                                <option value="2">2 - Kurang jelas (1)</option>
                                                                <option value="3">3 - Jelas (3)</option>
                                                                <option value="4">4 - Sangat jelas (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">12. Kesesuaian jadwal</label>
                                                        <div class="col-sm-3">
                                                            <select name="l" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">13. Rencana Anggaran Biaya</label>
                                                        <div class="col-sm-3">
                                                            <select name="m" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai / tidak rasional (0)</option>
                                                                <option value="2">2 - Beberapa belum rasional (2)</option>
                                                                <option value="3">3 - Cukup rasional & sesuai (20)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">14.Penjelasan Rencana Peningkatan level keberdayaan mitra sesuai permasalahan yang dihadapi</label>
                                                        <div class="col-sm-3">
                                                            <select name="n" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai tapi tidak terkuantifikasi (1)</option>
                                                                <option value="3">3 - Sesuai & terkuantifikasi (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">15. Satu artikel ilmiah yang dipublikasikan melalui jurnal terakreditasi SINTA</label>
                                                        <div class="col-sm-3">
                                                            <select name="o" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada / tidak terakreditasi (0)</option>
                                                                <option value="2">2 - Ada & terakreditasi SINTA (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">16. Satu artikel pada media massa cetak/elektronik</label>
                                                        <div class="col-sm-3">
                                                            <select name="p" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada / tidak sesuai (0)</option>
                                                                <option value="2">2 - Ada di media lokal (3)</option>
                                                                <option value="3">3 - Ada di media nasional (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">17. Video kegiatan</label>
                                                        <div class="col-sm-3">
                                                            <select name="q" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada / tidak sesuai (0)</option>
                                                                <option value="2">2 - Ada & sesuai ketentuan (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                <?php } elseif ($hibah->jenis_pengabdian == 'pw') { ?>
                                                    <label class="col-sm-12 col-form-label text-left">
                                                    <strong>Skor Penilaian Pengabdian - PEMBERDAYAAN WILAYAH (PW)</strong><br>
                                                    Setiap angka sudah memiliki deskripsi dan bobotnya.
                                                </label>

                                                <div class="alert alert-info py-2 mb-3"><strong>Bagian 1: Rekam Jejak</strong></div>
                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">1. Kualitas dan kuantitas publikasi artikel di jurnal ilmiah</label>
                                                    <div class="col-sm-3">
                                                        <select name="rj1" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - < 6 artikel (0)</option>
                                                            <option value="2">2 - 6–10 artikel (1)</option>
                                                            <option value="3">3 - 11–16 artikel (3)</option>
                                                            <option value="4">4 - >16 artikel (6)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">2. Kualitas dan kuantitas publikasi dalam prosiding</label>
                                                    <div class="col-sm-3">
                                                        <select name="rj2" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - < 4 artikel (0)</option>
                                                            <option value="2">2 - 4–8 artikel (1)</option>
                                                            <option value="3">3 - >8 artikel (2)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">3. Kuantitas dan status perolehan KI</label>
                                                    <div class="col-sm-3">
                                                        <select name="rj3" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - < 3 KI (0)</option>
                                                            <option value="2">2 - 3–5 KI (1)</option>
                                                            <option value="3">3 - >5 KI (2)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="alert alert-success py-2 mb-3 mt-4"><strong>Bagian 2: Substansi</strong></div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">1. Penjelasan kondisi eksisting mitra seperti profil, potensi masyarakat dan wilayah</label>
                                                    <div class="col-sm-3">
                                                        <select name="a" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak lengkap & tidak jelas (0)</option>
                                                            <option value="2">2 - Tidak lengkap tapi cukup jelas / lengkap tapi tidak jelas (2)</option>
                                                            <option value="3">3 - Lengkap & jelas (6)</option>
                                                            <option value="4">4 - Lengkap, jelas, runtut (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">2. Ketajaman analisis situasi permasalahan mitra sasaran pertama</label>
                                                    <div class="col-sm-3">
                                                        <select name="b" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak jelas (0)</option>
                                                            <option value="2">2 - Cukup jelas (2)</option>
                                                            <option value="3">3 - Jelas (6)</option>
                                                            <option value="4">4 - Sangat jelas (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">3. Ketajaman analisis situasi permasalahan mitra sasaran kedua</label>
                                                    <div class="col-sm-3">
                                                        <select name="c" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak jelas (0)</option>
                                                            <option value="2">2 - Cukup jelas (2)</option>
                                                            <option value="3">3 - Jelas (6)</option>
                                                            <option value="4">4 - Sangat jelas (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">4. Rumusan masalah prioritas minimal 2 aspek permasalahan mitra sasaran/Kelompok masyarakat ke-1 yang berbeda setiap tahunnya </label>
                                                    <div class="col-sm-3">
                                                        <select name="d" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak jelas / satu bidang (0)</option>
                                                            <option value="2">2 - Dua bidang cukup jelas tanpa perbedaan tahunan (2)</option>
                                                            <option value="3">3 - Dua bidang jelas tapi kurang berbeda tiap tahun (6)</option>
                                                            <option value="4">4 - Dua bidang jelas & berbeda tiap tahun (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">5. Rumusan masalah prioritas minimal 2 aspek permasalahan mitra sasaran/Kelompok masyarakat ke-2 yang berbeda setiap tahunnya</label>
                                                    <div class="col-sm-3">
                                                        <select name="e" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak jelas / satu bidang (0)</option>
                                                            <option value="2">2 - Dua bidang cukup jelas tanpa perbedaan tahunan (2)</option>
                                                            <option value="3">3 - Dua bidang jelas tapi kurang berbeda tiap tahun (6)</option>
                                                            <option value="4">4 - Dua bidang jelas & berbeda tiap tahun (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">6. Kesesuaian solusi dengan permasalahan mitra</label>
                                                    <div class="col-sm-3">
                                                        <select name="f" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai (0)</option>
                                                            <option value="2">2 - Kurang sesuai (2)</option>
                                                            <option value="3">3 - Sesuai (6)</option>
                                                            <option value="4">4 - Sangat sesuai (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">7. Metode dan rencana kegiatan yang ditawarkan</label>
                                                    <div class="col-sm-3">
                                                        <select name="g" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai (0)</option>
                                                            <option value="2">2 - Kurang sesuai (2)</option>
                                                            <option value="3">3 - Sesuai (6)</option>
                                                            <option value="4">4 - Sesuai & berkelanjutan (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">8. Pelaksanaan pengabdian dan metode penyelesaian masalah</label>
                                                    <div class="col-sm-3">
                                                        <select name="h" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak menggambarkan tahapan (0)</option>
                                                            <option value="2">2 - Kurang menggambarkan tahapan (2)</option>
                                                            <option value="3">3 - Menggambarkan tahapan (6)</option>
                                                            <option value="4">4 - Jelas & rasional (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">9. Partisipasi mitra sasaran</label>
                                                    <div class="col-sm-3">
                                                        <select name="i" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak melibatkan (0)</option>
                                                            <option value="2">2 - Kurang melibatkan (1)</option>
                                                            <option value="3">3 - Melibatkan partisipasi (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">10. Kesesuaian penugasan, kompetensi tim pelaksana dan mahasiswa</label>
                                                    <div class="col-sm-3">
                                                        <select name="j" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai (0)</option>
                                                            <option value="2">2 - Kurang sesuai (1)</option>
                                                            <option value="3">3 - Sesuai (3)</option>
                                                            <option value="4">4 - Sangat sesuai (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">11. Kualitas Ipteks yang ditawarkan (hasil penelitian)</label>
                                                    <div class="col-sm-3">
                                                        <select name="k" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Kurang baik / tidak sesuai (0)</option>
                                                            <option value="2">2 - Cukup baik namun kurang sesuai (2)</option>
                                                            <option value="3">3 - Baik tapi kurang sesuai (5)</option>
                                                            <option value="4">4 - Baik & sesuai kebutuhan mitra (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">12. Implementasi/Penerapan Teknologi dan Inovasi menggambarkan spesifikasi, ukuran, kebermanfaatan, kegunaan disertakan narasi</label>
                                                    <div class="col-sm-3">
                                                        <select name="l" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak jelas & bukan hasil penelitian (0)</option>
                                                            <option value="2">2 - Cukup jelas tapi bukan hasil penelitian / hasil penelitian tapi tidak jelas (1)</option>
                                                            <option value="3">3 - Sangat jelas tapi bukan hasil penelitian (5)</option>
                                                            <option value="4">4 - Jelas & hasil penelitian pelaksana (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">13. Kewajaran tahapan target capaian luaran wajib dan penyelesaiannya</label>
                                                    <div class="col-sm-3">
                                                        <select name="m" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak rasional / tidak jelas (0)</option>
                                                            <option value="2">2 - Kurang jelas (1)</option>
                                                            <option value="3">3 - Jelas (2)</option>
                                                            <option value="4">4 - Sangat jelas (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">14. Kesesuaian jadwal</label>
                                                    <div class="col-sm-3">
                                                        <select name="n" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai (0)</option>
                                                            <option value="2">2 - Sesuai tahapan & waktu (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">15. Rencana Anggaran Biaya</label>
                                                    <div class="col-sm-3">
                                                        <select name="o" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai / tidak rasional (0)</option>
                                                            <option value="2">2 - Beberapa belum rasional (2)</option>
                                                            <option value="3">3 - Cukup rasional & sesuai (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">16. Kontribusi dana dari mitra pemerintah</label>
                                                    <div class="col-sm-3">
                                                        <select name="p" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak ada / < Rp100 juta (0)</option>
                                                            <option value="2">2 - In kind / gabungan < Rp100 juta (3)</option>
                                                            <option value="3">3 - Rp100 juta in cash/tahun (5)</option>
                                                            <option value="4">4 - > Rp100 juta in cash/tahun (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">17. Penjelasan kesesuaian dua bidang kewilayahan yang sesuai RPJMD</label>
                                                    <div class="col-sm-3">
                                                        <select name="q" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak terjabarkan (0)</option>
                                                            <option value="2">2 - Satu bidang dijabarkan (1)</option>
                                                            <option value="3">3 - Dua bidang dijabarkan tapi belum dikaitkan (2)</option>
                                                            <option value="4">4 - Dua bidang dijabarkan & dikaitkan dengan kegiatan (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">18. Penjelasan Rencana Peningkatan level keberdayaan mitra pertama sesuai permasalahan yang dihadapi</label>
                                                    <div class="col-sm-3">
                                                        <select name="r" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai / tidak ada dua aspek (0)</option>
                                                            <option value="2">2 - Sesuai tapi tidak terkuantifikasi (3)</option>
                                                            <option value="3">3 - Terkuantifikasi tapi belum meningkat tiap tahun (5)</option>
                                                            <option value="4">4 - Sesuai, terkuantifikasi & meningkat tiap tahun (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">19. Penjelasan Rencana Peningkatan level keberdayaan mitra kedua sesuai permasalahan yang dihadapi</label>
                                                    <div class="col-sm-3">
                                                        <select name="s" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai / tidak ada dua aspek (0)</option>
                                                            <option value="2">2 - Sesuai tapi tidak terkuantifikasi (3)</option>
                                                            <option value="3">3 - Terkuantifikasi tapi belum meningkat tiap tahun (5)</option>
                                                            <option value="4">4 - Sesuai, terkuantifikasi & meningkat tiap tahun (10)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">20. Satu artikel ilmiah yang dipublikasikan melalui jurnal terakreditasi SINTA pada tahun pertama</label>
                                                    <div class="col-sm-3">
                                                        <select name="t" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak ada / tidak terakreditasi (0)</option>
                                                            <option value="2">2 - Ada & terakreditasi SINTA (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">21. Satu artikel ilmiah yang dipublikasikan melalui jurnal terakreditasi SINTA atau Satu artikel jurnal bereputasi internasional(pada tahun ke 2 dan 3)</label>
                                                    <div class="col-sm-3">
                                                        <select name="u" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak ada / tidak sesuai ketentuan (0)</option>
                                                            <option value="2">2 - Ada & sesuai ketentuan (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">22. Satu artikel pada media massa cetak/elektronik</label>
                                                    <div class="col-sm-3">
                                                        <select name="v" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak ada / tidak sesuai (0)</option>
                                                            <option value="2">2 - Media lokal (2)</option>
                                                            <option value="3">3 - Media nasional (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">23. Kekayaan Intelektual (KI) pada tahun ke-3</label>
                                                    <div class="col-sm-3">
                                                        <select name="w" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak sesuai ketentuan (0)</option>
                                                            <option value="2">2 - Sesuai ketentuan (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-9 col-form-label text-left">24. Video kegiatan</label>
                                                    <div class="col-sm-3">
                                                        <select name="x" class="form-control" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">1 - Tidak ada / tidak sesuai (0)</option>
                                                            <option value="2">2 - Ada & sesuai ketentuan (5)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <?php } elseif ($hibah->jenis_pengabdian == 'pdb') { ?>
                                                    <label class="col-sm-12 col-form-label text-left">
                                                        <strong>Skor Penilaian Pengabdian - PEMBERDAYAAN DESA BINAAN (PDB)</strong><br>
                                                        Setiap angka sudah memiliki deskripsi dan bobotnya.
                                                    </label>

                                                    <div class="alert alert-info py-2 mb-3"><strong>Bagian 1: Rekam Jejak</strong></div>

                                                    <!-- 1 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">1. Kualitas dan kuantitas publikasi artikel di jurnal ilmiah</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj1" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - &lt;6 artikel (0)</option>
                                                                <option value="2">2 - 6–10 artikel (1)</option>
                                                                <option value="3">3 - 11–16 artikel (3)</option>
                                                                <option value="4">4 - &gt;16 artikel (6)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 2 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">2. Kualitas dan kuantitas publikasi dalam prosiding</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj2" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - &lt;4 artikel (0)</option>
                                                                <option value="2">2 - 4–8 artikel (1)</option>
                                                                <option value="3">3 - &gt;8 artikel (2)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 3 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">3. Kuantitas dan status perolehan Kekayaan Intelektual (KI)</label>
                                                        <div class="col-sm-3">
                                                            <select name="rj3" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - &lt;3 KI (0)</option>
                                                                <option value="2">2 - 3–5 KI (1)</option>
                                                                <option value="3">3 - &gt;5 KI (2)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="alert alert-success py-2 mb-3 mt-4"><strong>Bagian 2: Substansi</strong></div>

                                                    <!-- 1 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">1. Penjelasan kondisi eksisting mitra seperti profil, potensi masyarakat dan wilayah</label>
                                                        <div class="col-sm-3">
                                                            <select name="a" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak lengkap & tidak jelas (0)</option>
                                                                <option value="2">2 - Tidak lengkap tapi cukup jelas / lengkap tapi tidak jelas (2)</option>
                                                                <option value="3">3 - Lengkap & jelas (6)</option>
                                                                <option value="4">4 - Lengkap, jelas, runtut (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 2 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">2. Ketajaman analisis situasi permasalahan mitra sasaran pertama</label>
                                                        <div class="col-sm-3">
                                                            <select name="b" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Cukup jelas (2)</option>
                                                                <option value="3">3 - Jelas (6)</option>
                                                                <option value="4">4 - Sangat jelas (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 3 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">3. Ketajaman analisis situasi permasalahan mitra sasaran kedua</label>
                                                        <div class="col-sm-3">
                                                            <select name="c" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Cukup jelas (2)</option>
                                                                <option value="3">3 - Jelas (6)</option>
                                                                <option value="4">4 - Sangat jelas (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 4 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">4. Rumusan masalah prioritas mitra pertama (min 2 aspek, berbeda tiap tahun)</label>
                                                        <div class="col-sm-3">
                                                            <select name="d" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas / satu bidang (0)</option>
                                                                <option value="2">2 - Dua bidang cukup jelas tapi tidak berbeda tiap tahun (2)</option>
                                                                <option value="3">3 - Dua bidang jelas tapi kurang berbeda tiap tahun (6)</option>
                                                                <option value="4">4 - Dua bidang jelas & berbeda tiap tahun (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 5 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">5. Rumusan masalah prioritas mitra kedua (min 2 aspek, berbeda tiap tahun)</label>
                                                        <div class="col-sm-3">
                                                            <select name="e" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas / satu bidang (0)</option>
                                                                <option value="2">2 - Dua bidang cukup jelas tapi tidak berbeda tiap tahun (2)</option>
                                                                <option value="3">3 - Dua bidang jelas tapi kurang berbeda tiap tahun (6)</option>
                                                                <option value="4">4 - Dua bidang jelas & berbeda tiap tahun (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 6 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">6. Kesesuaian solusi dengan permasalahan mitra</label>
                                                        <div class="col-sm-3">
                                                            <select name="f" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sangat sesuai (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 7 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">7. Metode dan rencana kegiatan yang ditawarkan</label>
                                                        <div class="col-sm-3">
                                                            <select name="g" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (2)</option>
                                                                <option value="3">3 - Sesuai (6)</option>
                                                                <option value="4">4 - Sesuai & berkelanjutan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 8 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">8. Pelaksanaan pengabdian dan tahapan penyelesaian masalah</label>
                                                        <div class="col-sm-3">
                                                            <select name="h" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak menggambarkan 5 tahapan (0)</option>
                                                                <option value="2">2 - Kurang menggambarkan 5 tahapan (2)</option>
                                                                <option value="3">3 - Menggambarkan 5 tahapan (6)</option>
                                                                <option value="4">4 - Jelas & rasional (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 9 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">9. Partisipasi mitra sasaran</label>
                                                        <div class="col-sm-3">
                                                            <select name="i" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak melibatkan (0)</option>
                                                                <option value="2">2 - Kurang melibatkan (2)</option>
                                                                <option value="3">3 - Melibatkan partisipasi (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 10 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">10. Kesesuaian penugasan, kompetensi tim pelaksana dan mahasiswa</label>
                                                        <div class="col-sm-3">
                                                            <select name="j" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Kurang sesuai (1)</option>
                                                                <option value="3">3 - Sesuai (3)</option>
                                                                <option value="4">4 - Sangat sesuai (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 11 -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">11. Kualitas Ipteks yang ditawarkan</label>
                                                        <div class="col-sm-3">
                                                            <select name="k" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak relevan (0)</option>
                                                                <option value="2">2 - Cukup relevan (2)</option>
                                                                <option value="3">3 - Baik (6)</option>
                                                                <option value="4">4 - Sangat relevan (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- 12–23 (kelanjutan poin luaran, artikel, KI, video, dokumentasi) sama struktur dan skor seperti PW -->
                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">12. Implementasi/Penerapan Teknologi dan Inovasi</label>
                                                        <div class="col-sm-3">
                                                            <select name="l" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas & bukan hasil penelitian (0)</option>
                                                                <option value="2">2 - Cukup jelas tapi bukan hasil penelitian (1)</option>
                                                                <option value="3">3 - Jelas tapi tidak lengkap (5)</option>
                                                                <option value="4">4 - Jelas & hasil penelitian pelaksana (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">13. Kewajaran target capaian luaran wajib</label>
                                                        <div class="col-sm-3">
                                                            <select name="m" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak jelas (0)</option>
                                                                <option value="2">2 - Kurang jelas (1)</option>
                                                                <option value="3">3 - Jelas (3)</option>
                                                                <option value="4">4 - Sangat jelas (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">14. Kesesuaian jadwal</label>
                                                        <div class="col-sm-3">
                                                            <select name="n" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai tahapan & waktu (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">15. Rencana Anggaran Biaya</label>
                                                        <div class="col-sm-3">
                                                            <select name="o" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak rasional (0)</option>
                                                                <option value="2">2 - Kurang rasional (2)</option>
                                                                <option value="3">3 - Rasional (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">16. Kontribusi dana mitra</label>
                                                        <div class="col-sm-3">
                                                            <select name="p" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada (0)</option>
                                                                <option value="2">2 - Ada in kind &lt; Rp100 juta (3)</option>
                                                                <option value="3">3 - Rp100 juta in cash (5)</option>
                                                                <option value="4">4 - &gt; Rp100 juta (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">17. Kesesuaian bidang kewilayahan dengan RPJMD</label>
                                                        <div class="col-sm-3">
                                                            <select name="q" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak dijelaskan (0)</option>
                                                                <option value="2">2 - Satu bidang dijelaskan (1)</option>
                                                                <option value="3">3 - Dua bidang dijelaskan tapi belum dikaitkan (2)</option>
                                                                <option value="4">4 - Dua bidang dijelaskan & dikaitkan (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">18. Rencana peningkatan level keberdayaan mitra pertama</label>
                                                        <div class="col-sm-3">
                                                            <select name="r" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai tapi tidak terkuantifikasi (3)</option>
                                                                <option value="3">3 - Terkuantifikasi tapi belum meningkat tiap tahun (5)</option>
                                                                <option value="4">4 - Sesuai, terkuantifikasi & meningkat tiap tahun (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">19. Rencana peningkatan level keberdayaan mitra kedua</label>
                                                        <div class="col-sm-3">
                                                            <select name="s" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak sesuai (0)</option>
                                                                <option value="2">2 - Sesuai tapi tidak terkuantifikasi (3)</option>
                                                                <option value="3">3 - Terkuantifikasi tapi belum meningkat tiap tahun (5)</option>
                                                                <option value="4">4 - Sesuai, terkuantifikasi & meningkat tiap tahun (10)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">20. Artikel ilmiah SINTA tahun pertama</label>
                                                        <div class="col-sm-3">
                                                            <select name="t" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada (0)</option>
                                                                <option value="2">2 - Ada & SINTA (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">21. Artikel ilmiah SINTA/internasional tahun ke-2 & ke-3</label>
                                                        <div class="col-sm-3">
                                                            <select name="u" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada (0)</option>
                                                                <option value="2">2 - Ada & sesuai (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">22. Artikel media massa cetak/elektronik</label>
                                                        <div class="col-sm-3">
                                                            <select name="v" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada (0)</option>
                                                                <option value="2">2 - Media lokal (2)</option>
                                                                <option value="3">3 - Media nasional (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">23. Video kegiatan</label>
                                                        <div class="col-sm-3">
                                                            <select name="w" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak ada (0)</option>
                                                                <option value="2">2 - Ada & sesuai ketentuan (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-9 col-form-label text-left">24. Dokumentasi pendukung kegiatan (foto/laporan)</label>
                                                        <div class="col-sm-3">
                                                            <select name="x" class="form-control" required>
                                                                <option value="">-- Pilih --</option>
                                                                <option value="1">1 - Tidak lengkap (0)</option>
                                                                <option value="2">2 - Ada sebagian (2)</option>
                                                                <option value="3">3 - Lengkap sesuai ketentuan (5)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                <?php } else { ?>
                                                    <div class="alert alert-warning py-2 mb-3">
                                                        Jenis pengabdian belum ditentukan atau belum memiliki format penilaian.
                                                    </div>
                                                <?php } ?>
                                            <?php } else if ($hibah->kategori == 'penelitian') { ?>
                                                <label class="col-sm-12 col-form-label text-left"><strong>Skor : 1 - 4</strong>
                                                    <br>(1 = kurang, 2 = cukup, 3 = baik, 4 = sangat baik)
                                                </label>

                                                <?php if ($hibah->jenis_penilaian == 'dasar_pdp') { ?>
                                                    <div class="alert alert-dark py-2 mb-3">
                                                        <strong>Jenis Penilaian:</strong> Penelitian Dosen Pemula
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Rekam jejak yang relevan :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">a. Publikasi, kekayaan intelektual, buku ketua pengusul yang disitasi pada proposal</label>
                                                        <div class="col-sm-3 text-center">3%</div>
                                                        <div class="col-sm-3"><input type="number" name="a" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">b. Relevansi kepakaran pengusul dengan tema proposal (kata kunci)</label>
                                                        <div class="col-sm-3 text-center">3%</div>
                                                        <div class="col-sm-3"><input type="number" name="b" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">c. Jumlah kolaborator publikasi jurnal bereputasi internasional</label>
                                                        <div class="col-sm-3 text-center">2%</div>
                                                        <div class="col-sm-3"><input type="number" name="c" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Urgensi Penelitian :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">d. Ketajaman perumusan masalah</label>
                                                        <div class="col-sm-3 text-center">15%</div>
                                                        <div class="col-sm-3"><input type="number" name="d" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">e. Inovasi pendekatan pemecahan masalah</label>
                                                        <div class="col-sm-3 text-center">15%</div>
                                                        <div class="col-sm-3"><input type="number" name="e" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">f. State of the art dan kebaruan</label>
                                                        <div class="col-sm-3 text-center">12%</div>
                                                        <div class="col-sm-3"><input type="number" name="f" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">g. akurasi peta jalan (roadmap) penelitian</label>
                                                        <div class="col-sm-3 text-center">15%</div>
                                                        <div class="col-sm-3"><input type="number" name="g" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Metode Penelitian :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">h. Akurasi metode penelitian</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="h" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">i. Kejelasan pembagian tugas tim peneliti</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="i" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">j. Kesesuaian metode dengan waktu, luaran dan fasilitas</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="j" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">k. Kredibilitas mitra dan bentuk dukungan</label>
                                                        <div class="col-sm-3 text-center">0%</div>
                                                        <div class="col-sm-3"><input type="number" name="k" min="0" max="4" class="form-control" disabled></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Referensi :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">l. Kebaruan referensi</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="l" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">m. Relevansi dan kualitas referensi</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="m" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                <?php } else if ($hibah->jenis_penilaian == 'dasar_lain') { ?>
                                                    <div class="alert alert-dark py-2 mb-3">
                                                        <strong>Jenis Penilaian:</strong> Penelitian Fundamental
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Rekam jejak yang relevan :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">a. Publikasi, kekayaan intelektual, buku ketua pengusul yang disitasi pada proposal</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="a" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">b. Relevansi kepakaran pengusul dengan tema proposal (kata kunci)</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="b" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">c. Jumlah kolaborator publikasi jurnal bereputasi internasional</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="c" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Urgensi Penelitian :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">d. Ketajaman perumusan masalah</label>
                                                        <div class="col-sm-3 text-center">15%</div>
                                                        <div class="col-sm-3"><input type="number" name="d" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">e. Inovasi pendekatan pemecahan masalah</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="e" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">f. State of the art dan kebaruan</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="f" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">g. akurasi peta jalan (roadmap) penelitian</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="g" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Metode Penelitian :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">h. Akurasi metode penelitian</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="h" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">i. Kejelasan pembagian tugas tim peneliti</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="i" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">j. Kesesuaian metode dengan waktu, luaran dan fasilitas</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="j" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">k. Kredibilitas mitra dan bentuk dukungan</label>
                                                        <div class="col-sm-3 text-center">0%</div>
                                                        <div class="col-sm-3"><input type="number" name="k" min="0" max="4" class="form-control" disabled></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Referensi :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">l. Kebaruan referensi</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="l" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">m. Relevansi dan kualitas referensi</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="m" min="0" max="4" required class="form-control"></div>
                                                    </div>

                                                <?php } else if ($hibah->jenis_penilaian == 'terapan') { ?>
                                                    <div class="alert alert-dark py-2 mb-3">
                                                        <strong>Jenis Penilaian:</strong> Penelitian Terapan
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Rekam jejak yang relevan :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">a. Publikasi, kekayaan intelektual, buku ketua pengusul yang disitasi pada proposal</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="a" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">b. Relevansi kepakaran pengusul dengan tema proposal (kata kunci)</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="b" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">c. Jumlah kolaborator publikasi jurnal bereputasi internasional</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="c" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Urgensi Penelitian :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">d. Ketajaman perumusan masalah</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="d" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">e. Inovasi pendekatan pemecahan masalah</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="e" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">f. State of the art dan kebaruan</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="f" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">g. akurasi peta jalan (roadmap) penelitian</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="g" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Metode Penelitian :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">h. Akurasi metode penelitian</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="h" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">i. Kejelasan pembagian tugas tim peneliti</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="i" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">j. Kesesuaian metode dengan waktu, luaran dan fasilitas</label>
                                                        <div class="col-sm-3 text-center">10%</div>
                                                        <div class="col-sm-3"><input type="number" name="j" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">k. Kredibilitas mitra dan bentuk dukungan</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="k" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center mt-3">
                                                        <label class="col-sm-6 col-form-label text-left"><strong>Referensi :</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Bobot</strong></label>
                                                        <label class="col-sm-3 col-form-label text-center"><strong>Skor</strong></label>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">l. Kebaruan referensi</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="l" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                    <div class="form-group row align-items-center">
                                                        <label class="col-sm-6 col-form-label text-left">m. Relevansi dan kualitas referensi</label>
                                                        <div class="col-sm-3 text-center">5%</div>
                                                        <div class="col-sm-3"><input type="number" name="m" min="0" max="4" required class="form-control"></div>
                                                    </div>
                                                <?php } ?>
                                            <?php } ?>
                                            <label for="comment"
                                                class="col-sm-12 col-form-label text-left"><strong>Comment</strong></label>
                                            <div class="form-group row">
                                                <textarea class="col-sm-12 float-left" name="comment"
                                                    rows="6"></textarea>
                                                <div class="col-12 text-left">
                                                    <br>
                                                    <h4 class="header-title ">Proposal hasil review [file word [doc |
                                                        docx | rtf] [max 5Mb]</h4>
                                                    <input type="file" data-height="100" name="proposal" />
                                                </div>
                                            </div>

                                            <div class="form-group text-right m-b-0">
                                                <button class="btn btn-primary btn-rounded waves-effect waves-light"
                                                    type="submit">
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

                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0"
                        width="100%">
                        <thead>
                            <tr>
                                <th>Download</th>
                                <th>Kategori</th>
                                <th>Judul</th>
                                <th>Ketua</th>
                                <th>NIDN</th>
                                <th>Anggota</th>
                                <th>Prodi</th>
                                <th>Nominal</th>
                                <th>Luaran</th>
                                <th>Review</th>
                            </tr>
                        </thead>


                        <tbody>
                            <?php if ($perbaikan != ''){
                                        foreach ($perbaikan as $hibah) { 
                                            if ($hibah->reviewer1_id == $this->id) {
                                                if($hibah->acc_reviewer1 == ''){
                                                    $btn_perbaikan = 'btn-warning';
                                                }else{
                                                    $btn_perbaikan = 'btn-warning ';
                                                }
                                            } else if ($hibah->reviewer2_id == $this->id) {
                                                if($hibah->acc_reviewer2 == ''){
                                                    $btn_perbaikan = 'btn-warning';
                                                }else{
                                                    $btn_perbaikan = 'btn-warning ';
                                                }
                                            }
                                            ?>
                            <tr>
                                <td>
                                    <a href="<?php echo base_url('reviewer/Review/download?file='.$hibah->proposal.'&id='.$hibah->id);?>"
                                        class="btn btn-info btn-rounded waves-effect waves-light">
                                        <i class="fa fa-file-word-o"></i></a>
                                </td>
                                <td><?=$hibah->kategori; ?></td>
                                <td><?=$hibah->judul; ?></td>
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
                                    <?php $r = true; if ($hibah->reviewer1_id == $this->id){$r = true;}else{$r = false;}
                                    if ($hibah->status_p != 5){
                                        if ($r == true){ if (($hibah->acc_reviewer1 == '') || ($hibah->acc_reviewer1 == 3)){?>
                                    <a href="#edit-modal-<?php echo $hibah->id; ?>-1"
                                        class="btn <?=$btn_perbaikan?> btn-rounded waves-effect waves-light"
                                        data-animation="door" data-plugin="custommodal" data-overlaySpeed="100"
                                        data-overlayColor="#36404a">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <?php } } else { if (($hibah->acc_reviewer2 == '') || ($hibah->acc_reviewer2 == 3)){ ?>
                                    <a href="#edit-modal-<?php echo $hibah->id; ?>-1"
                                        class="btn <?=$btn_perbaikan?> btn-rounded waves-effect waves-light"
                                        data-animation="door" data-plugin="custommodal" data-overlaySpeed="100"
                                        data-overlayColor="#36404a"> 
                                        <i class="fa fa-edit"></i>
                                    </a>    
                                    <?php } } } else {?>
                                    <a href="#" class="btn btn-success btn-rounded waves-effect waves-light">ACC</a>
                                    <?php } ?>
                                </td>

                                <!-- Modal set reviewer 1-->
                                <div id="edit-modal-<?php echo $hibah->id; ?>-1" class="modal-demo">
                                    <button type="button" class="close" onclick="Custombox.close();">
                                        <span>&times;</span><span class="sr-only">Close</span>
                                    </button>
                                    <h4 class="custom-modal-title">Review</h4>
                                    <div class="custom-modal-text">
                                        <form method="post" action="<?php echo base_url('reviewer/Review/perbaikan');?>"
                                            data-parsley-validate novalidate enctype="multipart/form-data">
                                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>"
                                                value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                            <input type="hidden" name="id" value="<?php echo $hibah->id; ?>">
                                            <input type="hidden" name="status_p"
                                                value="<?php echo $hibah->status_p; ?>">
                                            <label for="com"><strong>Comment Sebelumnya</strong></label>
                                            <div class="card-box">
                                                <?= $hibah->comment;?>
                                            </div>

                                            <label for="comment"
                                                class="col-sm-12 col-form-label text-left"><strong>Comment</strong></label>
                                            <div class="form-group row">
                                                <textarea class="col-sm-12 float-left" name="comment"
                                                    rows="6"></textarea>
                                            </div>
                                            <div class="form-group row">
                                                <label for="comment"
                                                    class="col-sm-2 col-form-label text-left"><strong>status</strong></label>
                                                <select name="status" id="" class="form-control col-sm-10">
                                                    <option value="0">Revisi ulang</option>
                                                    <option value="1">ACC</option>
                                                </select>
                                            </div>

                                            <div class="form-group text-right m-b-0">
                                                <button class="btn btn-primary btn-rounded waves-effect waves-light"
                                                    type="submit">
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