<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }

$id_instansi = $_GET['id'];
$instansi = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_instansi WHERE id_instansi='$id_instansi'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Surat - <?= $instansi['nama_instansi']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php 
    $path = '../';
    include '../component/sidebar.php'; 
    ?>
    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-envelope-open-text"></i> Riwayat Surat Masuk</h2>
            <p>Daftar surat dari: <b><?= $instansi['nama_instansi']; ?></b></p>
        </div>
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3><i class="fas fa-history"></i> Data Surat Masuk</h3>
                <a href="instansi.php" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">Tanggal Surat</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT * FROM tb_surat_masuk WHERE id_instansi='$id_instansi' ORDER BY tgl_terima DESC");
                    if(mysqli_num_rows($q) > 0){
                        while($d=mysqli_fetch_array($q)){ 
                            $file_link = !empty($d['file_surat']) 
                                ? "<a href='../../assets/uploads/$d[file_surat]' target='_blank' class='btn btn-primary btn-sm'><i class='fas fa-file-alt'></i> Cek File</a>" 
                                : "<small class='text-muted'>Tidak ada file</small>";

                            echo "<tr>
                                <td style='padding:10px; text-align:center;'>$no</td>
                                <td style='padding:10px;'>$d[no_agenda]</td>
                                <td style='padding:10px;'>$d[no_surat]</td>
                                <td style='padding:10px; text-align:center;'>".date('d-m-Y', strtotime($d['tgl_surat']))."</td>
                                <td style='padding:10px;'>$d[perihal]</td>
                                <td style='padding:10px; text-align:center;'>
                                    $file_link
                                </td>
                            </tr>"; 
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding:15px;'>Tidak ada data surat dari instansi ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>