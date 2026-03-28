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

$id_surat = $_GET['id'];
$q_surat = mysqli_query($koneksi, "SELECT * FROM tb_surat_masuk WHERE id_surat_masuk='$id_surat' AND id_instansi='$id_instansi_otomatis'");
$d_surat = mysqli_fetch_array($q_surat);

if(!$d_surat){
    echo "<script>alert('Data tidak ditemukan!'); window.location='arsip_surat.php';</script>";
    exit;
}

if(isset($_POST['update'])){
    $no_surat = $_POST['no_surat'];
    $tgl_surat = $_POST['tgl_surat'];
    $kode_surat = $_POST['kode_surat'];
    $perihal = $_POST['perihal'];
    
    $file_surat = $d_surat['file_surat']; 
    if($_FILES['file_surat']['name']){
        $nama_file = $_FILES['file_surat']['name'];
        $x = explode('.', $nama_file);
        $ekstensi = strtolower(end($x));
        $ukuran = $_FILES['file_surat']['size'];
        $file_tmp = $_FILES['file_surat']['tmp_name'];
        
        $file_surat = rand(1000,9999)."_".$nama_file;
        move_uploaded_file($file_tmp, '../assets/uploads/'.$file_surat);
    }

    $query = "UPDATE tb_surat_masuk SET 
              no_surat='$no_surat', 
              tgl_surat='$tgl_surat', 
              kode_surat='$kode_surat', 
              perihal='$perihal', 
              file_surat='$file_surat' 
              WHERE id_surat_masuk='$id_surat'";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Surat Berhasil Diupdate!'); window.location='arsip_surat.php';</script>";
    } else {
        echo "<script>alert('Gagal Mengupdate Surat: ".mysqli_error($koneksi)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Surat Masuk - KASUWEB</title>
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
            <a href="input_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="arsip_surat.php" class="active"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-edit"></i> Edit Surat Masuk</h2>
            <p>Formulir edit surat dinas.</p>
        </div>

        <div class="card card-blue">
            <form method="post" enctype="multipart/form-data">
                <div class="alert alert-info">
                    <strong>Pengirim Otomatis:</strong> <?= $nama_instansi_otomatis; ?>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="no_surat" class="form-control" value="<?= $d_surat['no_surat']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sifat Surat</label>
                        <input type="text" name="kode_surat" class="form-control" value="<?= $d_surat['kode_surat']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Surat</label>
                        <input type="date" name="tgl_surat" class="form-control" value="<?= $d_surat['tgl_surat']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Upload File (PDF/JPG)</label>
                        <input type="file" name="file_surat" class="form-control">
                        <small style="color:red;">*Biarkan kosong jika tidak ingin mengubah file</small> <br>
                        <?php if(!empty($d_surat['file_surat'])) { ?>
                            <small>File saat ini: <a href="../assets/uploads/<?= $d_surat['file_surat']; ?>" target="_blank"><?= $d_surat['file_surat']; ?></a></small>
                        <?php } ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Perihal</label>
                    <textarea name="perihal" class="form-control" rows="3" required><?= $d_surat['perihal']; ?></textarea>
                </div>
                
                <div style="display:flex; gap:10px; margin-top: 20px;">
                    <button type="submit" name="update" class="btn btn-warning"><i class="fas fa-save"></i> UPDATE</button>
                    <a href="arsip_surat.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
