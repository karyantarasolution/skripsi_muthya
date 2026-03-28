<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

if(isset($_POST['simpan'])){
    $id_user = $_SESSION['id_pengguna'];
    $id_instansi = mysqli_real_escape_string($koneksi, $_POST['id_instansi']);
    $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $tgl = date('Y-m-d');
    
    $foto = "";
    if($_FILES['foto']['name'] != ""){
        $rand = rand();
        $ekstensi =  array('png','jpg','jpeg');
        $filename = $_FILES['foto']['name'];
        $ukuran = $_FILES['foto']['size'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if(!in_array($ext,$ekstensi) ) {
            echo "<script>alert('Gagal, ekstensi file harus png, jpg, jpeg'); window.location='input_aduan.php';</script>";
            exit;
        }else{
            if($ukuran < 2044070){		
                $foto = $rand.'_'.$filename;
                move_uploaded_file($_FILES['foto']['tmp_name'], '../assets/uploads/'.$foto);
            }else{
                echo "<script>alert('Gagal, ukuran file terlalu besar'); window.location='input_aduan.php';</script>";
                exit;
            }
        }
    }

    $query = "INSERT INTO tb_aduan (id_pengguna, id_instansi, perihal, deskripsi, lokasi, foto, status, tgl_aduan) 
              VALUES ('$id_user', '$id_instansi', '$perihal', '$deskripsi', '$lokasi', '$foto', 'Menunggu', '$tgl')";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Aduan Berhasil Terkirim!'); window.location='aduan.php';</script>";
    } else {
        echo "<script>alert('Gagal Mengirim Aduan!'); window.location='input_aduan.php';</script>";
    }
}
?>
