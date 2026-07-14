-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2025 at 04:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `handmade_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_users`
--

CREATE TABLE `app_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_users`
--

INSERT INTO `app_users` (`id`, `username`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'adminuser', 'adminuser@example.com', '$2y$10$JmrNCZUQG08OqwpPuInt8.3jXivRe86JLKNOAnmtkf5dpWNnjb0zO', '2025-08-07 09:18:49', 'admin'),
(2, 'testuser', 'testuser@example.com', '$2y$10$JmrNCZUQG08OqwpPuInt8.3jXivRe86JLKNOAnmtkf5dpWNnjb0zO', '2025-08-07 09:18:49', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_email`, `product_name`, `product_image`, `price`, `quantity`, `added_on`) VALUES
(7, 'testuser@example.com', 'Pure Hemp Bag', 'https://i.pinimg.com/originals/fa/95/40/fa954068467951d1c4f15e6285c8fc87.jpg', 60.00, 1, '2025-08-08 17:12:39');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'Uncategorized',
  `product_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `product_image`) VALUES
(1, 'Pure Hemp Bag', 60.00, 'Fabrics', 'https://i.pinimg.com/originals/fa/95/40/fa954068467951d1c4f15e6285c8fc87.jpg'),
(2, 'Wall Clock', 80.00, 'Wooden', 'img/wooden4.webp'),
(3, 'Pottery Mug', 70.00, 'Ceramics', 'img/mug.webp'),
(4, 'Artisan Cup', 50.00, 'Ceramics', 'img/artisancup.jpeg'),
(5, 'Kantha Bedsheet', 150.00, 'Fabrics', 'img/fabrics/kantha.jpg'),
(6, 'Custom Cushion Cover', 50.00, 'Fabrics', 'img/fabrics/embo.jpg'),
(7, 'Candle Holder', 30.00, 'Wooden', 'img/wooden/shelf.webp'),
(8, 'Wooden Vase', 55.00, 'Wooden', 'img/wooden/v2.jpg'),
(9, 'Ceramic Platter', 130.00, 'Ceramics', 'img/ceramics/platter.webp'),
(10, 'Custom Ceramic Mug', 75.00, 'Ceramics', 'img/ceramics/cusm.webp'),
(11, 'Chopping Board', 45.00, 'Wooden', 'img/wooden/chopping.jpeg'),
(12, 'Embroidered Cushion', 55.00, 'Fabrics', 'img/fabrics/cush.webp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_users`
--
ALTER TABLE `app_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_users`
--
ALTER TABLE `app_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
