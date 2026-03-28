<?php
session_start();
include '../../config/config.php';

if(isset($_POST['simpan'])){
    $no = $_POST['nomor_surat'];
    $tgl = $_POST['tanggal_surat'];
    $per = $_POST['perihal'];
    // $id_instansi = $_POST['id_instansi']; // Removed
    
    // File Upload Logic
    $file_surat = '';
    if($_FILES['file_surat']['name'] != ''){
        $filename = $_FILES['file_surat']['name'];
        $tmp_name = $_FILES['file_surat']['tmp_name'];
        $file_surat = date('dmYHis').'_'.$filename;
        
        // Ensure directory exists
        if (!file_exists('../../assets/file_surat_keputusan')) {
            mkdir('../../assets/file_surat_keputusan', 0777, true);
        }
        
        move_uploaded_file($tmp_name, '../../assets/file_surat_keputusan/'.$file_surat);
    }

    $q = mysqli_query($koneksi, "INSERT INTO tb_surat_keputusan (nomor_surat, tanggal_surat, perihal, file_surat, status) VALUES ('$no','$tgl','$per', '$file_surat', 'Menunggu')");
    
    if($q){
        echo "<script>alert('Data Tersimpan');location='surat_keputusan.php';</script>";
    } else {
        echo "<script>alert('Gagal Simpan: ".mysqli_error($koneksi)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Surat Keputusan - KASUWEB</title>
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
            <h2><i class="fas fa-plus-circle"></i> Tambah Surat Keputusan</h2>
        </div>
        <div class="card card-green">
            <form method="post" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 47 Tahun 2025" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Upload File Surat (PDF/Doc)</label>
                    <input type="file" name="file_surat" class="form-control" required>
                    <small style="color:red;">*Wajib upload file untuk diperiksa Camat.</small>
                </div>

                <div class="form-group">
                    <label>Tentang / Perihal</label>
                    <textarea name="perihal" class="form-control" rows="4" placeholder="Isi perihal keputusan..." required></textarea>
                </div>
                <button name="simpan" class="btn btn-success"><i class="fas fa-save"></i> SIMPAN</button>
                <a href="surat_keputusan.php" class="btn btn-danger">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>