-- ============================================================
-- Student Study Planner (PHP + MySQL)
-- Database Setup Script for XAMPP / phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS student_study_planner
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE student_study_planner;

-- Table to store study tasks
CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject VARCHAR(100) NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  due_date DATE NOT NULL,
  priority ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
  status ENUM('Pending', 'Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table to store weekly study timetable (Monday to Saturday)
CREATE TABLE IF NOT EXISTS timetable (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day_name ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday') NOT NULL,
  study_time VARCHAR(50) NOT NULL,
  subject VARCHAR(100) NOT NULL,
  topic VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample starter tasks
INSERT INTO tasks (subject, title, description, due_date, priority, status) VALUES
('Web Technology', 'Complete Part-B Lab Record', 'Write HTML, CSS, PHP, and MySQL programs with screenshots.', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'High', 'Pending'),
('Database Management', 'Practice SQL Joins', 'Revise INNER JOIN, LEFT JOIN, and normalization rules.', DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'Medium', 'Pending'),
('Data Structures', 'Implement Stack Using Array', 'Write push, pop, and display functions in C.', DATE_ADD(CURDATE(), INTERVAL 6 DAY), 'Low', 'Pending'),
('Computer Networks', 'Prepare OSI Model Notes', 'Summarize all 7 layers with key protocols.', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Medium', 'Completed');

-- Sample Monday to Saturday timetable
INSERT INTO timetable (day_name, study_time, subject, topic) VALUES
('Monday', '06:00 PM - 07:30 PM', 'Web Technology', 'HTML5 & CSS3 Layouts'),
('Monday', '08:00 PM - 09:00 PM', 'Database Management', 'SQL Queries & Prepared Statements'),
('Tuesday', '06:00 PM - 07:30 PM', 'Data Structures', 'Stacks, Queues & Linked Lists'),
('Tuesday', '08:00 PM - 09:00 PM', 'Computer Networks', 'OSI & TCP/IP Model'),
('Wednesday', '06:00 PM - 07:30 PM', 'Web Technology', 'PHP Forms & MySQL Integration'),
('Wednesday', '08:00 PM - 09:00 PM', 'Operating Systems', 'CPU Scheduling Algorithms'),
('Thursday', '06:00 PM - 07:30 PM', 'Database Management', 'ER Diagrams & Normalization'),
('Thursday', '08:00 PM - 09:00 PM', 'JavaScript Practice', 'DOM & Form Validation'),
('Friday', '06:00 PM - 07:30 PM', 'Data Structures', 'Trees & Sorting Algorithms'),
('Friday', '08:00 PM - 09:00 PM', 'Web Technology', 'Lab Project & Viva Preparation'),
('Saturday', '10:00 AM - 12:00 PM', 'Weekly Revision', 'Mock Test & Pending Assignments'),
('Saturday', '04:00 PM - 05:30 PM', 'Lab Coding Practice', 'Debugging & Past Papers');
