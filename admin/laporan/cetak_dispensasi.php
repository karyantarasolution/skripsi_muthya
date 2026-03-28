<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT sk.*, dd.* FROM tb_surat_keluar sk 
                                 JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar 
                                 WHERE sk.id_surat_keluar='$id'");
$d = mysqli_fetch_array($query);

if (!$d) {
    die("Data surat tidak ditemukan.");
}

$qr_img = "";
$tanda_tangan_teks = "<br><br><br><br><b>( ..................................... )</b>"; 

if($d['status'] == 'Disetujui' && !empty($d['qrcode_key'])){
    // Generate QR Code URL
    $qr_content = "Ditandatangani secara elektronik oleh Camat Belawang. Validasi: " . $d['qrcode_key'];
    $url_api = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_content);
    
    // Konfigurasi stream context untuk bypass SSL
    $arrContextOptions = array(
        "ssl" => array(
            "verify_peer" => false,
            "verify_peer_name" => false,
        ),
    );

    // Ambil gambar dan ubah ke Base64
    $image_data = @file_get_contents($url_api, false, stream_context_create($arrContextOptions));
    
    if($image_data){
        $base64_qr = 'data:image/png;base64,' . base64_encode($image_data);
        $qr_img = '<img src="'.$base64_qr.'" style="width:80px; height:80px;">';
    } else {
        $qr_img = '<div style="width:70px; height:70px; border:1px solid #000; text-align:center; padding-top:20px; font-size:10px;">QR CODE<br>ERROR</div>';
    }

    $tanda_tangan_teks = "<b><u>( RUSDIANSYAH, S.AP )</u></b><br>NIP. 19680407 198903 1 008"; 
} else {
    $qr_img = '<div style="width:70px; height:70px; border:1px dashed #ccc; text-align:center; padding-top:20px; font-size:10px;">DRAFT</div>';
}

$path_options = [
    '../../assets/img/logo_batola.png',
    '../../assets/logo.jpeg',
    '../../assets/logo.png'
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

if ($base64_logo == "") {
    $logo_html = ""; 
} else {
    $logo_html = '<img src="'.$base64_logo.'" width="65">';
}

$no_agenda = (!empty($d['no_agenda']) && $d['no_agenda'] != '-') ? $d['no_agenda'] : $d['no_surat'];
if($no_agenda == '' || $no_agenda == '-') $no_agenda = '.....';

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Surat Dispensasi Nikah</title>
    <style>
        @page { margin: 1cm 2cm 1cm 2cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.2; }
        .header-table { width: 100%; border-bottom: 3px double black; margin-bottom: 10px; padding-bottom: 5px; }
        .header-table td { text-align: center; vertical-align: middle; }
        .title-1 { font-size: 14pt; font-weight: bold; margin: 0; }
        .title-2 { font-size: 15pt; font-weight: bold; margin: 0; text-transform: uppercase; }
        .address { font-size: 9pt; margin: 0; }
        .surat-title { text-align: center; font-weight: bold; text-decoration: underline; font-size: 12pt; margin-top: 10px; }
        .surat-nomor { text-align: center; margin-top: 2px; margin-bottom: 10px; font-size: 11pt; }
        .content { text-align: justify; }
        .content p { margin-bottom: 5px; margin-top: 5px; }
        .table-data { width: 100%; margin-left: 15px; margin-bottom: 5px; }
        .table-data td { vertical-align: top; padding: 0px; }
        .footer { float: right; width: 280px; text-align: left; margin-top: 10px; }
        ol { margin-top: 0; margin-bottom: 0; }
        li { margin-bottom: 2px; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="15%">'.$logo_html.'</td>
            <td width="85%">
                <div class="title-1">PEMERINTAH KABUPATEN BARITO KUALA</div>
                <div class="title-2">KECAMATAN BELAWANG</div>
                <div class="address">Jln. Belawang RT. 03 No. 3 Telp. 08115111751 Kode Pos 70563</div>
            </td>
        </tr>
    </table>

    <div class="surat-title">SURAT DISPENSASI NIKAH</div>
    <div class="surat-nomor">Nomor : 400.12.3.2 / '.$no_agenda.' - Bel / '.date('Y').'</div>

    <div class="content">
        <p>Sehubungan permohonan dari Saudara <b>'.strtoupper($d['nama_wali']).'</b> Umur '.$d['umur_wali'].' Tahun, Pekerjaan '.$d['pekerjaan_wali'].', Alamat '.$d['alamat_wali'].'.</p>
        
        <p>Yang maksudnya memohon agar diberikan Dispensasi / Persetujuan untuk melaksanakan Akad Nikah dalam waktu segera (Kurang dari 10 Hari kerja sejak melapor ke KUA).</p>
        
        <p>Calon Penganten Mempelai Perempuan :</p>
        <table class="table-data">
            <tr><td width="35%">Nama Lengkap</td><td width="2%">:</td><td><b>'.strtoupper($d['nama_p']).' BINTI '.strtoupper($d['binti_p']).'</b></td></tr>
            <tr><td>Tempat Tanggal Lahir</td><td>:</td><td>'.$d['ttl_p'].'</td></tr>
            <tr><td>Pekerjaan</td><td>:</td><td>'.$d['pekerjaan_p'].'</td></tr>
            <tr><td>Tempat Tinggal</td><td>:</td><td>'.$d['alamat_p'].'<br>Kabupaten Barito Kuala Kal Sel.</td></tr>
        </table>

        <p>Dengan Seorang Laki-laki :</p>
        <table class="table-data">
            <tr><td width="35%">Nama Lengkap</td><td width="2%">:</td><td><b>'.strtoupper($d['nama_l']).' BIN '.strtoupper($d['bin_l']).'</b></td></tr>
            <tr><td>Tempat Tanggal Lahir</td><td>:</td><td>'.$d['ttl_l'].'</td></tr>
            <tr><td>Pekerjaan</td><td>:</td><td>'.$d['pekerjaan_l'].'</td></tr>
            <tr><td>Tempat Tinggal</td><td>:</td><td>'.$d['alamat_l'].'<br>Kabupaten Barito Kuala Kal Sel.</td></tr>
        </table>

        <p style="text-indent: 40px;">Akad Nikah tersebut akan dilaksanakan pada hari <b>'.$d['hari_akad'].'</b>, Tanggal <b>'.date('d-m-Y', strtotime($d['tgl_akad'])).'</b> pada Pukul <b>'.$d['waktu_akad'].' Wita</b> bertempat di <b>'.$d['tempat_akad'].'</b>.</p>
        
        <p>Dalam Hal ini kami menyutujui / memberikan dispensasi untuk dimaksud tersebut diatas selama tidak bertentangan dengan Peraturan Per Undang-undangan yang berlaku, mengingat alasan :</p>
        <ol style="margin-left: 20px;">
            <li>Waktu sebagaimana tersebut diatas sudah merupakan kesepakatan bersama bagi kedua belah pihak.</li>
            <li>Keluarga dan Pamili kedua belah pihak yang akan menyaksikan Akad Nikah sudah berada ditempat dan dalam waktu dekat akan bepergian jauh.</li>
        </ol>

        <p>Demikian Dispensasi ini diberikan untuk dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <table width="100%">
            <tr><td width="40%">Diberikan di</td><td>: Belawang</td></tr>
            <tr><td>Pada Tanggal</td><td>: '.date('d F Y', strtotime($d['tgl_surat'])).'</td></tr>
        </table>
        <div style="text-align: center; margin-top: 10px;">
            <b>CAMAT BELAWANG,</b>
            <br>
            '.$qr_img.'
            <br>
            '.$tanda_tangan_teks.'
        </div>
    </div>
</body>
</html>
';

ob_end_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Dispensasi_Nikah.pdf', array("Attachment" => false));
?>