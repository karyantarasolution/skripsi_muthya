<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "pkl_muthya");

if($_SESSION['level']!='admin'){ header("location:../../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Disposisi - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .btn-cetak { background-color: #f6c23e; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; }
        .btn-cetak:hover { background-color: #dfa818; }
        .btn-edit { background-color: #36b9cc; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; }
        .btn-edit:hover { background-color: #2c9faf; }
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
            <h2><i class="fas fa-clipboard-check"></i> Data Disposisi</h2>
            <p>Daftar disposisi surat yang telah diproses.</p>
        </div>

        <div class="card">
            <div style="margin-bottom: 20px;">
                <h3><i class="fas fa-list"></i> Arsip Disposisi</h3>
            </div>

            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th width="5%" style="padding:10px;">No</th>
                        <th style="padding:10px;">Info Surat & Agenda</th>
                        <th style="padding:10px;">Pengirim</th>
                        <th style="padding:10px;">Perihal</th>
                        <th style="padding:10px;">Tujuan Disposisi</th>
                        <th style="padding:10px;">Instruksi</th>
                        <th width="15%" style="padding:10px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = $koneksi->query("SELECT d.*, sm.no_surat, sm.no_agenda, sm.perihal, i.nama_instansi 
                                           FROM tb_disposisi d 
                                           JOIN tb_surat_masuk sm ON d.id_surat_masuk = sm.id_surat_masuk 
                                           JOIN tb_instansi i ON sm.id_instansi = i.id_instansi 
                                           ORDER BY d.id_disposisi ASC");
                    while($d = $sql->fetch_assoc()){
                    ?>
                        <tr>
                            <td style="padding:10px; text-align:center;"><?= $no++; ?></td>
                            <td style="padding:10px;">
                                <b><?= $d['no_surat']; ?></b><br>
                                <small style="color:#666;">Agenda: <?= $d['no_agenda']; ?></small>
                            </td>
                            <td style="padding:10px;"><?= $d['nama_instansi']; ?></td>
                            <td style="padding:10px;"><?= $d['perihal']; ?></td>
                            <td style="padding:10px;"><?= $d['tujuan']; ?></td>
                            <td style="padding:10px;"><?= $d['instruksi']; ?></td>
                            <td style="padding:10px; text-align:center;">
                                <div style="display:flex; gap:5px; justify-content:center;">
                                    <a href="../laporan/cetak_disposisi.php?id=<?= $d['id_surat_masuk']; ?>" target="_blank" class="btn-cetak" title="Cetak PDF">
                                        <i class="fas fa-print"></i> Cetak
                                    </a>
                                    <a href="edit_disposisi.php?id=<?= $d['id_disposisi']; ?>" class="btn-edit" title="Edit Disposisi">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>