<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='asn'){ header("location:../index.php"); }

if(isset($_POST['set_agenda'])){
    $id_surat = $_POST['id_surat'];
    $no_agenda_baru = $_POST['no_agenda_baru'];
    $update = mysqli_query($koneksi, "UPDATE tb_surat_masuk SET no_agenda='$no_agenda_baru' WHERE id_surat_masuk='$id_surat'");
    if($update){ echo "<script>alert('Nomor Agenda Disimpan!'); window.location='surat_diterima.php';</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Surat Diterima - KASUWEB</title>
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
            <a href="surat_diterima.php"  class="active"><i class="fas fa-envelope-open-text"></i> Surat Diterima</a>
            <a href="acc_surat.php" ><i class="fas fa-check-double"></i> ACC Surat/Laporan</a>
            <a href="verifikasi_surat.php"><i class="fas fa-file-export"></i> Verifikasi Surat Keluar</a>
            <a href="arsip_surat_keluar.php"><i class="fas fa-archive"></i> Arsip Surat Keluar</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-check-circle"></i> Riwayat Surat Diterima</h2>
            <p>Daftar surat masuk yang diterima. Mohon isi Nomor Agenda jika belum ada.</p>
        </div>

        <div class="card">
            <table border="1" style="width:100%; border-collapse:collapse; border-color:#eee;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">Pengirim</th>
                        <th style="padding:10px;">Tanggal Surat</th>
                        <th style="padding:10px;">Perihal</th>
                        <th width="15%" style="padding:10px;">File & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT sm.*, i.nama_instansi 
                                             FROM tb_surat_masuk sm 
                                             JOIN tb_instansi i ON sm.id_instansi=i.id_instansi 
                                             ORDER BY sm.tgl_terima ASC");
                    
                    while($d=mysqli_fetch_array($q)){ 
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px;">
                                <?php if($d['no_agenda'] == '-' || empty($d['no_agenda'])) { ?>
                                    <form method="post" style="display:flex; gap:5px;">
                                        <input type="hidden" name="id_surat" value="<?= $d['id_surat_masuk']; ?>">
                                        <input type="text" name="no_agenda_baru" class="form-control" placeholder="Agenda" style="width:80px; font-size:12px; padding:5px;" required>
                                        <button type="submit" name="set_agenda" class="btn btn-primary btn-sm"><i class="fas fa-save"></i></button>
                                    </form>
                                <?php } else { ?>
                                    <b><?= $d['no_agenda']; ?></b>
                                <?php } ?>
                                <br>
                                <small class="text-muted"><br></small>
                            </td>
                            <td style="padding:10px;"><?= $d['no_surat']; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $d['nama_instansi']; ?></td>
                            <td style="padding:10px;"><?= date('d-m-Y', strtotime($d['tgl_surat'])); ?></td>
                            <td style="padding:10px;"><?= $d['perihal']; ?></td>
                            <td style="text-align:center; padding:10px;">
                                <?php if(!empty($d['file_surat'])) { ?>
                                    <a href="../assets/uploads/<?= $d['file_surat']; ?>" target="_blank" class="btn btn-primary btn-sm" title="Scan Asli"><i class="fas fa-file-image"></i></a>
                                <?php } ?>
                               
                                <a href="hapus_surat.php?id=<?= $d['id_surat_masuk']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus surat ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>