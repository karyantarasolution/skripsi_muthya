<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require '../vendor/autoload.php';
include '../config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT sm.*, i.nama_instansi 
                                 FROM tb_surat_masuk sm 
                                 JOIN tb_instansi i ON sm.id_instansi = i.id_instansi 
                                 WHERE sm.id_surat_masuk='$id'");
$d = mysqli_fetch_array($query);

if (!$d) {
    die("Data surat tidak ditemukan.");
}

$header_top = "PEMERINTAH KABUPATEN BARITO KUALA";
$header_instansi = strtoupper($d['nama_instansi']);
$header_alamat = "Jalan Jenderal Sudirman No. 65 Komplek Perkantoran 70513";

if($d['id_instansi'] == 1) { 
    $header_instansi = "KECAMATAN BELAWANG<br>KANTOR KEPALA DESA";
    $header_alamat = "Jln. Desa...";
} elseif ($d['id_instansi'] == 2) { 
    $header_instansi = "DINAS KESEHATAN<br>UPT PUSKESMAS BELAWANG";
    $header_alamat = "Jalan Handil Bakti, Belawang";
} elseif ($d['id_instansi'] == 3) {
    $header_instansi = "DINAS PENDIDIKAN";
    $header_alamat = "Jalan Marabahan...";
} elseif ($d['id_instansi'] == 4) { 
    $header_instansi = "DINAS PEMBERDAYAAN MASYARAKAT DAN DESA";
    $header_alamat = "Jalan Jenderal Sudirman No. 65 Komplek Perkantoran 70513<br>Website: https://pmd.baritokualakab.go.id";
}

$ttd_jabatan = "Kepala " . $d['nama_instansi'];
if($d['id_instansi'] == 1) $ttd_jabatan = "Kepala Desa";

$ttd_nama = "H. NAMA PEJABAT"; 
$ttd_nip = "NIP. 19xxxxxxxxxxxx"; 

if($d['id_instansi'] == 4){
    $ttd_nama = "MUHAMMAD MUJIBURRAKHMAN, S.STP, M.Si.";
    $ttd_nip = "NIP. 197403201994031005";
}

$path_options = [
    '../assets/img/logo_batola.png',
    '../../assets/img/logo_batola.png',
    '../assets/logo.jpeg'
];

$base64_logo = "";
foreach ($path_options as $path) {
    if (file_exists($path)) {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64_logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
        break; 
    }
}

$logo_html = ($base64_logo) ? '<img src="'.$base64_logo.'" width="75">' : '';

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Surat Masuk</title>
    <style>
        @page { margin: 1cm 2.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.3; }
        
        .header-table { width: 100%; border-bottom: 3px double black; margin-bottom: 10px; padding-bottom: 5px; }
        .header-table td { text-align: center; vertical-align: middle; }
        
        .title-1 { font-size: 14pt; font-weight: bold; margin: 0; }
        .title-2 { font-size: 16pt; font-weight: bold; margin: 0; text-transform: uppercase; }
        .address { font-size: 10pt; margin: 0; }
        
        .meta-table { width: 100%; margin-bottom: 15px; margin-top: 10px; }
        .meta-table td { vertical-align: top; }
        
        .content { text-align: justify; line-height: 1.5; margin-top: 15px; }
        
        .ttd-area { float: right; width: 45%; text-align: left; margin-top: 30px; }
        
        .footer-note { font-size: 9pt; color: #555; margin-top: 5px; font-style: italic; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="15%">'.$logo_html.'</td>
            <td width="85%">
                <div class="title-1">'.$header_top.'</div>
                <div class="title-2">'.$header_instansi.'</div>
                <div class="address">'.$header_alamat.'</div>
            </td>
        </tr>
    </table>

    <div style="text-align: right; margin-bottom: 10px;">
        Barito Kuala, '.date('d F Y', strtotime($d['tgl_surat'])).'
    </div>

    <table class="meta-table">
        <tr>
            <td width="15%">Nomor</td>
            <td width="2%">:</td>
            <td>'.$d['no_surat'].'</td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>:</td>
            <td>Penting</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td><b>'.$d['perihal'].'</b></td>
        </tr>
    </table>

    <div>
        Yth. Camat Belawang<br>
        Di -<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tempat
    </div>

    <div class="content">
        <p>Dengan hormat,</p>
        <p>Sehubungan dengan kegiatan dinas dan administrasi pemerintahan di lingkungan Pemerintah Kabupaten Barito Kuala, bersama ini kami sampaikan:</p>
        
        <p><b>'.$d['perihal'].'</b></p>
        
        <p>Demikian surat ini disampaikan untuk dapat dipergunakan dan ditindaklanjuti sebagaimana mestinya. Atas perhatian dan kerjasamanya diucapkan terima kasih.</p>
    </div>

    <div class="ttd-area">
        '.$ttd_jabatan.'<br>
        Kabupaten Barito Kuala
        <br><br><br><br>
        <b><u>'.$ttd_nama.'</u></b><br>
        '.$ttd_nip.'
    </div>
</body>
</html>
';

ob_end_clean();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Surat_Masuk_'.$d['no_surat'].'.pdf', array("Attachment" => false));
?>