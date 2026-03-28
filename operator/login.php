<?php
session_start();
include '../config/config.php';

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']);
    
    $q = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$u' AND password='$p' AND level='operator'");
    
    if(mysqli_num_rows($q) > 0){
        $d = mysqli_fetch_assoc($q);
        $_SESSION['user'] = $d['username'];
        $_SESSION['level'] = $d['level'];
        header("Location: index.php"); 
    } else {
        echo "<script>alert('Login Gagal! Pastikan Anda adalah Operator.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Operator - KASUWEB</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-page {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .login-header {
            background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
        }
        .app-logo {
            color: #11998e;
            background: linear-gradient(90deg, #11998e, #38ef7d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-login-submit {
            background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
        }
        .btn-login-submit:hover {
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
        }
        .form-input-login:focus {
            border-color: #11998e;
            box-shadow: 0 0 0 4px rgba(17, 153, 142, 0.1);
        }
    </style>
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-header">
            <div class="header-title">Portal Operator</div>
            <div class="header-subtitle">Kecamatan Belawang</div>
        </div>
        <div class="login-body">
            <span class="app-logo">KASUWEB</span>
            <form method="post">
                <div class="form-group-login">
                    <label class="form-label-login">Username</label>
                    <input type="text" name="username" class="form-input-login" required autocomplete="off">
                </div>
                <div class="form-group-login">
                    <label class="form-label-login">Password</label>
                    <input type="password" name="password" class="form-input-login" required>
                </div>
                <button type="submit" name="login" class="btn-login-submit">Masuk sebagai Operator</button>
            </form>
            <div class="footer-link">
                <a href="../index.php">Kembali ke Login Utama</a>
            </div>
        </div>
    </div>
</body>
</html>