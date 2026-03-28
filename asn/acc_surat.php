<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='asn'){ header("location:../index.php"); }

if(isset($_GET['acc_id'])){
    $id_acc = $_GET['acc_id'];
    $acc = mysqli_query($koneksi, "UPDATE tb_surat_masuk SET status='Selesai' WHERE id_surat_masuk='$id_acc'");
    if($acc){ echo "<script>alert('Surat Telah Di-ACC!'); window.location='acc_surat.php';</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ACC Surat - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px; font-weight: bold; }
        .bg-wait { background-color: #f6c23e; }
        .bg-done { background-color: #1cc88a; }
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
            <a href="acc_surat.php" class="active"><i class="fas fa-check-double"></i> ACC Surat/Laporan</a>
            <a href="verifikasi_surat.php"><i class="fas fa-file-export"></i> Verifikasi Surat Keluar</a>
            <a href="arsip_surat_keluar.php"><i class="fas fa-archive"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-check-double"></i> ACC Surat & Laporan</h2>
            <p>Daftar surat yang sudah diberi agenda oleh Admin dan menunggu persetujuan.</p>
        </div>

        <div class="card">
            <table border="1" style="width:100%; border-collapse:collapse; border-color:#eee;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Pengirim</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">File</th>
                        <th style="padding:10px;">Status</th>
                        <th width="10%" style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT sm.*, i.nama_instansi 
                                             FROM tb_surat_masuk sm 
                                             JOIN tb_instansi i ON sm.id_instansi=i.id_instansi 
                                             WHERE sm.no_agenda != '-' AND sm.no_agenda != ''
                                             ORDER BY sm.status ASC, sm.tgl_terima ASC");
                    
                    while($d=mysqli_fetch_array($q)){ 
                        $status_class = ($d['status'] == 'Menunggu') ? 'bg-wait' : 'bg-done';
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $d['no_agenda']; ?></td>
                            <td style="padding:10px;"><?= $d['nama_instansi']; ?></td>
                            <td style="padding:10px;"><?= $d['perihal']; ?></td>
                            <td style="padding:10px; text-align:center;">
                                <?php if(!empty($d['file_surat'])) { ?>
                                    <a href="../assets/uploads/<?= $d['file_surat']; ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-file-alt"></i> Cek</a>
                                <?php } else { echo "-"; } ?>
                            </td>
                            <td style="padding:10px; text-align:center;">
                                <span class="badge <?= $status_class; ?>"><?= $d['status']; ?></span>
                            </td>
                            <td style="padding:10px; text-align:center;">
                                <?php if($d['status'] == 'Menunggu') { ?>
                                    <a href="acc_surat.php?acc_id=<?= $d['id_surat_masuk']; ?>" class="btn btn-success btn-sm" onclick="return confirm('ACC Laporan ini?')"><i class="fas fa-check-circle"></i> ACC</a>
                                <?php } else { ?>
                                    <button class="btn btn-secondary btn-sm" disabled>OK</button>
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