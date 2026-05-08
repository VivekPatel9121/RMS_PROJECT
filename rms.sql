-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 22, 2026 at 08:32 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
  `menu_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `password`, `address`, `created_at`) VALUES
(1, 'Janvi Hemantkumar Parmar', 'janvihp2110@gmail.com', '9664723648', '$2y$10$KF3BWP4ExxLVCDgEpYUlSeg4T16utArbcYq/5toimmWOWBs/zSBw2', 'Borsad', '2026-04-10 07:48:42'),
(2, 'Prachi Patel', 'prachi@gmail.com', '9874563210', '$2y$10$jq121eCkQE.uXMkoR5yefuZa5lacpAW5UnI7aMqcZjAElMrjJL28C', 'Vahera', '2026-04-10 10:58:46'),
(3, 'Drashti Govani', 'drashti@gmail.com', '9632587410', '$2y$10$8hIaWikble9LShAMbF.1O.fWpVSIG1E4wAjjS/xsIgnAYVJ9DmcfK', 'Rajkot', '2026-04-11 02:00:07'),
(6, 'Ayush', 'ayush@gmail.com', '9852463017', 'ayush123', 'Vadodara', '2026-04-22 07:00:05'),
(5, 'Nancy Patel', 'nancy@gmail.com', '9512463280', '$2y$10$KW8hzimagc9mivwrSvsUnuX3Ka05F0NnbJJLFyGEzd5jT0fVuQ/O.', 'Borsad', '2026-04-22 06:52:34'),
(7, 'Harsh', 'harsh@gmail.com', '9566654962', '$2y$10$/b.ojviT4hTWjX79BWcc3ecKs6F9YuMbnXU0smcz8hrfhH4.Ntvem', 'Vadodara', '2026-04-22 07:06:15'),
(8, 'Het', 'het@gmail.com', '9569685411', '$2y$10$asYj6ilRkN8QBR7VJ8lM.e6Z3/xHyW0hPE02..YgqnnFW.P9iy2x.', 'Surat', '2026-04-22 07:11:02');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
CREATE TABLE IF NOT EXISTS `menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `type` enum('veg','non-veg') DEFAULT 'veg',
  `status` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ingredients` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `name`, `description`, `price`, `image`, `category`, `type`, `status`, `created_at`, `ingredients`) VALUES
(1, 'Veg Burger', 'Delicious veg burger', 120.00, 'burger.jpg', 'Fast Food', 'veg', 1, '2026-03-23 06:09:12', 'Bun, Patty, Lettuce, Tomato, Cheese, Sauce'),
(2, 'Pizza', 'Cheesy pizza with toppings', 250.00, 'pizza.jpg', 'Fast Food', 'veg', 1, '2026-03-23 06:09:12', 'Dough, Cheese, Tomato Sauce, Oregano, Olive Oil'),
(3, 'Biryani', 'Spicy and flavorful biryani', 300.00, 'biryani.jpg', 'Main Course', 'veg', 1, '2026-03-23 06:09:12', 'Rice, Spices, Vegetables, Saffron, Herbs'),
(4, 'Dosa', 'South Indian dish', 120.00, 'dosa.jpg', 'South Indian', 'veg', 1, '2026-03-25 10:55:39', 'Rice Batter, Potato Filling, Mustard Seeds, Curry Leaves, Chutney'),
(5, 'Paneer Butter Masala', 'Punjabi dish', 250.00, 'paneer.jpg', 'Punjabi', 'veg', 1, '2026-03-25 10:55:39', 'Paneer, Butter, Tomato Gravy, Cream, Spices'),
(6, 'Gujarati Thali', 'Traditional Gujarati food', 300.00, 'thali.jpg', 'Gujarati', 'veg', 1, '2026-03-25 10:55:39', 'Roti, Dal, Vegetables, Pickle, Sweet Dish'),
(7, 'Hakka Noodles', 'Chinese food', 180.00, 'noodles.jpg', 'Chinese', 'veg', 1, '2026-03-25 10:55:39', 'Noodles, Vegetables, Soy Sauce, Garlic, Chili Sauce'),
(8, 'Chicken Curry', 'Spicy chicken', 280.00, 'chicken.jpg', 'Punjabi', 'non-veg', 1, '2026-03-25 10:55:39', 'Chicken, Onion, Tomato, Spices, Oil'),
(9, 'Bhelpuri', 'Street style bhelpuri', 80.00, 'bhelpuri.jpg', 'Fast Food', 'veg', 1, '2026-03-25 11:31:42', 'Puffed Rice, Sev, Onion, Tomato, Chutney'),
(10, 'Chole Bhature', 'Punjabi chole with bhature', 180.00, 'chole_bhature.jpg', 'Punjabi', 'veg', 1, '2026-03-25 11:31:42', 'Chole, Bhature, Onion, Pickle, Spices'),
(11, 'Dhokla', 'Soft Gujarati snack', 100.00, 'dhokla.jpg', 'Gujarati', 'veg', 1, '2026-03-25 11:31:42', 'Gram Flour, Yogurt, Mustard Seeds, Curry Leaves'),
(12, 'Idli', 'South Indian steamed dish', 90.00, 'idli.jpg', 'South Indian', 'veg', 1, '2026-03-25 11:31:42', 'Rice Batter, Urad Dal, Coconut Chutney, Sambar'),
(13, 'Panipuri', 'Spicy street food', 70.00, 'panipuri.jpg', 'Fast Food', 'veg', 1, '2026-03-25 11:31:42', 'Puri, Potato, Chutney, Spices, Water'),
(14, 'Punjabi Thali', 'Full Punjabi meal', 320.00, 'punjabi_thali.jpg', 'Punjabi', 'veg', 1, '2026-03-25 11:31:42', 'Roti, Dal, Paneer, Rice, Sweet Dish'),
(15, 'Samosa', 'Crispy potato snack', 50.00, 'samosa.jpg', 'Fast Food', 'veg', 1, '2026-03-25 11:31:42', 'Potato, Flour, Spices, Oil'),
(16, 'Thepla', 'Gujarati traditional bread', 90.00, 'thepla.jpg', 'Gujarati', 'veg', 1, '2026-03-25 11:31:42', 'Wheat Flour, Spices, Oil, Yogurt'),
(17, 'Ice cream', 'Creamy and smooth vanilla flavored ice cream', 50.00, 'vanilla.jpg', 'Desserts', 'veg', 1, '2026-04-11 10:34:12', 'Milk, Sugar, Vanilla, Cream'),
(18, 'Food Test', 'Test', 50.00, 'banner1.jpg', 'Test', 'veg', 1, '2026-04-18 05:10:42', 'test 1, test 2, test 3');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','preparing','out','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT 'COD',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_customer` (`customer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `customer_name`, `phone`, `address`, `total_amount`, `status`, `payment_method`, `created_at`, `email`) VALUES
(1, NULL, 'Janvi Parmar', '9664723648', 'Borsad', 70.00, 'pending', 'COD', '2026-03-26 12:19:20', NULL),
(2, NULL, 'Prachi', '9874563210', 'Borsad', 120.00, 'pending', 'COD', '2026-03-27 11:10:58', NULL),
(3, NULL, 'Prachi', '9874563210', 'abc', 120.00, 'pending', 'COD', '2026-03-27 11:12:19', NULL),
(4, NULL, 'abc', '987456', 'abc', 240.00, 'pending', 'COD', '2026-03-27 11:34:09', NULL),
(5, NULL, 'abc', '9874563210', 'abc', 600.00, 'pending', 'COD', '2026-03-27 11:43:01', 'abc@gmail.com'),
(6, NULL, 'abc', '9874563210', 'abc', 500.00, 'pending', 'COD', '2026-03-27 11:50:37', 'abc@gmail.com'),
(7, NULL, 'abc', '9874563210', 'abc', 250.00, 'completed', 'COD', '2026-03-27 11:56:40', 'abc@gmail.com'),
(8, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 300.00, 'pending', 'COD', '2026-04-10 07:48:42', 'janvihp2110@gmail.com'),
(9, 2, 'Prachi Patel', '9874563210', 'Vahera', 300.00, 'pending', 'UPI', '2026-04-10 10:58:46', 'prachi@gmail.com'),
(10, 3, 'Drashti Govani', '9632587410', 'Rajkot', 180.00, 'completed', 'COD', '2026-04-11 02:00:07', 'drashti@gmail.com'),
(11, 2, 'Prachi Patel', '9874563210', 'Vahera', 300.00, 'pending', 'COD', '2026-04-13 10:53:03', 'prachi@gmail.com'),
(12, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 120.00, 'completed', 'COD', '2026-04-13 11:08:52', 'janvihp2110@gmail.com'),
(13, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 550.00, 'pending', 'COD', '2026-04-18 04:50:09', 'janvihp2110@gmail.com'),
(14, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 300.00, 'pending', 'UPI', '2026-04-18 11:22:24', 'janvihp2110@gmail.com'),
(15, 2, 'Prachi Patel', '9874563210', 'Vahera', 50.00, 'pending', 'COD', '2026-04-18 11:48:52', 'prachi@gmail.com'),
(16, 2, 'Prachi Patel', '9874563210', 'Vahera', 250.00, 'pending', 'COD', '2026-04-18 12:31:58', 'prachi@gmail.com'),
(17, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 80.00, 'completed', 'UPI', '2026-04-21 14:39:00', 'janvihp2110@gmail.com'),
(18, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 1080.00, 'pending', 'COD', '2026-04-21 15:43:55', 'janvihp2110@gmail.com'),
(19, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 1260.00, 'pending', 'UPI', '2026-04-21 15:51:28', 'janvihp2110@gmail.com'),
(20, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 470.00, 'pending', 'COD', '2026-04-22 04:02:45', 'janvihp2110@gmail.com'),
(21, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 240.00, 'pending', 'UPI', '2026-04-22 04:03:45', 'janvihp2110@gmail.com'),
(22, 2, 'Prachi Patel', '9874563210', 'Vahera', 300.00, 'out', 'Card', '2026-04-22 04:11:40', 'prachi@gmail.com'),
(23, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 120.00, 'pending', 'COD', '2026-04-22 06:35:07', 'janvihp2110@gmail.com'),
(24, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 180.00, 'pending', 'COD', '2026-04-22 06:41:24', 'janvihp2110@gmail.com'),
(25, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 50.00, 'pending', 'Card', '2026-04-22 06:41:39', 'janvihp2110@gmail.com'),
(26, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 70.00, 'pending', 'NetBanking', '2026-04-22 06:41:56', 'janvihp2110@gmail.com'),
(27, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 90.00, 'pending', 'UPI', '2026-04-22 06:42:13', 'janvihp2110@gmail.com'),
(28, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 300.00, 'pending', 'UPI', '2026-04-22 06:42:28', 'janvihp2110@gmail.com'),
(29, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 180.00, 'pending', 'UPI', '2026-04-22 06:42:44', 'janvihp2110@gmail.com'),
(30, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 120.00, 'pending', 'COD', '2026-04-22 06:42:58', 'janvihp2110@gmail.com'),
(31, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 50.00, 'pending', 'Card', '2026-04-22 06:43:13', 'janvihp2110@gmail.com'),
(32, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 80.00, 'pending', 'NetBanking', '2026-04-22 06:43:30', 'janvihp2110@gmail.com'),
(33, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 280.00, 'pending', 'COD', '2026-04-22 06:43:44', 'janvihp2110@gmail.com'),
(34, 5, 'Nancy Patel', '9512463280', 'Borsad', 50.00, 'pending', 'UPI', '2026-04-22 06:52:34', 'nancy@gmail.com'),
(35, 8, 'Het', '9569685411', 'Surat', 470.00, 'completed', 'Card', '2026-04-22 07:12:25', 'het@gmail.com'),
(36, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 300.00, 'pending', 'COD', '2026-04-22 08:03:31', 'janvihp2110@gmail.com'),
(37, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 1270.00, 'pending', 'UPI', '2026-04-22 08:15:51', 'janvihp2110@gmail.com'),
(38, 1, 'Janvi Hemantkumar Parmar', '9664723648', 'Borsad', 300.00, 'pending', 'COD', '2026-04-22 08:16:59', 'janvihp2110@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `menu_id` (`menu_id`)
) ENGINE=MyISAM AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `quantity`, `price`) VALUES
(1, 1, 13, 1, 70.00),
(2, 2, 4, 1, 120.00),
(3, 3, 4, 1, 120.00),
(4, 4, 4, 1, 120.00),
(5, 4, 1, 1, 120.00),
(6, 5, 6, 2, 300.00),
(7, 6, 7, 1, 180.00),
(8, 6, 14, 1, 320.00),
(9, 7, 2, 1, 250.00),
(10, 8, 3, 1, 300.00),
(11, 9, 3, 1, 300.00),
(12, 10, 7, 1, 180.00),
(13, 11, 6, 1, 300.00),
(14, 12, 1, 1, 120.00),
(15, 13, 2, 1, 250.00),
(16, 13, 3, 1, 300.00),
(17, 14, 3, 1, 300.00),
(18, 15, 17, 1, 50.00),
(19, 16, 2, 1, 250.00),
(20, 17, 9, 1, 80.00),
(21, 18, 2, 2, 250.00),
(22, 18, 5, 2, 250.00),
(23, 18, 9, 1, 80.00),
(24, 19, 2, 2, 250.00),
(25, 19, 5, 2, 250.00),
(26, 19, 9, 1, 80.00),
(27, 19, 7, 1, 180.00),
(28, 20, 11, 1, 100.00),
(29, 20, 14, 1, 320.00),
(30, 20, 17, 1, 50.00),
(31, 21, 1, 1, 120.00),
(32, 21, 4, 1, 120.00),
(33, 22, 2, 1, 250.00),
(34, 22, 15, 1, 50.00),
(35, 23, 1, 1, 120.00),
(36, 24, 7, 1, 180.00),
(37, 25, 17, 1, 50.00),
(38, 26, 13, 1, 70.00),
(39, 27, 16, 1, 90.00),
(40, 28, 3, 1, 300.00),
(41, 29, 10, 1, 180.00),
(42, 30, 4, 1, 120.00),
(43, 31, 18, 1, 50.00),
(44, 32, 9, 1, 80.00),
(45, 33, 8, 1, 280.00),
(46, 34, 15, 1, 50.00),
(47, 35, 11, 1, 100.00),
(48, 35, 6, 1, 300.00),
(49, 35, 13, 1, 70.00),
(50, 36, 15, 1, 50.00),
(51, 36, 2, 1, 250.00),
(52, 37, 11, 1, 100.00),
(53, 37, 3, 1, 300.00),
(54, 37, 2, 1, 250.00),
(55, 37, 17, 1, 50.00),
(56, 37, 7, 1, 180.00),
(57, 37, 5, 1, 250.00),
(58, 37, 12, 1, 90.00),
(59, 37, 18, 1, 50.00),
(60, 38, 4, 1, 120.00),
(61, 38, 7, 1, 180.00);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
