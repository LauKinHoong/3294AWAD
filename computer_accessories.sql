-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 23, 2023 at 05:07 PM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `prac3`
--

-- --------------------------------------------------------

--
-- Table structure for table `computer_accessories`
--

DROP TABLE IF EXISTS `computer_accessories`;
CREATE TABLE IF NOT EXISTS `computer_accessories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` float NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `computer_accessories`
--

INSERT INTO `computer_accessories` (`id`, `name`, `category`, `brand`, `price`, `quantity`) VALUES
(1, 'Bose QuietComfort 35 II', 'Headphones', 'Bose', 329.99, 10),
(2, 'Sony WH-1000XM4', 'Headphones', 'Sony', 349.99, 15),
(3, 'Sennheiser HD 660 S', 'Headphones', 'Sennheiser', 499.95, 5),
(4, 'Audio-Technica ATH-M50x', 'Headphones', 'Audio-Technica', 149, 20),
(5, 'Jabra Elite 85t', 'Headphones', 'Jabra', 229.99, 8),
(6, 'HP OfficeJet Pro 9015e', 'Printer', 'HP', 249.99, 10),
(7, 'Epson EcoTank ET-2760', 'Printer', 'Epson', 299.99, 8),
(8, 'Canon PIXMA TS9120', 'Printer', 'Canon', 199.99, 12),
(9, 'TP-Link Archer T4U V3', 'Wi-Fi Adapter', 'TP-Link', 24.99, 15),
(10, 'ASUS PCE-AC88', 'Wi-Fi Adapter', 'ASUS', 129.99, 5),
(11, 'Seagate Expansion 4TB', 'External Hard Drive', 'Seagate', 99.99, 20),
(12, 'Western Digital Elements 8TB', 'External Hard Drive', 'Western Digital', 179.99, 8),
(13, 'Samsung T5 Portable SSD 1TB', 'External Hard Drive', 'Samsung', 149.99, 10),
(14, 'Seagate Backup Plus Slim 2TB', 'External Hard Drive', 'Seagate', 69.99, 15),
(15, 'Western Digital My Passport 4TB', 'External Hard Drive', 'Western Digital', 99.99, 12),
(16, 'Logitech K810 Keyboard', 'Keyboards', 'Logitech', 99.99, 10),
(17, 'Ducky One 2 Mini Keyboard', 'Keyboards', 'Ducky', 129.99, 5),
(18, 'Apple Magic Keyboard', 'Keyboards', 'Apple', 89.99, 15),
(19, 'Razer Huntsman Elite Keyboard', 'Keyboards', 'Razer', 199.99, 3),
(20, 'Corsair K95 RGB Platinum XT Keyboard', 'Keyboards', 'Corsair', 179.99, 8),
(21, 'Logitech MX Master 3 Mouse', 'Mice', 'Logitech', 99.99, 25),
(22, 'Razer DeathAdder V2 Mouse', 'Mice', 'Razer', 69.99, 12),
(23, 'Microsoft Surface Precision Mouse', 'Mice', 'Microsoft', 109.99, 7),
(24, 'Apple Magic Mouse 2', 'Mice', 'Apple', 79.99, 20),
(25, 'Logitech G Pro Wireless Mouse', 'Mice', 'Logitech', 149.99, 5),
(26, 'Bose Companion 2 Series III Speakers', 'Speakers', 'Bose', 99.99, 8),
(27, 'Logitech Z623 2.1 Speakers', 'Speakers', 'Logitec', 119.99, 4),
(28, 'Harman Kardon SoundSticks III Speakers', 'Speakers', 'Harman Kardon', 199.99, 3),
(29, 'Klipsch ProMedia 2.1 Speakers', 'Speakers', 'Klipsch', 149.99, 6),
(30, 'Creative Pebble Plus 2.1 Speakers', 'Speakers', 'Creative', 39.99, 10),
(31, 'LG 27GL83A-B Monitor', 'Monitors', 'LG', 379.99, 5),
(32, 'Dell S2719DGF Monitor', 'Monitors', 'Dell', 349.99, 8),
(33, 'ASUS TUF Gaming VG249Q Monitor', 'Monitors', 'Asus', 249.99, 12),
(34, 'Acer Predator XB273K Monitor', 'Monitors', 'Acer', 999.99, 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
