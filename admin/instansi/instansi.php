<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Instansi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .btn-action { margin: 0 2px; }
        .table-responsive { overflow-x: auto; }
    </style>
</head>
<body>
    <?php 
    $path = '../';
    include '../component/sidebar.php'; 
    ?>
    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-building"></i> Data Instansi</h2>
            <p>Kelola data instansi dan akun login otomatis.</p>
        </div>
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3><i class="fas fa-list"></i> Daftar Instansi</h3>
                <div>
                    <a href="input_instansi.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah Instansi</a>
                </div>
            </div>
            <div class="table-responsive">
                <table border="1" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th width="5%" style="padding:12px; text-align:center;">No</th>
                            <th style="padding:12px;">Nama Instansi</th>
                            <th style="padding:12px;">Username Login</th>
                            <th width="25%" style="padding:12px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no=1;
                        // Join untuk menampilkan username jika ada
                        $q=mysqli_query($koneksi,"SELECT i.*, p.username FROM tb_instansi i LEFT JOIN tb_pengguna p ON i.nama_instansi = p.nama_lengkap AND p.level='instansi' ORDER BY i.nama_instansi ASC");
                        
                        if(mysqli_num_rows($q) > 0){
                            while($d=mysqli_fetch_array($q)){ 
                                echo "<tr>
                                    <td style='padding:12px; text-align:center;'>$no</td>
                                    <td style='padding:12px; font-weight:bold;'>$d[nama_instansi]</td>
                                    <td style='padding:12px;'>".($d['username'] ? $d['username'] : '<i style="color:red; font-size:12px;">(Akun tidak ditemukan)</i>')."</td>
                                    <td style='padding:12px; text-align:center;'>
                                        <a href='view_surat_instansi.php?id=$d[id_instansi]' class='btn btn-warning btn-action' title='Lihat Riwayat Surat'><i class='fas fa-envelope-open'></i></a>
                                        <a href='edit_instansi.php?id=$d[id_instansi]' class='btn btn-success btn-action' title='Edit'><i class='fas fa-edit'></i></a>
                                        <a href='hapus_instansi.php?id=$d[id_instansi]&nama=".urlencode($d['nama_instansi'])."' class='btn btn-danger btn-action' onclick=\"return confirm('Yakin hapus instansi ini? Akun login dan riwayat surat juga akan terhapus.')\" title='Hapus'><i class='fas fa-trash'></i></a>
                                    </td>
                                </tr>"; 
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center; padding:20px;'>Belum ada data instansi.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>