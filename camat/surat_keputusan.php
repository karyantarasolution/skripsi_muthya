<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='camat'){ header("location:../index.php"); }

if(isset($_GET['acc'])){
    $id = $_GET['acc'];
    // Generate QR Code Key (md5 of id + time)
    $key = md5($id . time());
    $q = mysqli_query($koneksi, "UPDATE tb_surat_keputusan SET status='ACC', qrcode_key='$key' WHERE id_surat_keputusan='$id'");
    if($q){
        echo "<script>alert('Surat Keputusan Disetujui (ACC).');location='surat_keputusan.php';</script>";
    }
}

if(isset($_GET['tolak'])){
    $id = $_GET['tolak'];
    $q = mysqli_query($koneksi, "UPDATE tb_surat_keputusan SET status='Ditolak' WHERE id_surat_keputusan='$id'");
    if($q){
        echo "<script>alert('Surat Keputusan Ditolak.');location='surat_keputusan.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Surat Keputusan - Camat</title>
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
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="verifikasi_surat.php"><i class="fas fa-check-double"></i> Verifikasi Surat Keluar</a>
            <a href="surat_keputusan.php" class="active"><i class="fas fa-file-signature"></i> Verifikasi Surat Keputusan</a>
            <a href="arsip_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Arsip Surat Masuk</a>
            <a href="arsip_surat_keluar.php"><i class="fas fa-paper-plane"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-file-signature"></i> Verifikasi Surat Keputusan</h2>
            <p>Daftar surat keputusan yang menunggu persetujuan.</p>
        </div>

        <div class="card">
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">Nomor Surat</th>
                        <th style="padding:10px;">Tanggal</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Instansi / File</th>
                        <th style="padding:10px;">Status</th>
                        <th width="20%" style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT * FROM tb_surat_keputusan ORDER BY tanggal_surat DESC");
                    while($d=mysqli_fetch_array($q)){ 
                        // Fetch Instansi Name if id_instansi is set
                        $nama_instansi = '';
                        if($d['id_instansi']){
                            $qi = mysqli_query($koneksi, "SELECT nama_instansi FROM tb_instansi WHERE id_instansi='$d[id_instansi]'");
                            if($di = mysqli_fetch_array($qi)){
                                $nama_instansi = $di['nama_instansi'];
                            }
                        }

                        $file_link = $d['file_surat'] ? "<br><a href='../assets/file_surat_keputusan/$d[file_surat]' target='_blank' class='btn btn-primary btn-sm' style='margin-top: 5px;'><i class='fas fa-file-alt'></i> Cek File</a>" : "<br><small class='text-muted'>File tidak ada</small>";
                        
                        $status_badge = '';
                        $tombol = '';
                        if($d['status'] == 'Menunggu'){
                            $status_badge = "<span style='background:orange; color:white; padding:3px 8px; border-radius:4px;'>Menunggu</span>";
                            $tombol = "
                                <a href='surat_keputusan.php?acc=$d[id_surat_keputusan]' class='btn btn-success' onclick=\"return confirm('Setujui Surat Keputusan ini?')\"><i class='fas fa-check'></i> ACC</a>
                                <a href='surat_keputusan.php?tolak=$d[id_surat_keputusan]' class='btn btn-danger' onclick=\"return confirm('Tolak Surat Keputusan ini?')\"><i class='fas fa-times'></i> Tolak</a>
                            ";
                        } elseif($d['status'] == 'ACC'){
                            $status_badge = "<span style='background:green; color:white; padding:3px 8px; border-radius:4px;'>Sudah di-ACC</span>";
                            $tombol = "<small class='text-muted'>Selesai</small>";
                        } else {
                            $status_badge = "<span style='background:red; color:white; padding:3px 8px; border-radius:4px;'>Ditolak</span>";
                            $tombol = "<small class='text-muted'>Selesai</small>";
                        }

                        echo "<tr>
                            <td style='padding:10px; text-align:center;'>$no</td>
                            <td style='padding:10px;'>$d[nomor_surat]</td>
                            <td style='padding:10px;'>".date('d-m-Y', strtotime($d['tanggal_surat']))."</td>
                            <td style='padding:10px;'>$d[perihal]</td>
                            <td style='padding:10px;'>
                                <b>$nama_instansi</b>
                                $file_link
                            </td>
                            <td style='padding:10px; text-align:center;'>$status_badge</td>
                            <td style='padding:10px; text-align:center;'>$tombol</td>
                        </tr>"; 
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
