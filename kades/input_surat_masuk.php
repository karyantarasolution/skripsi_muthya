<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Surat Masuk - KASUWEB</title>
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
            <a href="input_surat_masuk.php" class="active"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="buat_surat.php"><i class="fas fa-paper-plane"></i> Buat Surat Keluar</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-envelope-open-text"></i> Pengajuan Surat Masuk</h2>
            <p>Silahkan pilih jenis layanan surat masuk yang diinginkan.</p>
        </div>

        <div class="card-container">
            <div class="card card-blue">
                <h3><i class="fas fa-paper-plane"></i> Kirim Surat</h3>
                <p>Kirim surat dinas atau umum ke Kecamatan.</p>
                <a href="form_surat_masuk.php" class="btn btn-primary">Pilih Layanan</a>
            </div>

            <div class="card card-orange">
                <h3><i class="fas fa-tasks"></i> Laporan Kinerja</h3>
                <p>Upload Laporan Kinerja Pegawai Desa.</p>
                <a href="input_kinerja.php" class="btn btn-warning">Pilih Layanan</a>
            </div>
        </div>
    </div>
</body>
</html>