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

$c_kelas = filter_input(INPUT_GET, 'kelas', FILTER_SANITIZE_STRING);
if (!$c_kelas) {
    die('Parameter kelas tidak ditemukan.');
}

$kel = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM kelas WHERE c_kelas='$c_kelas'"));
if (!$kel) {
    die("Data kelas tidak ditemukan.");
}

// CSS Styling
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
<title>Pelanggaran Kelas (' . htmlspecialchars($kel['kelas']) . ')</title>
<div style="page-break-after: always;">
  <h3>Laporan Pelanggaran Kelas<br><strong>' . htmlspecialchars($kel['kelas']) . '</strong></h3>
  <table>
    <thead>
      <tr class="text-center">
        <th width="5%">NO</th>
        <th width="25%">NAMA SANTRI</th>
        <th width="35%">BENTUK PELANGGARAN</th>
        <th width="5%">BOBOT</th>
        <th width="20%">PENGURUS</th>
        <th width="10%">TANGGAL</th>
      </tr>
    </thead>
    <tbody>
';

$pelanggaran = mysqli_query($con, "SELECT * FROM pelanggaran WHERE c_kelas='$c_kelas' ORDER BY at DESC");
$no = 1;
while ($row = mysqli_fetch_assoc($pelanggaran)) {
    $sis = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM siswa WHERE c_siswa='" . $row['c_siswa'] . "'"));
    $gur = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM guru WHERE c_guru='" . $row['c_guru'] . "'"));
    $ben = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM benpel WHERE c_benpel='" . $row['c_benpel'] . "'"));
    $tgl = date("d/m/Y", strtotime($row['at']));

    $content .= '
      <tr>
        <td class="text-center">' . $no . '</td>
        <td>' . htmlspecialchars($sis['nama']) . '</td>
        <td>' . htmlspecialchars($ben['benpel']) . '</td>
        <td class="text-center">' . htmlspecialchars($row['bobot']) . '</td>
        <td>' . htmlspecialchars($gur['nama']) . '</td>
        <td class="text-center">' . $tgl . '</td>
      </tr>
    ';
    $no++;
}

$content .= '
    </tbody>
  </table>
  <div class="footer">
    Aplikasi Poin Pelanggaran Santri Pondok Pesantren Nihayatul Amal Purwasari<br>
    Dicetak Pada ' . date('d/m/Y H:i') . '
  </div>
</div>
';

$dompdf = new Dompdf();
$dompdf->setPaper('A4', 'landscape');
$dompdf->loadHtml($content);
$dompdf->render();
$dompdf->stream('Pelanggaran_Kelas_' . preg_replace("/[^a-zA-Z0-9]/", "_", $kel['kelas']) . '.pdf', ["Attachment" => 0]);
exit();
?>
