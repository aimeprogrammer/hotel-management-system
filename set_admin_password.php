<?php
require_once __DIR__ . '/config.php';

// WARNING: This script changes the admin password in the database.
// After setting it, delete this file for safety.

$adminEmail = 'admin@derickhotel.com';
$newPasswordPlain = 'admin@123';

if (php_sapi_name() !== 'cli') {
    // minimal hardening: require explicit confirmation query param
    if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
        echo "<h3>Refusing to run without confirmation.</h3>\n";
        echo "<p>Open: <code>?confirm=yes</code> to apply.</p>\n";
        exit;
    }
}

$hash = password_hash($newPasswordPlain, PASSWORD_BCRYPT);

$stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
if (!$stmt) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}
$stmt->bind_param('ss', $hash, $adminEmail);
$ok = $stmt->execute();

if (!$ok) {
    die('Update failed: ' . htmlspecialchars($stmt->error));
}

$affected = $stmt->affected_rows;

header('Content-Type: text/html; charset=utf-8');

echo '<h2>Admin password updated</h2>';
echo '<p>Admin email: <code>' . htmlspecialchars($adminEmail) . '</code></p>';
echo '<p>New plaintext password: <code>' . htmlspecialchars($newPasswordPlain) . '</code></p>';
echo '<p>Affected rows: ' . (int)$affected . '</p>';
echo '<p>Delete <code>set_admin_password.php</code> after verifying login.</p>';

