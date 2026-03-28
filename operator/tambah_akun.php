<?php
session_start();
include '../config/config.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $user = $_POST['username'];
    $pass = md5($_POST['password']);
    $level = $_POST['level'];
    
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$user'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah ada!');</script>";
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_pengguna (nama_lengkap, username, password, level) VALUES ('$nama', '$user', '$pass', '$level')");
        echo "<script>alert('Akun Berhasil Ditambahkan');location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Akun - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-archive"></i> KASUWEB</span>
            <span class="sidebar-role">Operator Panel</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="fas fa-users-cog"></i> Kelola Akun</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="card card-blue">
            <h3><i class="fas fa-user-plus"></i> Tambah Akun Baru</h3>
            <form method="post">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Level Akses</label>
                    <select name="level" class="form-control" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="admin">Admin</option>
                        <option value="camat">Camat</option>
                        <option value="operator">Operator</option>
                    </select>
                </div>
                <button type="submit" name="simpan" class="btn btn-primary">SIMPAN</button>
                <a href="index.php" class="btn btn-danger">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>