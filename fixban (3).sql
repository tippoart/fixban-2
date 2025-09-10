-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Jan 2025 pada 17.34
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
-- Database: `fixban`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `email`, `password`, `nama`) VALUES
(1, 'admin@gmail.com', 'admin', 'Ngadimin, S.Kom'),
(3, 'sayaadmin@gmail.com', 'de284580f9a6cca1fff57d10adbf325f1d72b8dc', 'sayaadmin'),
(6, 'latifa33@gmail.com', '9c4b924575966da445481718b131164a6d8f977f', 'latifa33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `judul_layanan` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `judul_layanan`, `harga`, `deskripsi`) VALUES
(19, 'Tambal Ban Motor', 50000, 'harga tergantung jarak yang kami tempuh');

-- --------------------------------------------------------

--
-- Struktur dari tabel `montir`
--

CREATE TABLE `montir` (
  `id_montir` int(11) NOT NULL,
  `email_montir` varchar(100) DEFAULT NULL,
  `nama_montir` varchar(100) DEFAULT NULL,
  `password_montir` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `montir`
--

INSERT INTO `montir` (`id_montir`, `email_montir`, `nama_montir`, `password_montir`) VALUES
(15, 'cahyo@gmail.com', 'cahyo', '7900c74f9fe5445a57f781b5829cd9b634faa494');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(50) DEFAULT NULL,
  `email_pelanggan` varchar(50) DEFAULT NULL,
  `password_pelanggan` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `email_pelanggan`, `password_pelanggan`) VALUES
(24, 'cacaku', 'cacaku@gmail.com', '603dba74092fc3f6227267e110ec974aaa26c4a1'),
(25, 'agung2', 'agung2@gmail.com', '6363a1093e842739c78d7c5d7c104de888c030f6'),
(26, 'noval', 'noval@gmail.com', 'eed04b980966d602195c17a5fa973780367eb60c'),
(27, 'mamang', 'mamang@gmail.com', 'c53a358b4d34ed2e57605d6e278a60acd824c81c');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `id_montir` int(11) DEFAULT NULL,
  `pesan` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pesan`
--

INSERT INTO `pesan` (`id_pesan`, `id_pelanggan`, `id_montir`, `pesan`) VALUES
(151, 21, 14, 'tes'),
(152, 21, 14, 'iya'),
(153, 21, 14, 'ini montir'),
(154, 21, 14, 'ini pelanggan'),
(155, 21, 14, 'hy'),
(156, 21, 14, 'rr'),
(157, 21, 14, 'wjhwhihw'),
(158, 21, 14, 'giug'),
(159, 21, 14, 'hy'),
(160, 22, 14, 'gg'),
(161, 21, 14, 'tes'),
(162, 21, 14, 'gg'),
(163, 21, 14, 'dd'),
(164, 24, 15, 'r'),
(165, 24, 15, 'ss'),
(166, 24, 15, 'ff'),
(167, 24, 15, 'tes'),
(168, 24, 15, 'tif'),
(169, 24, 15, 'ya'),
(170, 24, 15, 'saya di samping jalan pak pakai baju merah'),
(171, 24, 15, 'baik kak saya lagi dijalan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `id_montir` int(11) DEFAULT NULL,
  `total_transaksi` int(11) DEFAULT NULL,
  `status_transaksi` enum('pesan','lunas') NOT NULL,
  `nama_pelanggan` varchar(50) DEFAULT NULL,
  `nomor_wa_pelanggan` varchar(13) DEFAULT NULL,
  `lokasi_pelanggan` varchar(255) DEFAULT NULL,
  `jenis_layanan` varchar(50) DEFAULT NULL,
  `status_transaksi_kirim_ke_montir` varchar(50) DEFAULT 'belum dikirim',
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `pogres_pengerjaan_layanan` varchar(50) NOT NULL DEFAULT 'belum diselesaikan'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pelanggan`, `id_layanan`, `id_montir`, `total_transaksi`, `status_transaksi`, `nama_pelanggan`, `nomor_wa_pelanggan`, `lokasi_pelanggan`, `jenis_layanan`, `status_transaksi_kirim_ke_montir`, `tanggal_transaksi`, `pogres_pengerjaan_layanan`) VALUES
(83, 24, 19, 15, 50000, 'lunas', 'Latif Ardiansyah', '081243827533', '59X7+FV5 Gunung bromo, Ngupasan, Kec. Gondomanan, Kota Yogyakarta, Daerah Istimewa Yogyakarta, Indonesia', 'Tambal Ban Motor', 'dikirim ke montir', '2024-12-29 06:04:46', 'selesai'),
(84, 24, 19, 15, 50000, 'lunas', 'Latif Ardiansyah', '082133445566', 'Gg. Mawar No.RT 06, Krapyak Kulon, Panggungharjo, Kec. Sewon, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55188, Indonesia', 'Tambal Ban Motor', 'dikirim ke montir', '2024-12-29 06:11:24', 'belum diselesaikan'),
(85, 24, 19, NULL, 50000, 'lunas', 'rey', '081243827533', 'Jl. Nusa Indah No.2-J, Ngringin, Condongcatur, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281, Indonesia', 'Tambal Ban Motor', 'belum dikirim', '2025-01-06 01:25:01', 'belum diselesaikan'),
(86, 27, 19, NULL, 50000, 'lunas', 'mamang', '081233445588', 'Jl. Purwodiningratan Jl. Bhayangkara Ng 1 No.816, RT.44/RW.09, Ngampilan, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55261, Indonesia', 'Tambal Ban Motor', 'belum dikirim', '2025-01-13 06:31:14', 'belum diselesaikan'),
(87, 24, 19, NULL, 50000, 'lunas', 'caca', '081243827533', '6CR3+XCG, Perumnas Condong Catur, Condongcatur, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281, Indonesia', 'Tambal Ban Motor', 'belum dikirim', '2025-01-13 22:53:00', 'belum diselesaikan'),
(88, 24, 19, NULL, 50000, 'pesan', 'faisal', '0812559900', 'Jl. Raya Casablanca No.46, RT.14/RW.5, Menteng Dalam, Kec. Tebet, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12960, Indonesia', 'Tambal Ban Motor', 'belum dikirim', '2025-01-13 22:55:50', 'belum diselesaikan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `ulasan_pelanggan` varchar(255) DEFAULT NULL,
  `balasan_ulasan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_pelanggan`, `ulasan_pelanggan`, `balasan_ulasan`) VALUES
(14, 26, 'layanannya cepatt', 'makasih,, mimin akan berikan layanan sebaik mungkin buat kalian yaaa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indeks untuk tabel `montir`
--
ALTER TABLE `montir`
  ADD PRIMARY KEY (`id_montir`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_montir` (`id_montir`),
  ADD KEY `id_montir_2` (`id_montir`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`,`id_layanan`,`id_montir`),
  ADD KEY `id_layanan` (`id_layanan`),
  ADD KEY `id_montir` (`id_montir`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD UNIQUE KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_pelanggan_2` (`id_pelanggan`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `montir`
--
ALTER TABLE `montir`
  MODIFY `id_montir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD CONSTRAINT `pesan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `pesan_ibfk_2` FOREIGN KEY (`id_montir`) REFERENCES `montir` (`id_montir`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`),
  ADD CONSTRAINT `transaksi_ibfk_4` FOREIGN KEY (`id_montir`) REFERENCES `montir` (`id_montir`);

--
-- Ketidakleluasaan untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
