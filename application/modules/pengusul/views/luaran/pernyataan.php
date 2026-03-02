<style type="text/css">
    td {
        font-size : 12px;
        font-family : 'arial';
        vertical-align: top;  
    }
    p {
        font-size : 12px;
        font-family : 'arial';
    }
</style>
<p style="text-align: center;"><strong><u>SURAT&nbsp; PERNYATAAN</u></strong></p>
<p style="text-align: left;">Yang bertanda tangan di bawah ini, pemegang hak cipta :</p>
<table style="width: 100%; float: left;">
<tbody>
<?php $i=1; foreach ($penciptas as $pencipta){ ?>
<tr>
<td style="width: 27px;"><?=$i;?>.</td>
<td style="width: 89px;">Nama</td>
<td style="width: 15px;">:</td>
<td><?=$pencipta->nama;?></td>
</tr>
<tr>
<td style="width: 27px;">&nbsp;</td>
<td style="width: 89px;">Kewarganegaraan</td>
<td style="width: 15px;">:</td>
<td><?=$pencipta->kewarganegaraan;?></td>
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
<p>Dengan ini menyatakan bahwa :</p>
<table style="width: 100%; float: left;">
<tbody>
<tr>
<td style="width: 27px;">1.</td>
<td>Karya Cipta yang saya mohonkan :</td>
</tr>
<tr>
<td>&nbsp;</td>
<td>Berupa : <?=ucwords($hki->rupa);?></td>
</tr>
<tr>
<td>&nbsp;</td>
<td>Berjudul : <?=strtoupper($hki->judul);?></td>
</tr>
</tbody>
</table>
<table style="width: 100%;">
<tbody>
<tr>
<td style="width: 5.5%;">&nbsp;</td>
<td style="width: 92.5%;">
<ul>
<li style="text-align: justify;">Tidak meniru dan tidak sama secara esensial dengan Karya Cipta milik pihak lain atau obyek kekayaan intelektual lainnya sebagaimana dimaksud dalam Pasal 68 ayat (2);</li>
<li style="text-align: justify;">Bukan merupakan Ekspresi Budaya Tradisional sebagaimana dimaksud dalam Pasal 38;</li>
<li style="text-align: justify;">Bukan merupakan Ciptaan yang tidak diketahui penciptanya sebagaimana dimaksud dalam Pasal 39;</li>
<li style="text-align: justify;">Bukan merupakan hasil karya yang tidak dilindungi Hak Cipta sebagaimana dimaksud dalam Pasal 41 dan 42;</li>
<li style="text-align: justify;">Bukan merupakan Ciptaan seni lukis yang berupa logo atau tanda pembeda yang digunakan sebagai merek dalam perdagangan barang/jasa atau digunakan sebagai lambang organisasi, badan usaha, atau badan hukum sebagaimana dimaksud dalam Pasal 65 dan;</li>
<li style="text-align: justify;">Bukan merupakan Ciptaan yang melanggar norma agama, norma susila, ketertiban umum, pertahanan dan keamanan negara atau melanggar peraturan perundang-undangan sebagaimana dimaksud dalam Pasal 74 ayat (1) huruf d Undang-Undang Nomor 28 Tahun 2014 tentang Hak Cipta.</li>
</ul>
</td>
</tr>
</tbody>
</table>
<table style="width: 100%; float: left;">
<tbody>
<tr>
<td style="width: 27px;">2.</td>
<td style="text-align: justify;">Sebagai pemohon mempunyai kewajiban untuk menyimpan asli contoh ciptaan yang dimohonkan dan harus memberikan apabila dibutuhkan untuk kepentingan penyelesaian sengketa perdata maupun pidana sesuai dengan ketentuan perundang-undangan.</td>
</tr>
<tr>
<td style="width: 27px;">3.</td>
<td style="text-align: justify;">Karya Cipta yang saya mohonkan pada Angka 1 tersebut di atas tidak pernah dan tidak sedang dalam sengketa pidana dan/atau perdata di Pengadilan.</td>
</tr>
<tr>
<td style="width: 27px;">4.</td>
<td style="text-align: justify;">Dalam hal ketentuan sebagaimana dimaksud dalam Angka 1 dan Angka 3 tersebut di atas saya / kami langgar, maka saya / kami bersedia secara sukarela bahwa:</td>
</tr>
</tbody>
</table>
<table style="width: 100%; float: left;">
<tbody>
<tr>
<td style="width: 5.5%;">&nbsp;</td>
<td style="width: 92.5%;">
<ul>
<li>permohonan karya cipta yang saya ajukan dianggap ditarik kembali; atau</li>
<li>Karya Cipta yang telah terdaftar dalam Daftar Umum Ciptaan Direktorat Hak Cipta, Direktorat Jenderal Hak Kekayaan Intelektual, Kementerian Hukum Dan Hak Asasi Manusia R.I dihapuskan sesuai dengan ketentuan perundang-undangan yang berlaku.</li>
<li>Dalam hal kepemilikan Hak Cipta yang dimohonkan secara elektronik sedang dalam berperkara dan/atau sedang dalam gugatan di Pengadilan maka status kepemilikan surat pencatatan elektronik tersebut ditangguhkan menunggu putusan Pengadilan yang berkekuatan hukum tetap.</li>
</ul>
</td>
</tr>
</tbody>
</table>
<p>Demikian Surat pernyataan ini saya/kami buat dengan sebenarnya dan untuk dipergunakan sebagimana mestinya.</p>
<table style="width: 100%; border-collapse: collapse;" >
<tbody>
<tr>
<td style="width: 63.9113%;">&nbsp;</td>
<td style="width: 36.0887%; text-align: center;">Tegal , <?=$hki->date;?></td>
</tr>
<?php foreach ($penciptas as $pencipta){ ?>
<tr>
<td style="width: 63.9113%;">&nbsp;</td>
<td style="width: 36.0887%;">&nbsp;</td>
</tr>
<tr>
<td style="width: 63.9113%;">&nbsp;</td>
<td style="width: 36.0887%;">&nbsp;</td>
</tr>
<tr>
<td style="width: 63.9113%;">&nbsp;</td>
<td style="width: 36.0887%;">&nbsp;</td>
</tr>
<tr>
<td style="width: 63.9113%;">&nbsp;</td>
<td style="width: 36.0887%; text-align: center;"><?=$pencipta->nama;?></td>
</tr>
<tr>
<td style="width: 63.9113%;">&nbsp;</td>
<td style="width: 36.0887%; text-align: center;">Pemegang Hak Cipta*</td>
</tr>
<?php } ?>
</tbody>
</table>
<p>* Semua pemegang hak cipta agar menandatangani di atas materai.</p>