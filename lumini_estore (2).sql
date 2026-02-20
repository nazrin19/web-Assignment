-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2026 at 05:45 AM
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
-- Database: `lumini_estore`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_name`, `category_id`) VALUES
(1, 'Asus', 1),
(2, 'Lenevo', 1),
(3, 'Apple', 1),
(4, 'Xiaomi', 1),
(5, 'Apple', 2),
(6, 'Oppo', 2),
(7, 'Redmi', 2),
(8, 'Samsung', 2),
(9, 'Vivo', 2),
(10, 'JBL', 3),
(11, 'Redragon', 3),
(12, 'Marshall', 3),
(13, 'Sony', 3),
(14, 'TWS', 3),
(15, 'TDK', 4),
(16, 'Maxtor', 4),
(17, 'Intel', 4),
(18, 'Toshiba', 4);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Laptops'),
(2, 'Smartphones'),
(3, 'Computer Accessories'),
(4, 'Storage Devices');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_iteams`
--

CREATE TABLE `order_iteams` (
  `order_iteam_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `features` text DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `category_id`, `brand_id`, `price`, `stock`, `description`, `features`, `warranty`) VALUES
(1, 'ASUS ROG LAPTOP', 1, 1, 699999.00, 8, 'High-performance gaming laptop with Intel i7 processor and RTX 3060 GPU.', '16GB RAM,512GB SSD,NVIDIA RTX 3060,Windows 11', '2 Years Manufacturer Warranty'),
(2, 'Asus Vivobook Go 15 E1504FA', 1, 1, 175000.00, 5, 'Sleek and lightweight laptop powered by AMD Ryzen 5 7520U processor with smooth performance for daily tasks and multitasking.', '8GB LPDDR5 RAM,512GB M.2 NVMe PCIe 3.0 SSD,15.6 FHD IPS Display,AMD Radeon Graphics,Backlit keyboard,Windows 11 home', '2 Years Manufacturer Warranty'),
(3, 'Lenovo LOQ Gen 9', 1, 2, 259000.00, 10, 'Gaming laptop with AMD Ryzen 5 7235HS and RTX 3050 6GB graphics for smooth performance.', '24GB DDR5 RAM, 512GB NVMe SSD, 15.6\" FHD 144Hz IPS, Wi-Fi 6, DOS', '3 Years Manufacturer Warranty'),
(4, 'MacBook Air (13-inch, M3, 2024)', 1, 3, 474999.00, 5, 'Sleek and ultra_light laptop powered by Apple M3 chip,delivering fast performance and all-day battery life.', 'Apple M3 Chip,13-inch Liquid Retina Display,8GB Unified Memory,256GB SSD,MacOS', '1 Year Apple Limited Warranty'),
(5, 'xiaomi book 14 pro ', 1, 4, 297000.00, 8, 'Premium thin and light laptop with powerful performance for worl and entertainment.', 'Intel processor,14″ FHD+ display,8GB/16GB RAM,512GB/1TB SSD,integrated graphics,Wi-Fi,Bluetooth,multiple USB ports,Windows 11', '1 Year Manufacturer Warranty'),
(6, 'iphone 17 pro', 2, 5, 619000.00, 5, 'Flagship Apple smartphone with powerful A19 Pro chip and advanced camera system for premium performance.', 'A19 Pro chip, 6.3″ Super Retina XDR OLED 120Hz ProMotion display, up to 1TB storage, triple 48MP rear cameras, 18MP front camera, iOS 26, 5G, Wi-Fi 7, Bluetooth 6, IP68 water resistance', '1 Year Apple Limited Warranty'),
(7, 'Oppo Reno13 Pro', 2, 6, 220000.00, 8, 'Premium Oppo samrtphone with powerful performance,advanced AI camera system,and long-lasting battery for everyday and gaming use.', 'MediaTek Dimensity processor, 6.83-inch AMOLED 120Hz display,50MP main camera +50MP telephoto +8MP ultra-wide,50MP front camera,5800mAh battery.', '1 Year official Oppo Warranty'),
(8, 'Redmi Note 13 pro 5G', 2, 7, 125000.00, 10, 'Mid-range smartphone with powerful performance and high-resolution camera.', '6.67-inch AMOLED 120H display,200MP camera,Snapdragon processor,5100mAh battery,67W fast charging,5G', '1 Year officially Warranty'),
(9, 'Samsung Galaxy S26 Ultra', 2, 8, 689000.00, 5, 'Premium flagship smartphone with powerful performance and advanced camera system.', '6.8-inch AMOLED 120Hz display,Snapdragon processor,200MP main camera,5000mAh battery,fast charging,5G', '1 Year Samsung Official Warrsnty'),
(10, 'Vivo V40', 2, 9, 98000.00, 12, 'Sleek mid-range smartphone with stylish design and reliable performance.', '6.55-inch AMOLED display,MediaTek Dimensity processor,64MP main camera,4500mAh battery,fast charging,5G', '1 Year official Vivo Warranty'),
(11, 'JBL Flip 6 Bluetooth Speaker', 3, 10, 35000.00, 20, 'Portable Bluetooth Speaker with powerful sound and waterproof design.', '20W output,IP67 water/dust resistance,12-hour battery,Bluetooth 5.1,compact design', '1 Year official JBL Warranty'),
(12, 'Redragon K552 Mechanical Gaming Keyboard', 3, 11, 18500.00, 25, 'Compact mechanical gaming keyboard with red LED backlight.', 'Mechanical switches,red LED,anti\r\n-ghosting,durable keys,USB wired connection', '1 Year official Redragon Warranty'),
(13, 'Marshall Major IV Bluetooth Headphones', 3, 12, 72000.00, 10, 'On-ear headphones with iconic Marshall design and long battery life.', 'Wireless Bluetooth,80-hour battery,foldable design,premium sound', '1 Year official Marshall Warranty'),
(14, 'Sony 2.4G Wireless Mouse', 3, 13, 4500.00, 20, 'Compact and reliable wireless mouse for laptops and desktops.', '2.4G wireless, optical sensor, lightweight ergonomic design, compatible with Windows/Mac', '1 Year Official Sony Warranty'),
(15, 'TWS F9-5 True Wireless Earbuds', 3, 14, 6500.00, 30, 'Affordable wireless earbuds with clear sound and compact design.', 'Bluetooth 5.0, 4-hour playback + charging case, lightweight, in-ear design', '6 Months Warranty'),
(16, 'TDK 700MB CD-R', 4, 15, 120.00, 50, 'High-quality CD-R for data storage and media.', '700MB capacity,52x speed,compatible with CD-ROM drives', '6 Months Manufacturer Warranty'),
(17, 'Maxtor 2TB External HDD', 4, 16, 18500.00, 15, 'Reliable external hard drive for large data storage.', '2TB capacity, USB 3.0, portable, compatible with Windows/Mac', '1 Year Manufacturer Warranty'),
(18, 'Intel 1TB SSD', 4, 17, 32000.00, 10, 'High-speed solid-state drive for faster performance and durability.', '1TB capacity, SATA/PCIe interface, 550MB/s read speed, 520MB/s write speed', '3 Years Manufacturer Warranty'),
(19, 'Toshiba 64GB USB Pen Drive', 4, 18, 2500.00, 30, 'Compact USB pen drive for easy file transfer and storage.', '64GB capacity, USB 3.0, plug-and-play, compatible with Windows/Mac', '6 Months Manufacturer Warranty');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_iteams`
--
ALTER TABLE `order_iteams`
  ADD PRIMARY KEY (`order_iteam_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_iteams`
--
ALTER TABLE `order_iteams`
  MODIFY `order_iteam_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `brands_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_iteams`
--
ALTER TABLE `order_iteams`
  ADD CONSTRAINT `order_iteams_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_iteams_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`brand_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
