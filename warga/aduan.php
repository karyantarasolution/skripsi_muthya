<?php
session_start();
include '../config/config.php';
if($_SESSION['level']!='warga'){ header("location:../index.php"); }

$id_user = $_SESSION['id_pengguna'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Aduan - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php include 'component/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-welcome" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Riwayat Aduan Saya</h2>
                <p>Klik tombol di samping untuk membuat laporan baru.</p>
            </div>
            <a href="input_aduan.php" class="btn btn-primary"><i class="fas fa-plus"></i> BUAT ADUAN</a>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Instansi</th>
                        <th>Perihal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT a.*, i.nama_instansi FROM tb_aduan a JOIN tb_instansi i ON a.id_instansi=i.id_instansi WHERE a.id_pengguna='$id_user' ORDER BY a.id_aduan DESC");
                    while($d = mysqli_fetch_array($data)){
                        $status_class = '';
                        if($d['status'] == 'Menunggu') $status_class = 'btn-warning';
                        else if($d['status'] == 'Diproses') $status_class = 'btn-primary';
                        else if($d['status'] == 'Selesai') $status_class = 'btn-success';
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d/m/Y', strtotime($d['tgl_aduan'])); ?></td>
                        <td><?= $d['nama_instansi']; ?></td>
                        <td><?= $d['perihal']; ?></td>
                        <td><span class="btn <?= $status_class; ?>" style="padding: 5px 10px; font-size: 11px;"><?= $d['status']; ?></span></td>
                        <td>
                            <!-- Tombol Detail -->
                            <button class="btn btn-primary" style="padding: 5px 10px;" onclick="viewDetail(<?= $d['id_aduan']; ?>)">
                                <i class="fas fa-eye"></i> Detail
                            </button>

                            <?php if($d['status'] == 'Menunggu'){ ?>
                            <!-- Tombol Edit -->
                            <a href="edit_aduan.php?id=<?= $d['id_aduan']; ?>" class="btn btn-warning" style="padding: 5px 10px;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <!-- Tombol Hapus -->
                            <a href="hapus_aduan.php?id=<?= $d['id_aduan']; ?>" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm('Apakah Anda yakin ingin menghapus aduan ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Simple for Detail -->
    <div id="modalDetail" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5);">
        <div style="background:#fff; margin:10% auto; padding:20px; width:700px; border-radius:10px; max-height:80vh; overflow-y:auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #eee; padding-bottom:10px; margin-bottom:20px;">
                <h3 id="m_perihal">Judul Aduan</h3>
                <span style="cursor:pointer; font-size:24px;" onclick="closeModal()">&times;</span>
            </div>
            <div id="detailContent">
                <!-- Ajax content here or dynamic JS -->
            </div>
            <div style="text-align:right; margin-top:20px;">
                <button class="btn btn-danger" onclick="closeModal()">TUTUP</button>
            </div>
        </div>
    </div>

    <script>
        function viewDetail(id) {
            // Fetch detail via PHP using simpler approach (for now dynamic content using JS or simple fetch)
            const modal = document.getElementById('modalDetail');
            const content = document.getElementById('detailContent');
            modal.style.display = 'block';
            content.innerHTML = '<p>Sedang memuat...</p>';

            fetch('get_aduan_detail.php?id=' + id)
                .then(response => response.text())
                .then(html => {
                    content.innerHTML = html;
                });
        }

        function closeModal() {
            document.getElementById('modalDetail').style.display = 'none';
        }
    </script>
</body>
</html>
