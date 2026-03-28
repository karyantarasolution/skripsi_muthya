<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Surat Keputusan - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php 
    $path = '../'; // Inside subdirectory
    include '../component/sidebar.php'; 
    ?>
    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-file-signature"></i> Data Surat Keputusan Camat</h2>
            <p>Kelola data surat keputusan camat.</p>
        </div>
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3><i class="fas fa-list"></i> Daftar Surat Keputusan</h3>
                <div>
                     <!-- PDF Export Removed as requested -->
                    <a href="input_surat_keputusan.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah Data</a>
                </div>
            </div>
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">Nomor Surat</th>
                        <th style="padding:10px;">Tanggal</th>
                        <th style="padding:10px;">Tentang / Perihal</th>
                        <th style="padding:10px;">File & Status</th>
                        <th width="15%" style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT * FROM tb_surat_keputusan ORDER BY tanggal_surat DESC");
                    while($d=mysqli_fetch_array($q)){ 
                        $status_badge = '';
                        if($d['status'] == 'ACC'){
                            $status_badge = "<span style='background:green; color:white; padding:3px 8px; border-radius:4px; font-size:11px;'><i class='fas fa-check-circle'></i> ACC</span>";
                        } elseif($d['status'] == 'Ditolak'){
                            $status_badge = "<span style='background:red; color:white; padding:3px 8px; border-radius:4px; font-size:11px;'><i class='fas fa-times-circle'></i> Ditolak</span>";
                        } else {
                            $status_badge = "<span style='background:orange; color:white; padding:3px 8px; border-radius:4px; font-size:11px;'>Menunggu</span>";
                        }
                        
                        $file_link = $d['file_surat'] ? "<a href='../../assets/file_surat_keputusan/$d[file_surat]' target='_blank' class='btn btn-warning' title='Cetak PDF / Lihat File'><i class='fas fa-print'></i></a>" : "";

                        echo "<tr>
                            <td style='padding:10px; text-align:center;'>$no</td>
                            <td style='padding:10px;'>$d[nomor_surat]</td>
                            <td style='padding:10px;'>".date('d-m-Y', strtotime($d['tanggal_surat']))."</td>
                            <td style='padding:10px;'>$d[perihal]</td>
                            <td style='padding:10px; text-align:center;'>$status_badge</td>
                            <td style='padding:10px; text-align:center;'>
                                $file_link
                                <a href='edit_surat_keputusan.php?id=$d[id_surat_keputusan]' class='btn btn-success'><i class='fas fa-edit'></i></a>
                                <a href='hapus_surat_keputusan.php?id=$d[id_surat_keputusan]' class='btn btn-danger' onclick=\"return confirm('Hapus data ini?')\"><i class='fas fa-trash'></i></a>
                            </td>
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