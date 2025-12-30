-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2025 at 04:54 AM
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
-- Database: `real_estate`
--

-- --------------------------------------------------------

-- --------------------------------------------------------
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT 'user',
  `image` varchar(500) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `user_role` enum('user','admin') DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

-- (No initial users - register via UI)

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `inquiry_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('new','contacted','closed') DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `property_id`, `customer_name`, `customer_email`, `customer_phone`, `message`, `inquiry_date`, `status`) VALUES
(1, 2, 'Lorem', 'lorem@example.com', '123456', 'I want to check this property', '2025-11-27 03:52:16', 'new');

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `owner_name` varchar(255) NOT NULL,
  `owner_contact` varchar(100) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `bedrooms` int(11) DEFAULT NULL,
  `bathrooms` int(11) DEFAULT NULL,
  `area_sqft` int(11) DEFAULT NULL,
  `property_type` enum('house','apartment','condo','villa') DEFAULT NULL,
  `status` enum('available','sold','rented') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `title`, `description`, `price`, `location`, `owner_name`, `owner_contact`, `image_path`, `bedrooms`, `bathrooms`, `area_sqft`, `property_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Modern Downtown Apartment', 'Beautiful modern apartment in the heart of downtown with stunning city views. This 2-bedroom, 2-bathroom unit features an open floor plan, granite countertops, stainless steel appliances, and a private balcony. The building offers 24/7 concierge, fitness center, and rooftop terrace. Walking distance to restaurants, shops, and public transportation.', 350000.00, '123 Main Street, Downtown, Cityville', 'Sarah Johnson', 'sarah.johnson@email.com | +1 (555) 123-4567', 'uploads/house1.jpg', 2, 2, 1200, 'apartment', 'available', '2025-11-27 03:48:16', '2025-11-27 03:49:46'),
(2, 'Luxury Family House with Pool', 'Spacious 4-bedroom, 3-bathroom family home in a quiet, family-friendly neighborhood. Recently renovated with high-end finishes including hardwood floors, chef\'s kitchen with island, and smart home features. The backyard is an entertainer\'s dream with a swimming pool, outdoor kitchen, and large patio. Additional features include finished basement, 2-car garage, and energy-efficient systems.', 750000.00, '456 Oak Avenue, Suburbia, Cityville', 'Michael Chen', 'michael.chen@email.com | +1 (555) 987-6543', 'uploads/house2.png', 4, 3, 2800, 'house', 'available', '2025-11-27 03:48:16', '2025-11-27 03:50:16'),
(3, 'Beachfront Villa with Ocean Views', 'Exclusive beachfront villa offering breathtaking ocean views from every room. This 3-bedroom, 2.5-bathroom property features contemporary architecture with floor-to-ceiling windows, open living spaces, and direct beach access. The master suite includes a private balcony and spa-like bathroom. Outdoor living area with infinity pool, deck, and private beach. Perfect as a vacation home or permanent luxury residence.', 1200000.00, '789 Coastal Drive, Beachside, Cityville', 'Robert Martinez', 'robert.martinez@email.com | +1 (555) 456-7890', 'uploads/house3.jpg', 3, 3, 2200, 'villa', 'available', '2025-11-27 03:48:16', '2025-11-27 03:49:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

-- Constraints for table `properties`
-- (owner -> users)
ALTER TABLE `properties`
  ADD CONSTRAINT `properties_ibfk_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
