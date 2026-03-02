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
<p style="text-align: center;"><strong>HALAMAN PENGESAHAN<br>LAPORAN PENELITIAN</strong><strong>&nbsp;</strong></p>
<table style="width: 679px; height: 924px;">
    <tbody>
        <tr>
            <td style="width: 236px;"><strong>1. Judul</strong></td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px; "><?= ucwords($hibah->judul); ?></td>
        </tr>
        <tr>
            <td style="width: 236px;"><strong>2. Ketua Peneliti</strong></td>
            <td style="width: 10px;"></td>
            <td style="width: 443px;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; a. Nama Lengkap</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->name; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; b. NIDN</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->nidn; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; c. NIPY</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->nipy; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; d. Jabatan Fungsional</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->jabatan_fungsional; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; e. Program Studi</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->prodi; ?></td>
        </tr>
        <!-- <tr>
<td style="width: 236px;">&nbsp; &nbsp; e. Nomor HP</td>
<td style="width: 10px;">:</td>
<td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->kontak; ?></td>
</tr> -->
        <tr>
            <td style="width: 236px;"><em>&nbsp; &nbsp; f. Alamat e-mail</em></td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->ketua($hibah->user_id)->email; ?></td>
        </tr>
        <tr>
            <td style="width: 236px;"><strong>3. Jumlah Anggota</strong></td>
            <td style="width: 10px;">:</td>
            <?php $m1 = ($hibah->mahasiswa1 != '') ? 1 : 0; ?>
            <?php $m2 = ($hibah->mahasiswa2 != '') ? 1 : 0; ?>
            <?php $d = count((array)$anggotas);
            $angg = $m1 + $m2 + $d; ?>
            <td style="width: 443px;"><?= $angg; ?></td>
        </tr>
        <?php $i = 1;
        foreach ($anggotas as $anggota) { ?>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; Nama Anggota <?= $i++; ?>&nbsp;</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $this->M_user->anggota($anggota->user_id)->name; ?></td>
        </tr>
        <?php } ?>
        <?php if ($hibah->mahasiswa1 != '') { ?>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; Nama Mahasiswa 1</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $hibah->mahasiswa1; ?></td>
        </tr>
        <?php } ?>
        <?php if ($hibah->mahasiswa2 != '') { ?>
        <tr>
            <td style="width: 236px;">&nbsp; &nbsp; Nama Mahasiswa 2</td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;"><?= $hibah->mahasiswa2; ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td style="width: 236px;"><strong>Biaya Penelitian</strong></td>
            <td style="width: 10px;">:</td>
            <td style="width: 443px;">&nbsp;Rp. <?= number_format($hibah->nominal); ?></td>
        </tr>
    </tbody>
</table>
<p style="text-align: right;">Tegal,&nbsp;&nbsp;&nbsp;&nbsp;<?= $hibah->date_laporan; ?></p>
<?php if ($hibah->jenis_penilaian == 'dasar_pdp') { 
?>
<table style="height: 41px; width: 680px;">
    <tbody>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;"><em>Reviewer</em></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><em>Ketua Tim Pelaksana</em></td>
        </tr>
        <tr style="height: 39px;">
            <td style="width: 297px; height: 39px;">
                <img src="<?= base_url().$ttd_rev1 ?>" alt="ttd_reviewer" max-width="2cm" height="3cm">
            </td>
            <td style="width: 65px; height: 39px;">&nbsp;</td>
            <td style="width: 297px; height: 39px;">
                <img src="<?= base_url().$ttd1 ?>" alt="ttd_ketua" max-width="2cm" height="3cm">
            </td>
        </tr>
        <tr style="height: 25px;">
            <td style="width: 297px; height: 25px;"><u><?= $this->M_user->reviewer($hibah->reviewer1_id)->name; ?></u></td>
            <td style="width: 65px; height: 25px;">&nbsp;</td>
            <td style="width: 297px; height: 25px;"><u><?= $this->M_user->ketua($hibah->user_id)->name; ?></u></td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 38px;">NIDN. <?= $this->M_user->reviewer($hibah->reviewer1_id)->nidn; ?></td>
            <td style="width: 65px; height: 38px;">&nbsp;</td>
            <td style="width: 297px; height: 38px;">NIDN. <?= $this->M_user->ketua($hibah->user_id)->nidn; ?></td>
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
            <td style="width: 297px; height: 18px;">Dekan <?= $fakultas; ?></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Ketua Prodi <?= $hibah->prodi; ?></td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;">Universitas Harkat Negeri</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Universitas Harkat Negeri</td>
        </tr>
        <tr style="height: 100px;">
            <td style="width: 297px; height: 100px;">&nbsp;</td>
            <td style="width: 65px; height: 100px;">&nbsp;</td>
            <td style="width: 297px; height: 100px;">
                <!-- <img src="<?= base_url().$ttd1 ?>" alt="ttd_kaprodi" max-width="2cm" max-height="3cm"> -->
            </td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;"><u><?= $dekan->nama; ?></u></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><u><?= $this->M_pejabat->kaprodi($hibah->prodi)->nama; ?></u></td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 38px;">NIDN. <?= $dekan->nipy; ?></td>
            <td style="width: 65px; height: 38px;">&nbsp;</td>
            <td style="width: 297px; height: 38px;">NIDN. <?= $this->M_pejabat->kaprodi($hibah->prodi)->nipy; ?></td>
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
            <td style="width: 297px; height: 18px;">Direktur, Penelitian Abdimas Knowledge Management</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Ketua Penelitian Pengabdian Masyarakat</td>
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
            <td style="width: 297px; height: 18px;"><u><?= $this->M_pejabat->wadir1()->nama; ?></u></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><u><?= $this->M_pejabat->kap3m()->nama; ?></u></td>
        </tr>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 38px;">NIDN. <?= $this->M_pejabat->wadir1()->nipy; ?></td>
            <td style="width: 65px; height: 38px;">&nbsp;</td>
            <td style="width: 297px; height: 38px;">NIDN. <?= $this->M_pejabat->kap3m()->nipy; ?></td>
        </tr>
    </tbody>
</table>
<?php } else { ?>

<table style="height: 41px; width: 680px;">
    <tbody>
        <tr style="height: 18px;">
            <td style="width: 297px; height: 18px;"><em>Reviewer 1&nbsp;</em></td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;"><em>Reviewer 2</em></td>
        </tr>
        <tr style="height: 39px;">
            <td style="width: 297px; height: 39px;"><img src="<?php echo base_url(); ?><?=$ttd_rev1?>" alt="image" max-width="2cm" height="3cm" /></td>
            <td style="width: 65px; height: 39px;">&nbsp;</td>
            <td style="width: 297px; height: 39px;"><img src="<?php echo base_url(); ?><?=$ttd_rev2?>" alt="image" max-width="2cm" max-height="3cm" /></td>
        </tr>
        <tr style="height: 25px;">
            <td style="width: 297px; height: 25px;"><u><?=$this->M_user->reviewer($hibah->reviewer1_id)->name;?></u></td>
            <td style="width: 65px; height: 25px;">&nbsp;</td>
            <td style="width: 297px; height: 25px;"><u><?=$this->M_user->reviewer($hibah->reviewer2_id)->name;?></u></td>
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
            <td style="width: 297px; height: 18px;">Direktur, Penelitian Abdimas Knowledge Management</td>
            <td style="width: 65px; height: 18px;">&nbsp;</td>
            <td style="width: 297px; height: 18px;">Ketua Penelitian Pengabdian Masyarakat</td>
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
<?php } ?>
