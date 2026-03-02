<style type="text/css">
    td {
        font-size : 12px;
        font-family : 'times new roman';
        vertical-align: top;  
    }
    p {
        font-size : 12px;
        font-family : 'times new roman';
    }
</style>
<p style="text-align: center;"><strong>SURAT PENGALIHAN HAK CIPTA</strong></p>
<p style="text-align: left;">Yang bertanda tangan di bawah ini :</p>
<table style="width: 100%; float: left;">
<tbody>
<?php $i=1; foreach ($penciptas as $pencipta){ ?>
<tr>
<td style="width: 27px;"><?=$i;?></td>
<td style="width: 89px;">Nama</td>
<td style="width: 15px;">:</td>
<td><?=$pencipta->nama;?></td>
</tr>
<tr>
<td style="width: 27px;">&nbsp;</td>
<td style="width: 89px;">Alamat</td>
<td style="width: 15px;">:</td>
<td><?=$pencipta->alamat;?></td>
</tr>
<?php $i++;} ?>
</tbody>
</table>
<p style="text-align: justify;">Adalah <strong>Pihak I</strong> selaku pencipta, dengan ini menyerahkan karya ciptaan saya kepada :</p>
<table style="width: 100%; float: left;">
<tbody>
<tr>
<td style="width: 89px;">Nama</td>
<td style="width: 15px;">:</td>
<td>Pusat Penelitian dan Pengabdian Masyarakat (P3M) <br>Politeknik Harapan Bersama
</td>
</tr>
<tr>
<td style="width: 89px;">Alamat</td>
<td style="width: 15px;">:</td>
<td>Jl. Mataram No. 9 Pesurungan Lor Kota Tegal</td>
</tr>
</tbody>
</table>
<p style="text-align: justify;">Adalah <strong>Pihak II</strong> selaku Pemegang Hak Cipta berupa Program Komputer dengan judul <strong>&ldquo;<?=strtoupper($hki->judul);?>&rdquo;</strong> untuk didaftarkan di Direktorat Hak Cipta dan Desain Industri, Direktorat Jenderal Kekayaan Intelektual, Kementerian Hukum dan Hak Asasi Manusia Republik Indonesia.</p>
<p style="text-align: justify;">Demikianlah surat pengalihan hak ini kami buat, agar dapat dipergunakan sebagaimana mestinya.</p>
<table style="width: 100%; float: right;">
<tbody>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">Tegal , <?=$hki->date;?></td>
</tr>
<tr>
<td style="width: 34.5029%;">Pemegang Hak Cipta</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: center;">&nbsp;Pencipta</td>
</tr>
<tr>
<td style="width: 34.5029%;">Ketua P3M</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
</tr>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
</tr>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
</tr>
<tr>
<td style="width: 34.5029%;">(<?=$this->M_pejabat->kap3m()->nama;?>)</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
</tr>
<?php foreach ($penciptas as $pencipta) {?>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: center;">(<?=$pencipta->nama;?>)</td>
</tr>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
</tr>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
<tr>
<td style="width: 34.5029%;">&nbsp;</td>
<td style="width: 22.6121%;">&nbsp;</td>
<td style="width: 40.9357%; text-align: right;">&nbsp;</td>
<?php } ?>
</tbody>
</table>