<?php
require '../../php/config.php';
require '../../php/function.php';
session_start();

if (empty($_SESSION['c_orangtua'])) {
    header('location:' . $base . '');
}

require_once("../../master/dompdf/autoload.inc.php");
use Dompdf\Dompdf;

require 'cssprint.php';

$sis = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM siswa WHERE c_siswa='$_GET[siswa]' "));

// Ambil logo
$logo_path = realpath(__DIR__ . '/../../assets/logo.png');
$logo_type = pathinfo($logo_path, PATHINFO_EXTENSION);
$logo_data = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/' . $logo_type . ';base64,' . $logo_data;

// Generate kode surat (misalnya berdasarkan tanggal dan nisn)
$kode_surat = 'No: 421.1/SK-Pelanggaran/' . date('dmY') . '/' . $sis['nisn'];

$content = '
<title>Pelanggaran (' . $sis['nama'] . ')</title>

<div style="text-align: center;">
    <img src="' . $logo_src . '" style="height: 60px; float: left;">
    <h3 style="margin: 0;">LAPORAN CATATAN PELANGGARAN SANTRI</h3>
    <h4 style="margin: 0;">PONDOK PESANTREN NIHAYATUL AMAL PURWASARI</h4>
    <h4 style="margin: 0;">TAHUN PELAJARAN 2025/2026</h4>

</div>
<hr style="border: 1px solid #000;"><br/>

<div style="text-align: right; font-size: 12px; margin-bottom: 10px;">' . $kode_surat . '</div>

<table style="margin-bottom: 15px;">
    <tr><td>Nama Siswa</td><td>: <b>' . $sis['nama'] . '</b></td></tr>
    <tr><td>Kelas</td><td>: ' . $sis['alamat'] . '</td></tr>
    <tr><td>NISN</td><td>: ' . $sis['nisn'] . '</td></tr>
</table>

<table class="table table-bordered" width="100%" border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
    <thead>
        <tr style="text-align: center; font-weight: bold;">
            <td width="5%">No</td>
            <td width="40%">Bentuk Pelanggaran</td>
            <td width="10%">Bobot</td>
            <td>Pengurus</td>
            <td width="15%">Tanggal</td>
        </tr>
    </thead>
    <tbody>';

$smk = mysqli_query($con, "SELECT * FROM pelanggaran WHERE c_siswa='$_GET[siswa]' ORDER BY at DESC");
$vr = 1;
$total_bobot = 0;

while ($akh = mysqli_fetch_array($smk)) {
    $gur = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM guru WHERE c_guru='$akh[c_guru]' "));
    $ben = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM benpel WHERE c_benpel='$akh[c_benpel]' "));

    $content .= '
        <tr>
            <td align="center">' . $vr . '</td>
            <td>' . $ben['benpel'] . '</td>
            <td align="center">' . $akh['bobot'] . '</td>
            <td>' . $gur['nama'] . '</td>
            <td align="center">' . date("d/m/Y", strtotime($akh['at'])) . '</td>
        </tr>';

    $total_bobot += (int)$akh['bobot'];
    $vr++;
}

$content .= '
    </tbody>
</table>
<br/>';

// Tentukan sanksi berdasarkan bobot
$sanksi = '';
if ($total_bobot <= 20) {
    $sanksi = '
        <li>Peringatan Lisan</li>
        <li>Dicatat dalam buku pelanggaran</li>';
} elseif ($total_bobot <= 75) {
    $sanksi = '
        <li>Membuat Surat Pernyataan</li>';
} elseif ($total_bobot <= 100) {
    $sanksi = '
        <li>Panggilan Orang Tua</li>';
} else {
    $sanksi = '
        <li>Skorsing atau tindakan lebih lanjut sesuai kebijakan sekolah</li>';
}

// Tampilkan total & sanksi
$content .= '
<div style="margin-top: 10px;">
    Jumlah poin pelanggaran yang telah dilakukan oleh <b>' . $sis['nama'] . '</b> adalah: <b>' . $total_bobot . '</b>
</div>
<div>
    Berdasarkan total poin tersebut, sanksi yang diterima oleh ananda adalah:
    <ul>' . $sanksi . '</ul>
</div>

<br/><br/>
<div>
    Karawang, ' . date('d M Y') . '<br/>
    Mengetahui,<br/>
    Pengurus
</div>

<br/><br/><br/>
<div>
    (<b>................................................</b>)
</div>

<div style="position: absolute; bottom: 0; right: 0; font-size: 10px;">
    Dicetak oleh Sistem pada ' . date('d/m/Y') . '
</div>';

// PDF
$dompdf = new Dompdf();
$dompdf->set_paper('A4', 'Portrait');
$dompdf->loadHtml($content);
$dompdf->render();
$dompdf->stream('Pelanggaran_' . $sis['nama'] . '.pdf', array("Attachment" => 0));
?>
