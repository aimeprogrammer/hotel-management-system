<?php

include '../config.php';

$id = intval($_GET['id'] ?? 0); // Convert to integer to prevent SQL injection

if ($id <= 0) {
    header("Location:roombook.php");
    exit;
}

// Use prepared statement for SELECT
$sql = "SELECT * FROM roombook WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$re = mysqli_stmt_get_result($stmt);

$Name = $Email = $Country = $Phone = $RoomType = $Bed = $NoofRoom = $Meal = $cin = $cout = $noofday = $stat = '';

while($row = mysqli_fetch_array($re))
{
	$Name = $row['Name'];
    $Email = $row['Email'];
    $Country = $row['Country'];
    $Phone = $row['Phone'];
    $RoomType = $row['RoomType'];
    $Bed = $row['Bed'];
    $NoofRoom = $row['NoofRoom'];
    $Meal = $row['Meal'];
    $cin = $row['cin'];
    $cout = $row['cout'];
    $noofday = $row['nodays'];
    $stat = $row['stat'];
}

mysqli_stmt_close($stmt);

if($stat == "NotConfirm")
{
    $st = "Confirm";

    // Use prepared statement for UPDATE
    $sql = "UPDATE roombook SET stat = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $st, $id);
    $result = mysqli_stmt_execute($stmt);

    if($result){

        $type_of_room = 0;      
        if($RoomType=="Superior Room")
        {
            $type_of_room = 3000;
        }
        else if($RoomType=="Deluxe Room")
        {
            $type_of_room = 2000;
        }
        else if($RoomType=="Guest House")
        {
            $type_of_room = 1500;
        }
        else if($RoomType=="Single Room")
        {
            $type_of_room = 1000;
        }
        
        
        if($Bed=="Single")
        {
            $type_of_bed = $type_of_room * 1/100;
        }
        else if($Bed=="Double")
        {
            $type_of_bed = $type_of_room * 2/100;
        }
        else if($Bed=="Triple")
        {
            $type_of_bed = $type_of_room * 3/100;
        }
        else if($Bed=="Quad")
        {
            $type_of_bed = $type_of_room * 4/100;
        }
        else if($Bed=="None")
        {
            $type_of_bed = $type_of_room * 0/100;
        }

        if($Meal=="Room only")
        {
            $type_of_meal=$type_of_bed * 0;
        }
        else if($Meal=="Breakfast")
        {
            $type_of_meal=$type_of_bed * 2;
        }
        else if($Meal=="Half Board")
        {
            $type_of_meal=$type_of_bed * 3;
        }
        else if($Meal=="Full Board")
        {
            $type_of_meal=$type_of_bed * 4;
        }
                                                            
        $ttot = $type_of_room *  $noofday * $NoofRoom;
        $mepr = $type_of_meal *  $noofday;
        $btot = $type_of_bed * $noofday;

        $fintot = $ttot + $mepr + $btot;

        // Use prepared statement for INSERT
        $psql = "INSERT INTO payment(id, Name, Email, RoomType, Bed, NoofRoom, cin, cout, noofdays, roomtotal, bedtotal, meal, mealtotal, finaltotal) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $pstmt = mysqli_prepare($conn, $psql);
        mysqli_stmt_bind_param($pstmt, "issssssssidddi", $id, $Name, $Email, $RoomType, $Bed, $NoofRoom, $cin, $cout, $noofday, $ttot, $btot, $Meal, $mepr, $fintot);
        
        if (mysqli_stmt_execute($pstmt)) {
            mysqli_stmt_close($pstmt);
            mysqli_stmt_close($stmt);
            header("Location:roombook.php");
            exit;
        } else {
            echo "<script>alert('Payment insert failed: " . addslashes(mysqli_error($conn)) . "');</script>";
        }
        mysqli_stmt_close($pstmt);
    } else {
        echo "<script>alert('Failed to confirm room booking');</script>";
    }
    
    mysqli_stmt_close($stmt);
}


?>