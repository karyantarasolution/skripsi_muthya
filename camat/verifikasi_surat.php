<?php
session_start();
include '../config/config.php';
if(!isset($_SESSION['level']) || $_SESSION['level'] != 'camat'){ header("location:../index.php"); }

if(isset($_GET['acc'])){
    $id = $_GET['acc'];
    $qr_key = md5($id . time());
    
    $q = mysqli_query($koneksi, "UPDATE tb_surat_keluar SET status='Disetujui', qrcode_key='$qr_key' WHERE id_surat_keluar='$id'");
    
    if($q){ echo "<script>alert('Surat Berhasil Di-ACC dan Ditandatangani!');location='verifikasi_surat.php';</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Surat Keluar - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px; font-weight: bold; }
        .bg-ttd { background: #4e73df; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-archive"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Camat</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="verifikasi_surat.php" class="active"><i class="fas fa-check-double"></i> Verifikasi Surat Keluar</a>
            <a href="surat_keputusan.php"><i class="fas fa-file-signature"></i> Verifikasi Surat Keputusan</a>
            <a href="arsip_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Arsip Surat Masuk</a>
            <a href="arsip_surat_keluar.php"><i class="fas fa-paper-plane"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-file-signature"></i> Verifikasi & ACC Surat</h2>
            <p>Daftar surat yang menunggu persetujuan dan tanda tangan digital Anda.</p>
        </div>

        <div class="card">
            <table border="1" style="width:100%; border-collapse:collapse; border-color:#eee;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:10px;">No</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Tanggal</th>
                        <th style="padding:10px;">Perihal / Detail</th>
                        <th style="padding:10px;">Status</th>
                        <th style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT sk.*, dd.nama_p, dd.nama_l FROM tb_surat_keluar sk 
                                             LEFT JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar 
                                             WHERE sk.status='Menunggu TTD' ORDER BY sk.tgl_surat ASC");
                    if(mysqli_num_rows($q) > 0){
                        while($d=mysqli_fetch_array($q)){ 
                            $detail = $d['perihal'];
                            if($d['tipe_surat'] == 'Dispensasi Nikah' && !empty($d['nama_p'])){
                                $detail .= "<br><small style='color:#666;'>Mempelai: ".$d['nama_p']." & ".$d['nama_l']."</small>";
                            }
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px;"><?= $d['no_surat']; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $d['no_agenda']; ?></td>
                            <td style="padding:10px;"><?= date('d-m-Y', strtotime($d['tgl_surat'])); ?></td>
                            <td style="padding:10px;"><?= $detail; ?></td>
                            <td style="padding:10px; text-align:center;">
                                <span class="badge bg-ttd">Menunggu ACC</span>
                            </td>
                            <td style="padding:10px; text-align:center;">
                                <a href="verifikasi_surat.php?acc=<?= $d['id_surat_keluar']; ?>" class="btn btn-primary" onclick="return confirm('ACC surat ini dan generate Tanda Tangan Digital?')">
                                    <i class="fas fa-check-circle"></i> ACC SURAT
                                </a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>Tidak ada surat yang perlu di-ACC.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>