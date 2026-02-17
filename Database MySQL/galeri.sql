-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Apr 2024 pada 03.49
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `galeri`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `album`
--

CREATE TABLE `album` (
  `albumid` int(11) NOT NULL,
  `cover` text NOT NULL,
  `nama_album` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal_album` date NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `album`
--

INSERT INTO `album` (`albumid`, `cover`, `nama_album`, `deskripsi`, `tanggal_album`, `userid`) VALUES
(7, 'sea-164989_1280.jpg', 'Pemandangan Alam ', 'Serangkaian foto foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.', '2024-04-08', 5),
(20, '8d564858-697f-4c32-95b0-c9d39deed329.jpg', 'Pemandangan Alam Indah', 'Serangkaian foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.', '2024-04-18', 4),
(21, 'pemandangan-alam-indah.png', 'Pemandangan Gunung', 'Serangkaian foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.', '2024-04-19', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `foto`
--

CREATE TABLE `foto` (
  `fotoid` int(11) NOT NULL,
  `judul_foto` varchar(100) NOT NULL,
  `tanggal_unggah` date NOT NULL,
  `lokasi_file` varchar(100) NOT NULL,
  `albumid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `deskripsi_foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `foto`
--

INSERT INTO `foto` (`fotoid`, `judul_foto`, `tanggal_unggah`, `lokasi_file`, `albumid`, `userid`, `deskripsi_foto`) VALUES
(7, 'Pemandangan Gunung', '2024-04-18', 'pemandangan-alam-indah.png', 7, 5, 'Serangkaian foto foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.'),
(11, 'Pemandangan Alam Indah', '2024-04-17', '8d564858-697f-4c32-95b0-c9d39deed329.jpg', 7, 5, 'Serangkaian foto foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.'),
(15, 'Pemandangan Alam', '2024-04-29', 'sea-164989_1280.jpg', 7, 5, 'Serangkaian foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.'),
(21, 'Pemandangan Gunung', '2024-04-18', 'pemandangan-alam-indah.png', 20, 4, 'Serangkaian foto foto memukau menampilkan panorama indah dari berbagai sudut dunia, mulai dari pegunungan, pantai, hingga hutan dan danau. Setiap gambar menawarkan pengalaman visual yang mendalam, mengajak penonton untuk merenung dan terpesona oleh keajaiban alam.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar_foto`
--

CREATE TABLE `komentar_foto` (
  `komentarid` int(11) NOT NULL,
  `fotoid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `isi_komentar` text NOT NULL,
  `tanggal_komentar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `komentar_foto`
--

INSERT INTO `komentar_foto` (`komentarid`, `fotoid`, `userid`, `isi_komentar`, `tanggal_komentar`) VALUES
(3, 11, 5, 'Bagus bang', '2024-04-18'),
(5, 21, 5, 'Keren Cuy', '2024-04-18'),
(6, 11, 5, 'Waw sangat indah', '2024-04-19'),
(7, 11, 4, 'Waw keren bang deskripsinya', '2024-04-19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `like_foto`
--

CREATE TABLE `like_foto` (
  `likeid` int(11) NOT NULL,
  `fotoid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `tanggal_like` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `like_foto`
--

INSERT INTO `like_foto` (`likeid`, `fotoid`, `userid`, `tanggal_like`) VALUES
(40, 21, 4, '2024-04-18'),
(45, 15, 5, '2024-04-18'),
(50, 11, 5, '2024-04-18'),
(51, 11, 4, '2024-04-18'),
(52, 7, 4, '2024-04-18'),
(60, 21, 5, '2024-04-18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `userid` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`userid`, `username`, `password`, `email`, `nama_lengkap`, `alamat`) VALUES
(4, 'Rifqi', 'Rifqi123456', 'muhammad.rifqi.ashidiq@gmail.com', 'Muhammad Rifqi Ashidiq', 'Perumahan Daksa Puri Alamanda Pa 12, No 7'),
(5, 'ManusiaGoa', 'Goakeren', 'manusia.pintar@gmail.com', 'Ashidiq', 'Jl. Blora 2, Pasar Baru Rt. 22 No.17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `album`
--
ALTER TABLE `album`
  ADD PRIMARY KEY (`albumid`),
  ADD KEY `userid` (`userid`);

--
-- Indeks untuk tabel `foto`
--
ALTER TABLE `foto`
  ADD PRIMARY KEY (`fotoid`),
  ADD KEY `albumid` (`albumid`),
  ADD KEY `userid` (`userid`);

--
-- Indeks untuk tabel `komentar_foto`
--
ALTER TABLE `komentar_foto`
  ADD PRIMARY KEY (`komentarid`),
  ADD KEY `fotoid` (`fotoid`),
  ADD KEY `userid` (`userid`);

--
-- Indeks untuk tabel `like_foto`
--
ALTER TABLE `like_foto`
  ADD PRIMARY KEY (`likeid`),
  ADD KEY `fotoid` (`fotoid`),
  ADD KEY `userid` (`userid`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `album`
--
ALTER TABLE `album`
  MODIFY `albumid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `foto`
--
ALTER TABLE `foto`
  MODIFY `fotoid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `komentar_foto`
--
ALTER TABLE `komentar_foto`
  MODIFY `komentarid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `like_foto`
--
ALTER TABLE `like_foto`
  MODIFY `likeid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `album`
--
ALTER TABLE `album`
  ADD CONSTRAINT `album_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `foto`
--
ALTER TABLE `foto`
  ADD CONSTRAINT `foto_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `foto_ibfk_2` FOREIGN KEY (`albumid`) REFERENCES `album` (`albumid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `komentar_foto`
--
ALTER TABLE `komentar_foto`
  ADD CONSTRAINT `komentar_foto_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `komentar_foto_ibfk_2` FOREIGN KEY (`fotoid`) REFERENCES `foto` (`fotoid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `like_foto`
--
ALTER TABLE `like_foto`
  ADD CONSTRAINT `like_foto_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `like_foto_ibfk_2` FOREIGN KEY (`fotoid`) REFERENCES `foto` (`fotoid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
