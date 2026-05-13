<?php
// Database setup and initialization script
// Run this script once to initialize the Derrick Hotel Management System database

// First, connect to MySQL without selecting a database
$server = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($server, $username, $password);

if (!$conn) {
    die("MySQL connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$database_name = "derickhotel";
$create_db = "CREATE DATABASE IF NOT EXISTS $database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

if (!mysqli_query($conn, $create_db)) {
    die("Error creating database: " . mysqli_error($conn));
}

// Select the database
if (!mysqli_select_db($conn, $database_name)) {
    die("Error selecting database: " . mysqli_error($conn));
}

echo "=== Derrick Hotel Management System - Database Setup ===\n\n";
echo "Database: $database_name\n";
echo "Connection: " . ($conn ? "✓ OK\n" : "✗ FAILED\n");

// SQL statements to create tables
$sql_statements = [
    // Users table for authentication
    "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` VARCHAR(20) NOT NULL DEFAULT 'staff',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY `idx_username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Guest table
    "CREATE TABLE IF NOT EXISTS `guest` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `country` VARCHAR(50),
        `idnumber` VARCHAR(50),
        `address` TEXT,
        `notes` TEXT,
        KEY `idx_email` (`email`),
        KEY `idx_phone` (`phone`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Room table
    "CREATE TABLE IF NOT EXISTS `room` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `type` VARCHAR(50) NOT NULL,
        `bedding` VARCHAR(50),
        `floor` INT DEFAULT 1,
        `price` DECIMAL(10, 2) DEFAULT 0.00
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Room booking table
    "CREATE TABLE IF NOT EXISTS `roombook` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `Name` VARCHAR(100),
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `address` TEXT,
        `RoomType` VARCHAR(50),
        `RoomNo` INT,
        `nodays` INT,
        `cin` DATE,
        `cout` DATE,
        `stat` VARCHAR(20),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY `idx_cin` (`cin`),
        KEY `idx_cout` (`cout`),
        KEY `idx_stat` (`stat`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Payment table
    "CREATE TABLE IF NOT EXISTS `payment` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `Name` VARCHAR(100),
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `RoomType` VARCHAR(50),
        `RoomNo` INT,
        `cin` DATE,
        `cout` DATE,
        `roomtotal` DECIMAL(10, 2),
        `mealtotal` DECIMAL(10, 2),
        `finaltotal` DECIMAL(10, 2),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY `idx_cin` (`cin`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Staff table
    "CREATE TABLE IF NOT EXISTS `staff` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `position` VARCHAR(50),
        `salary` DECIMAL(10, 2),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY `idx_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Housekeeping table
    "CREATE TABLE IF NOT EXISTS `housekeeping` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `room_id` INT,
        `task_type` VARCHAR(50),
        `priority` VARCHAR(20),
        `status` VARCHAR(20),
        `assigned_to` INT,
        `scheduled_date` DATE,
        `notes` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY `idx_room_id` (`room_id`),
        KEY `idx_status` (`status`),
        KEY `idx_priority` (`priority`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Room status table
    "CREATE TABLE IF NOT EXISTS `room_status` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `room_id` INT,
        `status` VARCHAR(20) NOT NULL,
        `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY `idx_room_id` (`room_id`),
        KEY `idx_status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Room rates table
    "CREATE TABLE IF NOT EXISTS `room_rates` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `room_type` VARCHAR(50) NOT NULL,
        `base_price` DECIMAL(10, 2),
        `season` VARCHAR(20),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY `idx_room_type` (`room_type`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

// Execute table creation
echo "\nCreating tables...\n";
$table_count = 0;
foreach ($sql_statements as $sql) {
    if (mysqli_query($conn, $sql)) {
        $table_count++;
        echo "✓ Table created successfully\n";
    } else {
        echo "✗ Error: " . mysqli_error($conn) . "\n";
    }
}
echo "\nTables created: $table_count/9\n";

// Check if admin user exists and create if not
echo "\nChecking admin user...\n";
$admin_check = "SELECT * FROM users WHERE username = 'admin' LIMIT 1";
$result = mysqli_query($conn, $admin_check);

if (!$result) {
    die("Error querying users table: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    // Create admin user if not exists
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_sql = "INSERT INTO users (username, password, role) VALUES ('admin', ?, 'admin')";
    $stmt = mysqli_prepare($conn, $admin_sql);
    mysqli_stmt_bind_param($stmt, "s", $admin_password);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "✓ Admin user created (Username: admin, Password: admin123)\n";
    } else {
        echo "✗ Error creating admin user: " . mysqli_stmt_error($stmt) . "\n";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "✓ Admin user already exists\n";
}

// Insert sample data if tables are empty
echo "\nInserting sample data...\n";

// Check if rooms exist and add them
$room_check = "SELECT COUNT(*) as count FROM room";
$room_result = mysqli_fetch_assoc(mysqli_query($conn, $room_check));

if ($room_result['count'] == 0) {
    $sample_rooms = [
        ["type" => "Superior Room", "bedding" => "Double", "floor" => 1, "price" => 150.00],
        ["type" => "Deluxe Room", "bedding" => "Double", "floor" => 2, "price" => 200.00],
        ["type" => "Guest House", "bedding" => "Triple", "floor" => 3, "price" => 250.00],
        ["type" => "Single Room", "bedding" => "Single", "floor" => 1, "price" => 100.00]
    ];
    
    $room_insert_sql = "INSERT INTO room (type, bedding, floor, price) VALUES (?, ?, ?, ?)";
    
    foreach ($sample_rooms as $room) {
        $stmt = mysqli_prepare($conn, $room_insert_sql);
        mysqli_stmt_bind_param($stmt, "ssid", $room['type'], $room['bedding'], $room['floor'], $room['price']);
        if (mysqli_stmt_execute($stmt)) {
            echo "✓ Room added: " . $room['type'] . "\n";
        }
        mysqli_stmt_close($stmt);
    }
}

// Check if room rates exist and add them
$rates_check = "SELECT COUNT(*) as count FROM room_rates";
$rates_result = mysqli_fetch_assoc(mysqli_query($conn, $rates_check));

if ($rates_result['count'] == 0) {
    $sample_rates = [
        ["type" => "Superior Room", "price" => 150.00],
        ["type" => "Deluxe Room", "price" => 200.00],
        ["type" => "Guest House", "price" => 250.00],
        ["type" => "Single Room", "price" => 100.00]
    ];
    
    $rate_insert_sql = "INSERT INTO room_rates (room_type, base_price, season) VALUES (?, ?, 'standard')";
    
    foreach ($sample_rates as $rate) {
        $stmt = mysqli_prepare($conn, $rate_insert_sql);
        mysqli_stmt_bind_param($stmt, "sd", $rate['type'], $rate['price']);
        if (mysqli_stmt_execute($stmt)) {
            echo "✓ Room rate added: " . $rate['type'] . "\n";
        }
        mysqli_stmt_close($stmt);
    }
}

echo "\n=== Database Setup Complete ===\n";
echo "\nYou can now access the admin panel:\n";
echo "URL: http://localhost/Hotel-Management-System-main/admin/\n";
echo "Username: admin\n";
echo "Password: admin123\n";

mysqli_close($conn);
?>
