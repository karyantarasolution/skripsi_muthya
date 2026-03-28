<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_instansi'];
    $user = $_POST['username'];
    $pass = md5("123"); // Password Default
    
    // 1. Simpan ke tabel Instansi
    $q1 = mysqli_query($koneksi, "INSERT INTO tb_instansi (nama_instansi) VALUES ('$nama')");
    
    // 2. Simpan ke tabel Pengguna (Buat Akun)
    $q2 = mysqli_query($koneksi, "INSERT INTO tb_pengguna (nama_lengkap, username, password, level) VALUES ('$nama', '$user', '$pass', 'instansi')");
    
    if($q1 && $q2){
        echo "<script>alert('Instansi dan Akun Login Berhasil Ditambahkan!'); window.location='instansi.php';</script>";
    } else {
        echo "<script>alert('Gagal Menambahkan Data! Pastikan Username belum dipakai.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Instansi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php 
    $path = '../';
    include '../component/sidebar.php'; 
    ?>
    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-plus-circle"></i> Tambah Instansi</h2>
            <p>Otomatis membuat akun login dengan password: <b>123</b></p>
        </div>
        <div class="card card-green">
            <form method="post">
                <div class="form-group">
                    <label>Nama Instansi</label>
                    <input type="text" name="nama_instansi" class="form-control" placeholder="Contoh: Dinas Pendidikan" required>
                </div>
                <div class="form-group">
                    <label>Username Login</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: disdik" required>
                </div>
                
                <div style="margin-top: 20px;">
                    <button name="simpan" class="btn btn-success"><i class="fas fa-save"></i> SIMPAN</button>
                    <a href="instansi.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>