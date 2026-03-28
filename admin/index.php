<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../index.php"); }

$masuk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_surat_masuk"));
$keluar = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_surat_keluar"));
$instansi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_instansi"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php 
    $path = ''; // Root of admin
    include 'component/sidebar.php'; 
    ?>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Selamat Datang, Administrator</h2>
            <p>Panel Kontrol Utama Sistem Surat Menyurat Kecamatan.</p>
        </div>

        <div class="card-container">
            <a href="surat_masuk/surat_masuk.php" class="card card-blue" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-envelope-open-text"></i> Surat Masuk</h3>
                <h1 style="color:#2c3e50;"><?= $masuk; ?></h1>
                <p>Total surat masuk dari Instansi.</p>
            </a>
            <a href="surat_keluar/surat_keluar.php" class="card card-green" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-paper-plane"></i> Surat Keluar</h3>
                <h1 style="color:#2c3e50;"><?= $keluar; ?></h1>
                <p>Total surat keluar / rekomendasi.</p>
            </a>
          
            <a href="instansi/instansi.php" class="card" style="background: #1e3c72; color: white; text-decoration:none; display:block;">
                <h3 style="color:white;"><i class="fas fa-building"></i> Instansi</h3>
                <h1 style="color:white;"><?= $instansi; ?></h1>
                <p style="color:#ddd;">Jumlah instansi terdaftar.</p>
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
                    labels: ['Surat Masuk', 'Surat Keluar', 'Instansi'],
                    datasets: [{
                        label: 'Jumlah Data',
                        data: [<?= $masuk; ?>, <?= $keluar; ?>, <?= $instansi; ?>],
                        backgroundColor: ['#36b9cc', '#1cc88a', '#4e73df'],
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
</body>
</html>