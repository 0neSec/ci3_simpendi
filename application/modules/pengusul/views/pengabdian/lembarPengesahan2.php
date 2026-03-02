<style type="text/css">
td {
    font-size: 14px;
    font-family: 'times new roman';
    vertical-align: top;
}

p {
    font-size: 12px;
    font-family: 'times new roman';
}
img {
    height:150px;
    max-width:200px;
    width: expression(this.width > 500 ? 500: true);
}
</style>

<?php 
 $ttd1 = $this->M_user->getOne($this->id)->ttd;
 $ttd_rev1 = $this->M_user->reviewer($hibah->reviewer1_id)->ttd;
 $ttd_rev2 = $this->M_user->reviewer($hibah->reviewer2_id)->ttd;
if ($ttd1 == ''){
    $ttd1 = 'assets/ttd.png';
}else {
    $ttd1 = 'upload/profil/'.$ttd1;
}
if ($ttd_rev1 == ''){
    $ttd_rev1 = 'assets/ttd.png';
}else {
    $ttd_rev1 = 'upload/profil/'.$ttd_rev1;
}
if ($ttd_rev2 == ''){
    $ttd_rev2 = 'assets/ttd.png';
}else {
    $ttd_rev2 = 'upload/profil/'.$ttd_rev2;
}
?>
<p style="text-align: center;"><strong>HALAMAN PENGESAHAN<br>LAPORAN PENGABDIAN KEPADA
        MASYARAKAT</strong><strong>&nbsp;</strong></p>
<table style="width: 679px; height: 924px;">
    <tbody>
        <tr>
            <td style="width: 236px;">1. Judul</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px; "><?= ucwords($hibah->judul); ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">2. Jenis Pengabdian</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;">Skim Program Kemitraan Masyarakat (PKM)</td>
        </tr>
        <tr>
            <td style="width: 236px;">3. Ketua Tim Pengusul</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; a. Nama Lengkap</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= ucfirst($this->M_user->ketua($hibah->user_id)->name); ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; b. NIPY</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->nipy; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; c. NIDN</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->nidn; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; d. Disiplin ilmu</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->disiplin_ilmu; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; e. Pangkat / Golongan</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->pangkat_golongan; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; f. Jabatan Fungsional</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->jabatan_fungsional; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; g. Jabatan Struktural</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->jabatan_struktural; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; h. Program Studi</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->prodi; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;"><em>&nbsp; &nbsp; i. Contact Person</em></td>
            <td style="width: 10px;"><em>:</em></td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->kontak; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">4. Jumlah Angota</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= count($anggotas); ?>&nbsp;orang</td>
        </tr>
        <?php $i = 1;
        foreach ($anggotas as $anggota) { ?>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; - Nama anggota <?= $i++; ?>&nbsp;</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= ucfirst($this->M_user->anggota($anggota->user_id)->name); ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; - Mahasiswa yang terlibat</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= ucfirst($mahasiswas); ?> orang</td>
        </tr>
        <tr>
            <td style="width: 236px;">5. Lokasi Kegiatan</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= ucwords($hibah->lokasi); ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">6. Jangka Waktu Pelaksanaan</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $hibah->waktu; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">7. Realisasi Anggaran</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;">&nbsp;Rp. <?= number_format($hibah->nominal); ?></td>
        </tr>
    </tbody>
</table>
<p style="text-align: right;">Tegal,&nbsp;&nbsp;&nbsp;&nbsp;<?= $hibah->date_laporan; ?></p>
<table style="height: 41px; width: 680px;">
    <tbody>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;"><em>Reviewer 1&nbsp;</em></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><em>Reviewer 2</em></td>
        </tr>
        <tr style="height: 39px;">
            <td style="width: 297px; height: 39px;"><img src="<?php echo base_url(); ?><?=$ttd_rev1?>" alt="image" max-width="2cm" max-height="3cm" /></td>
            <td style="width: 65px; height: 39px;">&nbsp;</td>
            <td style="width: 297px; height: 39px;"><img src="<?php echo base_url(); ?><?=$ttd_rev2?>" alt="image" max-width="2cm" max-height="3cm" /></td>
        </tr>
        <tr style="height: 25px;">
            <td style="width: 297px; height: 25px;"><u><?=$this->M_user->reviewer($hibah->reviewer1_id)->name;?></u>
            </td>
            <td style="width: 65px; height: 25px;">&nbsp;</td>
            <td style="width: 297px; height: 25px;"><u><?=$this->M_user->reviewer($hibah->reviewer2_id)->name;?></u>
            </td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 38px;">NIDN. <?=$this->M_user->reviewer($hibah->reviewer1_id)->nidn;?></td>
            <td style="width: 65px; height: 38px;">&nbsp;</td>
            <td style="width: 297px; height: 38px;">NIDN. <?=$this->M_user->reviewer($hibah->reviewer2_id)->nidn;?></td>
        </tr>
    </tbody>
</table>
<table style="height: 110px; width: 681px;">
    <tbody>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">Menyetujui</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">&nbsp;</td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">Ketua Prodi <?=$hibah->prodi;?></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Ketua Tim Pelaksana</td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">Universitas Harkat Negeri</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Penelitian</td>
        </tr>
        <tr style="height: 41px;">
            <td style="width: 297px; height: 41px;">&nbsp;</td>
            <td style="width: 65px; height: 41px;">&nbsp;</td>
            <td style="width: 297px; height: 41px;"><img src="<?php echo base_url(); ?><?=$ttd1?>" alt="image" max-width="2cm" max-height="3cm" />
            </td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;"><u><?=$this->M_pejabat->kaprodi($hibah->prodi)->nama;?></u></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><u><?=$this->M_user->ketua($hibah->user_id)->name;?></u></td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 38px;">NIDN. <?=$this->M_pejabat->kaprodi($hibah->prodi)->nipy;?></td>
            <td style="width: 65px; height: 38px;">&nbsp;</td>
            <td style="width: 297px; height: 38px;">NIDN. <?=$this->M_user->ketua($hibah->user_id)->nidn;?></td>
        </tr>
    </tbody>
</table>
<table style="height: 142px; width: 680px;">
    <tbody>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">Mengetahui,</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Mengesahkan,</td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">Wakil Direktur 1</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Ketua P3M</td>
        </tr>
        <tr style="height: 9px;">
            <td style="width: 297px; height: 9px;">Universitas Harkat Negeri</td>
            <td style="width: 65px; height: 9px;">&nbsp;</td>
            <td style="width: 297px; height: 9px;">Universitas Harkat Negeri</td>
        </tr>
        <tr style="height: 100px;">
            <td style="width: 297px; height: 100px;">&nbsp;</td>
            <td style="width: 65px; height: 100px;">&nbsp;</td>
            <td style="width: 297px; height: 100px;">&nbsp;</td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;"><u><?=$this->M_pejabat->wadir1()->nama;?></u></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><u><?=$this->M_pejabat->kap3m()->nama;?></u></td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">NIDN. <?=$this->M_pejabat->wadir1()->nipy;?></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">NIDN. <?=$this->M_pejabat->kap3m()->nipy;?></td>
        </tr>
    </tbody>
</table>
