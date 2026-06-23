-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2026 at 05:40 AM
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
-- Database: `fixyourgrammar`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `content`, `category`, `user_id`, `created_at`) VALUES
(11, 'What is the difference between \"effect\" and \"affect\"?', 'grammar', NULL, '2026-05-25 04:05:45'),
(35, 'a boy\r\n', '', 2, '2026-06-09 22:14:26'),
(36, 'a boy\r\n', '', 2, '2026-06-09 22:15:59'),
(37, 'a boy\r\n', '', 2, '2026-06-09 22:16:02'),
(38, 'a', '', 2, '2026-06-09 22:56:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(2, 'user_mixue', 'mixue123@gmail.com', '$2y$10$1PhjddRGDpXhTf71lsvIGOnzqamdNy2tdo1Q5mVPhZDwJcZaMKDXC', '2026-06-09 18:00:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

/* ===== Fatin’s Admin Tables ===== */
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,       -- "User" column
  `status` VARCHAR(50) DEFAULT 'Active',  -- "Status" column
  `email` VARCHAR(150) DEFAULT NULL,      -- useful for View Profile popup
  `joined_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, -- when they joined
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (username, status, email)
VALUES
('evan_new', 'Deactivated', 'evan@example.com'),
('diana_pro', 'Active', 'diana@example.com'),
('charlie_dev', 'Suspended', 'charlie@example.com'),
('bob_speaker', 'Active', 'bob@example.com'),
('alice_learner', 'Active', 'alice@example.com');

CREATE TABLE `posts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,        -- hidden unique ID for each post
  `title` VARCHAR(255) NOT NULL,               -- "Title" column
  `author` VARCHAR(100) NOT NULL,              -- "Author" column
  `status` VARCHAR(50) DEFAULT 'Active',       -- "Status" column (Active, Flagged, Deleted)
  `flag_reason` VARCHAR(255) DEFAULT NULL,     -- "Flag Reason" column
  `created_post` DATE NOT NULL,                -- "Created Post" column
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `posts_fatin` (title, author, status, flag_reason, created_post)
VALUES
('Weekly Speaking Challenge', 'diana_pro', 'Active', NULL, '2026-04-20'),
('Inappropriate Content Post', 'charlie_dev', 'Flagged', 'Inappropriate content', '2026-04-20'),
('Tips for Pronunciation', 'bob_speaker', 'Active', NULL, '2026-04-20'),
('My First Language Exchange', 'alice_learner', 'Active', NULL, '2026-04-20');

CREATE TABLE `comments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,        -- hidden unique ID for each comment
  `comment` TEXT NOT NULL,                     -- "Comment" column
  `author` VARCHAR(100) NOT NULL,              -- "Author" column
  `post` VARCHAR(255) NOT NULL,                -- "Post" column (linked to post title)
  `status` VARCHAR(50) DEFAULT 'Active',       -- "Status" column (Active, Flagged)
  `actions` VARCHAR(255) DEFAULT NULL,         -- "Actions" column (reason or admin note)
  `created` DATE NOT NULL,                     -- "Created" column (date of comment)
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `comments` (comment, author, post, status, actions, created)
VALUES
('Spam comment with bad words', 'diana_pro', 'Inappropriate Content Post', 'Flagged', 'Inappropriate language', '2026-04-20'),
('Very helpful tips, thank you!', 'alice_learner', 'Tips for Pronunciation', 'Active', NULL, '2026-04-20'),
('Great post! I would love to join', 'bob_speaker', 'My First Language Exchange', 'Active', NULL, '2026-04-20');

CREATE TABLE `reports` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,        -- hidden unique ID for each report
  `report_id` VARCHAR(100) NOT NULL,           -- "Report ID" column (who submitted)
  `reported_user` VARCHAR(100) DEFAULT NULL,   -- "Reported User" column
  `description` TEXT DEFAULT NULL,             -- "Description" column
  `status` VARCHAR(50) DEFAULT 'Pending',      -- "Status" column (Pending, Resolved, Dismissed)
  `created_at` DATE NOT NULL,                  -- "Created" column (date of report)
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `reports` (report_id, reported_user, description, status, created_at)
VALUES
('alice_learner', 'charlie_dev', 'User was rude during a conversation', 'Pending', '2026-04-20'),
('diana_pro', NULL, 'This post is a spam', 'Pending', '2026-04-20'),
('alice_learner', 'charlie_dev', 'Harassed another user in comments', 'Pending', '2026-04-20');
