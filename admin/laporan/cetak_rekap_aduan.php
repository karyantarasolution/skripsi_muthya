<?php
require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$path = '../../assets/logo.jpeg';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data_img = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data_img);

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Rekapitulasi Aduan Warga</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; }
        .header { width: 100%; border-bottom: 3px solid black; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
        .title { font-weight: bold; text-align: center; font-size: 14pt; margin-bottom: 30px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid black; padding: 10px; text-align: left; font-size: 10pt; }
        table th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <table width="100%" style="border:none;">
            <tr>
                <td width="15%" style="border:none;"><img src="'.$base64.'" width="75"></td>
                <td width="85%" align="center" style="border:none;">
                    <div style="font-size: 14pt; font-weight: bold;">PEMERINTAH KABUPATEN BARITO KUALA</div>
                    <div style="font-size: 16pt; font-weight: bold;">KECAMATAN BELAWANG</div>
                    <div style="font-size: 10pt;">Kecamatan Belawang - Barito Kuala - Kode Pos 70563</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="title">REKAPITULASI PENGADUAN WARGA</div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">Tanggal</th>
                <th width="20%">Nama Pengadu</th>
                <th width="20%">Instansi Tujuan</th>
                <th width="25%">Perihal</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$data = mysqli_query($koneksi, "SELECT a.*, p.nama_lengkap, i.nama_instansi FROM tb_aduan a JOIN tb_pengguna p ON a.id_pengguna=p.id_pengguna JOIN tb_instansi i ON a.id_instansi=i.id_instansi ORDER BY a.id_aduan ASC");
if (mysqli_num_rows($data) > 0) {
    while($d = mysqli_fetch_array($data)){
        $html .= '<tr>
                    <td class="center">'.$no++.'</td>
                    <td class="center">'.date('d/m/Y', strtotime($d['tgl_aduan'])).'</td>
                    <td>'.$d['nama_lengkap'].'</td>
                    <td>'.$d['nama_instansi'].'</td>
                    <td>'.$d['perihal'].'</td>
                    <td class="center">'.$d['status'].'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="6" class="center">Tidak ada data aduan.</td></tr>';
}

$html .= '</tbody>
    </table>
    <div class="footer">
        <p>Belawang, '.date('d F Y').'</p>
        <p>Admin KASUWEB</p>
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('Rekap_Aduan_Warga_'.date('Ymd').'.pdf', array("Attachment" => false));
?>
