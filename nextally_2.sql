-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2025 pada 13.16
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
-- Database: `nextally_2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `avatar_ai_generated`
--

CREATE TABLE `avatar_ai_generated` (
  `id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `imge_path` varchar(255) NOT NULL,
  `prompt` text NOT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(50) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `sender_id`, `message`, `created_at`) VALUES
(0, 0, '[value-3]', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `direct_messages`
--

CREATE TABLE `direct_messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message TEXT` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `party_finder`
--

CREATE TABLE `party_finder` (
  `id` int(11) NOT NULL,
  `leader_id` int(11) NOT NULL,
  `tittle` varchar(255) NOT NULL,
  `required_role` varchar(255) NOT NULL,
  `required_rank` varchar(255) NOT NULL,
  `max_member` tinyint(2) NOT NULL,
  `status` enum('open','filled','closed') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `party_membera`
--

CREATE TABLE `party_membera` (
  `id` int(11) NOT NULL,
  `party_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `joined_id` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `players`
--

CREATE TABLE `players` (
  `id` int(11) NOT NULL,
  `nickname` varchar(50) NOT NULL,
  `rank` varchar(50) NOT NULL,
  `game` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `stats` text NOT NULL,
  `status_online` tinyint(4) NOT NULL,
  `rating_avg` float NOT NULL,
  `matches_played` int(11) NOT NULL,
  `winrate` float NOT NULL,
  `damage_avg` int(11) NOT NULL,
  `survivability` int(11) NOT NULL,
  `avatar_generated` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `player_ratings`
--

CREATE TABLE `player_ratings` (
  `id` int(11) NOT NULL,
  `rater_id` int(11) NOT NULL,
  `rated_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `player_stats_history`
--

CREATE TABLE `player_stats_history` (
  `id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `matches` int(11) NOT NULL,
  `winrate` decimal(5,2) NOT NULL,
  `damage` int(11) NOT NULL,
  `survivability` int(11) NOT NULL,
  `note` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Alamat Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `Username`, `Alamat Email`, `Password`, `created_at`) VALUES
(1, 'neilsen', 'neilsen12@gmail.com', '121212', '2025-12-01 21:22:18'),
(2, 'Azusa', 'Azusa99@gmail.com', '$2y$10$MYmPn2e3tBd9wjqqTBxAKOlYW98sP/sr3GN7AcpZnumBJk9s0duTC', '2025-12-01 21:30:08'),
(3, 'Han', 'qbwjeiqjq@gmail.com', '$2y$10$kOkDsJU.LowWe2Er3IxJvOQUOxr0UbMKD7vYA988596/Xy9SGJrRy', '2025-12-02 08:05:10'),
(4, 'luffy', 'monkeydluff331@gmail.com', '$2y$10$z60s6iSpfyJuro1uk5lzUeGTKgO3NaPDPv35sJdCssLewZn2OZX3m', '2025-12-02 10:57:18'),
(5, 'Sanji', 'Sanji2312@gmail.com', '$2y$10$9iSyNYPWBpz155fdUJcFCOfO5ciwPifYkdLx6S6W3LKUyjOymH4cW', '2025-12-10 08:59:40'),
(6, 'Xinnn', 'Xin@gmail.com', '$2y$10$OChT5th8Xitjw.4ibAdOl.21ek/e1LyScDBBY4PIil8ieK68FqA.i', '2025-12-11 13:20:48'),
(7, 'Azusa.', 'azusa@gmail.com', '$2y$10$eoSWQpp/jBcAzjZk2o/6BecjRTxqy3MD2VP1pR4qUXs3uzSEYX72C', '2025-12-11 14:58:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users_profile`
--

CREATE TABLE `users_profile` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `badge` varchar(255) NOT NULL,
  `level` int(5) NOT NULL,
  `xp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `avatar_ai_generated`
--
ALTER TABLE `avatar_ai_generated`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `direct_messages`
--
ALTER TABLE `direct_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `players`
--
ALTER TABLE `players`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `player_ratings`
--
ALTER TABLE `player_ratings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `player_stats_history`
--
ALTER TABLE `player_stats_history`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Alamat Email` (`Alamat Email`);

--
-- Indeks untuk tabel `users_profile`
--
ALTER TABLE `users_profile`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `avatar_ai_generated`
--
ALTER TABLE `avatar_ai_generated`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `direct_messages`
--
ALTER TABLE `direct_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `players`
--
ALTER TABLE `players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `player_ratings`
--
ALTER TABLE `player_ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `player_stats_history`
--
ALTER TABLE `player_stats_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users_profile`
--
ALTER TABLE `users_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
