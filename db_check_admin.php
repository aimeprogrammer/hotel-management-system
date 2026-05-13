<?php
require_once __DIR__ . '/config.php';

$c = $conn; // mysqli connection from config.php
if (!$c) {
    echo 'No connection';
    exit;
}

$email = 'admin@derickhotel.com';
$sql = "SELECT id, full_name, email, role FROM users WHERE email = ?";
$stmt = $c->prepare($sql);
if (!$stmt) {
    echo 'Prepare failed: ' . $c->error;
    exit;
}
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if (!$res) {
    echo 'get_result failed';
    exit;
}

echo 'rows=' . $res->num_rows;
if ($row = $res->fetch_assoc()) {
    echo "\nrole=" . ($row['role'] ?? '');
    echo "\nfull_name=" . ($row['full_name'] ?? '');
}

