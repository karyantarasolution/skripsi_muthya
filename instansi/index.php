<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }

$user_log = $_SESSION['user'];
$nama_pengguna = $_SESSION['nama_lengkap'];

$id_instansi = 0;

// Dynamic check: Get id_instansi based on logged in user's full name (which seems to match instansi name in some cases) or mapping logic.
// In tb_pengguna, current users are: 'Puskesmas Belawang', 'Dinas Pendidikan', etc.
// In tb_instansi, names are: 'Puskesmas Belawang', etc.
// Let's match by name if possible, OR if we don't have a direct link in tb_pengguna, we might need to assume.
// However, the cleanest way is if tb_pengguna had id_instansi reference. It doesn't.
// But we migrated 'kades' user to 'instansi' level.
// Let's use string matching or a specific check.

if($user_log == 'kades') $id_instansi = 1; // Kantor Kepala Desa
elseif($user_log == 'puskesmas') $id_instansi = 2;
elseif($user_log == 'dispen') $id_instansi = 3;
elseif($user_log == 'dpmd') $id_instansi = 4;
elseif($user_log == 'sekda') $id_instansi = 5;
else {
     // Fallback: Try to match nama_lengkap with nama_instansi
     $q_find = mysqli_query($koneksi, "SELECT id_instansi FROM tb_instansi WHERE nama_instansi LIKE '%$nama_pengguna%'");
     if($d_find = mysqli_fetch_array($q_find)){
         $id_instansi = $d_find['id_instansi'];
     }
}

$q_masuk = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_surat_masuk WHERE id_instansi='$id_instansi'");
$d_masuk = mysqli_fetch_assoc($q_masuk);
$total_masuk = $d_masuk['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Instansi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-building"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Instansi</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="input_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Selamat Datang, <?php echo $nama_pengguna; ?></h2>
            <p>Panel Pengiriman Surat Dinas ke Kecamatan.</p>
        </div>

        <div class="card-container">
            <a href="input_surat_masuk.php" class="card card-blue" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-envelope-open-text"></i> Surat Masuk</h3>
                <h1 style="color:#2c3e50;"><?= $total_masuk; ?></h1>
                <p>Surat yang telah dikirim ke Kecamatan.</p>
            </a>

            <a href="arsip_surat.php" class="card card-green" style="text-decoration:none; display:block;">
                <h3><i class="fas fa-archive"></i> Arsip</h3>
                <p>Riwayat surat dan cetak bukti.</p>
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
                    labels: ['Surat Terkirim'],
                    datasets: [{
                        label: 'Jumlah Data',
                        data: [<?= $total_masuk; ?>],
                        backgroundColor: ['#36b9cc'],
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