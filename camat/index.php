<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='camat'){ header("location:../index.php"); }

$masuk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_surat_masuk"));
$keluar = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_surat_keluar"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Camat - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-user-tie"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Camat</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="verifikasi_surat.php"><i class="fas fa-check-double"></i> Verifikasi Surat Keluar</a>
            <a href="surat_keputusan.php"><i class="fas fa-file-signature"></i> Verifikasi Surat Keputusan</a>
            <a href="arsip_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Arsip Surat Masuk</a>
            <a href="arsip_surat_keluar.php"><i class="fas fa-paper-plane"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Selamat Datang, Bapak Camat</h2>
            <p>Panel monitoring dan verifikasi surat.</p>
        </div>

        <div class="card-container">
            <a href="arsip_surat_masuk.php" class="card card-blue" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-envelope-open-text"></i> Surat Masuk</h3>
                <h1 style="color:#2c3e50;"><?= $masuk; ?></h1>
                <p>Total surat dari Instansi/Dinas.</p>
            </a>

            <a href="arsip_surat_keluar.php" class="card card-green" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-paper-plane"></i> Surat Keluar</h3>
                <h1 style="color:#2c3e50;"><?= $keluar; ?></h1>
                <p>Total surat keluar / rekomendasi.</p>
            </a>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3><i class="fas fa-chart-bar"></i> Statistik Surat</h3>
            <canvas id="suratChart" style="max-height: 400px;"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('suratChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Surat Masuk', 'Surat Keluar'],
                    datasets: [{
                        label: 'Jumlah Data',
                        data: [<?= $masuk; ?>, <?= $keluar; ?>],
                        backgroundColor: ['#36b9cc', '#1cc88a'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
        </div>
    </div>
</body>
</html>