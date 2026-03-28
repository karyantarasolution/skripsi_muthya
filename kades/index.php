<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }

$user_log = $_SESSION['user'];
$id_user = $_SESSION['id_pengguna'];
$nama_kades = $_SESSION['nama_lengkap'];

$q_masuk = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_surat_masuk WHERE id_instansi='1'");
$d_masuk = mysqli_fetch_assoc($q_masuk);
$total_masuk = $d_masuk['total'];

$q_keluar = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_surat_keluar WHERE id_pengguna='$id_user'");
$d_keluar = mysqli_fetch_assoc($q_keluar);
$total_keluar = $d_keluar['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kades - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-user-tie"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Kepala Desa</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="input_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="buat_surat.php"><i class="fas fa-paper-plane"></i> Buat Surat Keluar</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Selamat Datang, <?php echo $nama_kades; ?></h2>
            <p>Panel pengelolaan surat menyurat Kepala Desa.</p>
        </div>

        <div class="card-container">
            <a href="input_surat_masuk.php" class="card card-blue" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-envelope-open-text"></i> Surat Masuk</h3>
                <h1 style="color:#2c3e50;"><?= $total_masuk; ?></h1>
                <p>Surat dikirim ke Kecamatan.</p>
            </a>

            <a href="buat_surat.php" class="card card-green" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-paper-plane"></i> Surat Keluar</h3>
                <h1 style="color:#2c3e50;"><?= $total_keluar; ?></h1>
                <p>Surat layanan warga (Dispensasi, dll).</p>
            </a>

            <a href="arsip_surat.php" class="card card-orange" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-archive"></i> Arsip</h3>
                <p>Semua riwayat surat.</p>
            </a>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3><i class="fas fa-chart-bar"></i> Statistik Surat</h3>
            <canvas id="suratChart" style="max-height: 400px;"></canvas>
        </div>

        <div class="card" style="margin-top: 30px;">
            <p style="text-align: center; color: #888;">
                <i class="fas fa-info-circle"></i> Grafik menampilkan jumlah surat yang Anda kirim.
            </p>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('suratChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Surat Kami Kirim (Masuk ke Camat)', 'Layanan Warga (Keluar)'],
                    datasets: [{
                        label: 'Jumlah Data',
                        data: [<?= $total_masuk; ?>, <?= $total_keluar; ?>],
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