<?php
session_start();
include '../../config/config.php';
if($_SESSION['level']!='admin'){ header("location:../../index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Aduan Warga - KASUWEB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <?php 
    $path = '../'; 
    include '../component/sidebar.php'; 
    ?>

    <div class="main-content">
        <div class="header-welcome">
            <h2>Manajemen Aduan Warga</h2>
            <p>Kelola aduan, berikan tanggapan, dan pantau status laporan dari warga.</p>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Warga</th>
                        <th>Instansi</th>
                        <th>Perihal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT a.*, p.nama_lengkap, i.nama_instansi FROM tb_aduan a JOIN tb_pengguna p ON a.id_pengguna=p.id_pengguna JOIN tb_instansi i ON a.id_instansi=i.id_instansi ORDER BY a.id_aduan DESC");
                    while($d = mysqli_fetch_array($data)){
                        $status_class = '';
                        if($d['status'] == 'Menunggu') $status_class = 'btn-warning';
                        else if($d['status'] == 'Diproses') $status_class = 'btn-primary';
                        else if($d['status'] == 'Selesai') $status_class = 'btn-success';
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d/m/Y', strtotime($d['tgl_aduan'])); ?></td>
                        <td><?= $d['nama_lengkap']; ?></td>
                        <td><?= $d['nama_instansi']; ?></td>
                        <td><?= $d['perihal']; ?></td>
                        <td><span class="btn <?= $status_class; ?>" style="padding: 5px 10px; font-size: 11px;"><?= $d['status']; ?></span></td>
                        <td>
                            <button class="btn btn-primary" style="padding: 5px 10px;" onclick="viewTanggapan(<?= $d['id_aduan']; ?>)">
                                <i class="fas fa-reply"></i> Tanggapi
                            </button>
                            <a href="../laporan/cetak_bukti_aduan.php?id=<?= $d['id_aduan']; ?>" target="_blank" class="btn btn-success" style="padding: 5px 10px;">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Tanggapan -->
    <div id="modalTanggapan" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5);">
        <div style="background:#fff; margin:5% auto; padding:20px; width:700px; border-radius:10px; max-height:90vh; overflow-y:auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #eee; padding-bottom:10px; margin-bottom:20px;">
                <h3>Tanggapi Aduan</h3>
                <span style="cursor:pointer; font-size:24px;" onclick="closeModal()">&times;</span>
            </div>
            <form action="proses_tanggapan.php" method="post">
                <input type="hidden" name="id_aduan" id="m_id_aduan">
                <div id="aduanDetail"></div>
                <hr>
                <div class="form-group">
                    <label>Update Status</label>
                    <select name="status" class="form-control" id="m_status" required>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tulis Tanggapan</label>
                    <textarea name="tanggapan" class="form-control" id="m_tanggapan" placeholder="Berikan tanggapan untuk warga..." required></textarea>
                </div>
                <div style="text-align:right; margin-top:20px;">
                    <button type="button" class="btn btn-danger" onclick="closeModal()">BATAL</button>
                    <button type="submit" name="submit_tanggapan" class="btn btn-primary">SIMPAN TANGGAPAN</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function viewTanggapan(id) {
            const modal = document.getElementById('modalTanggapan');
            const detail = document.getElementById('aduanDetail');
            modal.style.display = 'block';
            document.getElementById('m_id_aduan').value = id;
            detail.innerHTML = '<p>Sedang memuat detail...</p>';

            fetch('get_aduan_admin.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    detail.innerHTML = `
                        <div style="margin-bottom:10px;"><label style="font-weight:700;">Pengadu:</label> ${data.nama_lengkap} (NIK: ${data.nik})</div>
                        <div style="margin-bottom:10px;"><label style="font-weight:700;">Instansi:</label> ${data.nama_instansi}</div>
                        <div style="margin-bottom:10px;"><label style="font-weight:700;">Perihal:</label> ${data.perihal}</div>
                        <div style="margin-bottom:10px;"><label style="font-weight:700;">Deskripsi:</label> <br>${data.deskripsi}</div>
                        ${data.foto ? `<div style="margin-bottom:10px;"><label style="font-weight:700;">Foto:</label><br><img src="../../assets/uploads/${data.foto}" style="max-width:200px; border-radius:5px;"></div>` : ''}
                    `;
                    document.getElementById('m_status').value = data.status;
                    document.getElementById('m_tanggapan').value = data.tanggapan || '';
                });
        }

        function closeModal() {
            document.getElementById('modalTanggapan').style.display = 'none';
        }
    </script>
</body>
</html>
