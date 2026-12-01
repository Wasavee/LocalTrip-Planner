-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2026 at 10:11 PM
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
-- Database: `local_trip_planner`
--

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `opening_time` time NOT NULL,
  `closing_time` time NOT NULL,
  `distance_km` decimal(5,2) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `travel_tips` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`id`, `name`, `category`, `description`, `opening_time`, `closing_time`, `distance_km`, `latitude`, `longitude`, `travel_tips`, `image`) VALUES
(1, 'Jathika Namal Uyana', 'Nature', 'Jathika Namal Uyana is a unique dry-zone forest and archaeological site known for its iron-rich mineral deposits, ancient ruins and natural environment', '06:00:00', '17:00:00', 5.80, 7.9148200, 80.5787500, 'Wear comfortable shoes, carry drinking water and follow the site rules.', 'jathika-namal-uyana.jpg'),
(2, 'Siri Nanda Samadi Sewana', 'Religious', 'Siri Nanda Samadi Sewana is a peaceful religious place that provides visitors with a calm environment for meditation and spiritual activities.', '06:00:00', '18:00:00', 2.50, 7.9380150, 80.5494940, 'Wear suitable clothing, maintain silence and respect the religious environment.', 'siri-nanda-samadi.jpeg'),
(3, 'Sri Wanasinha Royal Temple', 'Religious', 'Sri Wanasinha Royal Temple is a peaceful Buddhist temple that offers visitors a place for religious activities, reflection and cultural experience', '06:00:00', '18:00:00', 3.70, 7.9282268, 80.5602889, 'Dress modestly, remove footwear before entering religious areas and maintain silence.', 'sri-wanasinha-royal.jpeg'),
(4, 'Kalawawa National Park Camping Point', 'Nature', 'Kalawawa National Park Camping Point is a natural outdoor location suitable for visitors who enjoy camping and experiencing the surrounding environment.', '06:00:00', '18:00:00', 9.00, 8.0002630, 80.5550630, 'Carry drinking water, camping equipment and follow environmental guidelines.', 'kalawawa-national-camping-point.jpeg'),
(5, 'Kalawewa National Park', 'Nature', 'Kalawewa National Park is a natural area where visitors can enjoy the surrounding environment and observe local wildlife and scenery.', '06:00:00', '18:00:00', 9.00, 8.0002630, 80.5550630, 'Carry water, avoid disturbing wildlife and keep the environment clean.', 'kalawewa-national-park.jpg'),
(6, 'Kiridiwaththa Wewa', 'Nature', 'Kiridiwaththa Wewa is a peaceful water body surrounded by a natural environment, offering visitors a relaxing place to enjoy the scenery.', '06:00:00', '18:00:00', 3.30, 7.9389808, 80.5387977, 'Visit during daylight hours, carry drinking water and keep the area clean', 'kiridiwaththa-wewa.jpeg'),
(7, 'Sathutu Dupatha', 'Nature', 'Sathutu Dupatha is a scenic natural location where visitors can enjoy the surrounding landscape and spend time in a peaceful environment.', '06:00:00', '18:00:00', 19.00, 7.8721670, 80.6328160, 'Carry sufficient water, wear comfortable clothing and avoid leaving waste behind.', 'sathutu-dupatha.jpeg'),
(8, 'Ibbankatuwa Wewa', 'Nature', 'Ibbankatuwa Wewa is a scenic reservoir surrounded by a peaceful natural environment, offering visitors a relaxing place to enjoy the landscape.', '06:00:00', '18:00:00', 23.00, 7.8619330, 80.6233190, 'Visit during daylight hours, carry drinking water and keep the environment clean.', 'ibbankatuwa-wewa.jpeg'),
(9, 'Kalawewa', 'Nature', 'Kalawewa is a historic reservoir surrounded by a scenic natural environment, providing visitors with a peaceful place to enjoy the landscape and experience the beauty of the dry zone.', '06:00:00', '18:00:00', 17.00, 8.0129590, 80.5549910, 'Visit during daylight hours, carry drinking water and avoid leaving waste in the surrounding environment.', 'kalawewa.jpg'),
(10, 'Kala Wewa Spillway', 'Nature', 'Kala Wewa Spillway is a scenic water management structure associated with Kala Wewa, offering visitors an interesting view of the reservoir and surrounding natural environment.', '06:00:00', '18:00:00', 13.00, 7.9940430, 80.5398860, 'Visit during daylight hours, be careful around water and slippery areas, and keep the surroundings clean.', 'kala-wewa-spillway.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
