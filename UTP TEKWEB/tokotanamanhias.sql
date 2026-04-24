-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Apr 2026 pada 11.32
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tokotanamanhias`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tanaman`
--

CREATE TABLE `tanaman` (
  `id` int(11) NOT NULL,
  `nama_tanaman` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tanaman`
--

INSERT INTO `tanaman` (`id`, `nama_tanaman`, `kategori`, `harga`, `deskripsi`, `gambar_url`) VALUES
(1, 'Monstera Deliciosa', 'Indoor', 150000, 'Tanaman hias estetik.', 'foto/1.jpeg'),
(2, 'Kaktus Mini', 'Sukulen', 35000, 'Perawatan sangat mudah.', 'foto/2.jpeg'),
(3, 'Aglaonema Red Kochin', 'Indoor', 85000, 'Daun merah eksotis.', 'foto/3.jpeg'),
(4, 'Sansevieria', 'Indoor', 45000, 'Menyaring udara.', 'foto/4.jpeg'),
(5, 'Calathea Orbifolia', 'Indoor', 120000, 'Corak daun garis-garis.', 'foto/5.jpeg'),
(6, 'Philodendron Birkin', 'Indoor', 95000, 'Corak garis putih.', 'foto/6.jpeg'),
(7, 'Sukulen Echeveria', 'Sukulen', 25000, 'Bentuk mawar mungil.', 'foto/7.jpeg'),
(8, 'Peace Lily', 'Indoor', 60000, 'Berbunga putih.', 'foto/8.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tanaman`
--
ALTER TABLE `tanaman`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tanaman`
--
ALTER TABLE `tanaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
