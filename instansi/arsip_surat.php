<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }

$user_log = $_SESSION['user'];
$id_instansi = 0;

if($user_log == 'puskesmas') $id_instansi = 2;
elseif($user_log == 'dispen') $id_instansi = 3;
elseif($user_log == 'dpmd') $id_instansi = 4;
elseif($user_log == 'sekda') $id_instansi = 5;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Arsip Surat - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 15px; color: white; font-size: 11px; font-weight: bold; }
        .bg-masuk { background-color: #4e73df; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-building"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Instansi</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="input_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="arsip_surat.php" class="active"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-history"></i> Riwayat Pengiriman Surat</h2>
            <p>Daftar surat yang dikirim ke Admin Kecamatan.</p>
        </div>

        <div class="card">
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f1f1f1;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">Tanggal</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Status</th>
                        <th style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q = mysqli_query($koneksi, "SELECT * FROM tb_surat_masuk WHERE id_instansi='$id_instansi' ORDER BY id_surat_masuk ASC");
                    while($d = mysqli_fetch_array($q)){
                    ?>
                    <tr>
                        <td style="text-align:center; padding:8px;"><?= $no++; ?></td>
                        <td style="padding:8px;"><?= $d['no_agenda']; ?></td>
                        <td style="padding:8px;"><?= $d['no_surat']; ?></td>
                        <td style="padding:8px;"><?= date('d-m-Y', strtotime($d['tgl_surat'])); ?></td>
                        <td style="padding:8px;"><?= $d['perihal']; ?></td>
                        <td style="text-align:center;"><span class="badge bg-masuk">TERKIRIM</span></td>
                         <td style="text-align:center; padding:8px;">
                            <?php if(!empty($d['file_surat'])) { ?>
                                <a href="../assets/uploads/<?= $d['file_surat']; ?>" target="_blank" class="btn btn-primary btn-sm" title="Lihat File Asli"><i class="fas fa-file-alt"></i></a>
                            <?php } ?>
                            <a href="edit_surat_masuk.php?id=<?= $d['id_surat_masuk']; ?>" class="btn btn-warning btn-sm" title="Edit Surat"><i class="fas fa-edit"></i></a>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>