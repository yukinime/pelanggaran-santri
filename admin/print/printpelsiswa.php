<?php
require '../../php/config.php';
require '../../php/function.php';
session_start();

if (empty($_SESSION['c_admin'])) {
    header('location:' . $base);
    exit();
}

require_once("../../master/dompdf/autoload.inc.php");
use Dompdf\Dompdf;

$c_siswa = $_GET['siswa'];
$sis = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM siswa WHERE c_siswa='$c_siswa'"));
if (!$sis) {
    die("Data siswa tidak ditemukan.");
}

// Siapkan logo


// HTML konten untuk PDF
$content = '
<style>
  body { font-family: Arial, sans-serif; font-size: 12px; color: #000; }
  .kop-title { text-align: center; font-size: 16px; font-weight: bold; margin: 5px 0; }
  .kop-subtitle { text-align: center; font-size: 13px; margin-bottom: 20px; }
  .kop-logo { text-align: center; margin-bottom: 10px; }
  table { border-collapse: collapse; width: 100%; margin-top: 20px; }
  th, td { border: 1px solid #000; padding: 8px; }
  th { background-color: #ddd; text-align: center; }
  .text-center { text-align: center; }
</style>



<div class="kop-title">LAPORAN CATATAN PELANGGARAN SANTRI</div>
<div class="kop-title">PONDOK PESANTREN NIHAYATUL AMAL PURWASARI</div>
<div class="kop-subtitle">Tahun Pelajaran 2025/2026</div>

<table>
  <tr><td><b>Nama Santri</b></td><td>' . htmlspecialchars($sis['nama']) . '</td></tr>
  <tr><td><b>NISM</b></td><td>' . htmlspecialchars($sis['tl']) . '</td></tr>
  <tr><td><b>NISN</b></td><td>' . htmlspecialchars($sis['nisn']) . '</td></tr>
  <tr><td><b>Kelas</b></td><td>' . htmlspecialchars($sis['alamat']) . ' / Genap</td></tr>
</table>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Bentuk Pelanggaran</th>
      <th>Bobot</th>
      <th>Pengurus</th>
      <th>Tanggal</th>
    </tr>
  </thead>
  <tbody>';

$pelanggaran = mysqli_query($con, "SELECT * FROM pelanggaran WHERE c_siswa='$c_siswa' ORDER BY at DESC");
$no = 1;
$total_bobot = 0;

while ($row = mysqli_fetch_assoc($pelanggaran)) {
    $benpel = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM benpel WHERE c_benpel='" . $row['c_benpel'] . "'"));
    $guru = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM guru WHERE c_guru='" . $row['c_guru'] . "'"));
    $tanggal = date('d/m/Y', strtotime($row['at']));
    $content .= '
    <tr>
      <td class="text-center">' . $no . '</td>
      <td>' . htmlspecialchars($benpel['benpel']) . '</td>
      <td class="text-center">' . htmlspecialchars($row['bobot']) . '</td>
      <td>' . htmlspecialchars($guru['nama']) . '</td>
      <td class="text-center">' . $tanggal . '</td>
    </tr>';
    $total_bobot += (int)$row['bobot'];
    $no++;
}

$content .= '
  </tbody>
</table>

<p>Jumlah poin pelanggaran yang telah dilakukan ananda <b>' . htmlspecialchars($sis['nama']) . '</b> adalah: <b>' . $total_bobot . '</b></p>

<p>Dan sanksi yang diterima oleh ananda adalah sebagai berikut:</p>
<ol>
  <li>..................................................</li>
  <li>..................................................</li>
  <li>..................................................</li>
</ol>

<p style="text-align:right;">Karawang, ' . date('d M Y') . '</p>

<p>Orang Tua / Wali<br><br><br><br>__________________________</p>
';

// Cetak PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($content);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('laporan_pelanggaran_' . preg_replace('/[^a-zA-Z0-9]/', '_', $sis['nama']) . '.pdf', ['Attachment' => false]);
exit;
?>
