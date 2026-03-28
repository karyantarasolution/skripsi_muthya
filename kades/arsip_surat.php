<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='instansi'){ header("location:../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Arsip Surat - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 6px 12px; border-radius: 20px; color: white; font-size: 12px; font-weight: bold; }
        .bg-menunggu { background-color: #f6c23e; color: #fff; }
        .bg-ttd { background-color: #4e73df; color: #fff; }
        .bg-disetujui { background-color: #1cc88a; color: #fff; }
        .bg-ditolak { background-color: #e74a3b; color: #fff; }
    </style>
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
            <a href="buat_surat.php"><i class="fas fa-paper-plane"></i> Buat Surat Keluar</a>
            <a href="arsip_surat.php" class="active"><i class="fas fa-archive"></i> Arsip Surat</a>
            <a href="../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-archive"></i> Arsip & Riwayat Surat</h2>
            <p>Daftar surat yang telah Anda ajukan ke Kecamatan.</p>
        </div>

        <div class="card" style="margin-bottom: 30px;">
            <h3><i class="fas fa-envelope-open-text"></i> Arsip Surat Masuk (Ke Kecamatan)</h3>
            <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="background: #e7f3fe;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">Tanggal</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q_masuk = mysqli_query($koneksi, "SELECT * FROM tb_surat_masuk WHERE id_instansi='1' ORDER BY id_surat_masuk ASC");
                    while($m = mysqli_fetch_array($q_masuk)){
                    ?>
                    <tr>
                        <td style="text-align:center; padding:10px;"><?= $no++; ?></td>
                        <td style="padding:10px;"><?= $m['no_agenda']; ?></td>
                        <td style="padding:10px;"><?= $m['no_surat']; ?></td>
                        <td style="padding:10px;"><?= date('d-m-Y', strtotime($m['tgl_surat'])); ?></td>
                        <td style="padding:10px;"><?= $m['perihal']; ?></td>
                        <td style="text-align:center; padding:10px;">
                            <a href="../assets/uploads/<?= $m['file_surat']; ?>" target="_blank" class="btn btn-primary btn-sm" title="Lihat File Asli"><i class="fas fa-file-alt"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3><i class="fas fa-paper-plane"></i> Arsip Surat Keluar (Layanan Warga)</h3>
            <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="background: #e8f5e9;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">No Surat</th>
                        <th style="padding:10px;">No Agenda</th>
                        <th style="padding:10px;">Tgl Surat</th>
                        <th style="padding:10px;">Pemohon</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Status</th>
                        <th width="10%" style="padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id_user = $_SESSION['id_pengguna'];
                    $no2 = 1;
                    
                    $q_keluar = mysqli_query($koneksi, "SELECT sk.*, 
                                                dd.nama_p, dd.nama_l, dd.file_syarat,
                                                di.nama as nama_usaha, di.file_ktp
                                                FROM tb_surat_keluar sk 
                                                LEFT JOIN tb_detail_dispensasi dd ON sk.id_surat_keluar = dd.id_surat_keluar
                                                LEFT JOIN tb_detail_izin_usaha di ON sk.id_surat_keluar = di.id_surat_keluar
                                                WHERE sk.id_pengguna='$id_user' 
                                                ORDER BY sk.id_surat_keluar ASC");
                    
                    while($k = mysqli_fetch_array($q_keluar)){
                        $status_class = 'bg-menunggu';
                        $status_text = $k['status'];
                        
                        if($k['status'] == 'Menunggu TTD'){ $status_class = 'bg-ttd'; }
                        elseif($k['status'] == 'Disetujui'){ $status_class = 'bg-disetujui'; }
                        elseif($k['status'] == 'Ditolak'){ $status_class = 'bg-ditolak'; }

                        $detail = $k['perihal'];
                        $pemohon = "-";
                        $file_path = "";

                        // Logika Penentuan Link Cetak & Detail Info
                        if($k['tipe_surat'] == 'Dispensasi Nikah'){
                            $pemohon = $k['nama_p'] . " & " . $k['nama_l'];
                            $file_path = $k['file_syarat'];
                        } elseif($k['tipe_surat'] == 'Rekomendasi Izin Usaha'){
                            $pemohon = $k['nama_usaha'];
                            $file_path = $k['file_ktp'];
                        }
                    ?>
                        <tr>
                            <td style="text-align:center; padding:10px;"><?= $no2++; ?></td>
                            <td style="padding:10px;"><?= $k['no_surat']; ?></td>
                            <td style="padding:10px; font-weight:bold;"><?= $k['no_agenda']; ?></td>
                            <td style="padding:10px;"><?= date('d-m-Y', strtotime($k['tgl_surat'])); ?></td>
                            <td style="padding:10px;"><?= $pemohon; ?></td>
                            <td style="padding:10px;"><?= $detail; ?></td>
                            <td style="text-align:center; padding:10px;">
                                <span class="badge <?= $status_class; ?>"><?= $status_text; ?></span>
                            </td>
                            <td style="text-align:center; padding:10px;">
                                <?php if($file_path != ""){ ?>
                                    <a href="../assets/uploads/<?= $file_path; ?>" target="_blank" class="btn btn-primary btn-sm" title="Lihat File Asli"><i class="fas fa-file-alt"></i></a>
                                <?php } ?>

                                <?php if($k['tipe_surat'] == 'Dispensasi Nikah'){ ?>
                                    <a href="../admin/laporan/cetak_dispensasi.php?id=<?= $k['id_surat_keluar']; ?>" target="_blank" class="btn btn-success btn-sm" title="Cetak Surat"><i class="fas fa-print"></i></a>
                                <?php } elseif($k['tipe_surat'] == 'Rekomendasi Izin Usaha'){ ?>
                                    <a href="../admin/laporan/cetak_izin_usaha.php?id=<?= $k['id_surat_keluar']; ?>" target="_blank" class="btn btn-success btn-sm" title="Cetak Surat"><i class="fas fa-print"></i></a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>