<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }

if(isset($_POST['verifikasi_surat'])){
    $id = $_POST['id_surat'];
    $no_agenda = $_POST['no_agenda'];
    // Assuming no_surat is also passed or we keep it same. 
    // But user said "barcode no surat add next to it yes no agenda", implies inputting both or seeing both.
    // Let's assume we capture no_surat from input too.
    $no_surat = $_POST['no_surat'];
    
    $q = mysqli_query($koneksi, "UPDATE tb_surat_keluar SET status='Menunggu TTD', no_surat='$no_surat', no_agenda='$no_agenda' WHERE id_surat_keluar='$id'");
    
    if($q){ echo "<script>alert('Surat Diverifikasi\\nNo Surat: $no_surat\\nNo Agenda: $no_agenda');location='surat_keluar.php';</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Surat Keluar - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px; font-weight: bold; }
        .bg-menunggu { background: #f6c23e; }
        .bg-ttd { background: #4e73df; }
        .bg-selesai { background: #1cc88a; }
        .bg-ditolak { background: #e74a3b; }
    </style>
</head>
<body>
    <?php 
    $path = '../';
    include '../component/sidebar.php'; 
    ?>

    <div class="main-content">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h3><i class="fas fa-paper-plane"></i> Data Permohonan Surat Keluar</h3>
                <div>
                    <a href="input_dispensasi.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat Dispensasi</a>
                    <a href="input_izin_usaha.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat Izin Usaha</a>
                </div>
            </div>
            <table border="1" style="width:100%; border-collapse:collapse; border-color:#eee;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Tgl Surat</th>
                        <th style="padding:10px;">Pemohon</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Status</th>
                        <th width="10%" style="padding:10px;">File</th>
                        <th width="5%" style="padding:10px;">Aksi / Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $q=mysqli_query($koneksi,"SELECT sk.*, 
                                             dd.nama_p, dd.nama_l, dd.file_syarat as file_nikah,
                                             di.nama as nama_usaha, di.usaha
                                             FROM tb_surat_keluar sk 
                                             LEFT JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar 
                                             LEFT JOIN tb_detail_izin_usaha di ON sk.id_surat_keluar = di.id_surat_keluar
                                             ORDER BY sk.id_surat_keluar ASC");
                    
                    while($d=mysqli_fetch_array($q)){ 
                        $status_class = 'bg-menunggu';
                        if($d['status']=='Menunggu TTD'){ $status_class = 'bg-ttd'; }
                        if($d['status']=='Disetujui'){ $status_class = 'bg-selesai'; }
                        if($d['status']=='Ditolak'){ $status_class = 'bg-ditolak'; }
                        
                        $detail = $d['perihal'];
                        $pemohon = "-";
                        $file_syarat = "";
                        $link_cetak = "";

                        if($d['tipe_surat'] == 'Dispensasi Nikah'){
                            $pemohon = $d['nama_p']." & ".$d['nama_l'];
                            $file_syarat = $d['file_nikah'];
                            $link_cetak = "../laporan/cetak_dispensasi.php";
                        } elseif($d['tipe_surat'] == 'Rekomendasi Izin Usaha'){
                            $pemohon = $d['nama_usaha'];
                            $link_cetak = "../laporan/cetak_izin_usaha.php";
                        }
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px;"><?= $d['no_surat']; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $d['no_agenda']; ?></td>
                            <td style="padding:10px;"><?= date('d/m/Y', strtotime($d['tgl_surat'])); ?></td>
                            <td style="padding:10px;"><?= $pemohon; ?></td>
                            <td style="padding:10px;"><?= $detail; ?></td>
                            <td style="padding:10px; text-align:center;">
                                <span class="badge <?= $status_class; ?>"><?= $d['status']; ?></span>
                            </td>
                            <td style="padding:10px; text-align:center;">
                                <?php if(!empty($file_syarat)){ ?>
                                    <a href="../../assets/uploads/<?= $file_syarat; ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-file"></i></a>
                                <?php } else { echo "-"; } ?>
                            </td>
                            <td style="padding:10px; text-align:center;">
                                <?php if($d['status'] == 'Menunggu'){ ?>
                                    <form method="post" style="display:flex; gap:5px; align-items:center;">
                                        <input type="hidden" name="id_surat" value="<?= $d['id_surat_keluar']; ?>">
                                        <input type="text" name="no_surat" class="form-control" placeholder="No. Surat" value="<?= $d['no_surat']; ?>" style="width:100px; padding:5px; font-size:12px;" required>
                                        <input type="text" name="no_agenda" class="form-control" placeholder="No. Agenda" style="width:100px; padding:5px; font-size:12px;" required>
                                        <button type="submit" name="verifikasi_surat" class="btn btn-warning btn-sm"><i class="fas fa-check"></i></button>
                                    </form>
                                <?php } ?>

                                <?php if($link_cetak != ""){ ?>
                                    <a href="<?= $link_cetak; ?>?id=<?= $d['id_surat_keluar']; ?>" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-print"></i></a>
                                <?php } ?>
                                
                                <a href='hapus_surat_keluar.php?id=<?= $d['id_surat_keluar']; ?>' class='btn btn-danger btn-sm' onclick="return confirm('Hapus data ini?')"><i class='fas fa-trash'></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>