-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Bulan Mei 2026 pada 16.10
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
-- Database: `warlok_pos23`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `menu_id`, `nama_menu`, `harga`, `jumlah`, `subtotal`) VALUES
(1, 1, 3, 'Ayam Geprek', 18000, 1, 18000),
(2, 1, 5, 'Kentang Goreng', 12000, 1, 12000),
(3, 2, 8, 'Es Kopi Susu', 15000, 1, 15000),
(4, 2, 7, 'Es Jeruk', 7000, 1, 7000),
(5, 2, 12, 'Kopi Susu', 10000, 1, 10000),
(6, 3, 9, 'Es Coklat', 12000, 2, 24000),
(7, 3, 7, 'Es Jeruk', 7000, 1, 7000),
(8, 4, 5, 'Kentang Goreng', 12000, 1, 12000),
(9, 4, 2, 'Mie Goreng', 13000, 1, 13000),
(10, 5, 5, 'Kentang Goreng', 12000, 2, 24000),
(11, 5, 2, 'Mie Goreng', 13000, 1, 13000),
(12, 5, 3, 'Ayam Geprek', 18000, 1, 18000),
(13, 6, 10, 'Teh Panas', 4000, 1, 4000),
(14, 6, 8, 'Es Kopi Susu', 15000, 1, 15000),
(15, 7, 3, 'Ayam Geprek', 18000, 1, 18000),
(16, 7, 5, 'Kentang Goreng', 12000, 1, 12000),
(17, 8, 3, 'Ayam Geprek', 18000, 1, 18000),
(18, 8, 6, 'Es Teh', 5000, 1, 5000),
(19, 8, 8, 'Es Kopi Susu', 15000, 1, 15000),
(20, 8, 1, 'Nasi Goreng', 15000, 1, 15000),
(21, 8, 2, 'Mie Goreng', 13000, 1, 13000),
(22, 9, 1, 'Nasi Goreng', 15000, 12, 180000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `icon` varchar(50) DEFAULT 'bi-tag',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `icon`, `created_at`) VALUES
(1, 'Makanan', 'bi-egg-fried', '2026-04-29 11:49:08'),
(2, 'Minuman Dingin', 'bi-cup-straw', '2026-04-29 11:49:08'),
(3, 'Minuman Panas', 'bi-cup-hot', '2026-04-29 11:49:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `kategori_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `nama_menu`, `gambar`, `harga`, `stok`, `kategori_id`, `is_active`, `created_at`) VALUES
(1, 'Nasi Goreng', 'uploads/menu/menu_1777642395_6981.jpeg', 15000, 87, 1, 1, '2026-04-29 11:49:08'),
(2, 'Mie Goreng', NULL, 13000, 97, 1, 1, '2026-04-29 11:49:08'),
(3, 'Ayam Geprek', 'uploads/menu/menu_1777642351_1259.png', 18000, 96, 1, 1, '2026-04-29 11:49:08'),
(4, 'Sate Ayam', NULL, 20000, 100, 1, 1, '2026-04-29 11:49:08'),
(5, 'Kentang Goreng', 'uploads/menu/menu_1777642361_6138.png', 12000, 95, 1, 1, '2026-04-29 11:49:08'),
(6, 'Es Teh', NULL, 5000, 99, 2, 1, '2026-04-29 11:49:08'),
(7, 'Es Jeruk', NULL, 7000, 98, 2, 1, '2026-04-29 11:49:08'),
(8, 'Es Kopi Susu', NULL, 15000, 97, 2, 1, '2026-04-29 11:49:08'),
(9, 'Es Coklat', NULL, 12000, 98, 2, 1, '2026-04-29 11:49:08'),
(10, 'Teh Panas', NULL, 4000, 99, 3, 1, '2026-04-29 11:49:08'),
(11, 'Kopi Hitam', NULL, 8000, 100, 3, 1, '2026-04-29 11:49:08'),
(12, 'Kopi Susu', NULL, 10000, 99, 3, 1, '2026-04-29 11:49:08'),
(13, 'Coklat Panas', NULL, 10000, 100, 3, 1, '2026-04-29 11:49:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_cafe` varchar(100) DEFAULT 'Warlok Tepi Rel',
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `footer_struk` varchar(255) DEFAULT 'Terima Kasih ?'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_cafe`, `alamat`, `telepon`, `logo`, `footer_struk`) VALUES
(1, 'Warlok Tepi Rel', 'jalan tapus lama', '081234567890', 'uploads/logo_1777465913.png', 'Terima Kasih 🙏');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `total` int(11) NOT NULL,
  `bayar` int(11) NOT NULL,
  `kembalian` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_pelanggan` varchar(100) DEFAULT 'Pelanggan Umum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `tanggal`, `total`, `bayar`, `kembalian`, `user_id`, `nama_pelanggan`) VALUES
(1, 'TRX20260429141502277', '2026-04-29 19:15:02', 30000, 100000, 70000, 2, 'Pelanggan Umum'),
(2, 'TRX20260429141527935', '2026-04-29 19:15:27', 32000, 50000, 18000, 2, 'aden'),
(3, 'TRX20260429141705334', '2026-04-29 19:17:05', 31000, 100000, 69000, 2, 'Pelanggan Umum'),
(4, 'TRX20260429141713761', '2026-04-29 19:17:13', 25000, 50000, 25000, 2, 'Pelanggan Umum'),
(5, 'TRX20260429142013823', '2026-04-29 19:20:13', 55000, 100000, 45000, 1, 'Pelanggan Umum'),
(6, 'TRX20260429143500568', '2026-04-29 19:35:00', 19000, 20000, 1000, 1, 'Pelanggan Umum'),
(7, 'TRX20260429144043215', '2026-04-29 19:40:43', 30000, 50000, 20000, 2, 'Pelanggan Umum'),
(8, 'TRX20260501153129316', '2026-05-01 20:31:29', 66000, 100000, 34000, 2, 'Pelanggan Umum'),
(9, 'TRX20260501153346270', '2026-05-01 20:33:46', 180000, 200000, 20000, 1, 'upa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', '2026-04-29 11:49:08'),
(2, 'kasir', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir 1', 'kasir', '2026-04-29 11:49:08');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
