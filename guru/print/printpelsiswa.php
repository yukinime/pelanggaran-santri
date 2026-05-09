<?php
require '../../php/config.php';
require '../../php/function.php';
session_start();

if(empty($_SESSION['c_guru'])) {
    header('location:'.$base.'');
}

require_once("../../master/dompdf/autoload.inc.php");
use Dompdf\Dompdf;

require 'cssprint.php';

$sis = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM siswa WHERE c_siswa='$_GET[siswa]' "));
$gur = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM guru WHERE c_guru='".$_SESSION['c_guru']."' "));

// Logo path
$logo_path = realpath(__DIR__ . '/../../assets/logo.png');
$logo_type = pathinfo($logo_path, PATHINFO_EXTENSION);
$logo_data = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/' . $logo_type . ';base64,' . $logo_data;

$content = '
<style>
    .header { text-align: center; }
    .header img.logo { float: left; height: 60px; }
    .header h3 { margin: 0; }
    .table-bordered, .table-bordered td, .table-bordered th {
        border: 1px solid black;
        border-collapse: collapse;
    }
    .text-center { text-align: center; }
</style>

<div class="header">
    <img class="logo" src="'.$logo_src.'" />
    <h3>
        LAPORAN CATATAN PELANGGARAN SANTRI <br/>
        PONDOK PESANTREN NIHAYATUL AWAL PURWASARI <br/>
        TAHUN PELAJARAN 2025/2026
    </h3>
</div>
<hr style="border-top: 1px solid #000;"><br/>

<table style="margin-bottom: 15px;">
    <tr><td width="150">Nama Santri</td><td>: <b>'.$sis['nama'].'</b></td></tr>
    <tr><td>NISM</td><td>: '.$sis['tl'].'</td></tr>
    <tr><td>NISN</td><td>: '.$sis['nisn'].'</td></tr>
    <tr><td>Kelas/Semester</td><td>: '.$sis['alamat'].' / Genap</td></tr>
</table>

<table class="table table-bordered" width="100%" cellpadding="5">
    <thead>
        <tr class="text-center">
            <th width="5%">No</th>
            <th width="45%">Bentuk Pelanggaran</th>
            <th width="10%">Bobot</th>
            <th width="25%">Pengurus</th>
            <th width="15%">Tanggal</th>
        </tr>
    </thead>
    <tbody>';

$smk = mysqli_query($con,"SELECT * FROM pelanggaran WHERE c_siswa='$_GET[siswa]' ORDER BY at DESC");
$vr = 1;
$total_bobot = 0;

while($akh = mysqli_fetch_array($smk)) {
    $guru = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM guru WHERE c_guru='$akh[c_guru]'"));
    $ben = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM benpel WHERE c_benpel='$akh[c_benpel]'"));

    $content .= '
        <tr>
            <td class="text-center">'.$vr.'</td>
            <td>'.$ben['benpel'].'</td>
            <td class="text-center">'.$akh['bobot'].'</td>
            <td>'.$guru['nama'].'</td>
            <td class="text-center">'.date("d/m/Y", strtotime($akh['at'])).'</td>
        </tr>';
    $vr++;
    $total_bobot += (int)$akh['bobot'];
}

// Tentukan ketentuan berdasarkan total bobot
$ketentuan = '';
if ($total_bobot <= 20) {
    $ketentuan = '1. Peringatan Lisan<br/>2. Dicatat dalam buku pelanggaran';
} elseif ($total_bobot >= 50 && $total_bobot < 75) {
    $ketentuan = '1. Membuat Surat Pernyataan';
} elseif ($total_bobot >= 75) {
    $ketentuan = '1. Panggilan Orang Tua';
}

$content .= '
        <tr>
            <td colspan="2" class="text-center"><b>Total Bobot Pelanggaran</b></td>
            <td class="text-center"><b>'.$total_bobot.'</b></td>
            <td colspan="2"><b>Ketentuan:</b><br/>'.$ketentuan.'</td>
        </tr>
    </tbody>
</table>
<br><br>

<table width="100%" style="text-align: center;">
    <tr>
        <td width="50%">Orang Tua/Wali</td>
        <td width="50%">Pengurus</td>
    </tr>
    <tr><td colspan="2"><br><br><br><br></td></tr>
    <tr>
        <td>____________________</td>
        <td><b>'.$gur['nama'].'</b></td>
    </tr>
</table>

<br><br><br>
<table width="100%">
    <tr>
        <td width="60%"></td>
        <td style="text-align: center;">
            Karawang, '.date('d M Y').'<br/>
            Mengetahui,<br/><br/><br/><br/>
            <b>Aef Saiful Bahri, L.c</b><br/>Pimpinan Pondok
        </td>
    </tr>
</table>
';

$dompdf = new Dompdf();
$dompdf->set_paper('A4', 'portrait');
$dompdf->loadHtml($content);
$dompdf->render();
$dompdf->stream('Laporan_Pelanggaran_'.$sis['nama'].'.pdf', array("Attachment"=>0));
?>
