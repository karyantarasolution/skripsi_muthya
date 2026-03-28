<?php
require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT sk.*, di.* FROM tb_surat_keluar sk 
                                 JOIN tb_detail_izin_usaha di ON sk.id_surat_keluar = di.id_surat_keluar 
                                 WHERE sk.id_surat_keluar='$id'");
$d = mysqli_fetch_array($query);

$qr_img = "";
$tanda_tangan_teks = "<br><br><br><br><b>( ..................................... )</b>"; 

if($d['status'] == 'Disetujui' && !empty($d['qrcode_key'])){
    // Generate QR Code URL
    $qr_content = "Ditandatangani oleh Camat Belawang. Validasi: " . $d['qrcode_key'];
    $url_api = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_content);
    
    // Konfigurasi stream context untuk bypass SSL (penting untuk localhost/laragon)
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
        $qr_img = '<img src="'.$base64_qr.'" style="width:85px; height:85px;">';
    } else {
        // Fallback jika gagal ambil API (misal internet mati)
        $qr_img = '<div style="width:80px; height:80px; border:1px solid #000; text-align:center; padding-top:25px; font-size:10px;">QR CODE<br>ERROR</div>';
    }

    $tanda_tangan_teks = "<b><u>( RUSDIANSYAH, S.AP )</u></b><br>PEMBINA TINGKAT I<br>NIP. 19680407 198903 1 008"; 
} else {
    $qr_img = '<div style="width:80px; height:80px; border:1px dashed #ccc; text-align:center; padding-top:25px; font-size:10px;">DRAFT</div>';
}

$path = '../../assets/logo.jpeg';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64_logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$no_agenda = (!empty($d['no_agenda']) && $d['no_agenda'] != '-') ? $d['no_agenda'] : $d['no_surat'];
if($no_agenda == '' || $no_agenda == '-') $no_agenda = '.....';

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Rekomendasi Izin Usaha</title>
    <style>
        @page { margin: 1.5cm 2.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.5; }
        .header-table { width: 100%; border-bottom: 3px solid black; margin-bottom: 5px; }
        .header-table td { text-align: center; vertical-align: middle; }
        .title-1 { font-size: 14pt; font-weight: bold; margin: 0; }
        .title-2 { font-size: 16pt; font-weight: bold; margin: 0; text-transform: uppercase; }
        .address { font-size: 10pt; margin: 0; }
        .surat-title { text-align: center; font-weight: bold; text-decoration: underline; font-size: 14pt; margin-top: 20px; letter-spacing: 1px; }
        .surat-nomor { text-align: center; margin-top: 0; margin-bottom: 20px; font-size: 12pt; }
        .content { text-align: justify; }
        .table-data { width: 100%; margin-left: 20px; margin-bottom: 20px; }
        .table-data td { vertical-align: top; padding: 2px; }
        .footer { float: right; width: 300px; text-align: left; margin-top: 30px; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="15%"><img src="'.$base64_logo.'" width="75"></td>
            <td width="85%">
                <div class="title-1">PEMERINTAH KABUPATEN BARITO KUALA</div>
                <div class="title-2">KECAMATAN BELAWANG</div>
                <div class="address">Jl. Belawang RT. 03 No. 3 Telp. (0811) 5111751 Belawang 70563</div>
            </td>
        </tr>
    </table>

    <div class="surat-title">REKOMENDASI</div>
    <div class="surat-nomor">Nomor : 503 / '.$no_agenda.' - BEL / '.date('Y').'</div>

    <div class="content">
        <p>Yang bertanda tangan dibawah ini :</p>
        <table class="table-data">
            <tr><td width="25%">Nama</td><td width="5%">:</td><td><b>RUSDIANSYAH, S.AP</b></td></tr>
            <tr><td>NIP</td><td>:</td><td>19680407 198903 1 008</td></tr>
            <tr><td>Jabatan</td><td>:</td><td>Camat Belawang</td></tr>
        </table>

        <p style="text-indent: 40px; line-height: 1.6;">Dengan ini memberikan rekomendasi kepada Saudara <b>'.strtoupper($d['nama']).'</b> beralamat di '.$d['alamat'].' yang memohon '.$d['usaha'].', yang terletak di '.$d['lokasi_usaha'].'.</p>
        
        <p style="text-indent: 40px;">Bagi kami tidak keberatan sepanjang memenuhi persyaratan dan yang bersangkutan selalu mentaati segala peraturan pemerintah yang berlaku.</p>
        
        <p style="text-indent: 40px;">Demikian surat rekomendasi ini diberikan untuk dapat dipergunakan sebagaimana mestinya.</p>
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

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Rekomendasi_Izin_Usaha.pdf', array("Attachment" => false));
?>