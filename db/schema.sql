-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 01:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;
--
-- Database: `shopping_bd`
--
-- --------------------------------------------------------
--
-- Table structure for table `orders`
--
CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `items` text NOT NULL,
  `total` decimal(10, 2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;
--
-- Dumping data for table `orders`
--
INSERT INTO `orders` (
    `id`,
    `name`,
    `address`,
    `phone`,
    `items`,
    `total`,
    `created_at`
  )
VALUES (
    1,
    'era',
    'dhaka',
    '123',
    '[{\"name\":\"Elegant Black Kurti\",\"price\":1700,\"image\":\"images\\/kurti3.jpg\"},{\"name\":\"Silver Earrings\",\"price\":1200,\"image\":\"images\\/earring1.jpg\"}]',
    2900.00,
    '2025-08-25 16:12:13'
  ),
  (
    2,
    'era',
    'dhaka',
    '123',
    '[{\"id\":18,\"name\":\"Elegant Black Kurti\",\"price\":1700,\"image\":\"images\\/kurti3.jpg\"},{\"id\":12,\"name\":\"Plain Black T-shirt\",\"price\":600,\"image\":\"images\\/tshirt2.jpg\"},{\"id\":4,\"name\":\"Golden Banarasi Saree\",\"price\":5500,\"image\":\"images\\/saree4.jpg\"}]',
    7800.00,
    '2025-08-25 20:14:22'
  ),
  (
    3,
    'era',
    'dhaka',
    '1234',
    '[{\"id\":19,\"name\":\"Yellow Embroidered Kurti\",\"price\":1900,\"image\":\"images\\/kurti4.jpg\"},{\"id\":12,\"name\":\"Plain Black T-shirt\",\"price\":600,\"image\":\"images\\/tshirt2.jpg\"},{\"id\":24,\"name\":\"Leather Wallet\",\"price\":1600,\"image\":\"images\\/wallet1.jpg\"},{\"id\":2,\"name\":\"Blue Silk Saree\",\"price\":3200,\"image\":\"images\\/saree2.jpg\"}]',
    7300.00,
    '2025-08-30 21:48:23'
  ),
  (
    4,
    'era',
    'dhaka',
    '1234',
    '[{\"id\":17,\"name\":\"Red Cotton Kurti\",\"price\":1300,\"image\":\"images\\/kurti2.jpg\"}]',
    1300.00,
    '2025-08-30 23:04:59'
  );
-- --------------------------------------------------------
--
-- Table structure for table `products`
--
CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10, 2) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;
--
-- Dumping data for table `products`
--
INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`)
VALUES (
    1,
    'Red Cotton Saree',
    'Saree',
    2500.00,
    'images/saree1.jpg'
  ),
  (
    2,
    'Blue Silk Saree',
    'Saree',
    3200.00,
    'images/saree2.jpg'
  ),
  (
    3,
    'Green Jamdani Saree',
    'Saree',
    4800.00,
    'images/saree3.jpg'
  ),
  (
    4,
    'Golden Banarasi Saree',
    'Saree',
    5500.00,
    'images/saree4.jpg'
  ),
  (
    5,
    'Pink Muslin Saree',
    'Saree',
    3000.00,
    'images/saree5.jpg'
  ),
  (
    6,
    'White Cotton Panjabi',
    'Panjabi',
    1800.00,
    'images/panjabi1.jpg'
  ),
  (
    7,
    'Black Printed Panjabi',
    'Panjabi',
    2200.00,
    'images/panjabi2.jpg'
  ),
  (
    8,
    'Maroon Festive Panjabi',
    'Panjabi',
    2600.00,
    'images/panjabi3.jpg'
  ),
  (
    9,
    'Navy Blue Panjabi',
    'Panjabi',
    2000.00,
    'images/panjabi4.jpg'
  ),
  (
    10,
    'Olive Green Panjabi',
    'Panjabi',
    2400.00,
    'images/panjabi5.jpg'
  ),
  (
    11,
    'Graphic T-shirt',
    'T-shirt',
    800.00,
    'images/tshirt1.jpg'
  ),
  (
    12,
    'Plain Black T-shirt',
    'T-shirt',
    600.00,
    'images/tshirt2.jpg'
  ),
  (
    13,
    'White Cotton T-shirt',
    'T-shirt',
    700.00,
    'images/tshirt3.jpg'
  ),
  (
    14,
    'Striped T-shirt',
    'T-shirt',
    750.00,
    'images/tshirt4.jpg'
  ),
  (
    15,
    'Blue Polo T-shirt',
    'T-shirt',
    900.00,
    'images/tshirt5.jpg'
  ),
  (
    16,
    'Floral Printed Kurti',
    'Kurti',
    1500.00,
    'images/kurti1.jpg'
  ),
  (
    17,
    'Red Cotton Kurti',
    'Kurti',
    1300.00,
    'images/kurti2.jpg'
  ),
  (
    18,
    'Elegant Black Kurti',
    'Kurti',
    1700.00,
    'images/kurti3.jpg'
  ),
  (
    19,
    'Yellow Embroidered Kurti',
    'Kurti',
    1900.00,
    'images/kurti4.jpg'
  ),
  (
    20,
    'Blue Casual Kurti',
    'Kurti',
    1400.00,
    'images/kurti5.jpg'
  ),
  (
    21,
    'Handmade Jute Bag',
    'Accessories',
    900.00,
    'images/bag1.jpg'
  ),
  (
    22,
    'Silver Earrings',
    'Accessories',
    1200.00,
    'images/earring1.jpg'
  ),
  (
    23,
    'Traditional Bangle Set',
    'Accessories',
    1100.00,
    'images/bangle1.jpg'
  ),
  (
    24,
    'Leather Wallet',
    'Accessories',
    1600.00,
    'images/wallet1.jpg'
  ),
  (
    25,
    'Cotton Scarf',
    'Accessories',
    800.00,
    'images/scarf1.jpg'
  );
-- --------------------------------------------------------
--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;
--
-- Dumping data for table `users`
--
INSERT INTO `users` (
    `id`,
    `username`,
    `password`,
    `email`,
    `created_at`
  )
VALUES (
    1,
    'era',
    '$2y$10$J5azkXV4p3tIe1Ndbi2LEeOAd6VhWNRQ.SpfgP9hL981o6sAfX1NC',
    NULL,
    '2025-08-25 20:13:34'
  );
--
-- Indexes for dumped tables
--
--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
ADD PRIMARY KEY (`id`);
--
-- Indexes for table `products`
--
ALTER TABLE `products`
ADD PRIMARY KEY (`id`);
--
-- Indexes for table `users`
--
ALTER TABLE `users`
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);
--
-- AUTO_INCREMENT for dumped tables
--
--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 5;
--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 26;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 2;
COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;