<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

if(isset($_GET['id'])){
    $id_aduan = mysqli_real_escape_string($koneksi, $_GET['id']);
    $id_user = $_SESSION['id_pengguna'];

    // Pastikan aduan masih status Menunggu dan milik user ybs
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_aduan WHERE id_aduan='$id_aduan' AND id_pengguna='$id_user' AND status='Menunggu'");
    $d = mysqli_fetch_array($cek);

    if($d){
        // Hapus file foto fisik jika ada
        if($d['foto'] != "" && file_exists('../assets/uploads/'.$d['foto'])){
            unlink('../assets/uploads/'.$d['foto']);
        }

        // Hapus data dari database
        if(mysqli_query($koneksi, "DELETE FROM tb_aduan WHERE id_aduan='$id_aduan'")){
            echo "<script>alert('Aduan Berhasil Dihapus!'); window.location='aduan.php';</script>";
        } else {
            echo "<script>alert('Gagal Menghapus Aduan!'); window.location='aduan.php';</script>";
        }
    } else {
        echo "<script>alert('Status aduan sudah berubah atau data tidak ditemukan!'); window.location='aduan.php';</script>";
    }
}
?>
