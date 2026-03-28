<?php
require '../../vendor/autoload.php';
include '../../config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Base64 Logo
$path = '../../assets/logo.jpeg';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data_img = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data_img);

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$query = mysqli_query($koneksi, "SELECT a.*, p.nama_lengkap, p.nik, i.nama_instansi FROM tb_aduan a JOIN tb_pengguna p ON a.id_pengguna=p.id_pengguna JOIN tb_instansi i ON a.id_instansi=i.id_instansi WHERE a.id_aduan='$id'");
$d = mysqli_fetch_array($query);

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Bukti Pengaduan Warga</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.6; }
        .header { width: 100%; border-bottom: 3px solid black; padding-bottom: 5px; margin-bottom: 20px; text-align: center; }
        .title { font-weight: bold; text-decoration: underline; text-align: center; font-size: 14pt; margin-bottom: 30px; }
        .content-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .content-table td { padding: 8px; vertical-align: top; }
        .label { font-weight: bold; width: 30%; }
        .box { border: 1px solid #ccc; padding: 15px; margin-top: 10px; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <table width="100%">
            <tr>
                <td width="15%"><img src="'.$base64.'" width="70"></td>
                <td width="85%" align="center">
                    <div style="font-size: 14pt; font-weight: bold;">PEMERINTAH KABUPATEN BARITO KUALA</div>
                    <div style="font-size: 16pt; font-weight: bold;">KECAMATAN BELAWANG</div>
                    <div style="font-size: 10pt;">Jl. Belawang RT. 3 No. 3 Kode Pos 70563</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="title">BUKTI PENGADUAN WARGA</div>

    <table class="content-table">
        <tr>
            <td class="label">ID Pengaduan</td>
            <td>: ADU-'.str_pad($d['id_aduan'], 5, "0", STR_PAD_LEFT).'</td>
        </tr>
        <tr>
            <td class="label">Tanggal Lapor</td>
            <td>: '.date('d F Y', strtotime($d['tgl_aduan'])).'</td>
        </tr>
        <tr>
            <td class="label">Nama Pengadu</td>
            <td>: '.$d['nama_lengkap'].'</td>
        </tr>
        <tr>
            <td class="label">NIK</td>
            <td>: '.$d['nik'].'</td>
        </tr>
        <tr>
            <td class="label">Instansi Tujuan</td>
            <td>: '.$d['nama_instansi'].'</td>
        </tr>
        <tr>
            <td class="label">Perihal</td>
            <td>: '.$d['perihal'].'</td>
        </tr>
    </table>

    <div style="font-weight: bold; margin-bottom: 5px;">Deskripsi Laporan:</div>
    <div class="box">'.nl2br($d['deskripsi']).'</div>

    <div style="font-weight: bold; margin-top: 20px; margin-bottom: 5px;">Tanggapan Admin:</div>
    <div class="box" style="background-color: #f9f9f9;">
        '.($d['tanggapan'] ? nl2br($d['tanggapan']) : '<em>Belum ditanggapi</em>').'
        <br><br>
        <strong>Status: '.$d['status'].'</strong>
    </div>

    <div class="footer">
        <p>Dicetak pada: '.date('d/m/Y H:i').'</p>
        <p>Admin KASUWEB</p>
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Bukti_Aduan_'.str_pad($id, 5, '0', STR_PAD_LEFT).'.pdf', array("Attachment" => false));
?>
