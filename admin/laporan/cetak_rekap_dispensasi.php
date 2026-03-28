<?php
require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$path = '../../assets/logo.jpeg';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

$path_ttd = '../../assets/ttd_camat.jpeg';
$type_ttd = pathinfo($path_ttd, PATHINFO_EXTENSION);
$data_ttd = file_get_contents($path_ttd);
$base64_ttd = 'data:image/' . $type_ttd . ';base64,' . base64_encode($data_ttd);

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rekapitulasi Dispensasi Nikah</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; margin: 0; padding: 0; }
        
        .header-table { width: 100%; border-bottom: 3px solid black; margin-bottom: 2px; }
        .header-table td { text-align: center; vertical-align: middle; }
        .header-title { font-size: 14pt; font-weight: bold; margin: 0; }
        .header-subtitle { font-size: 16pt; font-weight: bold; margin: 0; text-transform: uppercase; }
        .header-address { font-size: 10pt; margin: 0; }
        
        .main-title { text-align: center; font-weight: bold; font-size: 12pt; margin: 20px 0; text-transform: uppercase; text-decoration: underline; }
        
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid black; padding: 6px; font-size: 10pt; }
        table.data th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        table.data td { vertical-align: top; }
        
        .center { text-align: center; }
        
        .footer { margin-top: 30px; text-align: right; margin-right: 30px; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td width="15%">
                <img src="'.$base64.'" width="75">
            </td>
            <td width="85%">
                <div class="header-title">PEMERINTAH KABUPATEN BARITO KUALA</div>
                <div class="header-subtitle">KECAMATAN BELAWANG</div>
                <div class="header-address">Jl. Belawang RT. 3 No. 3 Telp. 08115111751 Kode Pos 70563</div>
            </td>
        </tr>
    </table>
    <div style="border-top: 1px solid black; margin-bottom: 15px;"></div>

    <div class="main-title">LAPORAN DATA DISPENSASI NIKAH</div>
    
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">No Agenda</th>
                <th width="15%">No Surat</th>
                <th width="10%">Tgl Surat</th>
                <th width="15%">Nama Wali</th>
                <th width="15%">Catin Pria</th>
                <th width="15%">Catin Wanita</th>
                <th width="15%">Tgl Akad</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
// Query join to get details
$query = mysqli_query($koneksi, "SELECT sk.*, dd.nama_wali, dd.nama_l, dd.nama_p, dd.tgl_akad
                                 FROM tb_surat_keluar sk 
                                 JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar
                                 WHERE sk.tipe_surat = 'Dispensasi Nikah'
                                 ORDER BY sk.tgl_surat ASC");

if(mysqli_num_rows($query) > 0) {
    while($d = mysqli_fetch_array($query)){
        $tgl_surat = date('d-m-Y', strtotime($d['tgl_surat']));
        $tgl_akad = date('d-m-Y', strtotime($d['tgl_akad']));
        $html .= '<tr>
                    <td class="center">'.$no++.'</td>
                    <td>'.$d['no_agenda'].'</td>
                    <td>'.$d['no_surat'].'</td>
                    <td class="center">'.$tgl_surat.'</td>
                    <td>'.$d['nama_wali'].'</td>
                    <td>'.$d['nama_l'].'</td>
                    <td>'.$d['nama_p'].'</td>
                    <td class="center">'.$tgl_akad.'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="8" class="center">Tidak ada data dispensasi nikah.</td></tr>';
}

$html .= '</tbody>
    </table>
    
    <div class="footer">
        <p>Belawang, '.date('d F Y').'</p>
        <img src="'.$base64_ttd.'" width="200">
    </div>

</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('Laporan_Rekap_Dispensasi_Nikah.pdf', array("Attachment" => false));
?>
