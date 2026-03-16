<?php
// Aktifkan laporan error
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/vendor/autoload.php';
use Mpdf\Mpdf;

include 'config/koneksi.php';

// Ambil parameter dari URL
$id_user = $_GET['id_user'] ?? null;
$periode = $_GET['periode'] ?? null;

if (!$id_user || !$periode) {
    die("Parameter tidak lengkap.");
}

// Ambil data user
$queryUser = "SELECT * FROM tb_users WHERE IdUsers = '$id_user'";
$resultUser = mysqli_query($conn, $queryUser);
$user = mysqli_fetch_assoc($resultUser);

if (!$user) {
    die("User tidak ditemukan.");
}

// Ambil logbook user untuk periode tersebut
$queryLog = "SELECT * FROM tb_logbook WHERE IdUsers = '$id_user' AND PeriodeLog = '$periode' ORDER BY TanggalLog ASC";
$resultLog = mysqli_query($conn, $queryLog);
$logbooks = mysqli_fetch_all($resultLog, MYSQLI_ASSOC);

// Fungsi hari dalam Bahasa Indonesia
function hariIndo($tanggal) {
    $hari = date('l', strtotime($tanggal));
    $hariIndo = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
    ];
    return $hariIndo[$hari] ?? $hari;
}

$html = '
<h3 style="text-align: center; font-family: Times New Roman;">LOGBOOK MINGGU ' . htmlspecialchars($periode) . '</h3>

<table style="margin-bottom: 10px; font-family: Times New Roman; font-size: 12pt;">
  <tr><td>Nama</td><td>: ' . htmlspecialchars($user['NameUsers']) . '</td></tr>
  <tr><td>NIM</td><td>: ' . htmlspecialchars($user['NIMUsers']) . '</td></tr>
  <tr><td>Program Studi</td><td>: ' . htmlspecialchars($user['ProStuUsers']) . '</td></tr>
  <tr><td>Posisi</td><td>: ' . htmlspecialchars($user['DivUsers']) . '</td></tr>
  <tr><td>Periode</td><td>: ' . htmlspecialchars($periode) . '</td></tr>
</table>

<table border="1" cellpadding="6" style="border-collapse: collapse; font-family: Times New Roman; font-size: 11pt; width: 100%;">
  <thead>
    <tr style="background-color: #f7c38a;">
      <th>No</th>
      <th>Hari/Tanggal</th>
      <th>Jam</th>
      <th>Aktivitas</th>
      <th>Hasil</th>
      <th>Kendala</th>
      <th>Solusi</th>
      <th>Paraf</th>
    </tr>
  </thead>
  <tbody>';

foreach ($logbooks as $index => $log) {
    $hari = hariIndo($log['TanggalLog']);
    $html .= '
    <tr>
      <td>' . ($index + 1) . '</td>
      <td>' . $hari . '<br>' . date("d/m/Y", strtotime($log['TanggalLog'])) . '</td>
      <td>' . htmlspecialchars($log['JamLog']) . '</td>
      <td>' . nl2br(htmlspecialchars($log['AktivLog'])) . '</td>
      <td>' . nl2br(htmlspecialchars($log['HasilLog'])) . '</td>
      <td>' . nl2br(htmlspecialchars($log['KendalaLog'])) . '</td>
      <td>' . nl2br(htmlspecialchars($log['SolusiLog'])) . '</td>
      <td></td>
    </tr>';
}

$html .= '</tbody></table>';

$html .= '<br><br><div style="text-align: right; margin-top: 30px; font-family: Times New Roman; font-size: 12pt;">
  <p>Paraf Direktur,</p>
  <br><br><br>
  <p>__________________________</p>
</div>';

// Output PDF
$mpdf = new Mpdf([
  'default_font' => 'timesnewroman',
  'format' => 'A4',
  'orientation' => 'P'
]);

$namaFile = 'Logbook_' . str_replace(' ', '_', $user['NameUsers']) .
            '_' . str_replace(' ', '_', $user['DivUsers']) .
            '_' . str_replace(' ', '_', $periode) . '.pdf';


$mpdf->WriteHTML($html);
$mpdf->Output($namaFile, 'I'); // 'I' = tampil, 'D' = download

