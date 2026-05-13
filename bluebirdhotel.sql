-- =========================================
-- DERICK HOTEL MANAGEMENT SYSTEM DATABASE
-- Production Ready Version
-- =========================================

DROP DATABASE IF EXISTS derickhotel;
CREATE DATABASE derickhotel;
USE derickhotel;

-- =========================================
-- USERS TABLE
-- =========================================

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','manager','receptionist','staff','customer') DEFAULT 'customer',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =========================================
-- ROOM TYPES TABLE
-- =========================================

CREATE TABLE room_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(50) NOT NULL,
    description TEXT,
    base_price DECIMAL(10,2) NOT NULL,
    max_people INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- ROOMS TABLE
-- =========================================

CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_number VARCHAR(20) UNIQUE NOT NULL,
    room_type_id INT NOT NULL,
    bed_type ENUM('single','double','triple','quad') NOT NULL,
    floor_number INT NOT NULL,
    status ENUM(
        'available',
        'occupied',
        'maintenance',
        'reserved',
        'cleaning'
    ) DEFAULT 'available',
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (room_type_id) REFERENCES room_types(id)
);

-- =========================================
-- CUSTOMERS TABLE
-- =========================================

CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    country VARCHAR(50),
    national_id VARCHAR(50),
    gender ENUM('male','female','other'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- BOOKINGS TABLE
-- =========================================

CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    room_id INT NOT NULL,

    check_in DATE NOT NULL,
    check_out DATE NOT NULL,

    adults INT DEFAULT 1,
    children INT DEFAULT 0,

    meal_plan ENUM(
        'room_only',
        'breakfast',
        'half_board',
        'full_board'
    ) DEFAULT 'room_only',

    total_days INT NOT NULL,

    booking_status ENUM(
        'pending',
        'confirmed',
        'checked_in',
        'checked_out',
        'cancelled'
    ) DEFAULT 'pending',

    special_request TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- =========================================
-- PAYMENTS TABLE
-- =========================================

CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,

    booking_id INT NOT NULL,

    room_amount DECIMAL(10,2) NOT NULL,
    service_amount DECIMAL(10,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,

    payment_method ENUM(
        'cash',
        'card',
        'mobile_money',
        'bank_transfer'
    ) NOT NULL,

    payment_status ENUM(
        'pending',
        'paid',
        'failed',
        'refunded'
    ) DEFAULT 'pending',

    transaction_code VARCHAR(100),
    paid_at TIMESTAMP NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

-- =========================================
-- SERVICES TABLE
-- =========================================

CREATE TABLE services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- BOOKING SERVICES TABLE
-- =========================================

CREATE TABLE booking_services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    service_id INT NOT NULL,
    quantity INT DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- =========================================
-- STAFF TABLE
-- =========================================

CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,

    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),

    position VARCHAR(50),
    salary DECIMAL(10,2),

    shift_type ENUM('day','night'),

    hire_date DATE,

    status ENUM('active','inactive') DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- EXPENSES TABLE
-- =========================================

CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,

    expense_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,

    category ENUM(
        'electricity',
        'water',
        'salary',
        'food',
        'maintenance',
        'other'
    ),

    expense_date DATE NOT NULL,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- CONTACT MESSAGES TABLE
-- =========================================

CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,

    full_name VARCHAR(100),
    email VARCHAR(100),
    subject VARCHAR(255),
    message TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- AUDIT LOGS TABLE
-- =========================================

CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,

    user_id INT,
    action_performed TEXT,
    ip_address VARCHAR(100),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =========================================
-- INSERT DEFAULT ROOM TYPES
-- =========================================

INSERT INTO room_types (
    type_name,
    description,
    base_price,
    max_people
)
VALUES
('Single Room','Single bed standard room',50,1),
('Deluxe Room','Luxury deluxe room',120,2),
('Superior Room','Superior comfort room',90,2),
('Guest House','Family guest house',200,4);

-- =========================================
-- INSERT SAMPLE ROOMS
-- =========================================

INSERT INTO rooms (
    room_number,
    room_type_id,
    bed_type,
    floor_number,
    status
)
VALUES
('101',1,'single',1,'available'),
('102',2,'double',1,'available'),
('201',3,'double',2,'occupied'),
('301',4,'quad',3,'maintenance');

-- =========================================
-- INSERT ADMIN USER
-- =========================================

INSERT INTO users (
    full_name,
    email,
    phone,
    password,
    role
)
VALUES
(
    'System Admin',
    'admin@derickhotel.com',
    '0788000000',
    '$2y$10$7sP0xkYhXQfM6T5nP3Yq4eD9dR7lL2zFJqX1uP3wQ9aBcDeFgHiJK',
    'admin'
);

-- =========================================
-- INSERT SAMPLE SERVICES
-- =========================================

INSERT INTO services (
    service_name,
    price,
    description
)
VALUES
('Laundry',15,'Clothes washing service'),
('Airport Pickup',30,'Transport from airport'),
('Breakfast',10,'Morning breakfast');

-- =========================================
-- FINISH
-- =========================================

-- Admin credential 
--username:admin@derickhotel.com
-- password:admin@123