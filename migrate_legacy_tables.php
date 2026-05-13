<?php
// Creates legacy tables expected by the existing admin PHP pages.
// This project currently uses a different schema from setup.php initialization.
// Run once from browser: migrate_legacy_tables.php?confirm=yes

require_once __DIR__ . '/config.php';

if (php_sapi_name() !== 'cli') {
  if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    echo '<h3>Refusing to run without confirmation.</h3><p>Open: <code>?confirm=yes</code></p>';
    exit;
  }
}

$tablesSql = [];

// Legacy roombook table expected by admin/* pages
$tablesSql[] = "
CREATE TABLE IF NOT EXISTS roombook (
  id INT PRIMARY KEY AUTO_INCREMENT,
  Name VARCHAR(255) NOT NULL,
  Email VARCHAR(255) NOT NULL,
  Country VARCHAR(100),
  Phone VARCHAR(50),
  RoomType VARCHAR(100),
  Bed VARCHAR(50),
  NoofRoom INT DEFAULT 1,
  Meal VARCHAR(100),
  cin DATE,
  cout DATE,
  stat VARCHAR(50) DEFAULT 'NotConfirm',
  nodays INT DEFAULT 0
);
";

// Legacy room table expected by admin pages
$tablesSql[] = "
CREATE TABLE IF NOT EXISTS room (
  id INT PRIMARY KEY AUTO_INCREMENT,
  number VARCHAR(50) UNIQUE,
  type VARCHAR(100),
  status VARCHAR(50),
  type_id INT,
  bed VARCHAR(50),
  floor INT
);
";

// Legacy staff/login table sometimes referenced
$tablesSql[] = "
CREATE TABLE IF NOT EXISTS emp_login (
  id INT PRIMARY KEY AUTO_INCREMENT,
  Emp_Email VARCHAR(255) UNIQUE,
  Emp_Password VARCHAR(255)
);
";

// Legacy payment table expected by admin pages
$tablesSql[] = "
CREATE TABLE IF NOT EXISTS payment (
  id INT PRIMARY KEY AUTO_INCREMENT,
  RoomType VARCHAR(100),
  RoomAmount DECIMAL(10,2) DEFAULT 0,
  ServiceAmount DECIMAL(10,2) DEFAULT 0,
  TaxAmount DECIMAL(10,2) DEFAULT 0,
  finaltotal DECIMAL(10,2) DEFAULT 0,
  cout DATE,
  booking_id INT DEFAULT NULL
);
";

$ran = 0;
$errors = [];

foreach ($tablesSql as $sql) {
  if ($conn->query($sql) === true) {
    $ran++;
  } else {
    $errors[] = $conn->error;
  }
}

header('Content-Type: text/html; charset=utf-8');

echo '<h2>Legacy tables migration completed</h2>';
echo '<p>Statements executed: ' . (int)$ran . '</p>';
if ($errors) {
  echo '<pre style="color:red">Errors:\n' . htmlspecialchars(implode("\n", $errors)) . '</pre>';
}

echo '<p>Now reload <code>admin/dashboard.php</code>.</p>';


