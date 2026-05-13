<?php
// System Verification Script
// Run this to verify your Derrick Hotel Management System is properly configured

include 'config.php';

echo "=== Derrick Hotel Management System - System Verification ===\n\n";

$checks = [];

// 1. Database Connection
echo "1. Database Connection... ";
if ($conn) {
    echo "✓ OK\n";
    $checks[] = true;
} else {
    echo "✗ FAILED\n";
    $checks[] = false;
}

// 2. Check database
if ($conn) {
    echo "2. Database Selection... ";
    if (mysqli_select_db($conn, 'Hotel-Management-System')) {
        echo "✓ OK\n";
        $checks[] = true;
    } else {
        echo "✗ FAILED\n";
        $checks[] = false;
    }
}

// 3. Check tables
$required_tables = ['users', 'room', 'roombook', 'payment', 'guest', 'staff', 'housekeeping'];
echo "3. Database Tables:\n";

foreach ($required_tables as $table) {
    echo "   - $table... ";
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "✓ OK\n";
        $checks[] = true;
    } else {
        echo "✗ MISSING\n";
        $checks[] = false;
    }
}

// 4. Check admin user
echo "4. Admin User Account... ";
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='admin'");
$row = mysqli_fetch_assoc($result);
if ($row['count'] > 0) {
    echo "✓ OK\n";
    $checks[] = true;
} else {
    echo "✗ NO ADMIN FOUND\n";
    $checks[] = false;
}

// 5. Check sample data
echo "5. Sample Data:\n";
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM room");
$rooms = mysqli_fetch_assoc($result)['count'];
echo "   - Rooms: $rooms... ";
echo ($rooms > 0 ? "✓ OK\n" : "✗ EMPTY\n");

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM room_rates");
$rates = mysqli_fetch_assoc($result)['count'];
echo "   - Room Rates: $rates... ";
echo ($rates > 0 ? "✓ OK\n" : "✗ EMPTY\n");

// 6. Check file structure
echo "6. Required Files:\n";
$files = [
    '../admin/login.php' => 'Login Page',
    '../admin/dashboard.php' => 'Dashboard',
    '../admin/layout_header.php' => 'Layout Header',
    '../admin/layout_footer.php' => 'Layout Footer',
    '../css/admin-dashboard.css' => 'Admin CSS',
    '../config.php' => 'Config File'
];

foreach ($files as $path => $name) {
    echo "   - $name... ";
    echo (file_exists(__DIR__ . '/' . $path) ? "✓ OK\n" : "✗ MISSING\n");
}

// Summary
echo "\n=== Summary ===\n";
$passed = array_filter($checks);
$total = count($checks);
$percentage = ($total > 0) ? round((count($passed) / $total) * 100, 2) : 0;

echo "Tests Passed: " . count($passed) . "/" . $total . " (" . $percentage . "%)\n";

if (count($passed) == $total) {
    echo "\n✓ All systems are operational!\n\n";
    echo "Next Steps:\n";
    echo "1. Open your browser\n";
    echo "2. Visit: http://localhost/Hotel-Management-System-main/admin/\n";
    echo "3. Login with credentials:\n";
    echo "   Username: admin\n";
    echo "   Password: admin123\n";
    echo "\n✓ System is ready to use!\n";
} else {
    echo "\n✗ Some checks failed. Please run setup_admin.php first.\n";
    echo "Visit: http://localhost/Hotel-Management-System-main/setup_admin.php\n";
}

mysqli_close($conn);
?>
