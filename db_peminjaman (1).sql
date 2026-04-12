-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Apr 2026 pada 13.26
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_peminjaman`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `password`, `role`) VALUES
(1, 'deden', 'masbey123', 'petugas'),
(2, 'deden', 'deden123', 'petugas'),
(3, 'petugas1', 'password123', 'petugas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat`
--

CREATE TABLE `alat` (
  `id_alat` int(11) NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `alat`
--

INSERT INTO `alat` (`id_alat`, `nama_alat`, `merk`, `stok`) VALUES
(1, 'Laptop Zephyrus G14', 'ASUS ROG', 3),
(2, 'Monitor UltraSharp 24', 'Dell', 11),
(3, 'Keyboard Mechanical K70', 'Corsair', 15),
(4, 'Mouse G Pro Wireless', 'Logitech', 20),
(5, 'Router Archer AX50', 'TP-Link', 8),
(6, 'Switch Catalyst 24 Port', 'Cisco', 4),
(7, 'Access Point UniFi AC Pro', 'Ubiquiti', 6),
(8, 'Kabel LAN Cat6 300M', 'Belden', 3),
(9, 'Tang Krimping Professional', 'Proskit', 12),
(10, 'LAN Tester Digital', 'Noyafa', 10),
(11, 'Printer EcoTank L3110', 'Epson', 4),
(12, 'Scanner LiDE 300', 'Canon', 3),
(13, 'Webcam C922 Pro Stream', 'Logitech', 8),
(14, 'Harddisk Eksternal 1TB', 'WD My Passport', 10),
(15, 'SSD 870 EVO 500GB', 'Samsung', 15),
(16, 'Mikrotik RB951Ui-2HnD', 'Routerboard', 10),
(17, 'UPS Back-UPS 700VA', 'APC', 6),
(18, 'Arduino Uno R3', 'Original Italy', 25),
(19, 'Raspberry Pi 4 8GB', 'Model B', 10),
(20, 'Sensor Suhu DHT11', 'Robotdyn', 50);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `nama_peminjam` varchar(25) NOT NULL,
  `id_alat` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `jumlah_pinjam` int(50) NOT NULL,
  `nama_barang` varchar(25) NOT NULL,
  `status` enum('menunggu','pinjam','dikembalikan') NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `nama_peminjam`, `id_alat`, `tanggal_pinjam`, `tanggal_kembali`, `jumlah_pinjam`, `nama_barang`, `status`) VALUES
(1, 'daffa hendriano', 2, '2026-02-11', '2026-02-13', 4, 'laptop', 'dikembalikan'),
(5, 'ghazi', 2, '2026-02-12', '2026-02-14', 1, 'kamera', 'dikembalikan'),
(6, 'deden nichol', 2, '2026-02-12', '2026-02-14', 3, 'handphone', 'dikembalikan'),
(7, 'ojan', 2, '2026-02-23', '2026-04-01', 5, 'speaker', 'dikembalikan'),
(8, 'deden', 1, '2026-04-01', '2026-04-09', 1, 'laptop', 'pinjam'),
(9, 'deden', 1, '2026-04-01', '2026-04-09', 1, 'laptop', 'pinjam'),
(10, 'deden', 1, '2026-04-01', '2026-04-01', 1, 'laptop', 'dikembalikan'),
(11, 'deden', 17, '2026-04-01', '2026-04-02', 2, 'UPS Back-UPS 700VA', 'dikembalikan'),
(12, 'deden', 13, '2026-04-09', '2026-04-10', 2, 'Webcam C922 Pro Stream', 'pinjam'),
(13, 'deden nichol', 2, '2026-04-09', '2026-04-11', 2, 'Monitor UltraSharp 24', 'pinjam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_kembali` int(11) NOT NULL,
  `id_peminjaman` int(11) NOT NULL,
  `tanggal_aktual` date NOT NULL,
  `kondisi_alat` text NOT NULL,
  `denda` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id_kembali`, `id_peminjaman`, `tanggal_aktual`, `kondisi_alat`, `denda`) VALUES
(1, 6, '2026-04-01', 'rusak', 10000),
(2, 11, '2026-04-09', 'baik', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` int(11) NOT NULL,
  `nama_petugas` varchar(50) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `nama_petugas`, `username`, `password`) VALUES
(1, 'Andra Petugas', 'petugas', 'petugas123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(3) NOT NULL,
  `nama_panjang` varchar(25) NOT NULL,
  `no_telepon` int(15) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `nama_panjang`, `no_telepon`, `alamat`, `password`, `role`) VALUES
(1, 'deden alif firmansyah', 895231933, 'jl.cisangkan hilir,gg bakti baru 2, rt002 rw 003', 'masbey123', 'user'),
(3, 'deden', 123456787, 'cimahi', '123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id_alat`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_kembali`);

--
-- Indeks untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `alat`
--
ALTER TABLE `alat`
  MODIFY `id_alat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_kembali` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
