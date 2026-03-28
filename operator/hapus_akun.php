<?php
include '../config/config.php';
$id = $_GET['id'];

session_start();
$user_login = $_SESSION['user']; 
$cek_user = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE id_pengguna='$id'"));

if($cek_user['username'] == $user_login){
    echo "<script>alert('Tidak bisa menghapus akun sendiri!');location='index.php';</script>";
} else {
    mysqli_query($koneksi, "DELETE FROM tb_pengguna WHERE id_pengguna='$id'");
    echo "<script>alert('Akun Berhasil Dihapus');location='index.php';</script>";
}
?>