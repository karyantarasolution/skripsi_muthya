<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

if(isset($_POST['update'])){
    $id_aduan = mysqli_real_escape_string($koneksi, $_POST['id_aduan']);
    $id_user = $_SESSION['id_pengguna'];
    $id_instansi = mysqli_real_escape_string($koneksi, $_POST['id_instansi']);
    $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    
    // Pastikan aduan masih status Menunggu dan milik user ybs
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_aduan WHERE id_aduan='$id_aduan' AND id_pengguna='$id_user' AND status='Menunggu'");
    $d = mysqli_fetch_array($cek);

    if(!$d){
        echo "<script>alert('Gagal! Aduan tidak ditemukan atau sudah diproses.'); window.location='aduan.php';</script>";
        exit;
    }

    $foto_baru = $d['foto'];
    
    if($_FILES['foto']['name'] != ""){
        $rand = rand();
        $ekstensi =  array('png','jpg','jpeg');
        $filename = $_FILES['foto']['name'];
        $ukuran = $_FILES['foto']['size'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if(!in_array($ext,$ekstensi) ) {
            echo "<script>alert('Gagal, ekstensi file harus png, jpg, jpeg'); window.location='edit_aduan.php?id=$id_aduan';</script>";
            exit;
        }else{
            if($ukuran < 2044070){		
                // Hapus foto lama jika ada
                if($d['foto'] != "" && file_exists('../assets/uploads/'.$d['foto'])){
                    unlink('../assets/uploads/'.$d['foto']);
                }
                
                $foto_baru = $rand.'_'.$filename;
                move_uploaded_file($_FILES['foto']['tmp_name'], '../assets/uploads/'.$foto_baru);
            }else{
                echo "<script>alert('Gagal, ukuran file terlalu besar'); window.location='edit_aduan.php?id=$id_aduan';</script>";
                exit;
            }
        }
    }

    $query = "UPDATE tb_aduan SET 
              id_instansi = '$id_instansi', 
              perihal = '$perihal', 
              deskripsi = '$deskripsi', 
              lokasi = '$lokasi', 
              foto = '$foto_baru' 
              WHERE id_aduan = '$id_aduan'";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Aduan Berhasil Diperbarui!'); window.location='aduan.php';</script>";
    } else {
        echo "<script>alert('Gagal Memperbarui Aduan!'); window.location='edit_aduan.php?id=$id_aduan';</script>";
    }
}
?>
