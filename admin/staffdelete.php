<?php

include '../config.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $roomdeletesql = "DELETE FROM staff WHERE id = ?";
    $stmt = mysqli_prepare($conn, $roomdeletesql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location:staff.php");

?>