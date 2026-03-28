<?php
session_start();
include '../config/config.php';

if($_SESSION['level']!='asn'){ header("location:../index.php"); exit; }

$id = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM tb_surat_masuk WHERE id_surat_masuk='$id'");

if($hapus){
    echo "<script>alert('Surat Berhasil Dihapus'); window.location='surat_diterima.php';</script>";
} else {
    echo "<script>alert('Gagal Menghapus Surat'); window.location='surat_diterima.php';</script>";
}
?>