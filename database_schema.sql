-- Alumni Tracking System - ProAlumni Connect
-- Database Schema
-- Created: April 13, 2026

CREATE DATABASE IF NOT EXISTS alumni_tracking_db;
USE alumni_tracking_db;

-- SCHOOLS TABLE (5 columns)
CREATE TABLE schools (
    school_id INT PRIMARY KEY AUTO_INCREMENT,
    school_name VARCHAR(150) NOT NULL UNIQUE,
    school_email VARCHAR(100) NOT NULL,
    school_phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ALUMNI TABLE (5 columns)
CREATE TABLE alumni (
    alumni_id INT PRIMARY KEY AUTO_INCREMENT,
    school_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    graduation_year INT NOT NULL,
    FOREIGN KEY (school_id) REFERENCES schools(school_id) ON DELETE CASCADE,
    INDEX idx_email (email),
    INDEX idx_graduation (graduation_year)
);

-- EMPLOYMENT TABLE (5 columns)
CREATE TABLE employment (
    employment_id INT PRIMARY KEY AUTO_INCREMENT,
    alumni_id INT NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    job_title VARCHAR(100) NOT NULL,
    employment_date DATE NOT NULL,
    FOREIGN KEY (alumni_id) REFERENCES alumni(alumni_id) ON DELETE CASCADE,
    INDEX idx_alumni (alumni_id)
);

-- EVENTS TABLE (5 columns)
CREATE TABLE events (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    school_id INT NOT NULL,
    event_name VARCHAR(200) NOT NULL,
    event_date DATETIME NOT NULL,
    event_description TEXT,
    FOREIGN KEY (school_id) REFERENCES schools(school_id) ON DELETE CASCADE,
    INDEX idx_date (event_date)
);

-- USERS TABLE (Admin & School Admin)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    school_id INT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'school_admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(school_id) ON DELETE SET NULL,
    INDEX idx_username (username)
);

-- Sample Data
INSERT INTO schools (school_name, school_email, school_phone) VALUES
('Saint Benedict School', 'contact@saintbenedict.edu', '+1-800-123-4567'),
('Riverside Academy', 'info@riversideacademy.edu', '+1-800-234-5678');

-- Default password: 'password' hashed with BCRYPT
-- Use: password_verify('password', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36DRZlG2')
INSERT INTO users (school_id, username, email, password_hash, role) VALUES
(NULL, 'admin', 'admin@alumni.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36DRZlG2', 'admin'),
(1, 'saintbenedict_admin', 'admin@saintbenedict.edu', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36DRZlG2', 'school_admin'),
(2, 'riverside_admin', 'admin@riverside.edu', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36DRZlG2', 'school_admin');
