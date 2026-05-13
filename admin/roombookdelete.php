<?php

include '../config.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $deletesql = "DELETE FROM roombook WHERE id = ?";
    $stmt = mysqli_prepare($conn, $deletesql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location:roombook.php");

?>