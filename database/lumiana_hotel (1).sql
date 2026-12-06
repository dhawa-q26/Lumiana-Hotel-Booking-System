-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 02 مايو 2026 الساعة 01:01
-- إصدار الخادم: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lumiana_hotel`
--

-- --------------------------------------------------------

--
-- بنية الجدول `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `booking_number` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `guests` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('confirmed','pending','completed','cancelled') DEFAULT 'pending',
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `bookings`
--

INSERT INTO `bookings` (`id`, `booking_number`, `user_id`, `room_id`, `check_in_date`, `check_out_date`, `guests`, `total_price`, `status`, `booking_date`) VALUES
(4, 'B1777306173478', 2, 2, '2026-04-27', '2026-04-29', 4, '360.00', 'confirmed', '2026-04-27 16:09:33'),
(6, 'B1777491580183', 1, 3, '2026-04-23', '2026-05-01', 2, '2240.00', 'pending', '2026-04-29 19:39:40'),
(8, 'B1777498256953', 1, 3, '2026-05-03', '2026-05-05', 2, '560.00', 'confirmed', '2026-04-29 21:30:56'),
(12, 'B1777578661732', 1, 1, '2026-05-08', '2026-05-11', 2, '360.00', 'pending', '2026-04-30 19:51:01'),
(13, 'B1777675129913', 1, 2, '2026-05-05', '2026-05-09', 2, '720.00', 'pending', '2026-05-01 22:38:49');

-- --------------------------------------------------------

--
-- بنية الجدول `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `rooms`
--

INSERT INTO `rooms` (`id`, `room_name`, `room_type`, `price_per_night`, `description`, `image_url`, `amenities`) VALUES
(1, 'Standard Room', 'standard', '120.00', 'Comfortable room with city view, free Wi-Fi, and breakfast included.', 'Room1.jpg', 'Smart TV,Free Wi-Fi,Coffee maker,Air Conditioning'),
(2, 'Deluxe Room', 'deluxe', '180.00', 'Spacious room with panoramic view, king-size bed, and premium amenities.', 'Room2.jpg', 'Smart TV,Free Wi-Fi,Coffee maker,Jacuzzi,Panoramic View'),
(3, 'Executive Suite', 'suite', '280.00', 'Luxury suite with separate living room, dining area, and butler service.', 'Room3.jpg', 'Smart TV,Free Wi-Fi,Coffee maker,Jacuzzi,Welcome drink,Butler Service');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'Reem', 'Reem23@gmail.com', '558973370', '$2y$10$nwEwXfOoAmvMjbTynsgZH.MrFyvXncew9gZUAPP5EucWoS.bn5chG', '2026-04-27 15:30:05'),
(2, 'nourh', 'nora11@gmail.com', '558973375', '$2y$10$p/TaHUX9S6yBqcnLs60O2.Aztbc7pImjsX.vkfFeHCAaSadyN8gOm', '2026-04-27 16:08:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_number` (`booking_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المحفوظة
--

--
-- القيود للجدول `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
