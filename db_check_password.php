<?php
require_once __DIR__ . '/config.php';

$c = $conn;
$email = 'admin@derickhotel.com';
$plain = 'admin123';

$stmt = $c->prepare('SELECT password, role FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
    echo 'rows=' . $res->num_rows;
    exit;
}
$row = $res->fetch_assoc();

$hash = $row['password'];
$role = $row['role'] ?? '';

$ok = password_verify($plain, $hash);

echo 'role=' . htmlspecialchars($role) . "\n";
echo 'verify=' . ($ok ? 'true' : 'false') . "\n";

