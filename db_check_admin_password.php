<?php
require_once __DIR__ . '/config.php';

$email = 'admin@derickhotel.com';
$plain = 'admin@123';

$stmt = $conn->prepare('SELECT password FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
  echo 'rows=' . $res->num_rows;
  exit;
}

$row = $res->fetch_assoc();
$ok = password_verify($plain, $row['password']);

echo $ok ? 'verify=true' : 'verify=false';

