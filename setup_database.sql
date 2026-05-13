-- =====================================================
-- HOTEL MANAGEMENT SYSTEM - LEGACY COMPATIBLE SETUP
-- =====================================================
-- This script creates the database schema matching the PHP application
-- (legacy admin pages use tables: users, room, staff, roombook, payment, guest, housekeeping)

DROP DATABASE IF EXISTS derickhotel;
CREATE DATABASE derickhotel;
USE derickhotel;

-- =====================================================
-- ROOM TABLE
-- =====================================================
CREATE TABLE room (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(100) NOT NULL,
    bedding VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- STAFF TABLE
-- =====================================================
CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- GUEST TABLE (required by admin/guests.php)
-- =====================================================
CREATE TABLE guest (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    country VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- HOUSEKEEPING TABLE (required by admin/housekeeping.php)
-- =====================================================
CREATE TABLE housekeeping (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT,
    task_type VARCHAR(50),
    status VARCHAR(20) DEFAULT 'pending',
    assigned_to INT,
    priority VARCHAR(20) DEFAULT 'normal',
    notes TEXT,
    scheduled_date DATE,
    completed_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES room(id),
    FOREIGN KEY (assigned_to) REFERENCES staff(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- USERS TABLE (required by admin/settings.php)
-- =====================================================
-- settings.php expects:
-- - table users
-- - columns: username, role, created_at, and it reads: created_at (and username)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100),
    password VARCHAR(255),
    full_name VARCHAR(100),
    role VARCHAR(50) DEFAULT 'staff',
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- ROOBOOK TABLE (Bookings/Reservations) - matches legacy PHP columns
-- =====================================================
CREATE TABLE roombook (
    id INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100),
    Country VARCHAR(100),
    Phone VARCHAR(20),
    RoomType VARCHAR(100),
    Bed VARCHAR(100),
    NoofRoom INT,
    Meal VARCHAR(100),
    cin DATE,
    cout DATE,
    nodays INT,
    stat VARCHAR(50) DEFAULT 'NotConfirm',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- PAYMENT TABLE - matches legacy PHP columns
-- =====================================================
CREATE TABLE payment (
    id INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100),
    RoomType VARCHAR(100),
    Bed VARCHAR(100),
    NoofRoom INT,
    cin DATE,
    cout DATE,
    noofdays INT,
    roomtotal DECIMAL(10,2),
    bedtotal DECIMAL(10,2),
    meal VARCHAR(100),
    mealtotal DECIMAL(10,2),
    finaltotal DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- INSERT SAMPLE ROOMS
-- =====================================================
INSERT INTO room (type, bedding) VALUES
('Superior Room', 'Single'),
('Superior Room', 'Double'),
('Superior Room', 'Triple'),
('Deluxe Room', 'Single'),
('Deluxe Room', 'Double'),
('Guest House', 'Double'),
('Guest House', 'Quad'),
('Single Room', 'Single');

-- =====================================================
-- INSERT SAMPLE STAFF
-- =====================================================
INSERT INTO staff (full_name, position) VALUES
('Ahmed Hassan', 'Manager'),
('Fatima Ali', 'Cook'),
('Mohamed Ibrahim', 'Helper'),
('Zainab Ahmed', 'cleaner'),
('Karim Hassan', 'weighter'),
('Sarah Mohammed', 'Manager'),
('Layla Ibrahim', 'Cook');

-- =====================================================
-- INSERT SAMPLE USERS (admin/settings.php expects these rows)
-- =====================================================
INSERT INTO users (username, email, password, full_name, role, status) VALUES
('admin', 'admin@derrickhotel.com', 'not_set', 'System Administrator', 'admin', 'active'),
('staff1', 'staff1@derrickhotel.com', 'not_set', 'Staff One', 'staff', 'active'),
('recep1', 'recep1@derrickhotel.com', 'not_set', 'Reception One', 'receptionist', 'active');

-- =====================================================
-- INSERT SAMPLE GUESTS
-- =====================================================
INSERT INTO guest (name, email, phone, country) VALUES
('John Smith', 'john@example.com', '1234567890', 'USA'),
('Maria Garcia', 'maria@example.com', '9876543210', 'Spain');

-- =====================================================
-- INSERT SAMPLE HOUSEKEEPING TASKS
-- =====================================================
INSERT INTO housekeeping (room_id, task_type, status, assigned_to, priority, notes, scheduled_date, completed_date) VALUES
(1, 'deep_clean', 'pending', 1, 'high', 'Deep clean scheduled', CURDATE(), NULL);

-- =====================================================
-- INSERT SAMPLE BOOKINGS
-- =====================================================
INSERT INTO roombook (Name, Email, Country, Phone, RoomType, Bed, NoofRoom, Meal, cin, cout, nodays, stat) VALUES
('John Smith', 'john@example.com', 'USA', '1234567890', 'Superior Room', 'Double', 1, 'Breakfast', '2026-05-15', '2026-05-20', 5, 'Confirm'),
('Maria Garcia', 'maria@example.com', 'Spain', '9876543210', 'Deluxe Room', 'Double', 2, 'Full Board', '2026-05-16', '2026-05-22', 6, 'Confirm'),
('Hassan Ali', 'hassan@example.com', 'Egypt', '5555555555', 'Guest House', 'Quad', 1, 'Half Board', '2026-05-18', '2026-05-25', 7, 'NotConfirm'),
('Linda Chen', 'linda@example.com', 'China', '6666666666', 'Single Room', 'Single', 1, 'Room only', '2026-05-20', '2026-05-23', 3, 'Confirm');

-- =====================================================
-- INSERT SAMPLE PAYMENTS
-- =====================================================
INSERT INTO payment (Name, Email, RoomType, Bed, NoofRoom, cin, cout, noofdays, roomtotal, bedtotal, meal, mealtotal, finaltotal) VALUES
('John Smith', 'john@example.com', 'Superior Room', 'Double', 1, '2026-05-15', '2026-05-20', 5, 15000, 300, 'Breakfast', 600, 15900),
('Maria Garcia', 'maria@example.com', 'Deluxe Room', 'Double', 2, '2026-05-16', '2026-05-22', 6, 24000, 240, 'Full Board', 1920, 26160),
('Hassan Ali', 'hassan@example.com', 'Guest House', 'Quad', 1, '2026-05-18', '2026-05-25', 7, 10500, 420, 'Half Board', 2940, 13860);

-- =====================================================
-- CREATE INDEXES FOR PERFORMANCE
-- =====================================================
CREATE INDEX idx_roombook_stat ON roombook(stat);
CREATE INDEX idx_roombook_cin ON roombook(cin);
CREATE INDEX idx_payment_name ON payment(Name);
CREATE INDEX idx_staff_position ON staff(position);
CREATE INDEX idx_guest_email ON guest(email);
CREATE INDEX idx_housekeeping_status ON housekeeping(status);
CREATE INDEX idx_housekeeping_room ON housekeeping(room_id);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_role ON users(role);

-- =====================================================
-- VERIFICATION QUERIES
-- =====================================================
SELECT '===== DATABASE SETUP COMPLETE =====' AS status;
SELECT COUNT(*) AS total_rooms FROM room;
SELECT COUNT(*) AS total_staff FROM staff;
SELECT COUNT(*) AS total_guests FROM guest;
SELECT COUNT(*) AS total_housekeeping FROM housekeeping;
SELECT COUNT(*) AS total_users FROM users;
SELECT COUNT(*) AS total_bookings FROM roombook;
SELECT COUNT(*) AS total_payments FROM payment;
