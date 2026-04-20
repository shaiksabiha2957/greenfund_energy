-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2026 at 04:14 PM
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
-- Database: `ecosolar_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `calculator_savings`
--

CREATE TABLE `calculator_savings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `monthly_bill` decimal(10,2) NOT NULL,
  `sun_hours` decimal(5,2) NOT NULL,
  `system_size` decimal(5,2) DEFAULT NULL,
  `annual_savings` decimal(10,2) NOT NULL,
  `twenty_year_savings` decimal(12,2) NOT NULL,
  `co2_reduction` decimal(10,2) NOT NULL,
  `payback_years` decimal(5,2) DEFAULT NULL,
  `roi_percentage` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `energy_rates`
--

CREATE TABLE `energy_rates` (
  `id` int(11) NOT NULL,
  `state_code` varchar(2) NOT NULL,
  `state_name` varchar(50) NOT NULL,
  `avg_rate_per_kwh` decimal(5,3) NOT NULL,
  `avg_sun_hours` decimal(4,2) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `energy_rates`
--

INSERT INTO `energy_rates` (`id`, `state_code`, `state_name`, `avg_rate_per_kwh`, `avg_sun_hours`, `updated_at`) VALUES
(1, 'CA', 'California', 0.232, 5.50, '2026-04-18 09:48:49'),
(2, 'TX', 'Texas', 0.124, 5.00, '2026-04-18 09:48:49'),
(3, 'NY', 'New York', 0.192, 4.00, '2026-04-18 09:48:49'),
(4, 'FL', 'Florida', 0.123, 5.20, '2026-04-18 09:48:49'),
(5, 'IL', 'Illinois', 0.142, 4.20, '2026-04-18 09:48:49'),
(6, 'PA', 'Pennsylvania', 0.143, 4.00, '2026-04-18 09:48:49'),
(7, 'OH', 'Ohio', 0.134, 3.80, '2026-04-18 09:48:49'),
(8, 'GA', 'Georgia', 0.125, 4.80, '2026-04-18 09:48:49'),
(9, 'NC', 'North Carolina', 0.115, 4.70, '2026-04-18 09:48:49'),
(10, 'MI', 'Michigan', 0.162, 3.90, '2026-04-18 09:48:49'),
(11, 'AZ', 'Arizona', 0.128, 6.00, '2026-04-18 09:48:49'),
(12, 'CO', 'Colorado', 0.133, 5.30, '2026-04-18 09:48:49'),
(13, 'NV', 'Nevada', 0.119, 5.80, '2026-04-18 09:48:49'),
(14, 'OR', 'Oregon', 0.113, 4.20, '2026-04-18 09:48:49'),
(15, 'WA', 'Washington', 0.102, 3.80, '2026-04-18 09:48:49'),
(16, 'MA', 'Massachusetts', 0.225, 4.10, '2026-04-18 09:48:49'),
(17, 'NJ', 'New Jersey', 0.161, 4.30, '2026-04-18 09:48:49'),
(18, 'VA', 'Virginia', 0.125, 4.50, '2026-04-18 09:48:49'),
(19, 'MD', 'Maryland', 0.138, 4.40, '2026-04-18 09:48:49'),
(20, 'MN', 'Minnesota', 0.137, 4.00, '2026-04-18 09:48:49');

-- --------------------------------------------------------

--
-- Table structure for table `financing_applications`
--

CREATE TABLE `financing_applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `property_type` enum('residential','commercial','industrial') DEFAULT 'residential',
  `estimated_system_cost` decimal(12,2) NOT NULL,
  `down_payment` decimal(12,2) DEFAULT 0.00,
  `loan_term` int(11) DEFAULT 10,
  `annual_income` decimal(12,2) DEFAULT NULL,
  `credit_score_range` varchar(20) DEFAULT NULL,
  `preferred_plan` varchar(50) DEFAULT NULL,
  `status` enum('pending','reviewing','approved','rejected','completed') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incentives`
--

CREATE TABLE `incentives` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `type` enum('federal','state','local','utility') DEFAULT 'federal',
  `value` varchar(100) NOT NULL,
  `eligibility` text DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `incentives`
--

INSERT INTO `incentives` (`id`, `name`, `description`, `type`, `value`, `eligibility`, `expiry_date`, `is_active`, `created_at`) VALUES
(1, 'Federal Solar Tax Credit', 'Claim 30% of total system cost on federal taxes', 'federal', '30% of system cost', 'Homeowners who purchase solar system', '2032-12-31', 1, '2026-04-18 09:46:35'),
(2, 'State Rebate Program', 'Additional rebate for solar installations', 'state', 'Up to $5,000', 'Residential properties only', '2025-12-31', 1, '2026-04-18 09:46:35'),
(3, 'Net Metering Credits', 'Sell excess energy back to the grid', 'utility', 'Credit on utility bill', 'All solar customers', NULL, 1, '2026-04-18 09:46:35'),
(4, 'Federal Solar Tax Credit', 'Claim 30% of total system cost on federal taxes', 'federal', '30% of system cost', 'Homeowners who purchase solar system', '2032-12-31', 1, '2026-04-18 09:47:24'),
(5, 'State Rebate Program', 'Additional rebate for solar installations', 'state', 'Up to $5,000', 'Residential properties only', '2025-12-31', 1, '2026-04-18 09:47:24'),
(6, 'Net Metering Credits', 'Sell excess energy back to the grid', 'utility', 'Credit on utility bill', 'All solar customers', NULL, 1, '2026-04-18 09:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `loan_products`
--

CREATE TABLE `loan_products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `interest_rate` decimal(5,2) NOT NULL,
  `min_term` int(11) NOT NULL,
  `max_term` int(11) NOT NULL,
  `min_amount` decimal(12,2) NOT NULL,
  `max_amount` decimal(12,2) NOT NULL,
  `down_payment_required` decimal(5,2) DEFAULT 0.00,
  `fees` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_products`
--

INSERT INTO `loan_products` (`id`, `name`, `description`, `interest_rate`, `min_term`, `max_term`, `min_amount`, `max_amount`, `down_payment_required`, `fees`, `requirements`, `is_active`, `display_order`, `created_at`) VALUES
(1, 'Green Standard Loan', 'Perfect for residential solar installations with competitive rates', 2.99, 5, 20, 5000.00, 50000.00, 0.00, NULL, 'Good credit score (660+), verifiable income', 1, 1, '2026-04-18 09:46:35'),
(2, 'Eco Plus Loan', 'Best for larger systems and commercial projects', 1.99, 10, 25, 10000.00, 150000.00, 0.00, NULL, 'Excellent credit (700+), property ownership', 1, 2, '2026-04-18 09:46:35'),
(3, 'Quick Green Loan', 'Short-term financing with fast approval', 4.99, 1, 5, 2000.00, 25000.00, 5.00, NULL, 'Fair credit (580+), steady employment', 1, 3, '2026-04-18 09:46:35'),
(4, 'Zero Down Lease', 'No upfront payment, pay only for energy produced', 0.00, 10, 25, 5000.00, 100000.00, 0.00, NULL, 'Credit score 600+, home ownership', 1, 4, '2026-04-18 09:46:35'),
(5, 'Green Standard Loan', 'Perfect for residential solar installations with competitive rates', 2.99, 5, 20, 5000.00, 50000.00, 0.00, NULL, 'Good credit score (660+), verifiable income', 1, 1, '2026-04-18 09:47:24'),
(6, 'Eco Plus Loan', 'Best for larger systems and commercial projects', 1.99, 10, 25, 10000.00, 150000.00, 0.00, NULL, 'Excellent credit (700+), property ownership', 1, 2, '2026-04-18 09:47:24'),
(7, 'Quick Green Loan', 'Short-term financing with fast approval', 4.99, 1, 5, 2000.00, 25000.00, 5.00, NULL, 'Fair credit (580+), steady employment', 1, 3, '2026-04-18 09:47:24'),
(8, 'Zero Down Lease', 'No upfront payment, pay only for energy produced', 0.00, 10, 25, 5000.00, 100000.00, 0.00, NULL, 'Credit score 600+, home ownership', 1, 4, '2026-04-18 09:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','unsubscribed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category`, `image_url`, `stock`, `is_active`, `created_at`) VALUES
(1, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', NULL, 50, 1, '2026-04-18 09:39:01'),
(2, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', NULL, 30, 1, '2026-04-18 09:39:01'),
(3, 'Smart Inverter', 'High-efficiency solar inverter with monitoring', 2200.00, 'inverter', NULL, 100, 1, '2026-04-18 09:39:01'),
(4, 'LED Solar Light Kit', 'Energy-efficient outdoor solar lighting', 299.99, 'lighting', NULL, 200, 1, '2026-04-18 09:39:01'),
(5, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use. Includes panels, inverter, and mounting hardware.', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/technology-iphone-macbook-tablet-159397.jpeg', 50, 1, '2026-04-18 09:40:33'),
(6, '10kWh Battery', 'Lithium-ion battery storage system for solar energy. Store excess energy for nighttime use.', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:40:33'),
(7, 'Smart Inverter', 'High-efficiency solar inverter with real-time monitoring capabilities.', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:40:33'),
(8, 'LED Solar Light Kit', 'Energy-efficient outdoor solar lighting with motion sensor.', 299.99, 'lighting', 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg', 200, 1, '2026-04-18 09:40:33'),
(9, 'Solar Water Heater', 'Energy-efficient solar water heating system for homes.', 3500.00, 'heating', 'https://images.pexels.com/photos/2380794/pexels-photo-2380794.jpeg', 25, 1, '2026-04-18 09:40:33'),
(10, 'EV Charger', 'Solar-compatible electric vehicle charging station.', 1200.00, 'ev', 'https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg', 75, 1, '2026-04-18 09:40:33'),
(11, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use. Includes panels, inverter, and mounting hardware.', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/technology-iphone-macbook-tablet-159397.jpeg', 50, 1, '2026-04-18 09:41:26'),
(12, '10kWh Battery', 'Lithium-ion battery storage system for solar energy. Store excess energy for nighttime use.', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:41:26'),
(13, 'Smart Inverter', 'High-efficiency solar inverter with real-time monitoring capabilities.', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:41:26'),
(14, 'LED Solar Light Kit', 'Energy-efficient outdoor solar lighting with motion sensor.', 299.99, 'lighting', 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg', 200, 1, '2026-04-18 09:41:26'),
(15, 'Solar Water Heater', 'Energy-efficient solar water heating system for homes.', 3500.00, 'heating', 'https://images.pexels.com/photos/2380794/pexels-photo-2380794.jpeg', 25, 1, '2026-04-18 09:41:26'),
(16, 'EV Charger', 'Solar-compatible electric vehicle charging station.', 1200.00, 'ev', 'https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg', 75, 1, '2026-04-18 09:41:26'),
(17, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use. Includes panels, inverter, and mounting hardware.', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/technology-iphone-macbook-tablet-159397.jpeg', 50, 1, '2026-04-18 09:43:27'),
(18, '10kWh Battery', 'Lithium-ion battery storage system for solar energy. Store excess energy for nighttime use.', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:43:27'),
(19, 'Smart Inverter', 'High-efficiency solar inverter with real-time monitoring capabilities.', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:43:27'),
(20, 'LED Solar Light Kit', 'Energy-efficient outdoor solar lighting with motion sensor.', 299.99, 'lighting', 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg', 200, 1, '2026-04-18 09:43:27'),
(21, 'Solar Water Heater', 'Energy-efficient solar water heating system for homes.', 3500.00, 'heating', 'https://images.pexels.com/photos/2380794/pexels-photo-2380794.jpeg', 25, 1, '2026-04-18 09:43:27'),
(22, 'EV Charger', 'Solar-compatible electric vehicle charging station.', 1200.00, 'ev', 'https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg', 75, 1, '2026-04-18 09:43:27'),
(23, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use. Includes panels, inverter, and mounting hardware.', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:44:09'),
(24, '10kWh Battery', 'Lithium-ion battery storage system for solar energy. Store excess energy for nighttime use.', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:44:09'),
(25, 'Smart Inverter', 'High-efficiency solar inverter with real-time monitoring capabilities.', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:44:09'),
(26, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use. Includes panels, inverter, and mounting hardware.', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:44:55'),
(27, '10kWh Battery', 'Lithium-ion battery storage system for solar energy. Store excess energy for nighttime use.', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:44:55'),
(28, 'Smart Inverter', 'High-efficiency solar inverter with real-time monitoring capabilities.', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:44:55'),
(29, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use. Includes panels, inverter, and mounting hardware.', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:45:28'),
(30, '10kWh Battery', 'Lithium-ion battery storage system for solar energy. Store excess energy for nighttime use.', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:45:28'),
(31, 'Smart Inverter', 'High-efficiency solar inverter with real-time monitoring capabilities.', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:45:28'),
(32, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:46:35'),
(33, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:46:35'),
(34, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:46:35'),
(35, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:47:24'),
(36, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:47:24'),
(37, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:47:24'),
(38, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:48:49'),
(39, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:48:49'),
(40, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:48:49'),
(41, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:49:37'),
(42, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:49:37'),
(43, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:49:37'),
(44, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:50:01'),
(45, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:50:01'),
(46, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:50:01'),
(47, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:50:37'),
(48, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:50:37'),
(49, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:50:37'),
(50, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 09:51:05'),
(51, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 09:51:05'),
(52, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 09:51:05'),
(53, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 10:08:12'),
(54, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 10:08:12'),
(55, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 10:08:12'),
(56, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 10:08:34'),
(57, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 10:08:34'),
(58, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 10:08:34'),
(59, '5kW Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.pexels.com/photos/159397/pexels-photo-159397.jpeg', 50, 1, '2026-04-18 10:09:59'),
(60, '10kWh Battery', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg', 30, 1, '2026-04-18 10:09:59'),
(61, 'Smart Inverter', 'High-efficiency solar inverter', 2200.00, 'inverter', 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg', 100, 1, '2026-04-18 10:09:59'),
(62, '5kW Residential Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=400&h=250&fit=crop', 50, 1, '2026-04-18 10:14:08'),
(63, '10kWh Battery Storage', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.unsplash.com/photo-1613665813446-82a78c468a1f?w=400&h=250&fit=crop', 30, 1, '2026-04-18 10:14:08'),
(64, 'Level 2 EV Charger', 'Smart EV charger compatible with all electric vehicles', 890.00, 'ev', 'https://images.unsplash.com/photo-1593941707882-f5f5f6a5d1c0?w=400&h=250&fit=crop', 75, 1, '2026-04-18 10:14:08'),
(65, '5kW Residential Solar Kit', 'Complete 5kW solar panel system for residential use', 12500.00, 'solar', 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=400&h=250&fit=crop', 50, 1, '2026-04-18 10:15:20'),
(66, '10kWh Battery Storage', 'Lithium-ion battery storage system', 7500.00, 'battery', 'https://images.unsplash.com/photo-1613665813446-82a78c468a1f?w=400&h=250&fit=crop', 30, 1, '2026-04-18 10:15:20'),
(67, 'Level 2 EV Charger', 'Smart EV charger compatible with all electric vehicles', 890.00, 'ev', 'https://images.unsplash.com/photo-1593941707882-f5f5f6a5d1c0?w=400&h=250&fit=crop', 75, 1, '2026-04-18 10:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `solar_quotes`
--

CREATE TABLE `solar_quotes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `monthly_bill` decimal(10,2) DEFAULT NULL,
  `system_size` decimal(5,2) DEFAULT NULL,
  `status` enum('pending','contacted','quoted','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solutions`
--

CREATE TABLE `solutions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `full_description` text DEFAULT NULL,
  `icon_class` varchar(50) NOT NULL,
  `features` text DEFAULT NULL,
  `estimated_cost` decimal(12,2) DEFAULT NULL,
  `savings_percentage` int(11) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `button_text` varchar(50) DEFAULT 'Learn More',
  `button_link` varchar(200) DEFAULT '#',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solutions`
--

INSERT INTO `solutions` (`id`, `name`, `description`, `full_description`, `icon_class`, `features`, `estimated_cost`, `savings_percentage`, `image_url`, `button_text`, `button_link`, `display_order`, `is_active`, `created_at`) VALUES
(1, 'Residential Solar', 'Rooftop panels, inverters & monitoring. Customized for your roof.', 'Complete home solar solutions with high-efficiency panels, smart inverters, and real-time monitoring. Save up to 70% on electricity bills.', 'fas fa-home', 'High-efficiency monocrystalline panels,25-year warranty,Smart monitoring system,Professional installation,Financing options available', 15000.00, 70, 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=600&h=400&fit=crop', 'Shop Kits →', 'shop.php', 1, 1, '2026-04-18 10:14:08'),
(2, 'Commercial Solar', 'Reduce operational costs with large-scale arrays and financing.', 'Custom commercial solar installations for businesses of all sizes. Maximize ROI with tax incentives and net metering.', 'fas fa-building', 'Custom system design,30% federal tax credit,Net metering benefits,20-30 year warranty,Low interest financing', 50000.00, 60, 'https://images.unsplash.com/photo-1497440001374-f26997328c1b?w=600&h=400&fit=crop', 'Get Quote →', 'contact.php', 2, 1, '2026-04-18 10:14:08'),
(3, 'Battery Storage', 'Powerwall & lithium backup for outages and night usage.', 'Store excess solar energy for nighttime use or grid outages. Stay powered 24/7 with intelligent battery systems.', 'fas fa-car-battery', 'Lithium-ion technology,10-year warranty,Smart energy management,Backup during outages,Expandable capacity', 8000.00, 40, 'https://images.unsplash.com/photo-1613665813446-82a78c468a1f?w=600&h=400&fit=crop', 'Calculate Savings →', 'calculator.php', 3, 1, '2026-04-18 10:14:08'),
(4, 'EV Charging', 'Solar-integrated EV chargers for your garage or fleet.', 'Charge your electric vehicle with clean solar energy. Smart charging stations with scheduling and monitoring.', 'fas fa-charging-station', 'Level 2 charging,App-controlled scheduling,Solar priority mode,25ft cable,Weather-resistant design', 1200.00, 50, 'https://images.unsplash.com/photo-1593941707882-f5f5f6a5d1c0?w=600&h=400&fit=crop', 'Shop Chargers →', 'shop.php', 4, 1, '2026-04-18 10:14:08'),
(5, 'Residential Solar', 'Rooftop panels, inverters & monitoring. Customized for your roof.', 'Complete home solar solutions with high-efficiency panels, smart inverters, and real-time monitoring. Save up to 70% on electricity bills.', 'fas fa-home', 'High-efficiency monocrystalline panels,25-year warranty,Smart monitoring system,Professional installation,Financing options available', 15000.00, 70, 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=600&h=400&fit=crop', 'Shop Kits →', 'shop.php', 1, 1, '2026-04-18 10:15:20'),
(6, 'Commercial Solar', 'Reduce operational costs with large-scale arrays and financing.', 'Custom commercial solar installations for businesses of all sizes. Maximize ROI with tax incentives and net metering.', 'fas fa-building', 'Custom system design,30% federal tax credit,Net metering benefits,20-30 year warranty,Low interest financing', 50000.00, 60, 'https://images.unsplash.com/photo-1497440001374-f26997328c1b?w=600&h=400&fit=crop', 'Get Quote →', 'contact.php', 2, 1, '2026-04-18 10:15:20'),
(7, 'Battery Storage', 'Powerwall & lithium backup for outages and night usage.', 'Store excess solar energy for nighttime use or grid outages. Stay powered 24/7 with intelligent battery systems.', 'fas fa-car-battery', 'Lithium-ion technology,10-year warranty,Smart energy management,Backup during outages,Expandable capacity', 8000.00, 40, 'https://images.unsplash.com/photo-1613665813446-82a78c468a1f?w=600&h=400&fit=crop', 'Calculate Savings →', 'calculator.php', 3, 1, '2026-04-18 10:15:20'),
(8, 'EV Charging', 'Solar-integrated EV chargers for your garage or fleet.', 'Charge your electric vehicle with clean solar energy. Smart charging stations with scheduling and monitoring.', 'fas fa-charging-station', 'Level 2 charging,App-controlled scheduling,Solar priority mode,25ft cable,Weather-resistant design', 1200.00, 50, 'https://images.unsplash.com/photo-1593941707882-f5f5f6a5d1c0?w=600&h=400&fit=crop', 'Shop Chargers →', 'shop.php', 4, 1, '2026-04-18 10:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(888) 555-0101', '2026-04-18 09:39:01', '2026-04-18 09:45:28'),
(2, 'Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(888) 555-0102', '2026-04-18 09:39:01', '2026-04-18 09:45:28'),
(28, 'srec', 'srec@gmail.com', '$2y$10$uQpK0cBrpG.ZtVSTokVvk.lbY187o9KBsS4.98k.vpvSkOgdd3OQW', NULL, '2026-04-20 05:54:00', '2026-04-20 05:54:00'),
(29, 'gg', 'g@gmail.com', '$2y$10$BmJeQbv2UMd9yEwqM8.Gee6w.Dz6WrJWO58SE6K.ktkl.sc1tNvii', NULL, '2026-04-20 06:22:02', '2026-04-20 06:22:02');

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `calculator_savings`
--
ALTER TABLE `calculator_savings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_is_read` (`is_read`);

--
-- Indexes for table `energy_rates`
--
ALTER TABLE `energy_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `state_code` (`state_code`);

--
-- Indexes for table `financing_applications`
--
ALTER TABLE `financing_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `incentives`
--
ALTER TABLE `incentives`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `loan_products`
--
ALTER TABLE `loan_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `solar_quotes`
--
ALTER TABLE `solar_quotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `solutions`
--
ALTER TABLE `solutions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_active` (`is_active`),
  ADD KEY `idx_display_order` (`display_order`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_session_token` (`session_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `calculator_savings`
--
ALTER TABLE `calculator_savings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `energy_rates`
--
ALTER TABLE `energy_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `financing_applications`
--
ALTER TABLE `financing_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incentives`
--
ALTER TABLE `incentives`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loan_products`
--
ALTER TABLE `loan_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `solar_quotes`
--
ALTER TABLE `solar_quotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `solutions`
--
ALTER TABLE `solutions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `calculator_savings`
--
ALTER TABLE `calculator_savings`
  ADD CONSTRAINT `calculator_savings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `financing_applications`
--
ALTER TABLE `financing_applications`
  ADD CONSTRAINT `financing_applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `solar_quotes`
--
ALTER TABLE `solar_quotes`
  ADD CONSTRAINT `solar_quotes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
