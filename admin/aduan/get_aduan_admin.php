<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ exit; }

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$data = mysqli_query($koneksi, "SELECT a.*, p.nama_lengkap, p.nik, i.nama_instansi FROM tb_aduan a JOIN tb_pengguna p ON a.id_pengguna=p.id_pengguna JOIN tb_instansi i ON a.id_instansi=i.id_instansi WHERE a.id_aduan='$id'");
$d = mysqli_fetch_assoc($data);

header('Content-Type: application/json');
echo json_encode($d);
?>
