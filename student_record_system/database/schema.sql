-- Student Record Management System Database Schema
-- Created: 2025-07-11

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS student_record_system;
USE student_record_system;

-- Users table (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    user_id INT PRIMARY KEY,
    matric_no VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Teachers table
CREATE TABLE IF NOT EXISTS teachers (
    user_id INT PRIMARY KEY,
    staff_no VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    semester ENUM('Fall', 'Spring') NOT NULL,
    academic_year YEAR NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Enrollments table
CREATE TABLE IF NOT EXISTS enrollments (
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE NOT NULL,
    final_grade VARCHAR(2),
    gpa_points DECIMAL(3,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Teaching assignments
CREATE TABLE IF NOT EXISTS teaching_assignments (
    teacher_id INT NOT NULL,
    course_id INT NOT NULL,
    academic_year YEAR NOT NULL,
    semester ENUM('Fall', 'Spring') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (teacher_id, course_id, academic_year, semester),
    FOREIGN KEY (teacher_id) REFERENCES teachers(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Assessments table
CREATE TABLE IF NOT EXISTS assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    type ENUM('ca', 'exam', 'assignment') NOT NULL,
    weight DECIMAL(5,2) NOT NULL,
    max_score DECIMAL(5,2) NOT NULL DEFAULT 100.00,
    assessment_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Grades table
CREATE TABLE IF NOT EXISTS grades (
    assessment_id INT NOT NULL,
    student_id INT NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (assessment_id, student_id),
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(user_id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password_hash, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@school.edu', 'admin');

-- Insert sample teachers (password: teacher123)
INSERT INTO users (username, password_hash, email, role) VALUES 
('t.smith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 't.smith@school.edu', 'teacher'),
('t.johnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 't.johnson@school.edu', 'teacher'),
('t.williams', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 't.williams@school.edu', 'teacher'),
('t.brown', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 't.brown@school.edu', 'teacher'),
('t.jones', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 't.jones@school.edu', 'teacher');

-- Insert teacher profiles
INSERT INTO teachers (user_id, staff_no, full_name) VALUES 
(2, 'T001', 'Sarah Smith'),
(3, 'T002', 'Michael Johnson'),
(4, 'T003', 'Emily Williams'),
(5, 'T004', 'David Brown'),
(6, 'T005', 'Jennifer Jones');

-- Insert sample students (password: student123)
-- Note: In a real system, use a proper password hashing function
INSERT INTO users (username, password_hash, email, role) VALUES 
('s1001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1001@student.school.edu', 'student'),
('s1002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1002@student.school.edu', 'student'),
('s1003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1003@student.school.edu', 'student'),
('s1004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1004@student.school.edu', 'student'),
('s1005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1005@student.school.edu', 'student'),
('s1006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1006@student.school.edu', 'student'),
('s1007', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1007@student.school.edu', 'student'),
('s1008', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1008@student.school.edu', 'student'),
('s1009', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1009@student.school.edu', 'student'),
('s1010', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 's1010@student.school.edu', 'student');

-- Insert student profiles
INSERT INTO students (user_id, matric_no, full_name) VALUES 
(7, 'MAT1001', 'John Doe'),
(8, 'MAT1002', 'Jane Smith'),
(9, 'MAT1003', 'Robert Johnson'),
(10, 'MAT1004', 'Emily Davis'),
(11, 'MAT1005', 'Michael Wilson'),
(12, 'MAT1006', 'Sarah Brown'),
(13, 'MAT1007', 'David Miller'),
(14, 'MAT1008', 'Lisa Garcia'),
(15, 'MAT1009', 'James Taylor'),
(16, 'MAT1010', 'Emma Anderson');

-- Insert sample courses (15 Fall, 15 Spring)
-- Fall 2024 Courses
INSERT INTO courses (code, name, semester, academic_year) VALUES 
('CS101', 'Introduction to Computer Science', 'Fall', 2024),
('MATH101', 'Calculus I', 'Fall', 2024),
('PHYS101', 'Physics I', 'Fall', 2024),
('ENG101', 'English Composition I', 'Fall', 2024),
('HIST101', 'World History I', 'Fall', 2024),
('CHEM101', 'General Chemistry I', 'Fall', 2024),
('BIO101', 'Introduction to Biology', 'Fall', 2024),
('PSY101', 'Introduction to Psychology', 'Fall', 2024),
('ECON101', 'Principles of Economics', 'Fall', 2024),
('ART101', 'Art Appreciation', 'Fall', 2024),
('MUS101', 'Music Theory', 'Fall', 2024),
('PHIL101', 'Introduction to Philosophy', 'Fall', 2024),
('SOC101', 'Introduction to Sociology', 'Fall', 2024),
('STAT101', 'Introduction to Statistics', 'Fall', 2024),
('BUS101', 'Introduction to Business', 'Fall', 2024);

-- Spring 2025 Courses
INSERT INTO courses (code, name, semester, academic_year) VALUES 
('CS102', 'Data Structures and Algorithms', 'Spring', 2025),
('MATH102', 'Calculus II', 'Spring', 2025),
('PHYS102', 'Physics II', 'Spring', 2025),
('ENG102', 'English Composition II', 'Spring', 2025),
('HIST102', 'World History II', 'Spring', 2025),
('CHEM102', 'General Chemistry II', 'Spring', 2025),
('BIO102', 'Cell Biology', 'Spring', 2025),
('PSY102', 'Developmental Psychology', 'Spring', 2025),
('ECON102', 'Microeconomics', 'Spring', 2025),
('ART102', 'Drawing Fundamentals', 'Spring', 2025),
('MUS102', 'Music History', 'Spring', 2025),
('PHIL102', 'Ethics', 'Spring', 2025),
('SOC102', 'Social Problems', 'Spring', 2025),
('STAT102', 'Probability', 'Spring', 2025),
('BUS102', 'Principles of Marketing', 'Spring', 2025);

-- Assign teachers to courses (sample assignments)
INSERT INTO teaching_assignments (teacher_id, course_id, academic_year, semester) VALUES 
(2, 1, 2024, 'Fall'),   -- Sarah Smith teaches CS101
(2, 16, 2025, 'Spring'), -- Sarah Smith teaches CS102
(3, 2, 2024, 'Fall'),    -- Michael Johnson teaches MATH101
(3, 17, 2025, 'Spring'), -- Michael Johnson teaches MATH102
(4, 3, 2024, 'Fall'),    -- Emily Williams teaches PHYS101
(4, 18, 2025, 'Spring'), -- Emily Williams teaches PHYS102
(5, 4, 2024, 'Fall'),    -- David Brown teaches ENG101
(5, 19, 2025, 'Spring'), -- David Brown teaches ENG102
(6, 5, 2024, 'Fall'),    -- Jennifer Jones teaches HIST101
(6, 20, 2025, 'Spring'); -- Jennifer Jones teaches HIST102

-- Enroll students in courses (sample enrollments)
-- Enroll first 5 students in Fall courses
INSERT INTO enrollments (student_id, course_id, enrollment_date) VALUES 
(7, 1, '2024-08-15'), (7, 2, '2024-08-15'), (7, 3, '2024-08-15'),
(8, 1, '2024-08-15'), (8, 4, '2024-08-15'), (8, 5, '2024-08-15'),
(9, 2, '2024-08-15'), (9, 3, '2024-08-15'), (9, 6, '2024-08-15'),
(10, 1, '2024-08-15'), (10, 4, '2024-08-15'), (10, 7, '2024-08-15'),
(11, 2, '2024-08-15'), (11, 5, '2024-08-15'), (11, 8, '2024-08-15');

-- Enroll next 5 students in Spring courses
INSERT INTO enrollments (student_id, course_id, enrollment_date) VALUES 
(12, 16, '2025-01-10'), (12, 17, '2025-01-10'), (12, 18, '2025-01-10'),
(13, 16, '2025-01-10'), (13, 19, '2025-01-10'), (13, 20, '2025-01-10'),
(14, 17, '2025-01-10'), (14, 18, '2025-01-10'), (14, 21, '2025-01-10'),
(15, 16, '2025-01-10'), (15, 19, '2025-01-10'), (15, 22, '2025-01-10'),
(16, 17, '2025-01-10'), (16, 20, '2025-01-10'), (16, 23, '2025-01-10');

-- Create assessments for courses (CA, Exam, and optional Assignment for each course)
-- For CS101 (Fall 2024)
INSERT INTO assessments (course_id, title, type, weight, max_score, assessment_date) VALUES 
(1, 'CA Test 1', 'ca', 15.00, 100, '2024-09-15'),
(1, 'CA Test 2', 'ca', 15.00, 100, '2024-10-15'),
(1, 'Final Exam', 'exam', 50.00, 100, '2024-12-10'),
(1, 'Programming Assignment', 'assignment', 20.00, 100, '2024-11-20');

-- For MATH101 (Fall 2024)
INSERT INTO assessments (course_id, title, type, weight, max_score, assessment_date) VALUES 
(2, 'Quiz 1', 'ca', 20.00, 100, '2024-09-20'),
(2, 'Quiz 2', 'ca', 20.00, 100, '2024-10-25'),
(2, 'Final Exam', 'exam', 60.00, 100, '2024-12-15');
-- No assignment for this course (60% exam, 40% CA as per requirement)

-- Add grades for assessments (sample data for first student in CS101)
INSERT INTO grades (assessment_id, student_id, score, recorded_by) VALUES 
(1, 7, 85.50, 1),  -- CA Test 1
(2, 7, 78.00, 1),  -- CA Test 2
(3, 7, 92.00, 1),  -- Final Exam
(4, 7, 88.50, 1);  -- Programming Assignment

-- Calculate final grade for the course (this would normally be done by a trigger or application logic)
-- For demonstration, we'll update it manually
UPDATE enrollments 
SET final_grade = 'A', 
    gpa_points = 4.0 
WHERE student_id = 7 AND course_id = 1;
