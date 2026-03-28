<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='camat'){ header("location:../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Arsip Surat Keluar - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px; }
        .bg-menunggu { background: #f6c23e; }
        .bg-ttd { background: #4e73df; }
        .bg-selesai { background: #1cc88a; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-user-tie"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Camat</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="verifikasi_surat.php"><i class="fas fa-check-double"></i> Verifikasi Surat Keluar</a>
            <a href="surat_keputusan.php"><i class="fas fa-file-signature"></i> Verifikasi Surat Keputusan</a>
            <a href="arsip_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Arsip Surat Masuk</a>
            <a href="arsip_surat_keluar.php" class="active"><i class="fas fa-paper-plane"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-paper-plane"></i> Arsip Surat Keluar</h2>
            <p>Monitoring surat keluar, rekomendasi, dan dispensasi.</p>
        </div>

        <div class="card">
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f1f1f1;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Tgl Surat</th>
                        <th style="padding:10px;">Pemohon</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Status</th>
                        <th width="10%" style="padding:10px;">File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT sk.*, 
                                                     dd.nama_p, dd.nama_l, dd.file_syarat as file_nikah,
                                                     di.nama as nama_usaha, di.file_ktp
                                                     FROM tb_surat_keluar sk 
                                                     LEFT JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar 
                                                     LEFT JOIN tb_detail_izin_usaha di ON sk.id_surat_keluar = di.id_surat_keluar
                                                     ORDER BY sk.id_surat_keluar ASC");
                    
                    while($d = mysqli_fetch_array($query)){
                        $status_class = 'bg-menunggu';
                        if($d['status'] == 'Menunggu TTD') $status_class = 'bg-ttd';
                        if($d['status'] == 'Disetujui') $status_class = 'bg-selesai';
                        if($d['status'] == 'Ditolak') $status_class = 'bg-ditolak';

                        $detail = $d['perihal'];
                        $pemohon = "-";
                        $file = "";
                        $link_cetak = "";

                        if($d['tipe_surat'] == 'Dispensasi Nikah'){
                            $pemohon = $d['nama_p']." & ".$d['nama_l'];
                            $file = isset($d['file_nikah']) ? $d['file_nikah'] : '';
                        } elseif($d['tipe_surat'] == 'Rekomendasi Izin Usaha'){
                            $pemohon = $d['nama_usaha'];
                            $file = isset($d['file_ktp']) ? $d['file_ktp'] : '';
                        }
                    ?>
                    <tr>
                        <td style="text-align:center; padding:8px;"><?= $no++; ?></td>
                        <td style="padding:8px;"><?= $d['no_surat']; ?></td>
                        <td style="padding:8px; font-weight:bold;"><?= $d['no_agenda']; ?></td>
                        <td style="padding:8px;"><?= date('d/m/Y', strtotime($d['tgl_surat'])); ?></td>
                        <td style="padding:8px;"><?= $pemohon; ?></td>
                        <td style="padding:8px;"><?= $detail; ?></td>
                        <td style="text-align:center; padding:8px;">
                            <span class="badge <?= $status_class; ?>"><?= $d['status']; ?></span>
                        </td>
                        <td style="text-align:center; padding:8px;">
                             <?php if($file != ""){ ?>
                                <a href="../assets/uploads/<?= $file; ?>" target="_blank" class="btn btn-primary btn-sm" title="Lihat File Asli"><i class="fas fa-file-alt"></i></a>
                            <?php } else { echo "-"; } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>