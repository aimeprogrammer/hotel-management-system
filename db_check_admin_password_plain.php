<?php
require_once __DIR__ . '/config.php';

$email = 'admin@derickhotel.com';

$stmt = $conn->prepare('SELECT password, role FROM users WHERE email = ?');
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

$tests = ['admin123', 'admin@123'];

echo 'role=' . htmlspecialchars($role) . "\n";
foreach ($tests as $t) {
  $ok = password_verify($t, $hash);
  echo 'test=' . htmlspecialchars($t) . ' => ' . ($ok ? 'true' : 'false') . "\n";
}

