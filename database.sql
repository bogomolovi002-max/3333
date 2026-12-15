-- БД для сайта Конференции.РФ (строго по схеме conference_db)
-- Кодировка: utf8mb4, движок InnoDB

CREATE DATABASE IF NOT EXISTS `conference_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `conference_db`;

-- Пользователи
CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `login` varchar(100) NOT NULL,
    `password` varchar(255) NOT NULL,
    `fullname` varchar(255) NOT NULL,
    `phone` varchar(30) DEFAULT '',
    `email` varchar(150) NOT NULL,
    `is_admin` tinyint(1) NOT NULL DEFAULT '0',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_login` (`login`),
    UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Заявки
CREATE TABLE `requests` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) DEFAULT NULL,
    `room` varchar(255) DEFAULT '',
    `start_date` varchar(30) DEFAULT '',
    `payment` varchar(80) DEFAULT '',
    `status` varchar(80) DEFAULT 'new',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `idx_user` (`user_id`),
    CONSTRAINT `fk_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Отзывы
CREATE TABLE `reviews` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `request_id` int(11) NOT NULL,
    `user_id` int(11) NOT NULL,
    `review` text NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `idx_request` (`request_id`),
    KEY `idx_user_review` (`user_id`),
    CONSTRAINT `fk_reviews_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;