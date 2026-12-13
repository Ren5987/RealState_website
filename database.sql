-- Real Estate Listing Platform - Database Schema
-- Import this in phpMyAdmin (XAMPP) before running the site.

CREATE DATABASE IF NOT EXISTS realestate_db;
USE realestate_db;

-- ============ USERS (admin, agent, buyer) ============
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','agent','buyer') NOT NULL DEFAULT 'buyer',
    phone VARCHAR(30) DEFAULT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    agent_status ENUM('pending','approved','rejected') DEFAULT NULL, -- only used when role = agent
    status ENUM('active','banned') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============ PROPERTIES ============
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agent_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    property_type ENUM('House','Apartment','Villa','Condo','Land','Commercial') NOT NULL DEFAULT 'House',
    listing_type ENUM('sale','rent') NOT NULL DEFAULT 'sale',
    price DECIMAL(14,2) NOT NULL,
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    area_sqft DECIMAL(10,2) DEFAULT 0,
    amenities VARCHAR(500) DEFAULT NULL, -- comma separated e.g. "Parking,Pool,Garden"
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) DEFAULT NULL,
    zip VARCHAR(20) DEFAULT NULL,
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    status ENUM('pending','approved','rejected','sold','rented') NOT NULL DEFAULT 'pending',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    views INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============ PROPERTY IMAGES ============
CREATE TABLE property_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- ============ FAVORITES ============
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, property_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- ============ INQUIRIES (buyer -> agent, about a specific property) ============
CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    user_id INT NOT NULL,
    agent_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    message TEXT NOT NULL,
    status ENUM('new','responded','closed') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============ MESSAGES (direct messaging between any two users) ============
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    property_id INT DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
);

-- ============ DEFAULT ADMIN ACCOUNT ============
-- Email: admin@realestate.com | Password: Admin@123
INSERT INTO users (name, email, password, role, status) VALUES
('Site Admin', 'admin@realestate.com', '$2b$10$5JSd1Z5boShWPKMgukPvAuOupZHk2Nt7OuFToxOgxQL8GDBKbHY2e', 'admin', 'active');

-- ============ SAMPLE AGENT ============
-- Email: agent@realestate.com | Password: Agent@123
INSERT INTO users (name, email, password, role, agent_status, phone, status) VALUES
('John Realtor', 'agent@realestate.com', '$2b$10$HMjCwPBaPn6PXH1HY95z3e/hLVQsZYbXboiOjTtxkXhGha.aYvZPa', 'agent', 'approved', '9800000000', 'active');
