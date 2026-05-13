<?php

include '../config.php';
session_start();

// page redirect
$usermail = "";
$usermail = $_SESSION['usermail'];

if ($usermail == true) {
    // authenticated - continue
} else {
    header("location: http://localhost/hotelmanage_system/index.php");
    exit();
}

// NOTE:
 // This project also contains full-page admin screens (dashboard.php, rooms.php, etc.)
 // The previous version of this file rendered those pages inside iframes, which caused
 // the dashboard UI (sidebar/topbar/layout) to appear twice.
 // Redirect users to the full-page dashboard instead.
header("location: dashboard.php");
exit();
