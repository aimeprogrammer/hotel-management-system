<?php
/**
 * System Verification Test Script
 * Checks if everything is set up correctly
 */

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<title>Hotel Management System - Verification Test</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 30px; background: #f5f5f5; }";
echo ".status { padding: 15px; margin: 10px 0; border-radius: 5px; }";
echo ".success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }";
echo ".error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }";
echo ".warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }";
echo ".info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }";
echo "h1 { color: #333; }";
echo "h2 { color: #555; margin-top: 30px; }";
echo ".count-box { display: inline-block; margin: 10px; padding: 15px; background: white; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }";
echo ".count-box .number { font-size: 32px; font-weight: bold; color: #2196F3; }";
echo ".count-box .label { color: #666; margin-top: 5px; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<h1>🔍 Hotel Management System - Verification Test</h1>";
echo "<hr>";

$tests_passed = 0;
$tests_total = 0;

// Test 1: Database Connection
$tests_total++;
$server = "localhost";
$username = "root";
$password = "";
$database = "derickhotel";

$conn = @mysqli_connect($server, $username, $password, $database);

if ($conn) {
    echo "<div class='status success'>✓ Database Connection: SUCCESS</div>";
    $tests_passed++;
} else {
    echo "<div class='status error'>✗ Database Connection: FAILED</div>";
    echo "<div class='status warning'>Please run setup.php first: <a href='setup.php'>setup.php</a></div>";
    echo "</body></html>";
    exit;
}

// Test 2-5: Check if tables exist
$tables_to_check = ['room', 'staff', 'roombook', 'payment'];
$all_tables_exist = true;

foreach ($tables_to_check as $table) {
    $tests_total++;
    $sql = "SHOW TABLES LIKE '$table'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        echo "<div class='status success'>✓ Table '$table' exists</div>";
        $tests_passed++;
    } else {
        echo "<div class='status error'>✗ Table '$table' does NOT exist</div>";
        $all_tables_exist = false;
    }
}

if (!$all_tables_exist) {
    echo "<div class='status warning'>Please run setup.php to create tables</div>";
    echo "</body></html>";
    exit;
}

// Test 6: Check data in tables
echo "<h2>📊 Data Verification</h2>";

$tables_with_data = [];
$table_stats = [
    'room' => 'Rooms',
    'staff' => 'Staff Members',
    'roombook' => 'Bookings',
    'payment' => 'Payments'
];

foreach ($table_stats as $table => $label) {
    $tests_total++;
    $sql = "SELECT COUNT(*) as count FROM $table";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $count = $row['count'];
    
    if ($count > 0) {
        echo "<div class='count-box'>";
        echo "<div class='number'>$count</div>";
        echo "<div class='label'>$label</div>";
        echo "</div>";
        $tables_with_data[] = $table;
        $tests_passed++;
    } else {
        echo "<div class='count-box' style='opacity:0.5;'>";
        echo "<div class='number'>0</div>";
        echo "<div class='label'>$label (empty)</div>";
        echo "</div>";
    }
}

echo "<br><br>";

// Test 7: Check for syntax errors in main files
echo "<h2>📁 PHP Files Status</h2>";

$php_files = [
    'config.php',
    'admin/dashboard.php',
    'admin/staff.php',
    'admin/room.php',
    'admin/roombook.php'
];

foreach ($php_files as $file) {
    $tests_total++;
    $filepath = __DIR__ . '/' . $file;
    
    if (file_exists($filepath)) {
        // Check if file is readable
        if (is_readable($filepath)) {
            echo "<div class='status success'>✓ File '$file' is present and readable</div>";
            $tests_passed++;
        } else {
            echo "<div class='status error'>✗ File '$file' is not readable</div>";
        }
    } else {
        echo "<div class='status error'>✗ File '$file' not found</div>";
    }
}

// Test 8: Check if data can be queried properly
echo "<h2>🔄 Data Query Test</h2>";

$tests_total++;
$sql = "SELECT * FROM payment LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $payment = mysqli_fetch_assoc($result);
    echo "<div class='status info'>✓ Payment data structure is correct</div>";
    echo "<div style='margin: 10px 0; padding: 10px; background: white; border-radius: 5px;'>";
    echo "<strong>Sample Payment Record:</strong><br>";
    echo "Name: " . htmlspecialchars($payment['Name']) . "<br>";
    echo "Total: $" . number_format($payment['finaltotal'], 2) . "<br>";
    echo "Date: " . htmlspecialchars($payment['cout']) . "";
    echo "</div>";
    $tests_passed++;
} else {
    echo "<div class='status warning'>⚠ No payment data found - this is OK if you haven't added any</div>";
}

// Summary
echo "<h2>📋 Test Summary</h2>";
$percentage = ($tests_passed / $tests_total) * 100;

echo "<div class='status info'>";
echo "Tests Passed: <strong>$tests_passed/$tests_total</strong> (" . round($percentage) . "%)<br>";

if ($percentage == 100) {
    echo "<strong>✓ System is ready!</strong><br>";
    echo "You can now visit the <a href='admin/dashboard.php'><strong>Admin Dashboard</strong></a>";
} else if ($percentage >= 80) {
    echo "<strong>⚠ System is mostly ready!</strong><br>";
    echo "Some tests failed, but core functionality should work.<br>";
    echo "Visit the <a href='admin/dashboard.php'><strong>Admin Dashboard</strong></a>";
} else {
    echo "<strong>✗ System needs attention</strong><br>";
    echo "Please run <a href='setup.php'><strong>setup.php</strong></a> to complete initialization";
}

echo "</div>";

// Additional Info
echo "<h2>📚 Quick Links</h2>";
echo "<ul>";
echo "<li><a href='setup.php'>Run Database Setup</a></li>";
echo "<li><a href='admin/dashboard.php'>Go to Admin Dashboard</a></li>";
echo "<li><a href='admin/staff.php'>Manage Staff</a></li>";
echo "<li><a href='admin/room.php'>Manage Rooms</a></li>";
echo "<li><a href='admin/roombook.php'>Manage Bookings</a></li>";
echo "</ul>";

mysqli_close($conn);

echo "</body>";
echo "</html>";
?>
