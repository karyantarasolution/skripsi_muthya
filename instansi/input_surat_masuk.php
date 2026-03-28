<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }

$user_log = $_SESSION['user'];
$nama_lengkap_user = $_SESSION['nama_lengkap'];

$q_instansi = mysqli_query($koneksi, "SELECT id_instansi, nama_instansi FROM tb_instansi WHERE nama_instansi = '$nama_lengkap_user'");
$d_instansi = mysqli_fetch_array($q_instansi);

$id_instansi_otomatis = ($d_instansi) ? $d_instansi['id_instansi'] : 0;
$nama_instansi_otomatis = ($d_instansi) ? $d_instansi['nama_instansi'] : "Instansi Tidak Dikenal";

if(isset($_POST['simpan'])){
    $no_agenda = "-"; 
    $no_surat = $_POST['no_surat'];
    $tgl_surat = $_POST['tgl_surat'];
    $tgl_terima = date('Y-m-d H:i:s');
    $kode_surat = $_POST['kode_surat'];
    $perihal = $_POST['perihal'];
    
    // Upload File
    $file_surat = "";
    if($_FILES['file_surat']['name']){
        $nama_file = $_FILES['file_surat']['name'];
        $x = explode('.', $nama_file);
        $ekstensi = strtolower(end($x));
        $ukuran = $_FILES['file_surat']['size'];
        $file_tmp = $_FILES['file_surat']['tmp_name'];
        
        // Rename agar unik
        $file_surat = rand(1000,9999)."_".$nama_file;
        move_uploaded_file($file_tmp, '../assets/uploads/'.$file_surat);
    }

    $query = "INSERT INTO tb_surat_masuk (no_agenda, no_surat, tgl_surat, tgl_terima, id_instansi, kode_surat, perihal, status, file_surat) VALUES ('$no_agenda', '$no_surat', '$tgl_surat', '$tgl_terima', '$id_instansi_otomatis', '$kode_surat', '$perihal', 'Menunggu', '$file_surat')";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Surat Berhasil Dikirim!'); window.location='arsip_surat.php';</script>";
    } else {
        echo "<script>alert('Gagal Mengirim Surat: ".mysqli_error($koneksi)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Surat Masuk - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-building"></i> KASUWEB</span>
            <span class="sidebar-role">Panel Instansi</span>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="input_surat_masuk.php" class="active"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-plus-circle"></i> Kirim Surat ke Kecamatan</h2>
            <p>Formulir pengiriman surat dinas.</p>
        </div>

        <div class="card card-blue">
            <form method="post" enctype="multipart/form-data">
                <div class="alert alert-info">
                    <strong>Pengirim Otomatis:</strong> <?= $nama_instansi_otomatis; ?>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="no_surat" class="form-control" placeholder="Nomor Surat Resmi" required>
                    </div>
                    <div class="form-group">
                        <label>Sifat Surat</label>
                        <input type="text" name="kode_surat" class="form-control" placeholder="Penting / Biasa" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Surat</label>
                        <input type="date" name="tgl_surat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Upload File (PDF/JPG)</label>
                        <input type="file" name="file_surat" class="form-control" required>
                        <small style="color:red;">*Wajib diupload</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Perihal</label>
                    <textarea name="perihal" class="form-control" rows="3" required></textarea>
                </div>
                
                <div style="display:flex; gap:10px; margin-top: 20px;">
                    <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-paper-plane"></i> KIRIM</button>
                    <a href="index.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>