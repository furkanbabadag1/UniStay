-- UniStay Maribor Database Schema
-- Creates all necessary tables and seeds initial data

CREATE DATABASE IF NOT EXISTS unistay;
USE unistay;

-- ===== DORMITORIES TABLE =====
CREATE TABLE IF NOT EXISTS dormitories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    price_per_month DECIMAL(8,2) NOT NULL,
    capacity INT NOT NULL DEFAULT 0,
    amenities JSON,
    image_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== STAYS TABLE =====
CREATE TABLE IF NOT EXISTS stays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dormitory_id INT,
    student_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    room_type VARCHAR(50),
    special_requests TEXT,
    semester VARCHAR(50),
    rating DECIMAL(2,1) DEFAULT 0,
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dormitory_id) REFERENCES dormitories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== RATINGS TABLE =====
CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dormitory_id INT,
    accommodation_name VARCHAR(255) NOT NULL,
    monthly_rent DECIMAL(8,2),
    cleanliness INT NOT NULL CHECK (cleanliness BETWEEN 1 AND 5),
    internet INT NOT NULL CHECK (internet BETWEEN 1 AND 5),
    physical_conditions INT NOT NULL CHECK (physical_conditions BETWEEN 1 AND 5),
    location INT NOT NULL CHECK (location BETWEEN 1 AND 5),
    overall_rating DECIMAL(2,1),
    pros_cons TEXT,
    photo_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dormitory_id) REFERENCES dormitories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== SUGGESTIONS TABLE =====
CREATE TABLE IF NOT EXISTS suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(255) NOT NULL,
    sender_email VARCHAR(255) NOT NULL,
    dorm_name VARCHAR(255) NOT NULL,
    dorm_address VARCHAR(255) NOT NULL,
    dorm_website VARCHAR(500),
    description TEXT,
    has_parking TINYINT(1) DEFAULT 0,
    available_from DATE,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== SEED DATA: DORMITORIES =====
INSERT INTO dormitories (name, location, price_per_month, capacity, amenities, image_url) VALUES
('Zvezda Danica', 'Downtown Maribor', 350, 250,
 '["WiFi","Gym","Study Room"]',
 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80'),

('Gospo', 'Near Drava River', 380, 180,
 '["WiFi","Cafeteria","Laundry"]',
 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&q=80'),

('Quadro', 'Campus Area', 320, 320,
 '["WiFi","Gym","Study Room","Cafeteria"]',
 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800&q=80'),

('Minidorm', 'South Maribor', 340, 150,
 '["WiFi","Garden","Study Room"]',
 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800&q=80'),

('Tomi', 'City Center', 420, 200,
 '["WiFi","Gym","Cafeteria","Rooftop"]',
 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80'),

('MinistudentDorm', 'Near Library', 310, 220,
 '["WiFi","Study Room","Laundry"]',
 'https://images.unsplash.com/photo-1556020685-ae41abfc9365?w=800&q=80');

-- ===== SEED DATA: STAYS (reviews) =====
INSERT INTO stays (dormitory_id, student_name, email, room_type, semester, rating, review_text, created_at) VALUES
(1, 'Ana K.', 'ana.k@student.um.si', 'single', 'Fall 2025', 4.5,
 'Great location, close to everything. The WiFi is fast and the study rooms are well-equipped.',
 '2025-09-15'),

(2, 'Marko T.', 'marko.t@student.um.si', 'double', 'Fall 2025', 5,
 'Beautiful view of the river! Very peaceful and the staff is incredibly helpful. Best choice I made.',
 '2025-09-20'),

(3, 'Sara M.', 'sara.m@student.um.si', 'single', 'Spring 2026', 4,
 'Perfect for students who want to be close to campus. Sometimes noisy but overall a good experience.',
 '2026-02-10'),

(5, 'David L.', 'david.l@student.um.si', 'studio', 'Spring 2026', 5,
 'Modern facilities, great gym, and the rooftop terrace is amazing for studying or relaxing.',
 '2026-02-15'),

(4, 'Nina P.', 'nina.p@student.um.si', 'double', 'Fall 2025', 4.5,
 'Love the garden area! It is quiet and perfect for students who need a calm environment to study.',
 '2025-09-18'),

(6, 'Luka B.', 'luka.b@student.um.si', 'shared', 'Spring 2026', 4,
 'Being next to the library is super convenient. The laundry facilities are good and affordable.',
 '2026-03-01');

-- ===== SEED DATA: RATINGS =====
INSERT INTO ratings (dormitory_id, accommodation_name, monthly_rent, cleanliness, internet, physical_conditions, location, overall_rating, pros_cons) VALUES
(1, 'Zvezda Danica', 350, 4, 5, 4, 5, 4.5, 'Great WiFi and location. Rooms could be bigger.'),
(2, 'Gospo', 380, 5, 4, 5, 5, 4.8, 'Beautiful setting, excellent staff. A bit far from campus.'),
(3, 'Quadro', 320, 4, 4, 3, 5, 4.0, 'Close to campus, affordable. Needs renovation.'),
(5, 'Tomi', 420, 5, 5, 5, 4, 4.8, 'Premium quality everywhere. Price is worth it.'),
(4, 'Minidorm', 340, 5, 4, 4, 4, 4.3, 'Peaceful garden, great for studying. Limited public transport.'),
(6, 'MinistudentDorm', 310, 4, 4, 4, 5, 4.3, 'Next to the library, very convenient. Shared spaces are sometimes crowded.');
