<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "pkl_muthya");

$id_disposisi = $_GET['id'];

$q = $koneksi->query("SELECT d.*, sm.no_surat, sm.no_agenda, sm.tgl_surat, sm.tgl_terima, sm.kode_surat, sm.perihal, i.nama_instansi 
                      FROM tb_disposisi d
                      JOIN tb_surat_masuk sm ON d.id_surat_masuk = sm.id_surat_masuk
                      JOIN tb_instansi i ON sm.id_instansi = i.id_instansi
                      WHERE d.id_disposisi = '$id_disposisi'");
$d = $q->fetch_assoc();

$tujuan_array = explode(", ", $d['tujuan']);
$instruksi_array = explode(", ", $d['instruksi']);

if(isset($_POST['update_disposisi'])){
    $tujuan = isset($_POST['tujuan']) ? implode(", ", $_POST['tujuan']) : '';
    $instruksi = isset($_POST['instruksi']) ? implode(", ", $_POST['instruksi']) : '';
    $catatan = $_POST['catatan'];
    
    $update = $koneksi->query("UPDATE tb_disposisi SET tujuan='$tujuan', instruksi='$instruksi', catatan='$catatan' WHERE id_disposisi='$id_disposisi'");
    
    if($update){
        echo "<script>alert('Perubahan Disposisi Berhasil Disimpan!'); location='disposisi.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Disposisi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .lembar-disposisi {
            border: 2px solid #000;
            padding: 20px;
            background: #fff;
            color: #000;
            max-width: 900px;
            margin: 0 auto;
        }
        .header-disposisi h3 {
            text-align: center;
            text-decoration: underline;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #000;
            margin-bottom: 20px;
        }
        .info-col {
            padding: 10px;
        }
        .info-col:first-child {
            border-right: 1px solid #000;
        }
        .info-row {
            margin-bottom: 5px;
            display: flex;
        }
        .info-label {
            width: 100px;
            font-weight: bold;
        }
        .perihal-box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 20px;
            min-height: 60px;
        }
        .grid-check {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #000;
        }
        .check-col {
            padding: 10px;
        }
        .check-col:first-child {
            border-right: 1px solid #000;
        }
        .check-header {
            text-align: center;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .check-item {
            display: block;
            margin-bottom: 8px;
        }
        .catatan-box {
            border: 1px solid #000;
            border-top: none;
            padding: 10px;
        }
        textarea {
            width: 100%;
            border: none;
            resize: vertical;
            background: transparent;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-brand"><i class="fas fa-archive"></i> KASUWEB</span>
            <span class="sidebar-role">Administrator Panel</span>
        </div>
        <div class="sidebar-menu">
            <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="../surat_masuk/surat_masuk.php"><i class="fas fa-envelope-open-text"></i> Surat Masuk</a>
            <a href="../surat_keluar/surat_keluar.php"><i class="fas fa-paper-plane"></i> Surat Keluar</a>
            <a href="../surat_keputusan/surat_keputusan.php"><i class="fas fa-file-signature"></i> Surat Keputusan Camat</a>
            <a href="../instansi/instansi.php"><i class="fas fa-building"></i> Instansi</a>

            <button class="dropdown-btn"><i class="fas fa-print"></i> Laporan 
                <i class="fa fa-caret-down"></i>
            </button>
            <div class="dropdown-container">
                <a href="../laporan/cetak_masuk_pdf.php" target="_blank">Surat Masuk</a>
                <a href="../laporan/cetak_rekap_izin_usaha.php" target="_blank">Izin Usaha</a>
                <a href="../laporan/cetak_rekap_dispensasi.php" target="_blank">Dispensasi Nikah</a>
                <a href="../laporan/cetak_surat_keputusan.php" target="_blank">Surat Keputusan</a>
                <a href="../laporan/cetak_instansi.php" target="_blank">Instansi</a>
            </div>

            <a href="../../logout.php" style="margin-top: 50px; color: #ffcccc;"><i class="fas fa-sign-out-alt"></i> Logout</a>

            <script>
            var dropdown = document.getElementsByClassName("dropdown-btn");
            var i;

            for (i = 0; i < dropdown.length; i++) {
              dropdown[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var dropdownContent = this.nextElementSibling;
                if (dropdownContent.style.display === "block") {
                  dropdownContent.style.display = "none";
                } else {
                  dropdownContent.style.display = "block";
                }
              });
            }
            </script>
        </div>
    </div>

    <div class="main-content">
        <div class="header-welcome">
            <h2><i class="fas fa-edit"></i> Edit Disposisi</h2>
            <p>Ubah data disposisi jika diperlukan.</p>
        </div>

        <div class="card">
            <form method="post">
                <div class="lembar-disposisi">
                    <div class="header-disposisi">
                        <h3>Lembar Disposisi</h3>
                    </div>

                    <div class="grid-info">
                        <div class="info-col">
                            <div class="info-row"><span class="info-label">Surat dari</span> : <?= $d['nama_instansi'] ?></div>
                            <div class="info-row"><span class="info-label">No. Surat</span> : <?= $d['no_surat'] ?></div>
                            <div class="info-row"><span class="info-label">Tgl. Surat</span> : <?= date('d/m/Y', strtotime($d['tgl_surat'])) ?></div>
                        </div>
                        <div class="info-col">
                            <div class="info-row"><span class="info-label">Diterima Tgl</span> : <?= date('d/m/Y H:i', strtotime($d['tgl_terima'])) ?> Wita</div>
                            <div class="info-row"><span class="info-label">No. Agenda</span> : <?= $d['no_agenda'] ?></div>
                            <div class="info-row"><span class="info-label">Kode Surat</span> : <?= $d['kode_surat'] ?></div>
                        </div>
                    </div>

                    <div class="perihal-box">
                        <strong>Perihal Surat :</strong><br>
                        <?= $d['perihal'] ?>
                    </div>

                    <div class="grid-check">
                        <div class="check-col">
                            <div class="check-header">Diteruskan Kepada :</div>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Sekcam" <?= in_array('Sekcam', $tujuan_array) ? 'checked' : '' ?>> Sekcam</label>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Kasubbag. Umum & Kepegawaian" <?= in_array('Kasubbag. Umum & Kepegawaian', $tujuan_array) ? 'checked' : '' ?>> Kasubbag. Umum & Kepegawaian</label>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Kasubbag. Perencanaan, Keu & Aset" <?= in_array('Kasubbag. Perencanaan, Keu & Aset', $tujuan_array) ? 'checked' : '' ?>> Kasubbag. Perencanaan, Keu & Aset</label>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Kasi Pemerintahan" <?= in_array('Kasi Pemerintahan', $tujuan_array) ? 'checked' : '' ?>> Kasi Pemerintahan</label>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Kasi PMD" <?= in_array('Kasi PMD', $tujuan_array) ? 'checked' : '' ?>> Kasi PMD</label>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Kasi Kesra" <?= in_array('Kasi Kesra', $tujuan_array) ? 'checked' : '' ?>> Kasi Kesra</label>
                            <label class="check-item"><input type="checkbox" name="tujuan[]" value="Kasi Trantib" <?= in_array('Kasi Trantib', $tujuan_array) ? 'checked' : '' ?>> Kasi Trantib</label>
                        </div>
                        <div class="check-col">
                            <div class="check-header">Dengan hormat harap :</div>
                            <label class="check-item"><input type="checkbox" name="instruksi[]" value="Tanggapan dan saran" <?= in_array('Tanggapan dan saran', $instruksi_array) ? 'checked' : '' ?>> Tanggapan dan saran</label>
                            <label class="check-item"><input type="checkbox" name="instruksi[]" value="Proses lebih lanjut" <?= in_array('Proses lebih lanjut', $instruksi_array) ? 'checked' : '' ?>> Proses lebih lanjut</label>
                            <label class="check-item"><input type="checkbox" name="instruksi[]" value="Koordinasikan / konfirmasikan" <?= in_array('Koordinasikan / konfirmasikan', $instruksi_array) ? 'checked' : '' ?>> Koordinasikan / konfirmasikan</label>
                            <label class="check-item"><input type="checkbox" name="instruksi[]" value="Diarsipkan / Bahan seperlunya" <?= in_array('Diarsipkan / Bahan seperlunya', $instruksi_array) ? 'checked' : '' ?>> Diarsipkan / Bahan seperlunya</label>
                        </div>
                    </div>

                    <div class="catatan-box">
                        <strong>Catatan :</strong>
                        <textarea name="catatan" rows="3"><?= $d['catatan'] ?></textarea>
                    </div>
                </div>

                <div style="margin-top: 20px; text-align: right; display:flex; justify-content:flex-end; gap:10px;">
                    <button type="submit" name="update_disposisi" class="btn btn-success"><i class="fas fa-save"></i> SIMPAN PERUBAHAN</button>
                    <a href="disposisi.php" class="btn btn-danger">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>