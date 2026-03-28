<?php
session_start();
include '../config/config.php';
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE id_pengguna='$id'"));

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $user = $_POST['username'];
    $level = $_POST['level'];
    
    if(!empty($_POST['password'])){
        $pass = md5($_POST['password']);
        mysqli_query($koneksi, "UPDATE tb_pengguna SET nama_lengkap='$nama', username='$user', password='$pass', level='$level' WHERE id_pengguna='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE tb_pengguna SET nama_lengkap='$nama', username='$user', level='$level' WHERE id_pengguna='$id'");
    }
    
    echo "<script>alert('Data Akun Diupdate');location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Akun - KASUWEB</title>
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
        <div class="card card-green">
            <h3><i class="fas fa-user-edit"></i> Edit Data Akun</h3>
            <form method="post">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $d['nama_lengkap'] ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= $d['username'] ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" name="password" class="form-control" placeholder="Isi password baru jika ingin mengganti">
                </div>
                <div class="form-group">
                    <label>Level Akses</label>
                    <select name="level" class="form-control" required>
                        <option value="admin" <?= ($d['level']=='admin')?'selected':'' ?>>Admin</option>
                        <option value="camat" <?= ($d['level']=='camat')?'selected':'' ?>>Camat</option>
                        <option value="operator" <?= ($d['level']=='operator')?'selected':'' ?>>Operator</option>
                    </select>
                </div>
                <button type="submit" name="update" class="btn btn-success">UPDATE</button>
                <a href="index.php" class="btn btn-danger">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>