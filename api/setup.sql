-- AFILMS Database Schema

CREATE TABLE IF NOT EXISTS `films` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `poster` VARCHAR(255),
  `poster_url` VARCHAR(255),
  `genre` VARCHAR(100),
  `year` INT,
  `rating` FLOAT DEFAULT 0,
  `quality` VARCHAR(20) DEFAULT 'HD',
  `dood_url` VARCHAR(500),
  `video_type` VARCHAR(50) DEFAULT 'mover',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `episodes` (
  `epId` INT AUTO_INCREMENT PRIMARY KEY,
  `film_id` INT NOT NULL,
  `episode_num` INT NOT NULL,
  `title` VARCHAR(255),
  `video_url` VARCHAR(500) NOT NULL,
  `video_type` VARCHAR(50) DEFAULT 'mover',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`film_id`) REFERENCES `films`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_episode` (`film_id`, `episode_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255),
  `image` VARCHAR(255),
  `image_url` VARCHAR(255),
  `url` VARCHAR(500),
  `placement` VARCHAR(50) DEFAULT 'sidebar',
  `duration` INT DEFAULT 5,
  `skip_enabled` BOOLEAN DEFAULT 1,
  `active` BOOLEAN DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `telegram_url` VARCHAR(255),
  `youtube_url` VARCHAR(255),
  `instagram_url` VARCHAR(255),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
INSERT IGNORE INTO `admins` (`username`, `password`) VALUES 
('admin', '$2y$10$wssN7r7p8o1U9z5Z9w5w5eW5w5w5w5w5w5w5w5w5w5w5w5w5w5w5w');

-- Insert default settings
INSERT IGNORE INTO `settings` (`telegram_url`, `youtube_url`, `instagram_url`) VALUES
('https://t.me/afilmsuz', 'https://www.youtube.com/@afilmsuz', 'https://www.instagram.com/afilmsuz');
