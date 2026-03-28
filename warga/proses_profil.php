<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

if(isset($_POST['update'])){
    $id_user = $_SESSION['id_pengguna'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $password = $_POST['password'];

    if($password == ""){
        $query = "UPDATE tb_pengguna SET nama_lengkap='$nama', nik='$nik', no_hp='$no_hp' WHERE id_pengguna='$id_user'";
    } else {
        $p_hash = md5($password);
        $query = "UPDATE tb_pengguna SET nama_lengkap='$nama', nik='$nik', no_hp='$no_hp', password='$p_hash' WHERE id_pengguna='$id_user'";
    }

    if(mysqli_query($koneksi, $query)){
        $_SESSION['nama_lengkap'] = $nama; // Update session name
        echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='profil.php';</script>";
    } else {
        echo "<script>alert('Gagal Memperbarui Profil!'); window.location='profil.php';</script>";
    }
}
?>
