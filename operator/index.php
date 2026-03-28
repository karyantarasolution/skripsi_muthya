<?php
session_start();
include '../config/config.php';
// Pastikan hanya level operator yang bisa akses
if(!isset($_SESSION['level']) || $_SESSION['level']!='operator'){ 
    header("location:login.php"); // Lempar balik ke login operator jika belum login
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Operator Dashboard - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-archive"></i> KASUWEB</span>
            <span class="sidebar-role">Operator Panel</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="fas fa-users-cog"></i> Kelola Akun</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Selamat Datang, Operator</h2>
            <p>Kelola data pengguna aplikasi (Admin & Camat).</p>
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3><i class="fas fa-users"></i> Daftar Pengguna</h3>
                <a href="tambah_akun.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Tambah Akun</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q = mysqli_query($koneksi, "SELECT * FROM tb_pengguna ORDER BY level ASC");
                    while($d = mysqli_fetch_array($q)){
                        echo "<tr>
                            <td>$no</td>
                            <td>$d[nama_lengkap]</td>
                            <td>$d[username]</td>
                            <td><span class='badge'>".strtoupper($d['level'])."</span></td>
                            <td>
                                <a href='edit_akun.php?id=$d[id_pengguna]' class='btn btn-success'><i class='fas fa-edit'></i></a>
                                <a href='hapus_akun.php?id=$d[id_pengguna]' class='btn btn-danger' onclick=\"return confirm('Hapus pengguna ini?')\"><i class='fas fa-trash'></i></a>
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