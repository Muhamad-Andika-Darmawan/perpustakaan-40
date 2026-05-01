-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 01, 2026 at 07:08 AM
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
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int NOT NULL,
  `id_kategori` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) DEFAULT NULL,
  `tahun_terbit` varchar(10) DEFAULT NULL,
  `deskripsi` text,
  `penerbit` varchar(100) DEFAULT NULL,
  `stok` int DEFAULT '0',
  `cover` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `id_kategori`, `judul`, `penulis`, `tahun_terbit`, `deskripsi`, `penerbit`, `stok`, `cover`) VALUES
(1, 1, 'Laskar Pelangi', 'Andrea Hirata', '2005', 'Kisah perjuangan sepuluh anak di Belitung dalam menempuh pendidikan di tengah keterbatasan.', 'Bentang Pustaka', 15, 'laskar_pelangi.jpg'),
(2, 1, 'Laut Bercerita', 'Leila S. Chudori', '2017', 'Novel sejarah yang mengangkat kisah aktivis mahasiswa pada masa Orde Baru.', 'Kepustakaan Populer Gramedia', 15, 'laut_bercerita.webp'),
(3, 2, 'Filosofi Teras', 'Henry Manampiring', '2018', 'Panduan hidup praktis menggunakan filsafat Stoisisme untuk mengatasi kekhawatiran di zaman modern.', 'Kompas', 15, 'filosofi_teras.jpg'),
(4, 2, 'Atomic Habits', 'James Clear', '2019', 'Teknik mudah untuk membangun kebiasaan baik dan menghilangkan kebiasaan buruk dalam waktu singkat.', 'Gramedia Pustaka Utama', 15, 'atomic_habits.jpg'),
(5, 3, 'Matematika untuk SMK/MAK Kelas XI', 'Kasmina & Toali', '2021', 'Buku pegangan siswa kelas XI untuk materi statistika, peluang, dan logika matematika.', 'Erlangga', 15, 'matematika.jpg'),
(6, 3, 'Bahasa Inggris: English for Change', 'Puji Astuti, dkk.', '2022', 'Materi pembelajaran bahasa Inggris kurikulum merdeka untuk tingkat menengah atas.', 'Kemendikbudristek', 15, 'bahasa_inggris.jpg'),
(7, 4, 'Pemrograman Web dan Perangkat Bergerak', 'Patwiyanto, dkk.', '2019', 'Panduan teknis pembuatan aplikasi web berbasis database MySQL dan PHP.', 'Andi Publisher', 15, 'pemrograman_web.jpg'),
(8, 4, 'Pemrograman Berorientasi Objek (OOP) dengan Java', 'R.H. Sianipar', '2018', 'Membahas konsep dasar OOP seperti encapsulation, inheritance, dan polymorphism secara mendalam.', 'Informatika', 15, 'pemrograman_berorientasi.png');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Fiksi'),
(2, 'Non - Fiksi'),
(3, 'Buku Pelajaran'),
(4, 'Kejuruan');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL,
  `id_user` int NOT NULL,
  `id_buku` int NOT NULL,
  `tanggal_peminjaman` date DEFAULT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `status_peminjaman` enum('menunggu','dipinjam','kembali') DEFAULT 'menunggu',
  `denda` int DEFAULT '0',
  `status_denda` enum('Tidak Ada','Belum Bayar','Lunas') DEFAULT 'Tidak Ada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `id_buku`, `tanggal_peminjaman`, `tanggal_pengembalian`, `tanggal_dikembalikan`, `status_peminjaman`, `denda`, `status_denda`) VALUES
(1, 2, 4, '2026-04-02', '2026-04-02', NULL, 'kembali', 5000, 'Lunas'),
(2, 2, 1, '2026-04-02', '2026-04-02', NULL, 'kembali', 1000, 'Lunas'),
(3, 2, 8, '2026-04-06', '2026-04-06', NULL, 'kembali', 2000, 'Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `kelas` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nomor_absen` int DEFAULT NULL,
  `level` enum('admin','anggota') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `kelas`, `nomor_absen`, `level`) VALUES
(1, 'AndikaGG', '123', '-', 0, 'admin'),
(2, 'Muhamad Andika Darmawan', '97802279', 'XI-RPL', 15, 'anggota'),
(9, 'Lionel Messi', 'pessi', 'XII-RPL', 10, 'anggota'),
(10, 'Neymar Junior', 'brazil', 'XI-DKV 1', 11, 'anggota'),
(11, 'Cristiano Ronaldo', 'siuu', '-', 0, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `peminjaman_ibfk_2` (`id_buku`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
