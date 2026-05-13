<?php
/**
 * Database Setup & Initialization Script
 * Run this once to initialize the database with all required tables
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Derrick Hotel - Database Setup</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #1e3a8a;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }
        .status-box {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            line-height: 1.8;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        .success {
            color: #10b981;
        }
        .error {
            color: #ef4444;
        }
        .warning {
            color: #f59e0b;
        }
        .info {
            color: #3b82f6;
        }
        .success-message {
            background: #d1fae5;
            border: 2px solid #6ee7b7;
            color: #047857;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
        }
        .error-message {
            background: #fee2e2;
            border: 2px solid #fecaca;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏨 Derrick Hotel - Database Setup</h1>
        <p class="subtitle">Initializing your hotel management system...</p>

        <div class="status-box">
<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

$server = "localhost";
$username = "root";
$password = "";
$database_name = "derickhotel";

// Step 1: Connect to MySQL
echo '<span class="info">→ Connecting to MySQL...</span><br>';
$conn = mysqli_connect($server, $username, $password);

if (!$conn) {
    echo '<span class="error">✗ Connection failed: ' . mysqli_connect_error() . '</span>';
    die('</div></div></body></html>');
}
echo '<span class="success">✓ MySQL connected</span><br>';

// Step 2: Create database
echo '<span class="info">→ Creating database: ' . $database_name . '...</span><br>';
$create_db = "CREATE DATABASE IF NOT EXISTS $database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

if (!mysqli_query($conn, $create_db)) {
    echo '<span class="error">✗ Failed to create database: ' . mysqli_error($conn) . '</span>';
    die('</div></div></body></html>');
}
echo '<span class="success">✓ Database created</span><br>';

// Step 3: Select database
if (!mysqli_select_db($conn, $database_name)) {
    echo '<span class="error">✗ Failed to select database: ' . mysqli_error($conn) . '</span>';
    die('</div></div></body></html>');
}
echo '<span class="success">✓ Database selected</span><br>';

// Step 4: Create tables
echo '<span class="info">→ Creating tables...</span><br>';

$tables = [
    'users' => "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` VARCHAR(20) NOT NULL DEFAULT 'staff',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY `idx_username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'guest' => "CREATE TABLE IF NOT EXISTS `guest` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `country` VARCHAR(50),
        `idnumber` VARCHAR(50),
        `address` TEXT,
        `notes` TEXT,
        KEY `idx_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'room' => "CREATE TABLE IF NOT EXISTS `room` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `type` VARCHAR(50) NOT NULL,
        `bedding` VARCHAR(50),
        `floor` INT DEFAULT 1,
        `price` DECIMAL(10, 2) DEFAULT 0.00
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'roombook' => "CREATE TABLE IF NOT EXISTS `roombook` (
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
        KEY `idx_stat` (`stat`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'payment' => "CREATE TABLE IF NOT EXISTS `payment` (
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
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'staff' => "CREATE TABLE IF NOT EXISTS `staff` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `position` VARCHAR(50),
        `salary` DECIMAL(10, 2),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'housekeeping' => "CREATE TABLE IF NOT EXISTS `housekeeping` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `room_id` INT,
        `task_type` VARCHAR(50),
        `priority` VARCHAR(20),
        `status` VARCHAR(20),
        `assigned_to` INT,
        `scheduled_date` DATE,
        `notes` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'room_status' => "CREATE TABLE IF NOT EXISTS `room_status` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `room_id` INT,
        `status` VARCHAR(20) NOT NULL,
        `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'room_rates' => "CREATE TABLE IF NOT EXISTS `room_rates` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `room_type` VARCHAR(50) NOT NULL,
        `base_price` DECIMAL(10, 2),
        `season` VARCHAR(20),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

$table_count = 0;
foreach ($tables as $name => $sql) {
    if (mysqli_query($conn, $sql)) {
        echo '<span class="success">✓ Table `' . $name . '` created</span><br>';
        $table_count++;
    } else {
        echo '<span class="error">✗ Failed to create table `' . $name . '`: ' . mysqli_error($conn) . '</span><br>';
    }
}

// Step 5: Create admin user
echo '<span class="info">→ Creating admin user...</span><br>';

$admin_check = "SELECT * FROM users WHERE username = 'admin' LIMIT 1";
$result = mysqli_query($conn, $admin_check);

if (mysqli_num_rows($result) == 0) {
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_sql = "INSERT INTO users (username, password, role) VALUES ('admin', ?, 'admin')";
    $stmt = mysqli_prepare($conn, $admin_sql);
    mysqli_stmt_bind_param($stmt, "s", $admin_password);
    
    if (mysqli_stmt_execute($stmt)) {
        echo '<span class="success">✓ Admin user created</span><br>';
    } else {
        echo '<span class="error">✗ Failed to create admin user: ' . mysqli_stmt_error($stmt) . '</span><br>';
    }
    mysqli_stmt_close($stmt);
} else {
    echo '<span class="success">✓ Admin user already exists</span><br>';
}

// Step 6: Add sample rooms
echo '<span class="info">→ Adding sample data...</span><br>';

$room_check = "SELECT COUNT(*) as count FROM room";
$result = mysqli_fetch_assoc(mysqli_query($conn, $room_check));

if ($result['count'] == 0) {
    $rooms = [
        ['Superior Room', 'Double', 1, 150.00],
        ['Deluxe Room', 'Double', 2, 200.00],
        ['Guest House', 'Triple', 3, 250.00],
        ['Single Room', 'Single', 1, 100.00]
    ];
    
    $room_sql = "INSERT INTO room (type, bedding, floor, price) VALUES (?, ?, ?, ?)";
    
    foreach ($rooms as $room) {
        $stmt = mysqli_prepare($conn, $room_sql);
        mysqli_stmt_bind_param($stmt, "ssid", $room[0], $room[1], $room[2], $room[3]);
        if (mysqli_stmt_execute($stmt)) {
            echo '<span class="success">✓ Room added: ' . $room[0] . '</span><br>';
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo '<span class="warning">⊘ Rooms already exist</span><br>';
}

// Step 7: Add room rates
$rates_check = "SELECT COUNT(*) as count FROM room_rates";
$result = mysqli_fetch_assoc(mysqli_query($conn, $rates_check));

if ($result['count'] == 0) {
    $rates = [
        ['Superior Room', 150.00],
        ['Deluxe Room', 200.00],
        ['Guest House', 250.00],
        ['Single Room', 100.00]
    ];
    
    $rate_sql = "INSERT INTO room_rates (room_type, base_price, season) VALUES (?, ?, 'standard')";
    
    foreach ($rates as $rate) {
        $stmt = mysqli_prepare($conn, $rate_sql);
        mysqli_stmt_bind_param($stmt, "sd", $rate[0], $rate[1]);
        if (mysqli_stmt_execute($stmt)) {
            echo '<span class="success">✓ Rate added: ' . $rate[0] . '</span><br>';
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo '<span class="warning">⊘ Rates already exist</span><br>';
}

echo '<span class="success"><br>✓ All steps completed successfully!</span>';
mysqli_close($conn);
?>
        </div>

        <div class="success-message">
            <h2 style="margin: 0; color: #047857;">✓ Setup Complete!</h2>
            <p style="margin: 10px 0;">Your Derrick Hotel Management System is ready.</p>
            <p style="margin: 10px 0; font-size: 14px;"><strong>Login Credentials:</strong></p>
            <p style="margin: 5px 0; font-family: 'Courier New', monospace;">
                <strong>Username:</strong> admin<br>
                <strong>Password:</strong> admin123
            </p>
            <p style="margin-top: 15px;">
                <a href="admin/" style="background: #047857; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block;">
                    Login to Admin Panel →
                </a>
            </p>
        </div>
    </div>
</body>
</html>
        id INT PRIMARY KEY AUTO_INCREMENT,
        type VARCHAR(100) NOT NULL,
        bedding VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "staff" => "
    CREATE TABLE staff (
        id INT PRIMARY KEY AUTO_INCREMENT,
        full_name VARCHAR(100) NOT NULL,
        position VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "roombook" => "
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "payment" => "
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($tables as $table_name => $create_sql) {
    if (mysqli_query($conn, $create_sql)) {
        echo "✓ Table '$table_name' created<br>";
    } else {
        echo "❌ Failed to create table '$table_name': " . mysqli_error($conn) . "<br>";
    }
}

echo "<br>";

// Step 3: Insert sample data
echo "<p>Step 3: Inserting sample data...</p>";

// Insert rooms
$room_data = [
    ['Superior Room', 'Single'],
    ['Superior Room', 'Double'],
    ['Superior Room', 'Triple'],
    ['Deluxe Room', 'Single'],
    ['Deluxe Room', 'Double'],
    ['Guest House', 'Double'],
    ['Guest House', 'Quad'],
    ['Single Room', 'Single']
];

foreach ($room_data as $room) {
    $sql = "INSERT INTO room (type, bedding) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $room[0], $room[1]);
    if (mysqli_stmt_execute($stmt)) {
        echo "✓ Added room: {$room[0]} ({$room[1]})<br>";
    }
    mysqli_stmt_close($stmt);
}

echo "<br>";

// Insert staff
$staff_data = [
    ['Ahmed Hassan', 'Manager'],
    ['Fatima Ali', 'Cook'],
    ['Mohamed Ibrahim', 'Helper'],
    ['Zainab Ahmed', 'cleaner'],
    ['Karim Hassan', 'weighter'],
    ['Sarah Mohammed', 'Manager'],
    ['Layla Ibrahim', 'Cook']
];

foreach ($staff_data as $staff) {
    $sql = "INSERT INTO staff (full_name, position) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $staff[0], $staff[1]);
    if (mysqli_stmt_execute($stmt)) {
        echo "✓ Added staff: {$staff[0]} ({$staff[1]})<br>";
    }
    mysqli_stmt_close($stmt);
}

echo "<br>";

// Insert bookings
$booking_data = [
    ['John Smith', 'john@example.com', 'USA', '1234567890', 'Superior Room', 'Double', 1, 'Breakfast', '2026-05-15', '2026-05-20', 5, 'Confirm'],
    ['Maria Garcia', 'maria@example.com', 'Spain', '9876543210', 'Deluxe Room', 'Double', 2, 'Full Board', '2026-05-16', '2026-05-22', 6, 'Confirm'],
    ['Hassan Ali', 'hassan@example.com', 'Egypt', '5555555555', 'Guest House', 'Quad', 1, 'Half Board', '2026-05-18', '2026-05-25', 7, 'NotConfirm'],
    ['Linda Chen', 'linda@example.com', 'China', '6666666666', 'Single Room', 'Single', 1, 'Room only', '2026-05-20', '2026-05-23', 3, 'Confirm']
];

foreach ($booking_data as $booking) {
    $sql = "INSERT INTO roombook (Name, Email, Country, Phone, RoomType, Bed, NoofRoom, Meal, cin, cout, nodays, stat) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssissis", $booking[0], $booking[1], $booking[2], $booking[3], $booking[4], $booking[5], $booking[6], $booking[7], $booking[8], $booking[9], $booking[10], $booking[11]);
    if (mysqli_stmt_execute($stmt)) {
        echo "✓ Added booking: {$booking[0]}<br>";
    }
    mysqli_stmt_close($stmt);
}

echo "<br>";

// Insert payments
$payment_data = [
    ['John Smith', 'john@example.com', 'Superior Room', 'Double', 1, '2026-05-15', '2026-05-20', 5, 15000, 300, 'Breakfast', 600, 15900],
    ['Maria Garcia', 'maria@example.com', 'Deluxe Room', 'Double', 2, '2026-05-16', '2026-05-22', 6, 24000, 240, 'Full Board', 1920, 26160],
    ['Hassan Ali', 'hassan@example.com', 'Guest House', 'Quad', 1, '2026-05-18', '2026-05-25', 7, 10500, 420, 'Half Board', 2940, 13860]
];

foreach ($payment_data as $payment) {
    $sql = "INSERT INTO payment (Name, Email, RoomType, Bed, NoofRoom, cin, cout, noofdays, roomtotal, bedtotal, meal, mealtotal, finaltotal) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssiddddd", $payment[0], $payment[1], $payment[2], $payment[3], $payment[4], $payment[5], $payment[6], $payment[7], $payment[8], $payment[9], $payment[10], $payment[11], $payment[12]);
    if (mysqli_stmt_execute($stmt)) {
        echo "✓ Added payment for: {$payment[0]}<br>";
    }
    mysqli_stmt_close($stmt);
}

echo "<br>";

// Step 4: Verify data
echo "<p>Step 4: Verification...</p>";
$verify_queries = [
    "SELECT COUNT(*) AS count FROM room" => "Rooms",
    "SELECT COUNT(*) AS count FROM staff" => "Staff Members",
    "SELECT COUNT(*) AS count FROM roombook" => "Bookings",
    "SELECT COUNT(*) AS count FROM payment" => "Payments"
];

foreach ($verify_queries as $query => $label) {
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    echo "✓ Total $label: " . $row['count'] . "<br>";
}

echo "<br>";
echo "<h2 style='color: green;'>✓ Database Setup Complete!</h2>";
echo "<p>You can now:</p>";
echo "<ul>";
echo "<li>Visit the <strong>Admin Dashboard</strong> to see the data</li>";
echo "<li>Add new staff members through Staff page</li>";
echo "<li>Add new rooms through Room page</li>";
echo "<li>Create bookings through Room Booking page</li>";
echo "</ul>";

mysqli_close($conn);
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f5f5f5;
}
h1 {
    color: #333;
}
h2 {
    color: #4CAF50;
}
p {
    color: #666;
}
ul {
    color: #666;
}
hr {
    border: 1px solid #ddd;
}
</style>
