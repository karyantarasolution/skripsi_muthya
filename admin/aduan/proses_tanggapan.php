<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }

if(isset($_POST['submit_tanggapan'])){
    $id_aduan = mysqli_real_escape_string($koneksi, $_POST['id_aduan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $tanggapan = mysqli_real_escape_string($koneksi, $_POST['tanggapan']);

    $query = "UPDATE tb_aduan SET status='$status', tanggapan='$tanggapan' WHERE id_aduan='$id_aduan'";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Tanggapan Berhasil Disimpan!'); window.location='aduan.php';</script>";
    } else {
        echo "<script>alert('Gagal Menyimpan Tanggapan!'); window.location='aduan.php';</script>";
    }
}
?>
