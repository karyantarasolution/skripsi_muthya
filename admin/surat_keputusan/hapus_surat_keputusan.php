<?php
include '../../config/config.php';
$id = $_GET['id'];

// Ambil data file sebelum dihapus
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT file_surat FROM tb_surat_keputusan WHERE id_surat_keputusan='$id'"));
$file = $data['file_surat'];

// Hapus file fisik jika ada
if ($file != '' && file_exists("../../assets/file_surat_keputusan/$file")) {
    unlink("../../assets/file_surat_keputusan/$file");
}

// Hapus data dari database
mysqli_query($koneksi, "DELETE FROM tb_surat_keputusan WHERE id_surat_keputusan='$id'");

echo "<script>alert('Data dan File Berhasil Dihapus');location='surat_keputusan.php';</script>";
?>