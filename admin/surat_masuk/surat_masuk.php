<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }

if(isset($_POST['set_agenda'])){
    $id_surat = $_POST['id_surat'];
    $no_agenda_baru = $_POST['no_agenda_baru'];
    
    $update = mysqli_query($koneksi, "UPDATE tb_surat_masuk SET no_agenda='$no_agenda_baru' WHERE id_surat_masuk='$id_surat'");
    
    if($update){
        echo "<script>alert('Nomor Agenda Disimpan! Surat siap di-ACC ASN.'); window.location='surat_masuk.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Surat Masuk - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px; }
        .bg-wait { background-color: #f6c23e; }
        .bg-done { background-color: #1cc88a; }
    </style>
</head>
<body>
    <?php 
    $path = '../';
    include '../component/sidebar.php'; 
    ?>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-envelope-open-text"></i> Data Surat Masuk</h2>
            <p>Kelola surat masuk. Mohon isi Nomor Agenda jika masih kosong.</p>
        </div>

        <div class="card">
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f1f1f1;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">Tgl Surat</th>
                        <th style="padding:10px;">Pengirim</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Status</th>
                        <th width="10%" style="padding:10px;">File</th>
                        <th width="5%" style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT sm.*, i.nama_instansi 
                                                     FROM tb_surat_masuk sm 
                                                     JOIN tb_instansi i ON sm.id_instansi = i.id_instansi 
                                                     ORDER BY sm.id_surat_masuk ASC");
                    
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td style="text-align:center; padding:8px;"><?= $no++; ?></td>
                        <td style="padding:8px;">
                            <?php if(empty($d['no_agenda']) || $d['no_agenda'] == '-') { ?>
                                <form method="post" style="display:flex; gap:5px;">
                                    <input type="hidden" name="id_surat" value="<?= $d['id_surat_masuk']; ?>">
                                    <input type="text" name="no_agenda_baru" class="form-control" placeholder="No. Agenda" style="width:100px; font-size:12px; padding:5px;" required>
                                    <button type="submit" name="set_agenda" class="btn btn-warning btn-sm" title="Simpan Agenda"><i class="fas fa-save"></i></button>
                                </form>
                            <?php } else { ?>
                                <b><?= $d['no_agenda']; ?></b>
                            <?php } ?>
                        </td>
                        <td style="padding:8px;"><?= $d['no_surat']; ?></td>
                        <td style="padding:8px;"><?= date('d/m/Y', strtotime($d['tgl_surat'])); ?></td>
                        <td style="padding:8px;"><?= $d['nama_instansi']; ?></td>
                        <td style="padding:8px;"><?= $d['perihal']; ?></td>
                        <td style="text-align:center; padding:8px;">
                            <?php if($d['status'] == 'Selesai'){ ?>
                                <span class="badge bg-done">Selesai</span>
                            <?php } else { ?>
                                <span class="badge bg-wait">Menunggu</span>
                            <?php } ?>
                        </td>
                        <td style="text-align:center; padding:8px;">
                            <?php if(!empty($d['file_surat'])) { ?>
                                <a href="../../assets/uploads/<?= $d['file_surat']; ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-file-alt"></i></a>
                            <?php } ?>
                        </td>
                        <td style="text-align:center; padding:8px;">
                            <a href="hapus_surat_masuk.php?id=<?= $d['id_surat_masuk']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus surat ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>