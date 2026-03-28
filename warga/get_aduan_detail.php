<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ exit; }

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$id_user = $_SESSION['id_pengguna'];

$data = mysqli_query($koneksi, "SELECT a.*, i.nama_instansi FROM tb_aduan a JOIN tb_instansi i ON a.id_instansi=i.id_instansi WHERE a.id_aduan='$id' AND a.id_pengguna='$id_user'");
$d = mysqli_fetch_array($data);

if(!$d){ echo "Data tidak ditemukan."; exit; }
?>
<div class="stepper-wrapper">
    <div class="stepper-item completed">
        <div class="step-counter">1</div>
        <div class="step-name">Terkirim</div>
    </div>
    <div class="stepper-item <?= ($d['status'] == 'Diproses' || $d['status'] == 'Selesai') ? 'completed' : 'active'; ?>">
        <div class="step-counter">2</div>
        <div class="step-name">Diproses</div>
    </div>
    <div class="stepper-item <?= ($d['status'] == 'Selesai') ? 'completed' : ($d['status'] == 'Diproses' ? 'active' : ''); ?>">
        <div class="step-counter">3</div>
        <div class="step-name">Selesai</div>
    </div>
</div>

<div class="card" style="margin-top:0; box-shadow:none; border:1px solid #eee;">
    <div style="margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:5px;">
        <label style="font-weight:700; color:#888;">INSTANSI TUJUAN</label>
        <p style="margin-top:5px;"><?= $d['nama_instansi']; ?></p>
    </div>
    <div style="margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:5px;">
        <label style="font-weight:700; color:#888;">DESKRIPSI ADUAN</label>
        <p style="margin-top:5px;"><?= nl2br($d['deskripsi']); ?></p>
    </div>
    <div style="margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:5px;">
        <label style="font-weight:700; color:#888;">LOKASI</label>
        <p style="margin-top:5px;"><?= $d['lokasi'] ? $d['lokasi'] : '-'; ?></p>
    </div>
    <?php if($d['foto'] != ""){ ?>
    <div style="margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:5px;">
        <label style="font-weight:700; color:#888;">FOTO BUKTI</label>
        <div style="margin-top:10px;">
            <img src="../assets/uploads/<?= $d['foto']; ?>" style="max-width:100%; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
        </div>
    </div>
    <?php } ?>
    <div style="margin-top:20px; background:#f8f9fa; padding:15px; border-radius:8px; border-left:4px solid #0072ff;">
        <label style="font-weight:700; color:#0072ff;">TANGGAPAN ADMIN</label>
        <p style="margin-top:5px; font-style: italic; color:#666;">
            <?= $d['tanggapan'] ? nl2br($d['tanggapan']) : 'Belum ada tanggapan dari admin.'; ?>
        </p>
    </div>
</div>
