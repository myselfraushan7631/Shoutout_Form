-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 16, 2025 at 06:04 PM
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
-- Database: `shoutout_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shoutouts`
--

CREATE TABLE `shoutouts` (
  `id` int(11) NOT NULL,
  `sender_name` varchar(255) NOT NULL,
  `sender_email` varchar(255) NOT NULL,
  `cc_email` varchar(255) DEFAULT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `recipient_emp_id` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_published` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shoutouts`
--

INSERT INTO `shoutouts` (`id`, `sender_name`, `sender_email`, `cc_email`, `recipient_name`, `recipient_email`, `recipient_emp_id`, `message`, `photo_path`, `created_at`, `is_published`) VALUES
(6, 'Vignesh G', 'vigneshg463@gmail.com', NULL, 'Vignesh', 'vickystft@gmail.com', '9047606037', 'ZAQWESX', NULL, '2025-04-08 16:39:36', 0),
(16, 'Vicky', 'vigneshg463@gmail.com', 'vickystft@gmail.com', 'Vicky', 'vigneshg463@gmail.com', '9047606037', 'zxc', 'uploads/47a042a9f015df55.png', '2025-04-08 18:19:23', 0),
(17, 'Vignesh G', 'vigneshg463@gmail.com', 'vickystft@gmail.com', 'Vignesh', 'vickystft@gmail.com', '9047606037', 'VDart Technologies Pvt Ltd. supports its $100 Million Client VDart Inc which operates across Major GEO&#039;s, Leading IT Clients and Emerging Technologies.', 'uploads/02b437c9f7bdded6.png', '2025-04-08 18:21:26', 0),
(18, 'Vignesh G', 'vigneshg463@gmail.co', 'vickystft@gmail.com', 'Vignesh', 'vigneshg463@gmail.com', '9047606037', 'bvbvnvnvnv', NULL, '2025-04-08 22:10:28', 0),
(19, 'Vignesh G', 'a@mail.com', NULL, 'Vignesh', 'vigneshg463@gmail.com', '9047606037', 'mmmm', NULL, '2025-04-08 22:11:30', 0),
(21, 'abc', 'vigneshg463@gmail.co', 'vickystft@gmail.com', 'vcnn', 'vigneshg463@gmail.com', '9047606037', 'nmbjhjhj', NULL, '2025-04-08 22:20:55', 0),
(22, 'ABC', 'vigneshg463@gmail.com', 'vickystft@gmail.com', 'Vignesh', 'vigneshg463@gmail.com', '9047606037', 'QWERTY', NULL, '2025-04-09 14:05:53', 1),
(23, 'ABCDEFGH', 'vignesh.govindaraj@vdartinc.com', 'vignesh.govindaraj@vdartinc.com', 'MNBVCXZ', 'vignesh.govindaraj@dimiour.io', '9047606037', 'QWER', 'uploads/1eed497969128d45.png', '2025-04-09 14:13:46', 1),
(24, 'Vignesh G', 'vignesh.govindaraj@vdartinc.com', 'vignesh.govindaraj@dimiour.io', 'Saran Brother', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'As a dedicated Final-Year Computer Science and Engineering student at Trichy Engineering College, I am actively seeking internships and job opportunities. My passion for technology and innovation has driven me to develop a portfolio that showcases over 25+ successful applications and games, all published on the Google Play Store. In addition to my practical experience, I have led two WordPress website projects, demonstrating my ability to manage and deliver high-quality digital solutions. To enhance my skill set, I have completed a comprehensive digital marketing course, equipping me with valuable insights into the ever-evolving tech landscape. I am eager to leverage my technical skills, creativity, and problem-solving abilities in a dynamic environment where I can contribute to transformative projects and further my career in the tech industry.', 'uploads/4f20783fc461fe6e.jpg', '2025-04-09 14:18:53', 1),
(25, 'Shoutout', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@trustpeople.com', 'Recipient', 'vignesh.govindaraj@dimiour.io', '9047606037', 'I’ve been using an iPhone 12 Mini for the past three years. Since I don’t upgrade my phones often, I usually prioritize practicality over the latest features. My primary usage includes uploading and promoting content on social media, along with regular tasks like watching YouTube. Unfortunately, just before the release of my new single, the Lightning port on my 12 Mini stopped working due to dust buildup.\r\n', 'uploads/5f8a1b572ce6e552.jpg', '2025-04-09 14:40:29', 1),
(26, 'Sender', 'vignesh.govindaraj@dimiour.io', 'vignesh.govindaraj@vdartinc.com', 'Employee', 'vignesh.govindaraj@vdartinc.com', '9047606037', 'Interestingly, some claim the iPhone 13’s camera is better than its successors. While I’m not sure why they say that, when I compared it to my wife’s iPhone 14, I genuinely felt the iPhone 13 was superior.\r\n\r\nIf you’re considering switching from Android to iPhone or simply upgrading, the iPhone 13 is an excellent choice. However, don’t wait until your current device reaches its end-of-life (when Apple stops sending updates), as it could expose you to potential cybersecurity risks. Hope you enjoy this product, if you are about to buy it', 'uploads/792e19ce2ca675f9.jpg', '2025-04-09 14:41:45', 1),
(27, 'AB', 'vignesh.govindaraj@dimiour.io', 'vignesh.govindaraj@vdartinc.com', 'iphone 23', 'vignesh.govindaraj@vdartinc.com', '9047606037', 'My wife encouraged me to upgrade to a newer model—perhaps the iPhone 16—but I tend to spend more on music releases than gadgets. So, I opted for the iPhone 13 instead and snagged it for $747 during Black Friday. I have to say, this is the best purchase I’ve made in a long time!\r\n\r\nInterestingly, some claim the iPhone 13’s camera is better than its successors. While I’m not sure why they say that, when I compared it to my wife’s iPhone 14, I genuinely felt the iPhone 13 was superior.', 'uploads/a5d3725447fccf78.jpg', '2025-04-09 14:43:47', 1),
(28, 'Shoutout', 'vignesh.govindaraj@vdartinc.com', 'vickystft@vdartinc.com', 'Recipient', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'yfygcy', NULL, '2025-04-09 16:01:51', 1),
(29, 'Vicky bro', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@dimiour.io', 'Name', 'vignesh.govindaraj@dimiour.io', '9047606037', 'testing', 'uploads/399f2a240bf02f56.jpg', '2025-04-09 16:22:54', 1),
(30, 'Shoutout', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@dimiour.io', 'Recipient', 'vignesh.govindaraj@dimiour.io', '9047606037', 'qwsazx', 'uploads/02beeaba48edaf3e.jpg', '2025-04-09 20:42:25', 1),
(31, 'Vignesh G', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@trustpeople.com', 'Name', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'hi', 'uploads/91fa3986b2b0f151.jpg', '2025-04-09 21:38:31', 1),
(32, 'Vignesh G', 'vignesh.govindaraj@vdartinc.com', 'vignesh.govindaraj@dimiour.io', 'Recipient', 'vignesh.govindaraj@dimiour.io', '9047606037', 'dfr', NULL, '2025-04-11 19:42:31', 0),
(33, 'Vignesh G', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@trustpeople.com', 'Name', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'xc', NULL, '2025-04-11 19:43:15', 0),
(34, 'Shoutout', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@trustpeople.com', 'Recipient', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'qw', NULL, '2025-04-11 19:45:03', 0),
(35, 'Vicky bro', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@dimiour.io', 'MNNN', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'HI', NULL, '2025-04-11 19:47:43', 0),
(36, 'Vicky bro', 'vignesh.govindaraj@vdartinc.com', NULL, 'N', 'vignesh.govindaraj@dimiour.io', '9047606037', 'qw', NULL, '2025-04-11 19:52:40', 0),
(37, 'Check', 'vignesh.govindaraj@vdartinc.com', NULL, 'N', 'vignesh.govindaraj@dimiour.io', '9047606037', 'q', 'uploads/e5d424f53780e9e0.jpg', '2025-04-11 19:59:50', 0),
(38, 'Check', 'vignesh.govindaraj@trustpeople.com', NULL, 'N', 'vignesh.govindaraj@dimiour.io', '9047606037', 'qwe', NULL, '2025-04-11 20:12:15', 0),
(39, 'Vignesh G', 'vignesh.govindaraj@vdartinc.com', NULL, 'Recipient', 'vignesh.govindaraj@dimiour.io', '9047606037', 'hy', NULL, '2025-04-11 20:17:18', 0),
(40, 'Vignesh G', 'vignesh.govindaraj@trustpeople.com', NULL, 'Name', 'vignesh.govindaraj@dimiour.io', '9047606037', 'vcb', NULL, '2025-04-11 20:20:04', 0),
(41, 'Check', 'govindaraj@vdartinc.com', 'govindaraj@trustpeople.com', 'Recipient', 'vignesh.govindaraj@dimiour.io', '9047606037', 'qwerty', NULL, '2025-04-11 20:26:07', 0),
(42, 'Vignesh G', 'vignesh.govindaraj@trustpeople.com', NULL, 'Name', 'vignesh.govindaraj@dimiour.io', '9047606037', 'wq', NULL, '2025-04-11 20:30:29', 0),
(43, 'Vignesh G', 'vignesh@vdartinc.com', NULL, 'Name', 'vignesh@dimiour.io', '9047606037', 'qw', NULL, '2025-04-14 13:58:43', 0),
(44, 'Check', 'govindaraj@vdartinc.com', NULL, 'N', 'vignesh@dimiour.io', '9047606037', 'as', NULL, '2025-04-14 14:02:06', 0),
(45, 'Check', 'govindaraj@vdartinc.com', NULL, 'N', 'vignesh@dimiour.io', '9047606037', 'as', NULL, '2025-04-14 14:04:19', 0),
(46, 'ABCDEFGH', 'vignesh@vdartinc.com', 'govindaraj@trustpeople.com', 'Name VICKY', 'vignesh@dimiour.io', '9047606037', 'zx', NULL, '2025-04-14 14:10:32', 0),
(47, 'Vignesh G', 'govindaraj@vdartinc.com', 'vignesh.govindaraj@trustpeople.com', 'VICKY', 'vignesh.govindaraj@dimiour.io', '9047606037', 'a', 'uploads/115df05d812ba71d.jpg', '2025-04-14 14:17:15', 0),
(48, 'Vignesh G', 'vignesh.govindaraj@trustpeople.com', NULL, 'N', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'q', NULL, '2025-04-14 14:19:15', 0),
(49, 'Check', 'vignesh.govindaraj@vdartinc.com', 'vignesh.govindaraj@trustpeople.com', 'VICKY', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'wq', NULL, '2025-04-14 14:24:40', 0),
(50, 'Vignesh G', 'vignesh.govindaraj@trustpeople.com', 'vignesh.govindaraj@trustpeople.com', 'Name', 'vignesh.govindaraj@trustpeople.com', '9047606037', 'sd', NULL, '2025-04-14 15:42:51', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `shoutouts`
--
ALTER TABLE `shoutouts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shoutouts`
--
ALTER TABLE `shoutouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
