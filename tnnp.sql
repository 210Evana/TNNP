CREATE DATABASE IF NOT EXISTS tnnp CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tnnp;

-- users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  gender ENUM('male','female') DEFAULT 'male',
  role ENUM('student','admin') DEFAULT 'student',
  course_id INT DEFAULT NULL,
  year INT DEFAULT NULL,
  profile_pic VARCHAR(255) DEFAULT NULL,
  fee_balance DECIMAL(10,2) DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- courses
CREATE TABLE courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(150) NOT NULL
);

-- units
CREATE TABLE units (
  unit_id INT AUTO_INCREMENT PRIMARY KEY,
  unit_code VARCHAR(50) NOT NULL,
  unit_name VARCHAR(200) NOT NULL,
  course_id INT NOT NULL,
  year INT NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- registrations
CREATE TABLE registrations (
  reg_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  unit_id INT NOT NULL,
  semester VARCHAR(50),
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (unit_id) REFERENCES units(unit_id) ON DELETE CASCADE
);

-- Insert default admin account
INSERT INTO users (fullname, email, password, gender, role)
VALUES (
  'System Administrator',
  'admin@tnnp.ac.ke',
  MD5('admin123'),
  'male',
  'admin'
);

-- Insert some sample courses
INSERT INTO courses (course_name) VALUES
('Computer Science'),
('Information Technology'),
('Business Administration');

-- Insert some sample units
INSERT INTO units (unit_code, unit_name, course_id, year) VALUES
('CS101', 'Introduction to Programming', 1, 1),
('CS102', 'Database Systems', 1, 2),
('IT201', 'Networking Basics', 2, 2),
('BA301', 'Principles of Management', 3, 3);
