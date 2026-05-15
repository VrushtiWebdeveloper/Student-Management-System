-- ============================================
--  Student Management System - Database
--  Created for Vrushti Chaudhary
-- ============================================

CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

-- Admin Table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Students Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    gender ENUM('Male','Female','Other') NOT NULL,
    dob DATE,
    address TEXT,
    class VARCHAR(50),
    section VARCHAR(10),
    admission_date DATE DEFAULT (CURDATE()),
    photo VARCHAR(255) DEFAULT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subjects Table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    class VARCHAR(50),
    max_marks INT DEFAULT 100
);

INSERT INTO subjects (subject_name, subject_code, class, max_marks) VALUES
('Mathematics', 'MATH101', 'Class 10', 100),
('Science', 'SCI101', 'Class 10', 100),
('English', 'ENG101', 'Class 10', 100),
('Hindi', 'HIN101', 'Class 10', 100),
('Social Studies', 'SST101', 'Class 10', 100);

-- Marks Table
CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_type ENUM('Unit Test','Mid Term','Final') NOT NULL,
    marks_obtained DECIMAL(5,2) NOT NULL,
    max_marks INT DEFAULT 100,
    exam_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Attendance Table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent','Late') NOT NULL,
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, attendance_date)
);

-- Sample Students
INSERT INTO students (roll_no, first_name, last_name, email, phone, gender, dob, class, section, address) VALUES
('R001', 'Aarav', 'Shah', 'aarav@example.com', '9876543210', 'Male', '2008-05-10', 'Class 10', 'A', 'Ahmedabad'),
('R002', 'Priya', 'Patel', 'priya@example.com', '9876543211', 'Female', '2008-03-22', 'Class 10', 'A', 'Surat'),
('R003', 'Rohit', 'Mehta', 'rohit@example.com', '9876543212', 'Male', '2008-07-15', 'Class 10', 'B', 'Vadodara'),
('R004', 'Nisha', 'Joshi', 'nisha@example.com', '9876543213', 'Female', '2008-01-30', 'Class 10', 'B', 'Rajkot');

-- Sample Marks
INSERT INTO marks (student_id, subject_id, exam_type, marks_obtained, max_marks, exam_date) VALUES
(1, 1, 'Mid Term', 85, 100, '2024-09-15'),
(1, 2, 'Mid Term', 78, 100, '2024-09-16'),
(1, 3, 'Mid Term', 90, 100, '2024-09-17'),
(2, 1, 'Mid Term', 92, 100, '2024-09-15'),
(2, 2, 'Mid Term', 88, 100, '2024-09-16'),
(2, 3, 'Mid Term', 76, 100, '2024-09-17'),
(3, 1, 'Mid Term', 65, 100, '2024-09-15'),
(3, 2, 'Mid Term', 70, 100, '2024-09-16'),
(4, 1, 'Mid Term', 95, 100, '2024-09-15'),
(4, 3, 'Mid Term', 88, 100, '2024-09-17');

-- Sample Attendance
INSERT INTO attendance (student_id, attendance_date, status) VALUES
(1, '2024-10-01', 'Present'),
(1, '2024-10-02', 'Present'),
(1, '2024-10-03', 'Absent'),
(2, '2024-10-01', 'Present'),
(2, '2024-10-02', 'Late'),
(2, '2024-10-03', 'Present'),
(3, '2024-10-01', 'Absent'),
(3, '2024-10-02', 'Present'),
(4, '2024-10-01', 'Present'),
(4, '2024-10-02', 'Present');
