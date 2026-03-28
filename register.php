<?php
include 'config/config.php';

if(isset($_POST['register'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    $level = 'warga';


    $cek_user = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$username'");
    if(mysqli_num_rows($cek_user) > 0){
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $query = "INSERT INTO tb_pengguna (nama_lengkap, nik, no_hp, username, password, level) VALUES ('$nama', '$nik', '$no_hp', '$username', '$password', '$level')";
        if(mysqli_query($koneksi, $query)){
            echo "<script>alert('Registrasi Berhasil! Silahkan Login.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Registrasi Gagal!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Warga - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .login-card { width: 500px; }
        .register-link { margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <div class="header-title">REGISTRASI WARGA</div>
                <div class="header-subtitle">Silahkan lengkapi data diri Anda</div>
            </div>
            
            <div class="login-body">
                <form action="" method="post">
                    <div class="form-group-login">
                        <label class="form-label-login">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-input-login" placeholder="Masukkan nama lengkap..." required autocomplete="off">
                    </div>

                    <div class="form-group-login">
                        <label class="form-label-login">NIK</label>
                        <input type="text" name="nik" class="form-input-login" placeholder="Masukkan NIK..." required autocomplete="off">
                    </div>

                    <div class="form-group-login">
                        <label class="form-label-login">No. HP</label>
                        <input type="text" name="no_hp" class="form-input-login" placeholder="Masukkan nomor HP..." required autocomplete="off">
                    </div>
                    
                    <div class="form-group-login">
                        <label class="form-label-login">Username</label>
                        <input type="text" name="username" class="form-input-login" placeholder="Masukkan username..." required autocomplete="off">
                    </div>
                    
                    <div class="form-group-login">
                        <label class="form-label-login">Password</label>
                        <input type="password" name="password" class="form-input-login" placeholder="Masukkan password..." required>
                    </div>

                    <button type="submit" name="register" class="btn-login-submit">DAFTAR SEKARANG <i class="fas fa-user-plus"></i></button>
                </form>
                
                <div class="register-link">
                    Sudah punya akun? <a href="index.php" style="color: #0072ff; text-decoration: none; font-weight: 600;">Login di sini</a>
                </div>

                <div class="footer-link">
                    <p>&copy; <?= date('Y'); ?> Pemerintah Kabupaten Barito Kuala</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
