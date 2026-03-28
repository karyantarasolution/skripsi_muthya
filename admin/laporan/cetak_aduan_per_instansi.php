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
    <title>Rekapitulasi Aduan per Instansi</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; }
        .header { width: 100%; border-bottom: 3px solid black; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
        .title { font-weight: bold; text-align: center; font-size: 14pt; margin-bottom: 30px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; page-break-inside: auto; }
        table th, table td { border: 1px solid black; padding: 10px; text-align: left; font-size: 10pt; }
        table th { background-color: #f2f2f2; text-align: center; }
        .group-header { background-color: #f9f9f9; font-weight: bold; }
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
                    <div style="font-size: 10pt;">Laporan Bulanan Pengaduan Berbasis Instansi</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="title">REKAPITULASI PENGADUAN PER INSTANSI</div>';

$instansi = mysqli_query($koneksi, "SELECT * FROM tb_instansi ORDER BY nama_instansi ASC");
while($i = mysqli_fetch_array($instansi)){
    $id_instansi = $i['id_instansi'];
    $data_aduan = mysqli_query($koneksi, "SELECT a.*, p.nama_lengkap FROM tb_aduan a JOIN tb_pengguna p ON a.id_pengguna=p.id_pengguna WHERE a.id_instansi='$id_instansi' ORDER BY a.tgl_aduan ASC");
    
    $html .= '<h3 style="margin-top:20px;">Instansi: '.$i['nama_instansi'].'</h3>';
    $html .= '<table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">Tanggal</th>
                <th width="25%">Nama Pengadu</th>
                <th width="35%">Perihal</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    if (mysqli_num_rows($data_aduan) > 0) {
        while($d = mysqli_fetch_array($data_aduan)){
            $html .= '<tr>
                        <td class="center">'.$no++.'</td>
                        <td class="center">'.date('d/m/Y', strtotime($d['tgl_aduan'])).'</td>
                        <td>'.$d['nama_lengkap'].'</td>
                        <td>'.$d['perihal'].'</td>
                        <td class="center">'.$d['status'].'</td>
                      </tr>';
        }
    } else {
        $html .= '<tr><td colspan="5" class="center">Tidak ada data aduan untuk instansi ini.</td></tr>';
    }
    
    $html .= '</tbody></table>';
}

$html .= '
    <div class="footer">
        <p>Belawang, '.date('d F Y').'</p>
        <p>Admin KASUWEB</p>
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Rekap_Aduan_Per_Instansi_'.date('Ymd').'.pdf', array("Attachment" => false));
?>
