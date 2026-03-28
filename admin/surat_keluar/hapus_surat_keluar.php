<?php
session_start();
include '../../config/config.php';

if($_SESSION['level']!='admin'){ 
    header("location:../../index.php"); 
    exit; 
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $cek_file = mysqli_query($koneksi, "SELECT file_syarat FROM tb_detail_dispensasi WHERE id_surat_keluar='$id'");
    $data = mysqli_fetch_array($cek_file);

    if($data && !empty($data['file_syarat'])){
        $path_file = "../../assets/uploads/" . $data['file_syarat'];
        if(file_exists($path_file)){
            unlink($path_file);
        }
    }

    $hapus_detail = mysqli_query($koneksi, "DELETE FROM tb_detail_dispensasi WHERE id_surat_keluar='$id'");
    $hapus_utama = mysqli_query($koneksi, "DELETE FROM tb_surat_keluar WHERE id_surat_keluar='$id'");

    if($hapus_utama){
        echo "<script>alert('Data Berhasil Dihapus'); window.location='surat_keluar.php';</script>";
    } else {
        echo "<script>alert('Gagal Menghapus Data'); window.location='surat_keluar.php';</script>";
    }
} else {
    header("location:index.php");
}
?>