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

$gur = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM guru WHERE c_guru='$_GET[guru]' "));

// Ambil logo
$logo_path = realpath(__DIR__ . '/../../assets/logo.png');
$logo_type = pathinfo($logo_path, PATHINFO_EXTENSION);
$logo_data = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/' . $logo_type . ';base64,' . $logo_data;

$content = '
<title>Pelanggaran Diinputkan Guru ('.$gur['nama'].')</title>
<div style="page-break-after: always;">

<div style="text-align: center;">
    <img src="'.$logo_src.'" style="height: 60px; float: left;">
    <h3 style="margin: 0;">LAPORAN PELANGGARAN SANTRI</h3>
    <h4 style="margin: 0;">Diinputkan oleh Guru: '.$gur['nama'].'</h4>
    <h5 style="margin-top: 5px; font-weight: normal;">PONDOK PESANTREN NIHAYATUL AMAL PURWASARI</h5>
</div>
<hr style="border: 1px solid #000;"><br/>

<table class="table table-bordered" style="width: 100%; border-collapse: collapse;" border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="text-align: center; font-weight: bold;">
            <td width="5%">NO</td>
            <td width="25%">NAMA SANTRI</td>
            <td width="45%">BENTUK PELANGGARAN</td>
            <td width="10%">BOBOT</td>
            <td width="15%">TANGGAL</td>
        </tr>
    </thead>
    <tbody>';

$query = mysqli_query($con,"SELECT * FROM pelanggaran WHERE c_guru='$_GET[guru]' ORDER BY c_siswa, at DESC");

$last_siswa = '';
$no = 1;
$total_per_siswa = [];

while($akh = mysqli_fetch_array($query)) {
    $sis = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM siswa WHERE c_siswa='$akh[c_siswa]'"));
    $kel = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM kelas WHERE c_kelas='$akh[c_kelas]'"));
    $ben = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM benpel WHERE c_benpel='$akh[c_benpel]'"));

    $nama_siswa = $sis['nama'].' ('.$kel['kelas'].')';

    $content .= '<tr>';
    
    if($akh['c_siswa'] != $last_siswa) {
        $content .= '<td align="center">'.$no.'</td>';
        $content .= '<td>'.$nama_siswa.'</td>';
        $no++;
    } else {
        $content .= '<td></td><td></td>';
    }

    $content .= '
        <td>'.$ben['benpel'].'</td>
        <td align="center">'.$akh['bobot'].'</td>
        <td align="center">'.date("d/m/Y", strtotime($akh['at'])).'</td>
    </tr>';

    if(!isset($total_per_siswa[$akh['c_siswa']])) {
        $total_per_siswa[$akh['c_siswa']] = [
            'nama' => $nama_siswa,
            'total' => 0
        ];
    }
    $total_per_siswa[$akh['c_siswa']]['total'] += (int)$akh['bobot'];

    $last_siswa = $akh['c_siswa'];
}

$content .= '
    </tbody>
</table>

<br><br>
<h4 style="margin: 0 0 5px;">Rekap Total Poin Diberikan</h4>
<table class="table table-bordered" style="width: 50%; border-collapse: collapse;" border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="text-align: center; font-weight: bold;">
            <td width="5%">No</td>
            <td>Nama Santri</td>
            <td width="20%">Total Bobot</td>
        </tr>
    </thead>
    <tbody>';

$n = 1;
foreach($total_per_siswa as $data) {
    $content .= '
        <tr>
            <td align="center">'.$n.'</td>
            <td>'.$data['nama'].'</td>
            <td align="center">'.$data['total'].'</td>
        </tr>';
    $n++;
}

$content .= '
    </tbody>
</table>

<div style="text-align: right; font-size: 10px; margin-top: 20px;">
    Dicetak pada: '.date('d/m/Y H:i').'
</div>
</div>';

$dompdf = new Dompdf();
$dompdf->set_paper('A4','Landscape');
$dompdf->loadHtml($content);
$dompdf->render();
$dompdf->stream('Pelanggaran_Diinputkan_Guru_'.$gur['nama'].'.pdf', array("Attachment"=>0));
?>
