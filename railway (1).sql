-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2025 at 07:25 AM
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
-- Database: `railway`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(0, 'PARMAR ABHIJEET', 'abhijeetparmar91@gmail.com', 'asdfghjklmnbvcxzjgjgjjhjkjkhjkhklhk', '2025-05-01 15:02:42');

-- --------------------------------------------------------

--
-- Table structure for table `edituser`
--

CREATE TABLE `edituser` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `phone_no` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `edituser`
--

INSERT INTO `edituser` (`id`, `name`, `email`, `gender`, `phone_no`, `address`, `created_at`, `profile_pic`) VALUES
(0, 'kanzariya rahul', 'kanzariyarahul2005@gmail.com', 'Male', '9712155571', 'vajepar street number 3 morbi 363641', '2025-04-27 14:50:38', '1745766330_680e47bab59eb.jpg'),
(0, 'PARMAR ABHIJEET', 'abhijeetparmar91@gmail.com', 'Male', '9924628281', 'Rajkot', '2025-05-01 13:18:23', 'default.png');

-- --------------------------------------------------------

--
-- Table structure for table `pending_users`
--

CREATE TABLE `pending_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `otp` varchar(6) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `create_at`) VALUES
(31, 'Rahullll', 'rr@gmail.com', '$2y$10$hb.G4IQpHvJu0gzkN0THd.m.J6AfFy.PdHaileKIHRu3EVSi9sW/a', '2025-04-15 04:03:41'),
(32, 'krishhh', 'krish123@gmail.com', '$2y$10$y18obkrxP1TJQ4viBdrcyeBOHgPTViTyBlmTjxEO6y6FcFEXNcTCq', '2025-04-16 03:15:05'),
(33, 'kanzariya rahul', 'kanzariyarahul2005@gmail.com', '$2y$10$.9UpULFa6qUw1skWhJJL6u3dZUWBQmaCgw76G2srJbrmVz7wh5oYq', '2025-04-27 10:57:17'),
(34, 'ABHIJEET', 'abhijeetparmar91@gmail.com', '$2y$10$43QAVmn94sMqmEwXUFPtheuzGk2mkzDVkGbGHAwQTGkwpgamv3fua', '2025-05-01 13:17:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
