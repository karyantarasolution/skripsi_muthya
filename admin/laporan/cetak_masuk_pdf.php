<?php
require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;

$path = '../../assets/logo.jpeg';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

$path_ttd = '../../assets/ttd_camat.jpeg';
$type_ttd = pathinfo($path_ttd, PATHINFO_EXTENSION);
$data_ttd = file_get_contents($path_ttd);
$base64_ttd = 'data:image/' . $type_ttd . ';base64,' . base64_encode($data_ttd);

$dompdf = new Dompdf();

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Surat Masuk</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; margin: 0; padding: 0; }
        
        .header-table { width: 100%; border-bottom: 3px solid black; margin-bottom: 2px; }
        .header-table td { text-align: center; vertical-align: middle; }
        .header-title { font-size: 14pt; font-weight: bold; margin: 0; }
        .header-subtitle { font-size: 16pt; font-weight: bold; margin: 0; text-transform: uppercase; }
        .header-address { font-size: 10pt; margin: 0; }
        
        .main-title { text-align: center; font-weight: bold; font-size: 12pt; margin: 20px 0; text-transform: uppercase; text-decoration: underline; }
        
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid black; padding: 6px; font-size: 11pt; }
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

    <div class="main-title">LAPORAN DATA SURAT MASUK</div>
    
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">No Agenda</th>
                <th width="20%">No Surat</th>
                <th width="15%">Tgl Terima</th>
                <th width="20%">Pengirim</th>
                <th width="25%">Perihal</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$query = mysqli_query($koneksi, "SELECT sm.*, i.nama_instansi 
                                 FROM tb_surat_masuk sm 
                                 JOIN tb_instansi i ON sm.id_instansi = i.id_instansi 
                                 ORDER BY sm.tgl_terima ASC");

if(mysqli_num_rows($query) > 0) {
    while($d = mysqli_fetch_array($query)){
        $tgl_terima = date('d-m-Y H:i', strtotime($d['tgl_terima']));
        $html .= '<tr>
                    <td class="center">'.$no++.'</td>
                    <td>'.$d['no_agenda'].'</td>
                    <td>'.$d['no_surat'].'</td>
                    <td class="center">'.$tgl_terima.'</td>
                    <td>'.$d['nama_instansi'].'</td>
                    <td>'.$d['perihal'].'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="6" class="center">Tidak ada data surat masuk.</td></tr>';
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
$dompdf->stream('Laporan_Surat_Masuk.pdf', array("Attachment" => false));
?>