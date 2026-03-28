<?php
session_start();
include '../../config/config.php';

if($_SESSION['level']!='admin'){ header("location:../../index.php"); exit; }

$id = $_GET['id'];
// Nama diambil dari parameter URL untuk menghapus user yang sesuai
$nama = urldecode($_GET['nama']); 

// 1. Hapus Instansi
$del_instansi = mysqli_query($koneksi, "DELETE FROM tb_instansi WHERE id_instansi='$id'");

// 2. Hapus Akun Login Terkait
$del_user = mysqli_query($koneksi, "DELETE FROM tb_pengguna WHERE nama_lengkap='$nama' AND level='instansi'");

if($del_instansi){
    echo "<script>alert('Instansi dan Akun Login Berhasil Dihapus'); window.location='instansi.php';</script>";
} else {
    echo "<script>alert('Gagal Menghapus Data'); window.location='instansi.php';</script>";
}
?>