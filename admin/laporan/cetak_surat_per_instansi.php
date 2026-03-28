<?php
require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;

$id_instansi = $_GET['id'];
$instansi = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_instansi WHERE id_instansi='$id_instansi'"));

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
    <title>Laporan Surat - '.$instansi['nama_instansi'].'</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 12px; margin: 0; padding: 0; }
        .header { width: 100%; text-align: center; margin-bottom: 0; }
        .header td { vertical-align: middle; }
        .logo { width: 80px; height: auto; }
        .title-1 { font-size: 16px; font-weight: bold; margin: 0; letter-spacing: 1px; }
        .title-2 { font-size: 18px; font-weight: bold; margin: 5px 0; text-transform: uppercase; }
        .address { font-size: 11px; margin: 0; }
        .line-thick { border-top: 3px solid #000; margin-top: 10px; margin-bottom: 2px; }
        .line-thin { border-top: 1px solid #000; margin-bottom: 25px; }
        .doc-title { text-align: center; font-weight: bold; font-size: 14px; text-decoration: underline; text-transform: uppercase; margin-bottom: 10px; }
        .sub-title { text-align: center; font-size: 12px; margin-bottom: 20px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #000; padding: 6px 8px; vertical-align: top; }
        table.data th { background-color: #f5f5f5; text-align: center; font-weight: bold; }
        .center { text-align: center; }
        .footer { margin-top: 40px; float: right; width: 250px; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td width="15%" class="center"><img src="'.$base64.'" class="logo"></td>
            <td width="85%" class="center">
                <div class="title-1">PEMERINTAH KABUPATEN BARITO KUALA</div>
                <div class="title-2">KECAMATAN BELAWANG</div>
                <div class="address">Jl. Belawang RT. 3 No. 3 Telp. 08115111751 Kode Pos 70563</div>
            </td>
        </tr>
    </table>
    <div class="line-thick"></div>
    <div class="line-thin"></div>

    <div class="doc-title">LAPORAN REKAPITULASI SURAT MASUK</div>
    <div class="sub-title">PENGIRIM: '.strtoupper($instansi['nama_instansi']).'</div>
    
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">No Surat</th>
                <th width="15%">Tanggal Terima</th>
                <th width="45%">Perihal</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM tb_surat_masuk WHERE id_instansi='$id_instansi' ORDER BY tgl_terima ASC");
if(mysqli_num_rows($query) > 0) {
    while($d = mysqli_fetch_array($query)){
        $html .= '<tr>
                    <td class="center">'.$no++.'</td>
                    <td>'.$d['no_surat'].'</td>
                    <td class="center">'.date('d-m-Y', strtotime($d['tgl_terima'])).'</td>
                    <td>'.$d['perihal'].'</td>
                    <td class="center">'.$d['status'].'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="5" class="center">Tidak ada riwayat surat.</td></tr>';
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
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Laporan_Surat_'.str_replace(' ', '_', $instansi['nama_instansi']).'.pdf', array("Attachment" => false));
?>