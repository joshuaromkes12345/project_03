-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Gegenereerd op: 13 apr 2026 om 10:12
-- Serverversie: 8.4.7
-- PHP-versie: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kruidenier`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `artikelen`
--

DROP TABLE IF EXISTS `artikelen`;
CREATE TABLE IF NOT EXISTS `artikelen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naam` varchar(35) COLLATE utf8mb4_unicode_ci NOT NULL,
  `artikelnummer` int NOT NULL,
  `artikelgroep` int NOT NULL,
  `btw_id` int NOT NULL,
  `prijs` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikelnummer` (`artikelnummer`),
  KEY `artikelgroep` (`artikelgroep`),
  KEY `btw_id` (`btw_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `artikelen`
--

INSERT INTO `artikelen` (`id`, `naam`, `artikelnummer`, `artikelgroep`, `btw_id`, `prijs`) VALUES
(1, 'melk', 32678, 1, 1, 4.00),
(2, 'kaas', 32768, 1, 1, 3.50),
(3, 'biefstuk', 17654, 2, 1, 6.50),
(4, 'tong', 23567, 3, 1, 5.30);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `btw`
--

DROP TABLE IF EXISTS `btw`;
CREATE TABLE IF NOT EXISTS `btw` (
  `id` int NOT NULL AUTO_INCREMENT,
  `percentage` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `btw`
--

INSERT INTO `btw` (`id`, `percentage`) VALUES
(1, 9),
(2, 21);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naam` varchar(35) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `categorie`
--

INSERT INTO `categorie` (`id`, `naam`) VALUES
(1, 'zuivel'),
(2, 'vlees'),
(3, 'vis');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `gebruikers`
--

DROP TABLE IF EXISTS `gebruikers`;
CREATE TABLE IF NOT EXISTS `gebruikers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naam` varchar(35) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol_id` int NOT NULL,
  `wachtwoord` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `rol_id` (`rol_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `gebruikers`
--

INSERT INTO `gebruikers` (`id`, `naam`, `rol_id`, `wachtwoord`) VALUES
(1, 'henk', 1, 'geheim'),
(2, 'pieter', 2, 'geheim');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `orderregels`
--

DROP TABLE IF EXISTS `orderregels`;
CREATE TABLE IF NOT EXISTS `orderregels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `artikelnummer` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `naam` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prijs` decimal(10,2) DEFAULT NULL,
  `aantal` int DEFAULT NULL,
  `btw_percentage` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `orderregels`
--

INSERT INTO `orderregels` (`id`, `order_id`, `artikelnummer`, `naam`, `prijs`, `aantal`, `btw_percentage`) VALUES
(1, 1, '32678', 'melk', 4.00, 3, 9.00),
(2, 5, '32768', 'kaas', 3.50, 2, 9.00),
(3, 6, '32678', 'melk', 4.00, 11, 9.00),
(4, 7, '32678', 'melk', 4.00, 3, 9.00),
(5, 8, '32768', 'kaas', 3.50, 1, 9.00),
(6, 9, '32768', 'kaas', 3.50, 1, 9.00),
(7, 10, '32678', 'melk', 4.00, 8, 9.00),
(8, 11, '17654', 'biefstuk', 6.50, 1, 9.00),
(9, 12, '32768', 'kaas', 3.50, 4, 9.00),
(10, 13, '32768', 'kaas', 3.50, 1, 9.00),
(11, 14, '32768', 'kaas', 3.50, 1, 9.00),
(12, 15, '32768', 'kaas', 3.50, 1, 9.00),
(13, 16, '32678', 'melk', 4.00, 2, 9.00);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `datum` datetime DEFAULT NULL,
  `klantnaam` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `totaal_excl` decimal(10,2) DEFAULT NULL,
  `btw` decimal(10,2) DEFAULT NULL,
  `totaal_incl` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `orders`
--

INSERT INTO `orders` (`id`, `datum`, `klantnaam`, `totaal_excl`, `btw`, `totaal_incl`) VALUES
(1, '2026-03-27 11:24:42', 'Kassa klant', 12.00, 1.08, 13.08),
(5, '2026-03-30 10:03:01', NULL, NULL, NULL, NULL),
(6, '2026-03-31 11:43:53', NULL, NULL, NULL, NULL),
(7, '2026-03-31 11:51:21', NULL, NULL, NULL, NULL),
(8, '2026-04-07 11:41:35', NULL, NULL, NULL, NULL),
(9, '2026-04-07 11:56:37', NULL, NULL, NULL, NULL),
(10, '2026-04-07 14:26:56', NULL, NULL, NULL, NULL),
(11, '2026-04-08 09:53:42', NULL, NULL, NULL, NULL),
(12, '2026-04-08 22:09:17', NULL, NULL, NULL, NULL),
(13, '2026-04-13 11:48:40', NULL, NULL, NULL, NULL),
(14, '2026-04-13 11:49:38', NULL, NULL, NULL, NULL),
(15, '2026-04-13 11:50:00', NULL, NULL, NULL, NULL),
(16, '2026-04-13 11:51:06', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `rollen`
--

DROP TABLE IF EXISTS `rollen`;
CREATE TABLE IF NOT EXISTS `rollen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `rol` varchar(35) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `rollen`
--

INSERT INTO `rollen` (`id`, `rol`) VALUES
(1, 'kassamedewerker'),
(2, 'beheerder');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `voorraad`
--

DROP TABLE IF EXISTS `voorraad`;
CREATE TABLE IF NOT EXISTS `voorraad` (
  `id` int NOT NULL AUTO_INCREMENT,
  `artikel_id` int NOT NULL,
  `hoeveelheid` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `artikel_id` (`artikel_id`)
) ;

--
-- Gegevens worden geëxporteerd voor tabel `voorraad`
--

INSERT INTO `voorraad` (`id`, `artikel_id`, `hoeveelheid`) VALUES
(1, 1, 123),
(2, 2, 93),
(3, 3, 150),
(4, 4, 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
