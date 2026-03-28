<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Surat - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-user-tie"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Kepala Desa</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="input_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="buat_surat.php" class="active"><i class="fas fa-paper-plane"></i> Buat Surat Keluar</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-paper-plane"></i> Buat Surat Keluar & Laporan</h2>
            <p>Pilih jenis surat atau laporan yang ingin diajukan.</p>
        </div>

        <div class="card-container">
            <div class="card card-blue">
                <h3><i class="fas fa-heart"></i> Dispensasi Nikah</h3>
                <p>Surat keterangan nikah kurang dari 10 hari.</p>
                <a href="input_dispensasi.php" class="btn btn-primary">Buat Surat</a>
            </div>

            <div class="card card-green">
                <h3><i class="fas fa-store"></i> Izin Usaha</h3>
                <p>Surat rekomendasi usaha warga.</p>
                <a href="input_izin_usaha.php" class="btn btn-success">Buat Surat</a>
            </div>

          
        </div>
    </div>
</body>
</html>