<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='asn'){ header("location:../index.php"); }

if(isset($_POST['verif_surat'])){
    $id = $_POST['id_surat'];
    $no_agenda = $_POST['no_agenda'];
    $no_surat = $_POST['no_surat'];
    
    $q = mysqli_query($koneksi, "UPDATE tb_surat_keluar SET status='Menunggu TTD', no_surat='$no_surat', no_agenda='$no_agenda' WHERE id_surat_keluar='$id'");
    if($q){ echo "<script>alert('Surat Diverifikasi\\nNo Surat: $no_surat\\nNo Agenda: $no_agenda');location='verifikasi_surat.php';</script>"; }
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
        .bg-menunggu { background: #f6c23e; }
        .bg-ttd { background: #4e73df; }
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
            <a href="acc_surat.php"><i class="fas fa-check-double"></i> ACC Surat/Laporan</a>
            <a href="verifikasi_surat.php"  class="active"><i class="fas fa-file-export"></i> Verifikasi Surat Keluar</a>
            <a href="arsip_surat_keluar.php"><i class="fas fa-archive"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-check-double"></i> Verifikasi Surat Keluar</h2>
            <p>Silakan periksa permohonan dan masukkan Nomor Agenda.</p>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3><i class="fas fa-list"></i> Daftar Permohonan</h3>
                <div>
                    <a href="input_dispensasi.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat Dispensasi</a>
                    <a href="input_izin_usaha.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat Izin Usaha</a>
                </div>
            </div>
            <table border="1" style="width:100%; border-collapse:collapse; border-color:#eee;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Tanggal</th>
                        <th style="padding:10px;">Perihal / Detail</th>
                        <th style="padding:10px;">Lampiran</th>
                        <th width="25%" style="padding:10px;">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT sk.*, 
                                             dd.nama_p, dd.nama_l, dd.file_syarat as file_nikah,
                                             di.nama as nama_usaha
                                             FROM tb_surat_keluar sk 
                                             LEFT JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar 
                                             LEFT JOIN tb_detail_izin_usaha di ON sk.id_surat_keluar = di.id_surat_keluar
                                             WHERE sk.status='Menunggu' ORDER BY sk.tgl_surat ASC");
                    
                    if(mysqli_num_rows($q) > 0){
                        while($d=mysqli_fetch_array($q)){ 
                            $detail = $d['perihal'];
                            $file_syarat = "";
                            if($d['tipe_surat'] == 'Dispensasi Nikah'){
                                $detail .= "<br><small style='color:#666;'>a.n ".$d['nama_p']." & ".$d['nama_l']."</small>";
                                $file_syarat = $d['file_nikah'];
                            } elseif($d['tipe_surat'] == 'Rekomendasi Izin Usaha'){
                                $detail .= "<br><small style='color:#666;'>Pemohon: ".$d['nama_usaha']."</small>";
                            }
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px;"><?= $d['no_surat']; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $d['no_agenda']; ?></td>
                            <td style="padding:10px;"><?= date('d-m-Y', strtotime($d['tgl_surat'])); ?></td>
                            <td style="padding:10px;"><?= $detail; ?></td>
                            <td style="padding:10px; text-align:center;">
                                <?php if(!empty($file_syarat)){ ?>
                                    <a href="../assets/uploads/<?= $file_syarat; ?>" target="_blank" class="btn btn-primary" style="font-size:11px;">CEK FILE</a>
                                <?php } else { echo "-"; } ?>
                            </td>
                            <td style="padding:10px; text-align:center;">
                                <form method="post" style="display:flex; gap:5px; align-items:center;">
                                    <input type="hidden" name="id_surat" value="<?= $d['id_surat_keluar']; ?>">
                                    <input type="text" name="no_surat" class="form-control" placeholder="No. Surat" value="<?= $d['no_surat']; ?>" style="width:100px; padding:5px;" required>
                                    <input type="text" name="no_agenda" class="form-control" placeholder="No. Agenda" style="width:120px; padding:5px;" required>
                                    <button type="submit" name="verif_surat" class="btn btn-success" style="font-size:12px;"><i class="fas fa-check"></i> VERIF</button>
                                </form>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' style='padding:20px; text-align:center;'>Tidak ada permohonan surat baru.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>