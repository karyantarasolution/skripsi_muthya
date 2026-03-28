<?php
session_start();
include '../../config/config.php';
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_surat_keputusan WHERE id_surat_keputusan='$id'"));

if(isset($_POST['update'])){
    $no = $_POST['nomor_surat'];
    $tgl = $_POST['tanggal_surat'];
    $per = $_POST['perihal'];
    
    // File Upload Logic
    if($_FILES['file_surat']['name'] != ''){
        $filename = $_FILES['file_surat']['name'];
        $tmp_name = $_FILES['file_surat']['tmp_name'];
        $file_surat = date('dmYHis').'_'.$filename;
        
        // Delete old file if exists
        $old_file = $d['file_surat'];
        if ($old_file != '' && file_exists("../../assets/file_surat_keputusan/$old_file")) {
            unlink("../../assets/file_surat_keputusan/$old_file");
        }
        
        // Ensure directory exists
        if (!file_exists('../../assets/file_surat_keputusan')) {
            mkdir('../../assets/file_surat_keputusan', 0777, true);
        }
        
        move_uploaded_file($tmp_name, '../../assets/file_surat_keputusan/'.$file_surat);
        
        // Update with new file
        mysqli_query($koneksi, "UPDATE tb_surat_keputusan SET nomor_surat='$no', tanggal_surat='$tgl', perihal='$per', file_surat='$file_surat' WHERE id_surat_keputusan='$id'");
    } else {
        // Update without changing file
        mysqli_query($koneksi, "UPDATE tb_surat_keputusan SET nomor_surat='$no', tanggal_surat='$tgl', perihal='$per' WHERE id_surat_keputusan='$id'");
    }

    echo "<script>alert('Data Diupdate');location='surat_keputusan.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Surat Keputusan - KASUWEB</title>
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
            <h2><i class="fas fa-edit"></i> Edit Surat Keputusan</h2>
        </div>
        <div class="card card-green">
            <form method="post" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="nomor_surat" value="<?= $d['nomor_surat'] ?>" class="form-control" placeholder="Contoh: 47 Tahun 2025" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" value="<?= $d['tanggal_surat'] ?>" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Upload File Surat (PDF/Doc)</label>
                    <input type="file" name="file_surat" class="form-control">
                    <small style="color:red;">*File saat ini: <?= $d['file_surat'] ?> (Upload baru untuk mengubah)</small>
                </div>

                <div class="form-group">
                    <label>Tentang / Perihal</label>
                    <textarea name="perihal" class="form-control" rows="4" placeholder="Isi perihal keputusan..." required><?= $d['perihal'] ?></textarea>
                </div>
                <button name="update" class="btn btn-success"><i class="fas fa-save"></i> UPDATE</button>
                <a href="surat_keputusan.php" class="btn btn-danger">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>