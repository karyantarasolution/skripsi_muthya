<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

$id_user = $_SESSION['id_pengguna'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE id_pengguna='$id_user'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php include 'component/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Profil Saya</h2>
            <p>Kelola informasi akun dan kata sandi Anda.</p>
        </div>

        <div class="card">
            <form action="proses_profil.php" method="post">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap']; ?>" required>
                </div>

                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control" value="<?= $data['nik']; ?>" required>
                </div>

                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?= $data['username']; ?>" disabled style="background:#f0f2f5;">
                    <small>*Username tidak dapat diubah</small>
                </div>

                <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
                
                <div style="background: #fff8e1; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
                    <strong>Keamanan Akun</strong>
                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #666;">Kosongkan password jika tidak ingin mengubahnya.</p>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password baru...">
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
