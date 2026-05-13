<?php
// Simple debug helper to show admin credentials.
// Access: http://localhost/Hotel-Management-System-main/show_admin_credentials.php
// NOTE: This page is for debugging; remove it after you have verified login.

$adminEmail = 'admin@derickhotel.com';
$adminPassword = 'admin@123';

// Fallback note: if login verification fails, the password hash in your DB
// may not match the plaintext shown in setup.php (e.g., DB was imported twice / overwritten).


// Load DB just to confirm connection and database name (optional)
require_once __DIR__ . '/config.php';

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Credentials (Debug)</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f6f6f6; margin:0; padding:40px;}
    .card{max-width:700px; margin:0 auto; background:#fff; padding:20px 24px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.08)}
    h1{margin:0 0 10px 0; font-size:22px}
    p{margin:8px 0; color:#333}
    code{display:block; background:#f0f0f0; padding:10px; border-radius:6px;}
    .warn{background:#fff3cd; border:1px solid #ffecb5; padding:12px; border-radius:8px; color:#856404; margin-top:14px}
  </style>
</head>
<body>
  <div class="card">
    <h1>Admin Credentials (Debug)</h1>
    <p>If login is hard, use the credentials below (from <code>setup.php</code> initialization).</p>

    <p><strong>Admin Email:</strong></p>
    <code><?php echo htmlspecialchars($adminEmail, ENT_QUOTES, 'UTF-8'); ?></code>

    <p><strong>Admin Password:</strong></p>
    <code><?php echo htmlspecialchars($adminPassword, ENT_QUOTES, 'UTF-8'); ?></code>

    <div class="warn">
      <strong>Important:</strong> This page is only for debugging. Delete this file after you successfully log in.
    </div>
  </div>
</body>
</html>

