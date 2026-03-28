<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }

$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_instansi WHERE id_instansi='$id'"));
$nama_lama = $d['nama_instansi'];

// Ambil data user terkait
$u = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE nama_lengkap='$nama_lama' AND level='instansi'"));

if(isset($_POST['update'])){
    $nama_baru = $_POST['nama_instansi'];
    $username_baru = $_POST['username'];
    
    // 1. Update tb_instansi
    $q1 = mysqli_query($koneksi, "UPDATE tb_instansi SET nama_instansi='$nama_baru' WHERE id_instansi='$id'");
    
    // 2. Update tb_pengguna (Nama & Username)
    if($u){
        $id_user = $u['id_pengguna'];
        $q2 = mysqli_query($koneksi, "UPDATE tb_pengguna SET nama_lengkap='$nama_baru', username='$username_baru' WHERE id_pengguna='$id_user'");
    } else {
        // Jika user tidak sengaja terhapus sebelumnya, buat ulang
        $pass = md5("123");
        $q2 = mysqli_query($koneksi, "INSERT INTO tb_pengguna (nama_lengkap, username, password, level) VALUES ('$nama_baru', '$username_baru', '$pass', 'instansi')");
    }

    if($q1){
        echo "<script>alert('Data Berhasil Diupdate');location='instansi.php';</script>";
    } else {
        echo "<script>alert('Gagal Update');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Instansi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php 
    $path = '../';
    include '../component/sidebar.php'; 
    ?>
    <div class="main-content">
        <div class="card card-green">
            <h3>Edit Instansi</h3>
            <form method="post">
                <div class="form-group">
                    <label>Nama Instansi</label>
                    <input type="text" name="nama_instansi" value="<?= $d['nama_instansi'] ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Username Login</label>
                    <input type="text" name="username" value="<?= ($u) ? $u['username'] : '' ?>" class="form-control" placeholder="Username login" required>
                </div>
                
                <div style="margin-top: 20px;">
                    <button name="update" class="btn btn-success"><i class="fas fa-save"></i> UPDATE</button>
                    <a href="instansi.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>