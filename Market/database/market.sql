-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2026 at 09:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `market`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_total` decimal(10,2) NOT NULL,
  `order_status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `order_name` varchar(150) DEFAULT NULL,
  `order_email` varchar(150) DEFAULT NULL,
  `order_address` text DEFAULT NULL,
  `order_phone` varchar(20) DEFAULT NULL,
  `order_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_total`, `order_status`, `order_name`, `order_email`, `order_address`, `order_phone`, `order_notes`, `created_at`) VALUES
(90, 26, 45.00, 'completed', 'bnbnb', 'nbnbnb@nbn', 'vn', '435354354', '', '2026-01-14 16:52:38'),
(91, 17, 256.00, 'completed', 'Admin', 'admin@gmail.com', 'vn', '544444444', '', '2026-01-14 22:30:37'),
(92, 17, 80.00, 'completed', 'Admin', 'admin@gmail.com', 'vn', '433333333', '', '2026-01-14 22:31:04'),
(93, 17, 10.00, 'cancelled', 'Admin', 'admin@gmail.com', 'vn', '999999999', '', '2026-01-14 22:31:20'),
(94, 17, 10.00, 'cancelled', 'Admin', 'admin@gmail.com', 'vn', '999999999', '', '2026-01-14 22:34:46'),
(95, 17, 90.00, 'completed', 'Admin', 'admin@gmail.com', 'vn', '999999999', '', '2026-01-14 22:51:22'),
(96, 29, 100.00, 'cancelled', 'ghassan alsharaf', 'ghassan1234@gmail.com', 'لالالالا', '770000000', NULL, '2026-01-14 23:18:15'),
(97, 30, 1005.00, 'completed', 'ghassan alsharafiii', 'ghassan12345@gmail.com', 'vnبيبيا', '710000000', NULL, '2026-01-16 20:29:57');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `product_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `product_price`) VALUES
(10, 90, 50, 3, 15.00),
(11, 91, 48, 16, 16.00),
(12, 92, 51, 8, 10.00),
(13, 93, 51, 1, 10.00),
(14, 94, 51, 1, 10.00),
(15, 95, 51, 3, 10.00),
(16, 95, 50, 3, 15.00),
(17, 95, 34, 1, 15.00),
(18, 96, 51, 10, 10.00),
(19, 97, 42, 6, 90.00),
(20, 97, 40, 3, 75.00),
(21, 97, 41, 4, 60.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `product_description` text DEFAULT NULL,
  `product_price` decimal(10,2) NOT NULL CHECK (`product_price` > 0),
  `product_quantity` int(11) NOT NULL DEFAULT 0,
  `product_reserved` int(11) NOT NULL DEFAULT 0,
  `product_status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_description`, `product_price`, `product_quantity`, `product_reserved`, `product_status`, `created_at`) VALUES
(34, 'Chocolate Fudge Cake', 'Rich homemade chocolate cake with soft layers and creamy fudge topping.\r\nPerfect for birthdays and special occasions.', 15.00, 14, 0, 'active', '2026-01-09 11:42:41'),
(40, 'Wireless Headphones', 'High-quality wireless headphones with clear sound and long battery life.', 75.00, 7, 0, 'active', '2026-01-09 11:53:36'),
(41, 'Mechanical Keyboard', 'Durable mechanical keyboard with responsive keys for work and gaming.', 60.00, 17, 0, 'active', '2026-01-09 11:54:42'),
(42, 'Smart Watch', 'Modern smartwatch with fitness tracking and notification support.', 90.00, 6, 0, 'active', '2026-01-09 11:56:51'),
(43, 'Premium Coffee Beans 1kg', 'Carefully selected coffee beans roasted for rich and balanced flavor.', 14.00, 23, 0, 'active', '2026-01-09 11:57:55'),
(45, 'Ceramic Coffee Mug', 'Stylish ceramic mug perfect for hot coffee and beverages.', 8.00, 33, 0, 'active', '2026-01-09 12:00:18'),
(47, 'Scented Soy Candle', 'Natural handmade candle with a relaxing and warm scent.', 11.80, 19, 0, 'active', '2026-01-09 12:02:26'),
(48, 'Knitted Table Runner', 'Handmade knitted table runner with a natural and elegant design.', 16.00, 4, 0, 'active', '2026-01-09 12:03:43'),
(50, 'Yoga Mat', 'Non-slip yoga mat ideal for yoga, stretching, and fitness exercises.', 15.00, 13, 0, 'active', '2026-01-09 12:05:40'),
(51, 'Training Gloves', 'Comfortable training gloves designed to protect hands during workouts.', 10.00, 180, 12, 'active', '2026-01-09 12:06:38');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_main` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_path`, `is_main`, `created_at`) VALUES
(36, 34, 'public/uploads/products/product_696114277b8e2.png', 0, '2026-01-09 11:43:51'),
(37, 34, 'public/uploads/products/product_696114277d987.png', 0, '2026-01-09 11:43:51'),
(38, 34, 'public/uploads/products/product_696114277f058.png', 0, '2026-01-09 11:43:51'),
(39, 34, 'public/uploads/products/product_6961142780ff5.png', 1, '2026-01-09 11:43:51'),
(52, 40, 'public/uploads/products/product_6961167015e43.jpg', 1, '2026-01-09 11:53:36'),
(53, 40, 'public/uploads/products/product_6961167017d8f.jpg', 0, '2026-01-09 11:53:36'),
(54, 41, 'public/uploads/products/product_696116b20e51e.jpg', 1, '2026-01-09 11:54:42'),
(55, 41, 'public/uploads/products/product_696116b2106fd.jpg', 0, '2026-01-09 11:54:42'),
(56, 42, 'public/uploads/products/product_696117334ecb5.jpg', 1, '2026-01-09 11:56:51'),
(57, 42, 'public/uploads/products/product_69611733519f6.jpg', 0, '2026-01-09 11:56:51'),
(58, 43, 'public/uploads/products/product_69611773aa212.jpg', 1, '2026-01-09 11:57:55'),
(59, 43, 'public/uploads/products/product_69611773ac679.jpg', 0, '2026-01-09 11:57:55'),
(62, 45, 'public/uploads/products/product_69611802c32f8.jpg', 1, '2026-01-09 12:00:18'),
(65, 47, 'public/uploads/products/product_696118ae41bf6.jpg', 1, '2026-01-09 12:03:10'),
(66, 48, 'public/uploads/products/product_696118cf1dd26.jpg', 1, '2026-01-09 12:03:43'),
(99, 50, 'public/uploads/products/product_6971354c10eb9.jpg', 1, '2026-01-21 20:21:32'),
(100, 51, 'public/uploads/products/product_6971379d67212.jpg', 1, '2026-01-21 20:31:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(150) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_role` enum('user','admin') DEFAULT 'user',
  `user_status` enum('active','blocked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `user_role`, `user_status`, `created_at`) VALUES
(1, 'Ghassan', 'ggg777@gmail.com', '$2y$10$KzpYAZCpr2K7dL3z5pyEc.WAC38t/245Sk5qxolckChLvXDSegRxi', 'user', 'active', '2025-12-19 16:14:40'),
(2, 'gh', 'ggg77@gmail.com', 'ghghgh', '', 'active', '2025-12-19 19:03:31'),
(4, 'Ghassan', 'ggg7777@gmail.com', '$2y$10$rG50oQT2uRvGPymu0P7szu/KiwJSZvNLDFlbC.0mhuaRF0I9yFK4m', 'admin', 'active', '2025-12-19 19:38:10'),
(5, 'aaa', 'aaa@gmail.com', '$2y$10$LRk1YpjMFXZm9Pq6VMkwgOlnvKXvwJ6Awo04uAqSpQ2usT7fN5iLC', 'user', 'active', '2025-12-20 15:35:57'),
(6, 'aaaaa', 'g7777@gmail.com', '$2y$10$jLPdLPTiW2isgxMETBsj0.0AFPoYvg0mTCJN5ST8IGEne5wQU72pu', 'user', 'active', '2025-12-21 16:48:05'),
(7, 'Ghassan', 'g@gmail.com', '$2y$10$bdX.gt0FCinOogvlhj0qO.nTR3WZTCNTAnj9IkHxXrxkFIWGVekfe', 'user', 'active', '2025-12-21 18:01:38'),
(8, 'han', 'g7@gmail.com', '$2y$10$pNB9Hftp5vpiRKJxjCH67uQpaavIZSKXnO3SjpvV.vD/aUwLxVBvO', 'user', 'active', '2025-12-21 18:31:45'),
(9, 'Ghassan', 'aa@gmail.com', '$2y$10$mwkxOiy4rGaoJYl90kJ.ruIVle.4TjmNY3q2hlYq0ZdUR/X3YIZYu', 'user', 'active', '2025-12-22 18:17:02'),
(10, 'fff', 'fff@gmail.com', '$2y$10$hJXOG7ZYn90mdpoB4zTx7epJ3fy..xmzkuU9QxERBoEBTe1pJde2q', 'user', 'active', '2025-12-22 19:08:00'),
(11, 'Ghassan', 'gggg777@gmail.com', '$2y$10$zd4dImZv1.ZdbyAmJ13cG.q.RFtoWdw/68hbI2RdE4D1v/A2nh55G', 'user', 'active', '2025-12-23 15:08:47'),
(12, 'aaa', 'ggggg777@gmail.com', '$2y$10$huygFyvfDOw/ysF.dMYiqOGNRtysUCh2jG/q1DZYxRET0U5ijIXBW', 'user', 'active', '2025-12-23 15:10:47'),
(13, 'Ghassan', 'gggd777@gmail.com', '$2y$10$J5tSY3iOnEQm9RzdtOkm2O74x5YJ7g9LUvP8AgwUkHcoj4ipv5hbK', 'user', 'active', '2025-12-23 16:11:35'),
(14, 'Ghassan', 'ahaa@gmail.com', '$2y$10$afgX0oNRIXVTm3r32E2b9.V2ZWiJAfJQmUq.E54JbuVk4PQJsRkd2', 'user', 'active', '2025-12-23 18:32:18'),
(15, 'leen', 'leen@gmail.com', '$2y$10$XXFQMcNUpbKp5E6JTR7ydekXninrm5wBhkfOA7vgFVADTYJDEyXPC', 'user', 'active', '2025-12-24 16:28:42'),
(16, 'Ghassan', 'f@gmail.com', '$2y$10$55IlxLGDCQvx2V5eNhj.p.LrnaC3YaV5t.dQ98BaKX52rc9ioFvWm', 'user', 'active', '2025-12-24 19:33:10'),
(17, 'Admin', 'admin@gmail.com', '$2y$10$1WDbBki9VVW4OwxVNI9AeeKLL3hunNQoK.HIXT3v4hIKTvmt7.cH2', 'admin', 'active', '2025-12-28 17:07:30'),
(18, 'Seller', 'seller@gmail.com', '$2y$10$GOn8qYtguh2SaeZl9Ij0beqXl.wZ.B1FY/RKR9wbEKYlHEhZajXnu', 'user', 'active', '2025-12-28 17:08:27'),
(19, 'User', 'user@gmail.com', '$2y$10$OCi9/LD4c253FArGGonIQuUZ2g7FmHxKNfjyF5BGSFtpQGdgmdzvG', 'user', 'active', '2025-12-28 17:09:17'),
(20, 'UrbanWear Store', 'UrbanWear@gmail.com', '$2y$10$3KPc8olGahFc9bzUO2s2veJEJaoOy.OeGG8vR5FZo0qfYGXkoiZ/K', 'user', 'active', '2026-01-06 18:18:17'),
(21, 'BrewHouse', 'BrewHouse@gmail.com', '$2y$10$751JoP8xAK7fmHHb0bRqxu44b8/KEiCmpi9t5/yWP3hV00AiJ7hCC', 'user', 'active', '2026-01-06 18:23:32'),
(22, 'TechZone', 'TechZone@gmail.com', '$2y$10$eoXXfXyVx9qHZqCnw36moOsYFrtrpNxSTRYuoZTCzq6AM7AnYeNie', 'user', 'active', '2026-01-06 18:27:00'),
(23, 'ArtisanMarket', 'ArtisanMarket@gmail.com', '$2y$10$sKIftuw4PirtcvnQmt5I1eS4eUVVFIk0rzGqQnGqKur4iOQEZNmR.', 'user', 'active', '2026-01-06 18:30:33'),
(24, 'Power Fit', 'PowerFit@gmail.com', '$2y$10$eruvOqD9gZteLu5oBucUg.wE.xMJ7XkEDYvd5b/164SQrEOEMd2V6', 'user', 'blocked', '2026-01-06 18:36:51'),
(25, 'TouchOfWeet', 'TouchOfWeet@gmail.com', '$2y$10$4o.uUT7KrRNfOV/jqVuNZ.Nw0aNqhnIrhcHPO3TaWW/3NYYM/djP.', 'admin', 'blocked', '2026-01-06 18:47:12'),
(26, 'bnbnb', 'nbnbnb@nbn', '$2y$10$ZKu406qkFpjW7LffOV9LEu6YhHP9eTDU6FY6/764YqEwRAIwLQ8Re', 'user', 'active', '2026-01-14 15:48:50'),
(27, 'bnbnb', 'a@gmail.com', '$2y$10$byMF7vDYY.JlziHpPul8..bWvwvMX4cVobQUdPXhiV.ZtSTi6a14u', 'admin', 'active', '2026-01-14 22:54:42'),
(28, 'ghassan alsharafi', 'ghassan123@gmail.com', '$2y$10$XqbGVtwBaWViYzpouOike.UXE0yZYSw521JdElBEZPR7H9lM65c7K', 'user', 'active', '2026-01-14 23:10:49'),
(29, 'ghassan alsh', 'ghassan1234@gmail.com', '$2y$10$A7bJ4qYcsK74QjVXNeD8U.8UjaDaeK4k41jJCSGWXRR/dGQkErCdq', 'user', 'active', '2026-01-14 23:12:01'),
(30, 'ghassan alsharafiii', 'ghassan12345@gmail.com', '$2y$10$Yy/cXxxOEA1kUBq/dDHHoeRQgH1tDSZfGVZdZUSknbUPygLU7iJqC', 'user', 'active', '2026-01-14 23:48:13'),
(31, 'ghassan alsharafi', 'amin@gmail.com', '$2y$10$qZmuqmTcK3qHp/0W/kpNB.WkhrJIH9UcmRXssG3z59JGr7yzidrFW', 'user', 'active', '2026-01-18 14:31:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `fk_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `fk_images_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
