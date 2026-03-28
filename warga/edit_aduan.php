<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$id_user = $_SESSION['id_pengguna'];

$data = mysqli_query($koneksi, "SELECT * FROM tb_aduan WHERE id_aduan='$id' AND id_pengguna='$id_user' AND status='Menunggu'");
$d = mysqli_fetch_array($data);

if(!$d){ 
    echo "<script>alert('Data tidak ditemukan atau sudah diproses!'); window.location='aduan.php';</script>";
    exit; 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Aduan - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php include 'component/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Edit Aduan</h2>
            <p>Silahkan perbaiki data aduan Anda di bawah ini.</p>
        </div>

        <div class="card">
            <form action="proses_edit_aduan.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_aduan" value="<?= $d['id_aduan']; ?>">
                
                <div class="form-group">
                    <label>Pilih Instansi Tujuan</label>
                    <select name="id_instansi" class="form-control" required>
                        <option value="">-- Pilih Instansi --</option>
                        <?php
                        $instansi = mysqli_query($koneksi, "SELECT * FROM tb_instansi");
                        while($i = mysqli_fetch_array($instansi)){
                            $sel = ($i['id_instansi'] == $d['id_instansi']) ? 'selected' : '';
                            echo "<option value='$i[id_instansi]' $sel>$i[nama_instansi]</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Perihal / Judul Aduan</label>
                    <input type="text" name="perihal" class="form-control" value="<?= $d['perihal']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi Laporan</label>
                    <textarea name="deskripsi" class="form-control" required><?= $d['deskripsi']; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Lokasi Kejadian (Opsional)</label>
                    <input type="text" name="lokasi" class="form-control" value="<?= $d['lokasi']; ?>">
                </div>

                <div class="form-group">
                    <label>Foto Bukti (Kosongkan jika tidak ingin ganti)</label>
                    <?php if($d['foto'] != ""){ ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../assets/uploads/<?= $d['foto']; ?>" width="100" style="border-radius: 5px; border: 1px solid #ddd;">
                        </div>
                    <?php } ?>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                    </button>
                    <a href="aduan.php" class="btn btn-danger">KEMBALI</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
