-- =====================================================
-- GlobalPath Immigration - Database Schema
-- Import this file into a database named `immigration_db`
-- =====================================================

CREATE DATABASE IF NOT EXISTS immigration_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE immigration_db;

-- =====================================================
-- USERS (login / register)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20)  NOT NULL,
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- CONTACT MESSAGES (contact form on index.php)
-- =====================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    phone       VARCHAR(20)  NOT NULL,
    email       VARCHAR(150) NOT NULL,
    service     VARCHAR(100) NOT NULL,
    message     TEXT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- APPLICATIONS (application form + track.php)
-- =====================================================
CREATE TABLE IF NOT EXISTS applications (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    application_no  VARCHAR(20)  NOT NULL UNIQUE,
    name            VARCHAR(150) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    country         VARCHAR(100) NOT NULL,
    visa_type       VARCHAR(100) NOT NULL,
    remarks         TEXT NULL,
    status          VARCHAR(30)  NOT NULL DEFAULT 'Pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- CONSULTATIONS (consultation_submit.php)
-- =====================================================
CREATE TABLE IF NOT EXISTS consultations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    phone       VARCHAR(20)  NOT NULL,
    country     VARCHAR(100) NULL,
    visa_type   VARCHAR(100) NULL,
    message     TEXT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
