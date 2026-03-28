<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='asn'){ header("location:../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Arsip Surat Keluar - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px; font-weight: bold; }
        .bg-ttd { background: #4e73df; }
        .bg-selesai { background: #1cc88a; }
        .bg-ditolak { background: #e74a3b; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-user-tie"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Staff ASN</span>
        </div>
           <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="surat_diterima.php"><i class="fas fa-envelope-open-text"></i> Surat Diterima</a>
            <a href="acc_surat.php" ><i class="fas fa-check-double"></i> ACC Surat/Laporan</a>
            <a href="verifikasi_surat.php"><i class="fas fa-file-export"></i> Verifikasi Surat Keluar</a>
            <a href="arsip_surat_keluar.php"  class="active"><i class="fas fa-archive"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-archive"></i> Arsip Surat Keluar</h2>
            <p>Daftar surat keluar yang telah diproses.</p>
        </div>

        <div class="card">
            <table border="1" style="width:100%; border-collapse:collapse; border-color:#eee;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Tgl Surat</th>
                        <th style="padding:10px;">Pemohon</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Status</th>
                        <th width="10%" style="padding:10px;">File</th>
                        <th width="5%" style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT sk.*, dd.nama_p, dd.nama_l, di.nama as nama_usaha 
                                             FROM tb_surat_keluar sk 
                                             LEFT JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar 
                                             LEFT JOIN tb_detail_izin_usaha di ON sk.id_surat_keluar = di.id_surat_keluar
                                             WHERE sk.status != 'Menunggu' ORDER BY sk.tgl_surat DESC");
                    
                    while($d=mysqli_fetch_array($q)){ 
                        $status_class = 'bg-ttd';
                        if($d['status']=='Disetujui'){ $status_class = 'bg-selesai'; }
                        if($d['status']=='Ditolak'){ $status_class = 'bg-ditolak'; }

                        $detail = $d['perihal'];
                        $pemohon = "-";
                        $file_syarat = "";
                        $link_cetak = "";

                        if($d['tipe_surat'] == 'Dispensasi Nikah'){
                            $pemohon = $d['nama_p']." & ".$d['nama_l'];
                            if(isset($d['file_syarat'])) $file_syarat = $d['file_syarat']; // Fix: query might not select file_syarat if not aliased? 
                            // Query in asn/arsip_surat_keluar selects: sk.*, dd.nama_p, dd.nama_l, di.nama as nama_usaha.
                            // Does it select file_syarat? No. I need to update query too.
                            // I will update query in next step.
                            $link_cetak = "../admin/laporan/cetak_dispensasi.php";
                        } elseif($d['tipe_surat'] == 'Rekomendasi Izin Usaha'){
                            $pemohon = $d['nama_usaha'];
                            $link_cetak = "../admin/laporan/cetak_izin_usaha.php";
                        }
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px;"><?= $d['no_surat']; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $d['no_agenda']; ?></td>
                            <td style="padding:10px;"><?= date('d/m/Y', strtotime($d['tgl_surat'])); ?></td>
                            <td style="padding:10px;"><?= $pemohon; ?></td>
                            <td style="padding:10px;"><?= $detail; ?></td>
                            <td style="padding:10px; text-align:center;">
                                <span class="badge <?= $status_class; ?>"><?= $d['status']; ?></span>
                            </td>
                            <td style="padding:10px; text-align:center;">-</td>
                            <td style="padding:10px; text-align:center;">
                                <?php if($link_cetak != ""){ ?>
                                    <a href="<?= $link_cetak; ?>?id=<?= $d['id_surat_keluar']; ?>" target="_blank" class="btn btn-info" title="Cetak PDF">
                                        <i class="fas fa-print"></i> Cetak
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>