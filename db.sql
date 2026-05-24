-- Database schema for Straight To The Point archery booking system
CREATE DATABASE IF NOT EXISTS archery_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE archery_club;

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
