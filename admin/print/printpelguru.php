<?php
require '../../php/config.php';
require '../../php/function.php';
session_start();

if (empty($_SESSION['c_admin'])) {
    header('Location: ' . $base);
    exit();
}

require_once("../../master/dompdf/autoload.inc.php");
use Dompdf\Dompdf;

$c_guru = filter_input(INPUT_GET, 'guru', FILTER_SANITIZE_STRING);
if (!$c_guru) {
    die('Parameter guru tidak ditemukan.');
}

$gur = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM guru WHERE c_guru='$c_guru'"));
if (!$gur) {
    die("Data guru tidak ditemukan.");
}

$css = '
<style>
  body { font-family: Arial, sans-serif; font-size: 12px; color: #000; }
  h3 { text-align: center; margin-bottom: 20px; }
  table { border-collapse: collapse; width: 100%; }
  th, td { border: 1px solid #000; padding: 6px; }
  th { background-color: #ddd; }
  .text-center { text-align: center; }
  .footer { position: fixed; bottom: 10px; right: 10px; font-size: 10px; }
</style>
';

$content = $css . '
<title>Pelanggaran Diinputkan Guru (' . htmlspecialchars($gur['nama']) . ')</title>
<div style="page-break-after: always;">
  <h3>Laporan Pelanggaran Diinputkan Guru<br><strong>' . htmlspecialchars($gur['nama']) . '</strong></h3>
  <table>
    <thead>
      <tr class="text-center">
        <th width="5%">NO</th>
        <th width="25%">NAMA SANTRI</th>
        <th width="45%">BENTUK PELANGGARAN</th>
        <th width="10%">BOBOT</th>
        <th width="15%">TANGGAL</th>
      </tr>
    </thead>
    <tbody>
';

$smk = mysqli_query($con, "SELECT * FROM pelanggaran WHERE c_guru='$c_guru' ORDER BY at DESC");
$vr = 1;
while ($akh = mysqli_fetch_assoc($smk)) {
    $sis = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM siswa WHERE c_siswa='" . $akh['c_siswa'] . "'"));
    $kel = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM kelas WHERE c_kelas='" . $akh['c_kelas'] . "'"));
    $ben = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM benpel WHERE c_benpel='" . $akh['c_benpel'] . "'"));

    $content .= '
      <tr>
        <td class="text-center">' . $vr . '</td>
        <td>' . htmlspecialchars($sis['nama']) . '<br><small>(' . htmlspecialchars($kel['kelas']) . ')</small></td>
        <td>' . htmlspecialchars($ben['benpel']) . '</td>
        <td class="text-center">' . htmlspecialchars($akh['bobot']) . '</td>
        <td class="text-center">' . date("d/m/Y", strtotime($akh['at'])) . '</td>
      </tr>
    ';
    $vr++;
}

$content .= '
    </tbody>
  </table>
  <div class="footer">
    Dicetak Pada ' . date('d-m-Y H:i') . '
  </div>
</div>';

$dompdf = new Dompdf();
$dompdf->setPaper('A4', 'landscape');
$dompdf->loadHtml($content);
$dompdf->render();
$dompdf->stream('Pelanggaran_Diinputkan_Guru_' . preg_replace("/[^a-zA-Z0-9]/", "_", $gur['nama']) . '.pdf', ["Attachment" => 0]);
exit();
?>
