-- Create database and tables for 'staright_to_the_point_db'
CREATE DATABASE IF NOT EXISTS `staright_to_the_point_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `staright_to_the_point_db`;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  archery_status VARCHAR(50) NOT NULL DEFAULT 'Beginner',
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) NOT NULL,
  phone VARCHAR(60),
  preferred_date DATE,
  class VARCHAR(100),
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) NOT NULL,
  message TEXT,
  created_at DATETIME NOT NULL
);
