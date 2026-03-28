<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }

if(isset($_POST['simpan'])){
    $no_agenda = "-";
    $no_surat = $_POST['no_surat'];
    $tgl_surat = $_POST['tgl_surat'];
    $tgl_terima = date('Y-m-d H:i:s');
    $kode_surat = "KINERJA";
    $perihal = "Laporan Kinerja Pegawai Desa";
    
    $q_instansi = mysqli_query($koneksi, "SELECT id_instansi FROM tb_instansi LIMIT 1");
    $d_instansi = mysqli_fetch_array($q_instansi);
    $id_instansi = $d_instansi['id_instansi'];

    $file_surat = "";
    if(!empty($_FILES['file_lampiran']['name'])){
        $nama_file = $_FILES['file_lampiran']['name'];
        $file_tmp = $_FILES['file_lampiran']['tmp_name'];
        $file_surat = rand(1000,9999)."_KINERJA_".$nama_file;
        move_uploaded_file($file_tmp, '../assets/uploads/'.$file_surat);
        
        $query = "INSERT INTO tb_surat_masuk 
                  (no_agenda, no_surat, tgl_surat, tgl_terima, id_instansi, kode_surat, perihal, status, file_surat) 
                  VALUES 
                  ('$no_agenda', '$no_surat', '$tgl_surat', '$tgl_terima', '$id_instansi', '$kode_surat', '$perihal', 'Menunggu', '$file_surat')";
        
        if(mysqli_query($koneksi, $query)){
            echo "<script>alert('Laporan Berhasil Diupload! Menunggu Admin mengisi Agenda.'); window.location='arsip_surat.php';</script>";
        } else {
            echo "<script>alert('Gagal simpan ke database: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('File Laporan Wajib Diupload!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Kinerja - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-user-tie"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Kepala Desa</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="input_surat_masuk.php" class="active"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="buat_surat.php"><i class="fas fa-paper-plane"></i> Buat Surat Keluar</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-user-clock"></i> Upload Laporan Kinerja</h2>
            <p>Upload file PDF laporan kinerja untuk diproses.</p>
        </div>

        <div class="card card-blue">
            <form method="post" enctype="multipart/form-data">
                <div class="alert alert-info">
            
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Nomor Surat</label>
                    <input type="text" name="no_surat" class="form-control" placeholder="Masukkan Nomor Surat" required>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Tanggal Surat</label>
                    <input type="date" name="tgl_surat" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label>File Laporan Kinerja (PDF/Scan)</label>
                    <input type="file" name="file_lampiran" class="form-control" required>
                </div>
                
                <div style="display:flex; gap:10px; margin-top: 25px;">
                    <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-upload"></i> UPLOAD</button>
                    <a href="input_surat_masuk.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>