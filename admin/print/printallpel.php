<?php
require '../../php/config.php';
require '../../php/function.php';
session_start();
if(empty($_SESSION['c_admin'])) {
    header('location:' . $base);
    exit();
}

require_once("../../master/dompdf/autoload.inc.php");
use Dompdf\Dompdf;

// Path logo
$logo_src = '../../../assets/logo1.png'; // pastikan path ini benar dan bisa diakses oleh Dompdf

// CSS styling
$css = '
<style>
  body {
    font-family: "Arial", sans-serif;
    font-size: 12px;
    color: #000;
  }
  .logo-container {
    text-align: center;
    margin-bottom: 5px;
  }
  .logo-container img {
    height: 80px;
  }
  .kop-title {
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    margin: 2px 0;
  }
  .kop-subtitle {
    text-align: center;
    font-size: 14px;
    margin-bottom: 10px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }
  th, td {
    border: 1px solid #000;
    padding: 6px;
  }
  th {
    background-color: #ddd;
    text-align: center;
  }
  .text-center {
    text-align: center;
  }
  .footer {
    position: absolute;
    bottom: 10px;
    right: 10px;
    font-size: 10px;
  }
</style>
';

// Konten HTML awal
$content = $css . '
<div class="logo-container">
  <img src="' . $logo_src . '" alt="Logo Sekolah">
</div>
<div class="kop-title">LAPORAN SELURUH PELANGGARAN SANTRI</div>
<div class="kop-title">Pesantren Nihayatul Amal Purwasari</div>
<div class="kop-subtitle">Tahun Pelajaran 2025/2026</div>

<table>
  <tr>
    <th width="5%">NO</th>
    <th>NAMA SANTRI</th>
    <th width="35%">BENTUK PELANGGARAN</th>
    <th width="5%">BOBOT</th>
    <th>PENGURUS</th>
    <th width="15%">TANGGAL</th>
  </tr>';

$smk = mysqli_query($con, "SELECT * FROM pelanggaran ORDER BY at DESC");
$vr = 1;

while($akh = mysqli_fetch_assoc($smk)) {
    $sis = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM siswa WHERE c_siswa='$akh[c_siswa]'"));
    $kel = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM kelas WHERE c_kelas='$akh[c_kelas]'"));
    $gur = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM guru WHERE c_guru='$akh[c_guru]'"));
    $ben = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM benpel WHERE c_benpel='$akh[c_benpel]'"));

    $content .= '
    <tr>
      <td class="text-center">' . $vr . '</td>
      <td>' . htmlspecialchars($sis['nama']) . '<br><small>(' . htmlspecialchars($kel['kelas']) . ')</small></td>
      <td>' . htmlspecialchars($ben['benpel']) . '</td>
      <td class="text-center">' . $akh['bobot'] . '</td>
      <td>' . htmlspecialchars($gur['nama']) . '</td>
      <td class="text-center">' . date("d/m/Y", strtotime($akh['at'])) . '</td>
    </tr>';
    $vr++;
}

$content .= '
</table>
<div class="footer">
  Dicetak pada ' . date('d/m/Y H:i') . '
</div>
';

// Render dengan Dompdf
$dompdf = new Dompdf();
$dompdf->setPaper('A4', 'landscape');
$dompdf->loadHtml($content);
$dompdf->render();
$dompdf->stream('Seluruh_Pelanggaran_Siswa.pdf', ["Attachment" => 0]);
exit();
?>
