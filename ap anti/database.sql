-- ============================================================
-- Real Estate Booking System - Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS real_estate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE real_estate_db;

-- ============================================================
-- Users Table
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role ENUM('user', 'admin', 'agent', 'builder') NOT NULL DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    company VARCHAR(150) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    address TEXT DEFAULT NULL,
    status ENUM('active', 'inactive', 'banned') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Properties Table
-- ============================================================
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    property_type ENUM('Apartment', 'Villa', 'Plot', 'Commercial', 'Independent House', 'Penthouse') NOT NULL DEFAULT 'Apartment',
    price DECIMAL(15,2) NOT NULL,
    location VARCHAR(255) NOT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    state VARCHAR(100) DEFAULT NULL,
    zipcode VARCHAR(20) DEFAULT NULL,
    lat DECIMAL(10,8) DEFAULT NULL,
    lng DECIMAL(11,8) DEFAULT NULL,
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    area DECIMAL(10,2) DEFAULT NULL,
    area_unit ENUM('sq.ft', 'sq.m', 'sq.yd', 'acres') DEFAULT 'sq.ft',
    amenities TEXT DEFAULT NULL,
    features TEXT DEFAULT NULL,
    status ENUM('Available', 'Sold', 'Under Construction') NOT NULL DEFAULT 'Available',
    featured TINYINT(1) DEFAULT 0,
    agent_id INT DEFAULT NULL,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Property Images Table
-- ============================================================
CREATE TABLE IF NOT EXISTS property_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Testimonials Table
-- ============================================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    designation VARCHAR(100) DEFAULT NULL,
    message TEXT NOT NULL,
    rating INT DEFAULT 5,
    approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Contact Queries Table
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(255) DEFAULT NULL,
    message TEXT NOT NULL,
    property_id INT DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Feedbacks Table
-- ============================================================
CREATE TABLE IF NOT EXISTS feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(100) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    message TEXT NOT NULL,
    rating INT DEFAULT 5,
    approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Site Settings Table
-- ============================================================
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Sample Data
-- ============================================================

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, phone, role, status) VALUES
('Admin User', 'admin@dreamhome.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', 'admin', 'active');

-- Agent users (password: agent123)
INSERT INTO users (name, email, password, phone, role, company, bio, status) VALUES
('Rahul Sharma', 'rahul@dreamhome.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', 'agent', 'Sharma Properties', 'Experienced real estate agent with 10+ years in Mumbai market.', 'active'),
('Priya Patel', 'priya@dreamhome.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212', 'agent', 'Patel Realty', 'Specializing in luxury apartments and villas in Pune.', 'active');

-- Builder user (password: builder123)
INSERT INTO users (name, email, password, phone, role, company, bio, status) VALUES
('Suresh Kumar', 'suresh@dreamhome.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543213', 'builder', 'Kumar Constructions', 'Leading builder with projects across Bangalore and Hyderabad.', 'active');

-- Regular user (password: user123)
INSERT INTO users (name, email, password, phone, role, status) VALUES
('Amit Singh', 'amit@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543214', 'user', 'active');

-- Sample Properties
INSERT INTO properties (title, description, property_type, price, location, address, city, state, zipcode, lat, lng, bedrooms, bathrooms, area, area_unit, amenities, features, status, featured, agent_id) VALUES
('Luxury Sea-View Apartment', 'Stunning 3BHK sea-facing apartment in the heart of Mumbai with panoramic ocean views. Premium fittings and modern amenities. Close to schools, hospitals and shopping centers.', 'Apartment', 25000000.00, 'Bandra West, Mumbai', '12th Road, Bandra West', 'Mumbai', 'Maharashtra', '400050', 19.0596, 72.8295, 3, 2, 1850, 'sq.ft', 'parking,lift,gym,swimming_pool,security,power_backup,cctv', 'Modular Kitchen, Italian Marble Flooring, French Windows, Walk-in Closet', 'Available', 1, 2),

('Premium Villa in Koregaon Park', 'Exquisite 4BHK villa with private garden and pool. Designed by award-winning architects with sustainable materials. Gated community with world-class amenities.', 'Villa', 45000000.00, 'Koregaon Park, Pune', 'Lane 7, Koregaon Park', 'Pune', 'Maharashtra', '411001', 18.5362, 73.8935, 4, 3, 3500, 'sq.ft', 'parking,garden,swimming_pool,security,power_backup,clubhouse,playground,cctv', 'Private Pool, Home Theater, Smart Home System, Solar Panels', 'Available', 1, 3),

('Modern Office Space', 'Prime commercial office space in the IT hub of Bangalore. Fully furnished with ergonomic design. High-speed internet and 24/7 access.', 'Commercial', 15000000.00, 'Whitefield, Bangalore', 'ITPL Main Road, Whitefield', 'Bangalore', 'Karnataka', '560066', 12.9698, 77.7500, 0, 2, 2200, 'sq.ft', 'parking,lift,security,power_backup,cctv,fire_safety', 'Conference Room, Cafeteria Access, Server Room, Dedicated Parking', 'Available', 0, 4),

('Riverside Plot in Hyderabad', 'Premium residential plot near the Hussain Sagar Lake. RERA approved with clear title. Excellent connectivity to IT corridor.', 'Plot', 8500000.00, 'Jubilee Hills, Hyderabad', 'Road No. 36, Jubilee Hills', 'Hyderabad', 'Telangana', '500033', 17.4318, 78.4071, 0, 0, 2400, 'sq.ft', 'water_supply,security', 'East Facing, Corner Plot, Wide Road Access, Boundary Wall', 'Available', 1, 2),

('Skyline Penthouse', 'Ultra-luxury penthouse with private terrace and infinity pool. 360-degree city views. Exclusive floor with high-speed private elevator.', 'Penthouse', 75000000.00, 'Worli, Mumbai', 'Worli Sea Face Road', 'Mumbai', 'Maharashtra', '400018', 19.0176, 72.8150, 5, 4, 5500, 'sq.ft', 'parking,lift,gym,swimming_pool,garden,security,power_backup,water_supply,clubhouse,cctv,intercom,fire_safety', 'Private Terrace, Infinity Pool, Wine Cellar, Home Automation, Italian Kitchen', 'Available', 1, 2),

('Green Valley Independent House', 'Beautiful independent house surrounded by greenery. Perfect for families seeking peaceful living with modern conveniences.', 'Independent House', 12000000.00, 'Whitefield, Bangalore', 'Green Valley Layout', 'Bangalore', 'Karnataka', '560067', 12.9784, 77.7630, 3, 2, 2800, 'sq.ft', 'parking,garden,security,power_backup,water_supply,rainwater_harvesting,vastu_compliant', 'Terrace Garden, Servant Quarter, Car Porch, Bore Well', 'Available', 0, 4),

('Budget-Friendly 2BHK Apartment', 'Well-designed 2BHK apartment in a rapidly developing area. Ideal for first-time home buyers. Near metro station with excellent ROI potential.', 'Apartment', 4500000.00, 'Hinjewadi, Pune', 'Phase 2, Hinjewadi', 'Pune', 'Maharashtra', '411057', 18.5912, 73.7389, 2, 1, 950, 'sq.ft', 'parking,lift,security,power_backup,playground', 'Semi-furnished, Piped Gas, Covered Parking', 'Available', 0, 3),

('Under Construction Luxury Tower', 'Pre-launch offer for premium apartments in upcoming luxury tower. Early bird discounts available. Expected completion: Dec 2027.', 'Apartment', 18500000.00, 'Baner, Pune', 'Survey No. 45, Baner Road', 'Pune', 'Maharashtra', '411045', 18.5590, 73.7868, 3, 2, 1650, 'sq.ft', 'parking,lift,gym,swimming_pool,security,power_backup,clubhouse,playground,cctv,fire_safety,rainwater_harvesting', 'Under Construction, RERA Registered, Premium Fittings Expected', 'Under Construction', 1, 3),

('Sold Heritage Bungalow', 'A beautiful heritage bungalow with colonial architecture. Recently renovated maintaining original charm.', 'Villa', 35000000.00, 'Camp Area, Pune', 'MG Road, Camp', 'Pune', 'Maharashtra', '411001', 18.5130, 73.8762, 4, 3, 4200, 'sq.ft', 'parking,garden,security,power_backup,water_supply', 'Heritage Architecture, Large Courtyard, Teak Wood Interiors', 'Sold', 0, 3);

-- Sample Property Images
INSERT INTO property_images (property_id, image_path, is_primary, sort_order) VALUES
(1, 'sample_apartment_1.jpg', 1, 1),
(2, 'sample_villa_1.jpg', 1, 1),
(3, 'sample_commercial_1.jpg', 1, 1),
(4, 'sample_plot_1.jpg', 1, 1),
(5, 'sample_penthouse_1.jpg', 1, 1),
(6, 'sample_house_1.jpg', 1, 1),
(7, 'sample_budget_1.jpg', 1, 1),
(8, 'sample_construction_1.jpg', 1, 1),
(9, 'sample_heritage_1.jpg', 1, 1);

-- Sample Testimonials
INSERT INTO testimonials (name, email, designation, message, rating, approved) VALUES
('Ananya Desai', 'ananya@email.com', 'Homeowner', 'DreamHome Realty made my home buying experience seamless. The team was professional and found the perfect apartment for my family. Highly recommended!', 5, 1),
('Vikram Mehta', 'vikram@email.com', 'Investor', 'Excellent service and transparency throughout the process. The property recommendations were spot-on for my investment portfolio. Great returns so far!', 5, 1),
('Sneha Reddy', 'sneha@email.com', 'First-time Buyer', 'As a first-time buyer, I was nervous but the agents at DreamHome guided me through every step. Found a beautiful 2BHK within my budget!', 4, 1),
('Rajesh Gupta', 'rajesh@email.com', 'NRI Investor', 'Being an NRI, I needed someone trustworthy to handle my property investments in India. DreamHome exceeded my expectations with their virtual tours and documentation support.', 5, 1);

-- Sample Contact Queries
INSERT INTO contact_queries (name, email, phone, subject, message, property_id) VALUES
('Kavita Joshi', 'kavita@email.com', '9988776655', 'Interested in Sea-View Apartment', 'Hi, I am interested in the luxury sea-view apartment in Bandra West. Could you arrange a site visit this weekend?', 1),
('Arjun Nair', 'arjun@email.com', '9977665544', 'Query about Plot', 'I want to know more about the riverside plot in Jubilee Hills. Is the title clear and RERA registered?', 4);

-- Site Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('about_title', 'About DreamHome Realty'),
('about_content', 'DreamHome Realty is India''s most trusted real estate platform, connecting buyers, sellers, agents, and builders since 2015. With over 10,000 properties listed and 5,000+ happy families, we are committed to making your dream home a reality.\n\nOur mission is to simplify the property buying and selling process through technology, transparency, and trust. We leverage cutting-edge tools like virtual tours, AI-powered recommendations, and real-time market analytics to deliver an unmatched experience.\n\nWhether you are looking for your first home, a luxury villa, or a smart investment, DreamHome Realty is your trusted partner every step of the way.'),
('about_mission', 'To democratize real estate in India by providing transparent, technology-driven, and customer-centric property solutions.'),
('about_vision', 'To be India''s #1 real estate platform where every family finds their dream home with confidence and joy.'),
('contact_address', '123 Real Estate Tower, Bandra Kurla Complex, Mumbai, Maharashtra - 400051'),
('contact_phone', '+91 98765 43210'),
('contact_email', 'info@dreamhomerealty.com'),
('footer_text', '© 2026 DreamHome Realty. All rights reserved.');
