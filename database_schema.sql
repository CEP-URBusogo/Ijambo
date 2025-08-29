-- CEP UR Busogo Campus - Complete Database Schema
-- Run this to create all necessary tables

-- Create database with proper charset
CREATE DATABASE IF NOT EXISTS cep_comments 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cep_comments;

-- Comments table (improved)
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment TEXT NOT NULL,
    author_name VARCHAR(255) DEFAULT 'Anonymous',
    author_email VARCHAR(255) DEFAULT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- Admin users table (with secure password hashing)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Daily updates/announcements table
CREATE TABLE IF NOT EXISTS updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    update_text TEXT NOT NULL,
    category ENUM('announcement', 'event', 'news', 'service') DEFAULT 'announcement',
    priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
    status ENUM('draft', 'published', 'archived') DEFAULT 'published',
    author_id INT NOT NULL,
    featured_image VARCHAR(255) DEFAULT NULL,
    publish_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_publish_date (publish_date)
);

-- Sermons/teachings table
CREATE TABLE IF NOT EXISTS sermons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    preacher VARCHAR(255) NOT NULL,
    theme VARCHAR(255) DEFAULT NULL,
    bible_verses TEXT DEFAULT NULL,
    content TEXT NOT NULL,
    audio_url VARCHAR(500) DEFAULT NULL,
    video_url VARCHAR(500) DEFAULT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    sermon_date DATE NOT NULL,
    status ENUM('draft', 'published', 'archived') DEFAULT 'published',
    views INT DEFAULT 0,
    author_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_sermon_date (sermon_date),
    INDEX idx_status (status),
    INDEX idx_views (views)
);

-- Gallery/images table
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255) DEFAULT NULL,
    category ENUM('service', 'events', 'choir', 'building', 'community') DEFAULT 'service',
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    uploaded_by INT NOT NULL,
    FOREIGN KEY (uploaded_by) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_display_order (display_order)
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    replied_at TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATETIME NOT NULL,
    end_date DATETIME DEFAULT NULL,
    location VARCHAR(255) DEFAULT 'CEP UR Busogo Campus',
    event_type ENUM('service', 'conference', 'workshop', 'social', 'outreach') DEFAULT 'service',
    max_attendees INT DEFAULT NULL,
    registration_required BOOLEAN DEFAULT FALSE,
    featured_image VARCHAR(255) DEFAULT NULL,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_event_date (event_date),
    INDEX idx_status (status),
    INDEX idx_event_type (event_type)
);

-- Insert default admin user (password: admin123)
INSERT INTO admins (username, email, password, full_name, role) 
VALUES ('admin', 'admin@cepurbusogo.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'super_admin')
ON DUPLICATE KEY UPDATE username = username;

-- Insert sample updates
INSERT INTO updates (title, update_text, author_id, category) VALUES 
('Welcome to CEP UR Busogo Campus', 'Murakaza neza muri CEP UR Busogo Campus. Tuzagufasha mu rugendo rwawe rwo kwizera.', 1, 'announcement'),
('Sunday Service Schedule', 'Serivisi za Ku Cyumweru zitangira saa 4 z\'umugoroba. Murakaza neza mwese!', 1, 'service'),
('Prayer Meeting', 'Inama z\'amasengesho buri wa kane saa 8 z\'umugoroba. Tuzabana hamwe twisenge.', 1, 'event')
ON DUPLICATE KEY UPDATE title = title;

-- Create indexes for better performance
CREATE INDEX idx_comments_created ON comments(created_at DESC);
CREATE INDEX idx_updates_publish ON updates(publish_date DESC, status);
CREATE INDEX idx_sermons_date ON sermons(sermon_date DESC, status);

-- Create views for common queries
CREATE OR REPLACE VIEW recent_comments AS
SELECT id, comment, author_name, created_at 
FROM comments 
WHERE status = 'approved' 
ORDER BY created_at DESC 
LIMIT 10;

CREATE OR REPLACE VIEW published_updates AS
SELECT id, title, update_text, category, publish_date 
FROM updates 
WHERE status = 'published' AND publish_date <= NOW()
ORDER BY publish_date DESC;

CREATE OR REPLACE VIEW active_gallery AS
SELECT id, title, description, image_path, alt_text, category 
FROM gallery 
WHERE status = 'active' 
ORDER BY display_order, upload_date DESC;
