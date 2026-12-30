CREATE DATABASE IF NOT EXISTS notice_board CHARACTER SET utf8mb4;
USE notice_board;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  category VARCHAR(30) NOT NULL,
  body TEXT NOT NULL,
  important TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO notices (title, category, body, important) VALUES
('Mid-semester exam timetable', 'Exam', 'The timetable is available at the department office. Check your seat number before the exam.', 1),
('Annual sports day', 'Event', 'Register your name with the sports coordinator.', 0),
('Library timing', 'General', 'The library is open from 9 AM to 6 PM on working days.', 0);
