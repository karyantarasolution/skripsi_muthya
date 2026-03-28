<?php
session_start();
include 'config/config.php';

if(isset($_POST['login'])){
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    $p = md5($_POST['password']); 

    $cek = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$u' AND password='$p'");
    
    if(mysqli_num_rows($cek) > 0){
        $d = mysqli_fetch_array($cek);
        $_SESSION['id_pengguna'] = $d['id_pengguna'];
        $_SESSION['nama_lengkap'] = $d['nama_lengkap'];
        $_SESSION['user'] = $d['username'];
        $_SESSION['level'] = $d['level'];

        if($d['level'] == "admin"){
            header("location:admin/index.php");
        }else if($d['level'] == "camat"){
            header("location:camat/index.php");
        }else if($d['level'] == "asn"){
            header("location:asn/index.php");
        }else if($d['level'] == "kades"){
            header("location:kades/index.php");
        }else if($d['level'] == "instansi"){
            if($d['username'] == 'kades' || $d['nama_lengkap'] == 'Kantor Kepala Desa'){
                header("location:kades/index.php");
            } else {
                header("location:instansi/index.php");
            }
        }else if($d['level'] == "operator"){
            header("location:operator/index.php");
        }else if($d['level'] == "warga"){
            header("location:warga/index.php");
        }else{
            header("location:index.php");
        }
    }else{
        echo "<script>alert('Username atau Password Salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <div class="header-title">KASUWEB</div>
                <div class="header-subtitle">Aplikasi Kearsipan Surat Kecamatan Belawang</div>
            </div>
            
            <div class="login-body">
                <center>
                    <img src="assets/logo.jpeg" alt="Logo" style="width: 80px; margin-bottom: 20px;">
                </center>

                <h3 class="app-logo" style="font-size: 20px; margin-bottom: 20px;">SILAHKAN LOGIN</h3>
                
                <form action="" method="post">
                    <div class="form-group-login">
                        <label class="form-label-login">Username</label>
                        <input type="text" name="username" class="form-input-login" placeholder="Masukkan username..." required autocomplete="off">
                    </div>
                    
                    <div class="form-group-login">
                        <label class="form-label-login">Password</label>
                        <input type="password" name="password" class="form-input-login" placeholder="Masukkan password..." required>
                    </div>

                    <button type="submit" name="login" class="btn-login-submit">MASUK SEKARANG <i class="fas fa-arrow-right"></i></button>
                </form>
                
                <div class="footer-link">
                    <p>Belum punya akun warga? <a href="register.php">Registrasi di sini</a></p>
                    <p>&copy; <?= date('Y'); ?> Pemerintah Kabupaten Barito Kuala</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>