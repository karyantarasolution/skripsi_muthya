-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 28, 2026 at 01:27 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pkl_muthya`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail_dispensasi`
--

CREATE TABLE `tb_detail_dispensasi` (
  `id_detail` int NOT NULL,
  `id_surat_keluar` int NOT NULL,
  `nama_p` varchar(100) NOT NULL,
  `binti_p` varchar(100) DEFAULT NULL,
  `ttl_p` varchar(100) NOT NULL,
  `pekerjaan_p` varchar(100) NOT NULL,
  `alamat_p` text NOT NULL,
  `nama_l` varchar(100) NOT NULL,
  `bin_l` varchar(100) DEFAULT NULL,
  `ttl_l` varchar(100) NOT NULL,
  `pekerjaan_l` varchar(100) NOT NULL,
  `alamat_l` text NOT NULL,
  `file_syarat` varchar(255) NOT NULL,
  `nama_wali` varchar(100) DEFAULT NULL,
  `umur_wali` varchar(10) DEFAULT NULL,
  `pekerjaan_wali` varchar(100) DEFAULT NULL,
  `alamat_wali` text,
  `hari_akad` varchar(20) DEFAULT NULL,
  `tgl_akad` date DEFAULT NULL,
  `waktu_akad` varchar(20) DEFAULT NULL,
  `tempat_akad` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_detail_dispensasi`
--

INSERT INTO `tb_detail_dispensasi` (`id_detail`, `id_surat_keluar`, `nama_p`, `binti_p`, `ttl_p`, `pekerjaan_p`, `alamat_p`, `nama_l`, `bin_l`, `ttl_l`, `pekerjaan_l`, `alamat_l`, `file_syarat`, `nama_wali`, `umur_wali`, `pekerjaan_wali`, `alamat_wali`, `hari_akad`, `tgl_akad`, `waktu_akad`, `tempat_akad`) VALUES
(11, 26, 'Yanti', 'Yanto', 'banjarmasin, 20-09-2003', 'wiraswasta', 'Banjarmasin', 'Agus', 'Ujang', 'Banjarmasin, 17-11-2001', 'Wiraswasta', 'Banjarmasin', '4527_SYARAT_LOGO.jpeg', 'Akang', '30', 'Wali', 'Banjarmasin', 'Senin', '2026-02-23', '07.00 ', 'Galaxy Hotel Banjarmasin');

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail_izin_usaha`
--

CREATE TABLE `tb_detail_izin_usaha` (
  `id_detail` int NOT NULL,
  `id_surat_keluar` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `instansi` varchar(100) DEFAULT NULL,
  `alamat` text NOT NULL,
  `usaha` text NOT NULL,
  `lokasi_usaha` text,
  `file_ktp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_detail_izin_usaha`
--

INSERT INTO `tb_detail_izin_usaha` (`id_detail`, `id_surat_keluar`, `nama`, `nip`, `jabatan`, `instansi`, `alamat`, `usaha`, `lokasi_usaha`, `file_ktp`) VALUES
(11, 25, 'Angga', NULL, NULL, NULL, 'Adyaksa', 'Pabrik Roti', 'Adyaksa', '4821_KTP_LOGO.jpeg'),
(12, 27, 'Anton', NULL, NULL, NULL, 'Banjarmasin', 'Warung', 'Banjarmasin', '7995_KTP_LOGO.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_instansi`
--

CREATE TABLE `tb_instansi` (
  `id_instansi` int NOT NULL,
  `nama_instansi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_instansi`
--

INSERT INTO `tb_instansi` (`id_instansi`, `nama_instansi`) VALUES
(1, 'Kantor Kepala Desa'),
(2, 'Puskesmas Belawang'),
(3, 'Dinas Pendidikan'),
(4, 'Dinas Pemberdayaan Masyarakat dan Desa'),
(5, 'Sekretariat Daerah');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id_pengguna` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','camat','asn','operator','instansi') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`id_pengguna`, `nama_lengkap`, `username`, `password`, `level`) VALUES
(1, 'Administrator', 'admin', '202cb962ac59075b964b07152d234b70', 'admin'),
(2, 'Camat Belawang', 'camat', '202cb962ac59075b964b07152d234b70', 'camat'),
(3, 'Staff ASN', 'asn', 'c0b1c7977ce2f9890950ba9099afbf99', 'asn'),
(4, 'operator', 'operator', '202cb962ac59075b964b07152d234b70', 'operator'),
(5, 'Kantor Kepala Desa', 'kades', '202cb962ac59075b964b07152d234b70', 'instansi'),
(7, 'Puskesmas Belawang', 'puskesmas', '202cb962ac59075b964b07152d234b70', 'instansi'),
(8, 'Dinas Pendidikan', 'dispen', '202cb962ac59075b964b07152d234b70', 'instansi'),
(9, 'Dinas Pemberdayaan Masyarakat dan Desa', 'dpmd', '202cb962ac59075b964b07152d234b70', 'instansi'),
(10, 'Sekretariat Daerah', 'sekda', '202cb962ac59075b964b07152d234b70', 'instansi');

-- --------------------------------------------------------

--
-- Table structure for table `tb_surat_keluar`
--

CREATE TABLE `tb_surat_keluar` (
  `id_surat_keluar` int NOT NULL,
  `no_surat` varchar(100) NOT NULL,
  `no_agenda` varchar(100) DEFAULT NULL,
  `tgl_surat` date NOT NULL,
  `perihal` text NOT NULL,
  `status` enum('Menunggu','Menunggu TTD','Disetujui','Ditolak') DEFAULT 'Menunggu',
  `tipe_surat` varchar(50) DEFAULT 'Biasa',
  `id_pengguna` int DEFAULT NULL,
  `qrcode_key` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_surat_keluar`
--

INSERT INTO `tb_surat_keluar` (`id_surat_keluar`, `no_surat`, `no_agenda`, `tgl_surat`, `perihal`, `status`, `tipe_surat`, `id_pengguna`, `qrcode_key`) VALUES
(25, '2', '3', '2026-02-10', 'Rekomendasi Izin Usaha', 'Disetujui', 'Rekomendasi Izin Usaha', 1, 'a1cbbc790656650cfad6ed74c3bfe1ec'),
(26, '313', '3', '2026-02-19', 'Permohonan Dispensasi Nikah', 'Disetujui', 'Dispensasi Nikah', 5, '7e878b220bdaa603a0a05b4f4541fc90'),
(27, '03', '4', '2026-02-19', 'Rekomendasi Izin Usaha', 'Disetujui', 'Rekomendasi Izin Usaha', 5, '68457da5ba7f6b05e9691ce1593b1d27');

-- --------------------------------------------------------

--
-- Table structure for table `tb_surat_keputusan`
--

CREATE TABLE `tb_surat_keputusan` (
  `id_surat_keputusan` int NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `perihal` text NOT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','ACC','Ditolak') DEFAULT 'Menunggu',
  `qrcode_key` varchar(255) DEFAULT NULL,
  `id_instansi` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_surat_keputusan`
--

INSERT INTO `tb_surat_keputusan` (`id_surat_keputusan`, `nomor_surat`, `tanggal_surat`, `perihal`, `file_surat`, `status`, `qrcode_key`, `id_instansi`) VALUES
(8, '23', '2026-02-19', 'ya ini tentang naskah pkl', '09022026132752_Laporan PKL Muthya Adylla_2210010476.docx', 'Menunggu', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_surat_masuk`
--

CREATE TABLE `tb_surat_masuk` (
  `id_surat_masuk` int NOT NULL,
  `no_agenda` varchar(100) NOT NULL,
  `no_surat` varchar(100) NOT NULL,
  `tgl_surat` date NOT NULL,
  `tgl_terima` datetime DEFAULT NULL,
  `id_instansi` int NOT NULL,
  `kode_surat` varchar(50) DEFAULT NULL,
  `perihal` text NOT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Selesai') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_surat_masuk`
--

INSERT INTO `tb_surat_masuk` (`id_surat_masuk`, `no_agenda`, `no_surat`, `tgl_surat`, `tgl_terima`, `id_instansi`, `kode_surat`, `perihal`, `file_surat`, `status`) VALUES
(41, '2', '123', '2026-01-30', '2026-01-30 13:03:17', 5, 'penting', 'yaa', '7774_After.jpeg', 'Selesai'),
(42, '-', '2', '2026-02-04', '2026-02-04 04:34:34', 4, 'penting', 'ya', '3618_Surat Balasan.pdf', 'Menunggu'),
(43, '-', '400.10.2/28/DPMD/2026', '2026-01-27', '2026-02-04 04:43:55', 4, 'Rapat Koordinasi Pilkades', 'Rapat Koordinasi Pilkades', '8282_20260128122835SURAT RAKOR PILKADES II.pdf', 'Menunggu'),
(44, '-', '10/01-PM/2026', '2026-02-04', '2026-02-04 04:48:04', 5, 'feeefe', 'ysip mau', '6534_SURAT BALASAN PKL_page-0001.jpg', 'Menunggu'),
(45, '-', '000.8.5/47/SETDA/202', '2026-02-04', '2026-02-04 04:48:49', 5, 'Fasilitasi Pelayanan Pembuatan', 'Fasilitasi Pelayanan Pembuatan', '2789_20260120193605Surat Fasilitasi Pelayanan Pembuatan NIB untuk P J L P (1).pdf', 'Menunggu'),
(46, '-', '10/03-PM/2026', '2026-02-04', '2026-02-04 04:50:33', 2, 'yayaya', 'Rapat', '1025_20251224134036UNDANGAN Rapat Koordinasi  Pengelolaan Keuangan dan Aset Desa Tahun 2025.pdf', 'Menunggu'),
(47, '-', '503/65/DPMPTSP/2026', '2026-02-04', '2026-02-04 04:55:18', 5, 'Penting', 'Jadwal Pendampingan Pelayanan \r\nPembuatan NIB bagi calon PJLP', '1186_2026012709482520260126161015SURAT SETDA TERKAIT FASILITAS PJLP.pdf', 'Menunggu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_detail_dispensasi`
--
ALTER TABLE `tb_detail_dispensasi`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `tb_detail_izin_usaha`
--
ALTER TABLE `tb_detail_izin_usaha`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `tb_instansi`
--
ALTER TABLE `tb_instansi`
  ADD PRIMARY KEY (`id_instansi`);

--
-- Indexes for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `tb_surat_keluar`
--
ALTER TABLE `tb_surat_keluar`
  ADD PRIMARY KEY (`id_surat_keluar`);

--
-- Indexes for table `tb_surat_keputusan`
--
ALTER TABLE `tb_surat_keputusan`
  ADD PRIMARY KEY (`id_surat_keputusan`);

--
-- Indexes for table `tb_surat_masuk`
--
ALTER TABLE `tb_surat_masuk`
  ADD PRIMARY KEY (`id_surat_masuk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_detail_dispensasi`
--
ALTER TABLE `tb_detail_dispensasi`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_detail_izin_usaha`
--
ALTER TABLE `tb_detail_izin_usaha`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_instansi`
--
ALTER TABLE `tb_instansi`
  MODIFY `id_instansi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_surat_keluar`
--
ALTER TABLE `tb_surat_keluar`
  MODIFY `id_surat_keluar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tb_surat_keputusan`
--
ALTER TABLE `tb_surat_keputusan`
  MODIFY `id_surat_keputusan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_surat_masuk`
--
ALTER TABLE `tb_surat_masuk`
  MODIFY `id_surat_masuk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
