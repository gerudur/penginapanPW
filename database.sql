CREATE DATABASE IF NOT EXISTS db_penginapan;
USE db_penginapan;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') DEFAULT 'user'
);

CREATE TABLE room_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price_per_night INT NOT NULL,
  capacity INT NOT NULL,
  total_rooms INT NOT NULL,
  image VARCHAR(255) DEFAULT NULL
);

CREATE TABLE facilities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_type_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  room_type_id INT NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  guests INT NOT NULL,
  total_price INT NOT NULL,
  status ENUM('pending','confirmed','rejected','cancelled','checked_in','checked_out') DEFAULT 'pending',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE RESTRICT
);

INSERT INTO room_types (name, description, price_per_night, capacity, total_rooms, image) VALUES
('Standard', 'Kamar sederhana dan nyaman', 250000, 2, 5, '1.jpg'),
('Deluxe', 'Kamar luas dengan balkon', 450000, 3, 3, '2.jpg'),
('Suite', 'Kamar mewah dengan ruang tamu', 800000, 4, 2, '3.jpg');

INSERT INTO facilities (room_type_id, name) VALUES
(1,'AC'),(1,'WiFi'),
(2,'AC'),(2,'WiFi'),(2,'TV'),
(3,'AC'),(3,'WiFi'),(3,'TV'),(3,'Bathtub');