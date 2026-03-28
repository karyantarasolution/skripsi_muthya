<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='asn'){ header("location:../index.php"); }

if(isset($_POST['simpan'])){
    $no_surat = $_POST['no_surat']; 
    $tgl_surat = $_POST['tgl_surat'];
    $id_user = $_SESSION['id_pengguna'];
    $perihal = "Rekomendasi Izin Usaha";
    
    $query_utama = "INSERT INTO tb_surat_keluar 
                    (no_surat, tgl_surat, perihal, status, tipe_surat, id_pengguna) 
                    VALUES 
                    ('$no_surat', '$tgl_surat', '$perihal', 'Menunggu', 'Rekomendasi Izin Usaha', '$id_user')";
    
    $exec_utama = mysqli_query($koneksi, $query_utama);

    if($exec_utama){
        $id_surat_baru = mysqli_insert_id($koneksi);
        
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $usaha = $_POST['usaha'];
        $lokasi_usaha = $_POST['lokasi_usaha'];
        
        $file_ktp = "";
        if(!empty($_FILES['file_ktp']['name'])){
            $nama_file = $_FILES['file_ktp']['name'];
            $file_tmp = $_FILES['file_ktp']['tmp_name'];
            $file_ktp = rand(1000,9999)."_KTP_".$nama_file;
            move_uploaded_file($file_tmp, '../assets/uploads/'.$file_ktp);
        }

        $query_detail = "INSERT INTO tb_detail_izin_usaha 
                         (id_surat_keluar, nama, alamat, usaha, lokasi_usaha, file_ktp) 
                         VALUES 
                         ('$id_surat_baru', '$nama', '$alamat', '$usaha', '$lokasi_usaha', '$file_ktp')";
                         
        $exec_detail = mysqli_query($koneksi, $query_detail);
            
        if($exec_detail){
            echo "<script>alert('Izin Usaha Berhasil Ditambahkan!'); window.location='arsip_surat_keluar.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan detail: ".mysqli_error($koneksi)."');</script>";
        }
    } else {
        echo "<script>alert('Gagal menyimpan surat: ".mysqli_error($koneksi)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Izin Usaha - ASN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
            <a href="verifikasi_surat.php"><i class="fas fa-file-export"></i> Verifikasi Surat Keluar</a>
            <a href="arsip_surat_keluar.php" class="active"><i class="fas fa-archive"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-file-contract"></i> Input Izin Usaha (ASN)</h2>
            <p>Formulir input rekomendasi izin usaha.</p>
        </div>

        <div class="card card-blue">
            <form method="post" enctype="multipart/form-data">
                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">Data Surat</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="no_surat" class="form-control" placeholder="Contoh: 400/12/..." required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Surat</label>
                        <input type="date" name="tgl_surat" class="form-control" required>
                    </div>
                </div>

                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; margin-top: 20px;">Data Pemohon</h4>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Jenis Usaha</label>
                        <input type="text" name="usaha" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi Usaha</label>
                        <input type="text" name="lokasi_usaha" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>File KTP</label>
                    <input type="file" name="file_ktp" class="form-control" required>
                </div>
                
                <div style="display:flex; gap:10px; margin-top: 25px;">
                    <button type="submit" name="simpan" class="btn btn-primary">SIMPAN</button>
                    <a href="arsip_surat_keluar.php" class="btn btn-danger">KEMBALI</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
