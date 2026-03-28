<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "pkl_muthya");

if(!isset($_GET['id_surat_masuk'])){
    header("location:../surat_masuk/surat_masuk.php");
}
$id_surat = $_GET['id_surat_masuk'];

$q_surat = $koneksi->query("SELECT sm.*, i.nama_instansi 
                            FROM tb_surat_masuk sm 
                            JOIN tb_instansi i ON sm.id_instansi=i.id_instansi 
                            WHERE sm.id_surat_masuk='$id_surat'");
$d = $q_surat->fetch_assoc();

if(isset($_POST['simpan_disposisi'])){
    $tujuan = $_POST['tujuan'] ?? '';
    $instruksi = $_POST['instruksi'] ?? '';
    $catatan = $_POST['catatan'];
    $tgl_disposisi = date('Y-m-d');
    
    $simpan = $koneksi->query("INSERT INTO tb_disposisi (id_surat_masuk, tujuan, instruksi, catatan, tgl_disposisi) VALUES ('$id_surat', '$tujuan', '$instruksi', '$catatan', '$tgl_disposisi')");
    
    if($simpan){
        echo "<script>alert('Disposisi Berhasil Disimpan!'); location='disposisi.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lembar Disposisi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .card { padding: 15px; }
        .header-welcome { margin-bottom: 10px; }
        .header-welcome h2 { font-size: 20px; margin-bottom: 5px; }
        .header-welcome p { font-size: 12px; margin: 0; }

        .lembar-disposisi {
            border: 2px solid #000;
            padding: 10px 15px;
            background: #fff;
            color: #000;
            max-width: 800px;
            margin: 0 auto;
            font-size: 12px; 
        }
        .header-disposisi h3 {
            text-align: center;
            text-decoration: underline;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            font-size: 16px;
        }
        .grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #000;
            margin-bottom: 10px;
        }
        .info-col { padding: 5px 10px; }
        .info-col:first-child { border-right: 1px solid #000; }
        .info-row { margin-bottom: 3px; display: flex; align-items: flex-start; }
        .info-label { width: 90px; font-weight: bold; flex-shrink: 0; }
        
        .perihal-box {
            border: 1px solid #000;
            padding: 5px 10px;
            margin-bottom: 10px;
            min-height: 40px;
        }
        
        .grid-check {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #000;
        }
        .check-col { padding: 5px 10px; }
        .check-col:first-child { border-right: 1px solid #000; }
        .check-header {
            text-align: center;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .check-item {
            display: flex;
            align-items: center;
            margin-bottom: 2px;
            cursor: pointer;
        }
        .check-item input { margin-right: 8px; cursor: pointer; }
        
        .catatan-box {
            border: 1px solid #000;
            border-top: none;
            padding: 5px 10px;
        }
        textarea {
            width: 100%;
            border: none;
            resize: vertical;
            background: transparent;
            font-family: inherit;
            font-size: 12px;
            height: 50px;
        }
        textarea:focus { outline: none; }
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
            <h2><i class="fas fa-pen-square"></i> Input Disposisi</h2>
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
                        <strong>Perihal Surat :</strong> <?= $d['perihal'] ?>
                    </div>

                    <div class="grid-check">
                        <div class="check-col">
                            <div class="check-header">Diteruskan Kepada :</div>
                            <label class="check-item"><input type="radio" name="tujuan" value="Sekcam" required> Sekcam</label>
                            <label class="check-item"><input type="radio" name="tujuan" value="Kasubbag. Umum & Kepegawaian"> Kasubbag. Umum & Kepegawaian</label>
                            <label class="check-item"><input type="radio" name="tujuan" value="Kasubbag. Perencanaan, Keu & Aset"> Kasubbag. Perencanaan, Keu & Aset</label>
                            <label class="check-item"><input type="radio" name="tujuan" value="Kasi Pemerintahan"> Kasi Pemerintahan</label>
                            <label class="check-item"><input type="radio" name="tujuan" value="Kasi PMD"> Kasi PMD</label>
                            <label class="check-item"><input type="radio" name="tujuan" value="Kasi Kesra"> Kasi Kesra</label>
                            <label class="check-item"><input type="radio" name="tujuan" value="Kasi Trantib"> Kasi Trantib</label>
                        </div>
                        <div class="check-col">
                            <div class="check-header">Dengan hormat harap :</div>
                            <label class="check-item"><input type="radio" name="instruksi" value="Tanggapan dan saran" required> Tanggapan dan saran</label>
                            <label class="check-item"><input type="radio" name="instruksi" value="Proses lebih lanjut"> Proses lebih lanjut</label>
                            <label class="check-item"><input type="radio" name="instruksi" value="Koordinasikan / konfirmasikan"> Koordinasikan / konfirmasikan</label>
                            <label class="check-item"><input type="radio" name="instruksi" value="Diarsipkan / Bahan seperlunya"> Diarsipkan / Bahan seperlunya</label>
                        </div>
                    </div>

                    <div class="catatan-box">
                        <strong>Catatan :</strong>
                        <textarea name="catatan" placeholder="Kasih "></textarea>
                    </div>
                </div>

                <div style="margin-top: 15px; text-align: right;">
                    <button type="submit" name="simpan_disposisi" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> SIMPAN</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>