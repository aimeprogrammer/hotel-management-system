-- =====================================================
-- DERRICK HOTEL MANAGEMENT SYSTEM - ENHANCED SCHEMA
-- =====================================================

ALTER TABLE IF EXISTS room MODIFY COLUMN type VARCHAR(100) NOT NULL;
ALTER TABLE IF EXISTS room MODIFY COLUMN bedding VARCHAR(100) NOT NULL;

-- Create Guest Table (if not exists)
CREATE TABLE IF NOT EXISTS guest (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    country VARCHAR(100),
    address VARCHAR(255),
    city VARCHAR(100),
    postal_code VARCHAR(20),
    id_number VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create Housekeeping Tasks Table
CREATE TABLE IF NOT EXISTS housekeeping (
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
    FOREIGN KEY (room_id) REFERENCES room(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create Users/Admin Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role VARCHAR(50) DEFAULT 'staff',
    status VARCHAR(20) DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create Room Status/Inventory Table
CREATE TABLE IF NOT EXISTS room_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT,
    status VARCHAR(50) DEFAULT 'available',
    reason VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES room(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create Room Rates Table
CREATE TABLE IF NOT EXISTS room_rates (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_type VARCHAR(100),
    standard_rate DECIMAL(10,2),
    weekend_rate DECIMAL(10,2),
    seasonal_rate DECIMAL(10,2),
    valid_from DATE,
    valid_to DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add indexes for performance
CREATE INDEX IF NOT EXISTS idx_guest_email ON guest(email);
CREATE INDEX IF NOT EXISTS idx_guest_phone ON guest(phone);
CREATE INDEX IF NOT EXISTS idx_housekeeping_status ON housekeeping(status);
CREATE INDEX IF NOT EXISTS idx_housekeeping_room ON housekeeping(room_id);
CREATE INDEX IF NOT EXISTS idx_room_status ON room_status(room_id);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);

-- Insert default admin user (password: admin123)
INSERT IGNORE INTO users (username, email, password, full_name, role) 
VALUES ('admin', 'admin@derrickhotel.com', SHA2('admin123', 256), 'System Administrator', 'admin');

-- Insert sample room rates
INSERT IGNORE INTO room_rates (room_type, standard_rate, weekend_rate, seasonal_rate, valid_from, valid_to)
VALUES 
('Superior Room', 3000, 3500, 4000, '2026-01-01', '2027-12-31'),
('Deluxe Room', 2000, 2400, 2800, '2026-01-01', '2027-12-31'),
('Guest House', 1500, 1800, 2200, '2026-01-01', '2027-12-31'),
('Single Room', 1000, 1200, 1500, '2026-01-01', '2027-12-31');
