-- =============================================
-- PC Registration System - Database Setup
-- Run this file once in phpMyAdmin or MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS pc_registration;
USE pc_registration;

-- -----------------------------------------------
-- Table: admins (for admin login)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- Table: security_users (for security login)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS security_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'allowed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- Table: registrations (student PC records)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(150) NOT NULL,
    model VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    student_id VARCHAR(50) NOT NULL,
    phone_number VARCHAR(50) NOT NULL,
    serial_no VARCHAR(100) NOT NULL UNIQUE,
    photo VARCHAR(255),
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_card_printed_at TIMESTAMP NULL DEFAULT NULL
);

-- -----------------------------------------------
-- Default Admin Account
-- Username: admin | Password: admin123
-- -----------------------------------------------
INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- -----------------------------------------------
-- Default Security Account
-- Username: security | Password: security123
-- -----------------------------------------------
INSERT INTO security_users (username, password)
VALUES ('security', '$2y$10$wSMCNsEZpJKllxpU1m4M3uzW/LrE5cFuDgLFsRn4xKFQxpNkfUVUq');
