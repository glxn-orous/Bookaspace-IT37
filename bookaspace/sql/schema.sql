-- Bookaspace schema
CREATE DATABASE IF NOT EXISTS bookaspace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookaspace;

-- Users (admins only for this app)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(190) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Rooms
CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  description TEXT,
  capacity_min INT NOT NULL,
  capacity_max INT NOT NULL,
  price_per_hour DECIMAL(10,2) NOT NULL DEFAULT 0,
  has_wifi TINYINT(1) NOT NULL DEFAULT 0,
  has_projector TINYINT(1) NOT NULL DEFAULT 0,
  has_sound TINYINT(1) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Reservations
CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  guest_name VARCHAR(190) NOT NULL,
  guest_email VARCHAR(190) NOT NULL,
  date DATE NOT NULL,
  time_start TIME NOT NULL,
  time_end TIME NOT NULL,
  status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  reference_code VARCHAR(20) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_res_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
  INDEX idx_date (date)
) ENGINE=InnoDB;

-- Seed data
INSERT INTO users (email, password_hash, name) VALUES
('admin@bookaspace.local', '$2y$10$5FvFdr5xFzqA06Oa0r9v7u1E0tzr1C9a84e5F85pZ5Q7lbd2F4q5y', 'Admin User');
-- password: admin123

INSERT INTO rooms (name, description, capacity_min, capacity_max, price_per_hour, has_wifi, has_projector, has_sound, image) VALUES
('Cedar Room', 'Cozy room suitable for meetings and small events.', 10, 25, 25.00, 1, 1, 0, NULL),
('Maple Hall', 'Medium function room with projector and sound system.', 26, 50, 45.00, 1, 1, 1, NULL),
('Pine Suite', 'Comfortable space ideal for workshops.', 15, 30, 35.00, 1, 0, 1, NULL);
