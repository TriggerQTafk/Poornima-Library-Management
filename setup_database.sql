-- ══════════════════════════════════════════
-- Poornima Digital Library — Database Setup
-- Run this in phpMyAdmin BEFORE using the app
-- ══════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS poornima_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE poornima_library;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(50)  UNIQUE NOT NULL,
  email      VARCHAR(100) UNIQUE NOT NULL,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('student','admin') DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books table
CREATE TABLE IF NOT EXISTS books (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(200) NOT NULL,
  course     VARCHAR(100) DEFAULT '',
  genre      VARCHAR(100) DEFAULT '',
  location   VARCHAR(100) DEFAULT 'Floor 1, Shelf A',
  stock      INT DEFAULT 1,
  img        VARCHAR(500) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Requests table
CREATE TABLE IF NOT EXISTS requests (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  book_id      INT NOT NULL,
  status       ENUM('pending','approved','denied') DEFAULT 'pending',
  requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id)  ON DELETE CASCADE
);

-- Default admin account (password: pu123)
INSERT IGNORE INTO users (username, email, password, role) VALUES
('admin', 'admin@poornima.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('student1','student1@poornima.edu','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','student'),
('student2','student2@poornima.edu','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','student');

-- Sample books
INSERT IGNORE INTO books (title,course,genre,location,stock,img) VALUES
('Data Structures & Algorithms','CSE / B.Tech','Computer Science','Floor 2, Shelf B',8,'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400'),
('Operating Systems','CSE / B.Tech','Computer Science','Floor 2, Shelf C',5,'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400'),
('Database Management Systems','CSE / B.Tech','Computer Science','Floor 1, Shelf A',6,'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=400'),
('Computer Networks','CSE / ECE','Networking','Floor 2, Shelf D',4,'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400'),
('Discrete Mathematics','Mathematics','Mathematics','Floor 3, Shelf A',7,'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=400'),
('Artificial Intelligence','CSE / B.Tech','AI & ML','Floor 1, Shelf C',3,'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=400'),
('Machine Learning','CSE / B.Tech','AI & ML','Floor 1, Shelf D',4,'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400'),
('Engineering Mathematics','All Branches','Mathematics','Floor 3, Shelf B',10,'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400'),
('Digital Electronics','ECE / EE','Electronics','Floor 2, Shelf A',5,'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400'),
('Web Development','CSE / B.Tech','Web Dev','Floor 1, Shelf B',6,'https://images.unsplash.com/photo-1547658719-da2b51169166?w=400'),
('The Innovators','General Reading','Inspiration','Floor 4, Shelf A',3,'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=400'),
('Clean Code','Software Eng.','Programming','Floor 2, Shelf E',4,'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400');
