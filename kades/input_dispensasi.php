<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }


if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
    echo "<script>alert('Gagal! File yang diupload terlalu besar. Maksimal upload biasanya 2MB-10MB tergantung server.'); window.history.back();</script>";
    exit;
}

if(isset($_POST['simpan'])){

    if(empty($_POST['no_surat']) || empty($_POST['tgl_surat'])) {
        echo "<script>alert('Nomor Surat dan Tanggal Surat wajib diisi!'); window.history.back();</script>";
        exit;
    }


    $no_surat = $_POST['no_surat'];
    $tgl_surat = $_POST['tgl_surat'];
    $id_user = $_SESSION['id_pengguna'];
    $perihal = "Permohonan Dispensasi Nikah";
    

    $query_utama = "INSERT INTO tb_surat_keluar 
                    (no_surat, tgl_surat, perihal, status, tipe_surat, id_pengguna) 
                    VALUES 
                    ('$no_surat', '$tgl_surat', '$perihal', 'Menunggu', 'Dispensasi Nikah', '$id_user')";
    
    $exec_utama = mysqli_query($koneksi, $query_utama);

    if($exec_utama){
        $id_surat_baru = mysqli_insert_id($koneksi);
        

        $nama_p = $_POST['nama_p'];
        $binti_p = $_POST['binti_p'];
        $ttl_p = $_POST['ttl_p'];
        $pekerjaan_p = $_POST['pekerjaan_p'];
        $alamat_p = $_POST['alamat_p'];
        
        $nama_l = $_POST['nama_l'];
        $bin_l = $_POST['bin_l'];
        $ttl_l = $_POST['ttl_l'];
        $pekerjaan_l = $_POST['pekerjaan_l'];
        $alamat_l = $_POST['alamat_l'];
        
        $nama_wali = $_POST['nama_wali'];
        $umur_wali = $_POST['umur_wali'];
        $pekerjaan_wali = $_POST['pekerjaan_wali'];
        $alamat_wali = $_POST['alamat_wali'];
        
        $hari_akad = $_POST['hari_akad'];
        $tgl_akad = $_POST['tgl_akad'];
        $waktu_akad = $_POST['waktu_akad'];
        $tempat_akad = $_POST['tempat_akad'];


        $file_syarat = "";
        if(isset($_FILES['file_syarat']['name']) && $_FILES['file_syarat']['name'] != ""){
            $nama_file = $_FILES['file_syarat']['name'];
            $file_tmp = $_FILES['file_syarat']['tmp_name'];
   
            $file_syarat = rand(1000,9999)."_SYARAT_".$nama_file;
            move_uploaded_file($file_tmp, '../assets/uploads/'.$file_syarat);
        }
        

        $query_detail = "INSERT INTO tb_detail_dispensasi 
                         (id_surat_keluar, nama_p, binti_p, ttl_p, pekerjaan_p, alamat_p, 
                          nama_l, bin_l, ttl_l, pekerjaan_l, alamat_l, 
                          nama_wali, umur_wali, pekerjaan_wali, alamat_wali,
                          hari_akad, tgl_akad, waktu_akad, tempat_akad, file_syarat) 
                         VALUES 
                         ('$id_surat_baru', '$nama_p', '$binti_p', '$ttl_p', '$pekerjaan_p', '$alamat_p', 
                          '$nama_l', '$bin_l', '$ttl_l', '$pekerjaan_l', '$alamat_l', 
                          '$nama_wali', '$umur_wali', '$pekerjaan_wali', '$alamat_wali',
                          '$hari_akad', '$tgl_akad', '$waktu_akad', '$tempat_akad', '$file_syarat')";
                         
        $exec_detail = mysqli_query($koneksi, $query_detail);
            
        if($exec_detail){
            echo "<script>alert('Permohonan Dispensasi Berhasil Dikirim!'); window.location='arsip_surat.php';</script>";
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
    <title>Input Dispensasi Nikah - KASUWEB</title>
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
            <a href="input_surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Buat Surat Masuk</a>
            <a href="buat_surat.php" class="active"><i class="fas fa-paper-plane"></i> Buat Surat Keluar</a>
            <a href="arsip_surat.php"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-heart"></i> Input Dispensasi Nikah</h2>
            <p>Formulir permohonan dispensasi pernikahan warga.</p>
        </div>

        <div class="card card-blue">
            <form method="post" enctype="multipart/form-data">
                
                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">Data Surat Pengantar Desa</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nomor Surat (Dari Desa)</label>
                        <input type="text" name="no_surat" class="form-control" placeholder="Contoh: 400/12/Desa..." required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Surat</label>
                        <input type="date" name="tgl_surat" class="form-control" required>
                    </div>
                </div>

                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; margin-top: 20px;">Data Calon Istri (Perempuan)</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_p" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Binti (Nama Ayah)</label>
                        <input type="text" name="binti_p" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl_p" class="form-control" placeholder="Banjarmasin, 20-01-2000" required>
                    </div>
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan_p" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_p" class="form-control" rows="2" required></textarea>
                </div>

                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; margin-top: 20px;">Data Calon Suami (Laki-laki)</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_l" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Bin (Nama Ayah)</label>
                        <input type="text" name="bin_l" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl_l" class="form-control" placeholder="Banjarmasin, 15-05-1998" required>
                    </div>
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan_l" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_l" class="form-control" rows="2" required></textarea>
                </div>

                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; margin-top: 20px;">Data Wali / Pemohon</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Nama Wali</label>
                        <input type="text" name="nama_wali" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Umur (Tahun)</label>
                        <input type="number" name="umur_wali" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan_wali" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat_wali" class="form-control" required>
                    </div>
                </div>

                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; margin-top: 20px;">Rencana Pelaksanaan Akad</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Hari</label>
                        <select name="hari_akad" class="form-control">
                            <option>Senin</option><option>Selasa</option><option>Rabu</option>
                            <option>Kamis</option><option>Jumat</option><option>Sabtu</option><option>Minggu</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tgl_akad" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Waktu (WITA)</label>
                        <input type="text" name="waktu_akad" class="form-control" placeholder="09.00" required>
                    </div>
                    <div class="form-group">
                        <label>Tempat Akad</label>
                        <input type="text" name="tempat_akad" class="form-control" required>
                    </div>
                </div>

                <h4 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; margin-top: 20px;">Berkas Persyaratan</h4>
                <div class="form-group">
                    <label>Upload File Scan (KTP/KK/Pengantar) - PDF/JPG</label>
                    <input type="file" name="file_syarat" class="form-control" required>
                    <small style="color:red;">* Maksimal ukuran file disarankan di bawah 2MB agar tidak error.</small>
                </div>
                
                <div style="display:flex; gap:10px; margin-top: 25px;">
                    <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-paper-plane"></i> KIRIM PERMOHONAN</button>
                    <a href="buat_surat.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>