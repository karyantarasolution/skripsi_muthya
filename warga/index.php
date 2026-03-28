<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

$id_user = $_SESSION['id_pengguna'];
$aduan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_aduan WHERE id_pengguna='$id_user'"));
$selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_aduan WHERE id_pengguna='$id_user' AND status='Selesai'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Warga - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php include 'component/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Halo, <?= $_SESSION['nama_lengkap']; ?></h2>
            <p>Anda login sebagai Warga. Silahkan gunakan fitur Aduan untuk memberikan saran atau masukan kepada instansi.</p>
        </div>

        <div class="card-container">
            <a href="aduan.php" class="card card-blue" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-edit"></i> Total Aduan Saya</h3>
                <h1 style="color:#2c3e50;"><?= $aduan; ?></h1>
                <p>Klik untuk melihat riwayat aduan Anda.</p>
            </a>
            
            <a href="aduan.php" class="card card-green" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-check-circle"></i> Aduan Selesai</h3>
                <h1 style="color:#2c3e50;"><?= $selesai; ?></h1>
                <p>Jumlah aduan yang sudah ditanggapi dan selesai.</p>
            </a>
            
            <a href="input_aduan.php" class="card card-orange" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-plus-circle"></i> Buat Aduan Baru</h3>
                <p>Sampaikan aspirasi, saran, atau keluhan Anda langsung ke Admin Desa.</p>
                <div class="btn btn-warning" style="margin-top: 15px;">BUAT SEKARANG</div>
            </a>
        </div>
    </div>
</body>
</html>
