<?php
session_start();
include '../config.php';
include 'layout_header.php';

// Pagination configuration
$records_per_page = 12;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Handle room deletion
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Check if room has any bookings
    $check_sql = "SELECT COUNT(*) as count FROM bookings WHERE room_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $delete_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $booking_count = mysqli_fetch_assoc($check_result)['count'];
    mysqli_stmt_close($check_stmt);
    
    if ($booking_count > 0) {
        $error_msg = "Cannot delete this room because it has existing bookings!";
    } else {
        $delete_sql = "DELETE FROM rooms WHERE id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $delete_id);
        
        if (mysqli_stmt_execute($delete_stmt)) {
            header("Location: room.php?msg=deleted&page=" . $current_page);
            exit;
        }
        mysqli_stmt_close($delete_stmt);
    }
}

// Handle success/error messages
$success_msg = '';
$error_msg = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') {
        $success_msg = "Room added successfully!";
    } elseif ($_GET['msg'] == 'deleted') {
        $success_msg = "Room deleted successfully!";
    } elseif ($_GET['msg'] == 'updated') {
        $success_msg = "Room updated successfully!";
    }
}

// Process add room form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addroom'])) {
    $room_number = trim($_POST['room_number'] ?? '');
    $typeofroom = trim($_POST['troom'] ?? '');
    $typeofbed = trim($_POST['bed'] ?? '');
    $floor_number = (int)($_POST['floor_number'] ?? 1);
    $price = (float)($_POST['price'] ?? 0);
    
    // Validation
    if (empty($room_number)) {
        $error_msg = "Room number is required.";
    } elseif (empty($typeofroom)) {
        $error_msg = "Room type is required.";
    } elseif (empty($typeofbed)) {
        $error_msg = "Bed type is required.";
    } else {
        // Check if room number already exists
        $check_sql = "SELECT id FROM rooms WHERE room_number = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $room_number);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error_msg = "Room number $room_number already exists!";
        } else {
            // Get room_type_id based on room type name
            $type_sql = "SELECT id FROM room_types WHERE type_name = ?";
            $type_stmt = mysqli_prepare($conn, $type_sql);
            mysqli_stmt_bind_param($type_stmt, "s", $typeofroom);
            mysqli_stmt_execute($type_stmt);
            $type_result = mysqli_stmt_get_result($type_stmt);
            $room_type = mysqli_fetch_assoc($type_result);
            
            $room_type_id = $room_type ? $room_type['id'] : 1;
            mysqli_stmt_close($type_stmt);
            
            // Insert new room
            $sql = "INSERT INTO rooms (room_number, room_type_id, bed_type, floor_number, status, description) VALUES (?, ?, ?, ?, 'available', ?)";
            $stmt = mysqli_prepare($conn, $sql);
            $description = ucfirst($typeofroom) . " room with " . strtolower($typeofbed) . " bed on floor $floor_number";
            mysqli_stmt_bind_param($stmt, "sisis", $room_number, $room_type_id, $typeofbed, $floor_number, $description);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: room.php?msg=added");
                exit;
            } else {
                $error_msg = "Insert failed: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

// Get total records for pagination
$total_sql = "SELECT COUNT(*) as total FROM rooms";
$total_result = mysqli_query($conn, $total_sql);
$total_records = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch rooms with pagination and join with room_types
$sql = "SELECT r.*, rt.type_name, rt.base_price, rt.max_people 
        FROM rooms r 
        LEFT JOIN room_types rt ON r.room_type_id = rt.id 
        ORDER BY r.id DESC 
        LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $records_per_page, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management | Derick Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
        }
        
        /* Stats Container */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Layout */
        .content-wrapper {
            padding: 20px;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .col-12 {
            flex: 1;
            min-width: 300px;
        }
        
        .col-lg-4 {
            flex: 1.2;
        }
        
        .col-lg-8 {
            flex: 2;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        select.form-control {
            cursor: pointer;
        }
        
        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .w-100 {
            width: 100%;
        }
        
        /* Rooms Grid */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .room-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            position: relative;
        }
        
        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .room-image {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        
        .room-image i {
            font-size: 60px;
        }
        
        .room-info {
            padding: 20px;
        }
        
        .room-number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .room-type {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .room-type-superior { background: #667eea; color: white; }
        .room-type-deluxe { background: #48bb78; color: white; }
        .room-type-guest { background: #ed8936; color: white; }
        .room-type-single { background: #4299e1; color: white; }
        .room-type-default { background: #a0aec0; color: white; }
        
        .room-details {
            margin-top: 15px;
            border-top: 1px solid #f0f0f0;
            padding-top: 15px;
        }
        
        .room-detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .room-detail-label {
            color: #666;
            font-weight: 500;
        }
        
        .room-detail-value {
            color: #333;
            font-weight: 600;
        }
        
        .room-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-available { background: #d4edda; color: #155724; }
        .status-occupied { background: #f8d7da; color: #721c24; }
        .status-maintenance { background: #fff3cd; color: #856404; }
        .status-reserved { background: #cce5ff; color: #004085; }
        .status-cleaning { background: #d1ecf1; color: #0c5460; }
        
        .room-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .pagination a, .pagination span {
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .pagination a {
            background: white;
            color: #667eea;
            border: 1px solid #e0e0e0;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination .active {
            background: #667eea;
            color: white;
            border: 1px solid #667eea;
        }
        
        .pagination .disabled {
            background: #f0f0f0;
            color: #999;
            cursor: not-allowed;
        }
        
        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .row {
                flex-direction: column;
            }
            
            .rooms-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="content-wrapper">
    <!-- Statistics Section -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">🏨</div>
            <div class="stat-number"><?php echo $total_records; ?></div>
            <div class="stat-label">Total Rooms</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🟢</div>
            <div class="stat-number">
                <?php 
                $available_sql = "SELECT COUNT(*) as count FROM rooms WHERE status = 'available'";
                $available_result = mysqli_query($conn, $available_sql);
                $available_count = mysqli_fetch_assoc($available_result)['count'];
                echo $available_count;
                ?>
            </div>
            <div class="stat-label">Available Rooms</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🔴</div>
            <div class="stat-number">
                <?php 
                $occupied_sql = "SELECT COUNT(*) as count FROM rooms WHERE status = 'occupied'";
                $occupied_result = mysqli_query($conn, $occupied_sql);
                $occupied_count = mysqli_fetch_assoc($occupied_result)['count'];
                echo $occupied_count;
                ?>
            </div>
            <div class="stat-label">Occupied Rooms</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-number">
                <?php 
                $price_sql = "SELECT SUM(base_price) as total FROM room_types";
                $price_result = mysqli_query($conn, $price_sql);
                $total_value = mysqli_fetch_assoc($price_result)['total'];
                echo '$' . number_format($total_value, 0);
                ?>
            </div>
            <div class="stat-label">Total Room Value</div>
        </div>
    </div>
    
    <!-- Messages -->
    <?php if ($success_msg): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error_msg): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Add Room Form -->
        <div class="col-12 col-lg-4">
            <div class="form-card">
                <div class="form-title">
                    <i class="fas fa-plus-circle"></i> Add New Room
                </div>
                <form action="" method="POST" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-hashtag"></i> Room Number <span style="color: red;">*</span>
                        </label>
                        <input type="text" name="room_number" class="form-control" 
                               placeholder="e.g., 101, 102, 201" required autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-bed"></i> Type of Room <span style="color: red;">*</span>
                        </label>
                        <select name="troom" class="form-control" required>
                            <option value="" selected disabled>Select room type</option>
                            <option value="Superior Room">🏨 Superior Room</option>
                            <option value="Deluxe Room">✨ Deluxe Room</option>
                            <option value="Guest House">🏠 Guest House</option>
                            <option value="Single Room">🛏️ Single Room</option>
                            <option value="Executive Suite">💼 Executive Suite</option>
                            <option value="Family Suite">👨‍👩‍👧‍👦 Family Suite</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-bed"></i> Type of Bed <span style="color: red;">*</span>
                        </label>
                        <select name="bed" class="form-control" required>
                            <option value="" selected disabled>Select bed type</option>
                            <option value="Single">Single Bed</option>
                            <option value="Double">Double Bed</option>
                            <option value="Triple">Triple Bed</option>
                            <option value="Quad">Quad Bed</option>
                            <option value="King">King Size Bed</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i> Floor Number
                        </label>
                        <input type="number" name="floor_number" class="form-control" 
                               placeholder="Floor number" value="1" min="1" max="10">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100" name="addroom">
                        <i class="fas fa-save"></i> Add Room
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Rooms List -->
        <div class="col-12 col-lg-8">
            <div class="form-card">
                <div class="form-title">
                    <i class="fas fa-hotel"></i> Rooms Directory
                    <span style="font-size: 14px; color: #666; margin-left: 10px;">
                        Showing <?php echo min($offset + 1, $total_records); ?> - <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?>
                    </span>
                </div>
                
                <?php if (!$result || mysqli_num_rows($result) == 0): ?>
                    <div class="empty-state">
                        <i class="fas fa-bed"></i>
                        <p>No rooms found.</p>
                        <p>Add your first room using the form on the left.</p>
                    </div>
                <?php else: ?>
                    <div class="rooms-grid">
                        <?php while ($room = mysqli_fetch_assoc($result)): 
                            $status_class = '';
                            $status_text = '';
                            switch($room['status']) {
                                case 'available':
                                    $status_class = 'status-available';
                                    $status_text = 'Available';
                                    break;
                                case 'occupied':
                                    $status_class = 'status-occupied';
                                    $status_text = 'Occupied';
                                    break;
                                case 'maintenance':
                                    $status_class = 'status-maintenance';
                                    $status_text = 'Maintenance';
                                    break;
                                case 'reserved':
                                    $status_class = 'status-reserved';
                                    $status_text = 'Reserved';
                                    break;
                                case 'cleaning':
                                    $status_class = 'status-cleaning';
                                    $status_text = 'Cleaning';
                                    break;
                                default:
                                    $status_class = 'status-available';
                                    $status_text = 'Available';
                            }
                            
                            $room_type_class = 'room-type-default';
                            $room_type_lower = strtolower($room['type_name'] ?? '');
                            if (strpos($room_type_lower, 'superior') !== false) $room_type_class = 'room-type-superior';
                            elseif (strpos($room_type_lower, 'deluxe') !== false) $room_type_class = 'room-type-deluxe';
                            elseif (strpos($room_type_lower, 'guest') !== false) $room_type_class = 'room-type-guest';
                            elseif (strpos($room_type_lower, 'single') !== false) $room_type_class = 'room-type-single';
                        ?>
                            <div class="room-card">
                                <div class="room-image">
                                    <i class="fas fa-bed"></i>
                                </div>
                                <div class="room-info">
                                    <div class="room-number">Room <?php echo htmlspecialchars($room['room_number']); ?></div>
                                    <span class="room-type <?php echo $room_type_class; ?>">
                                        <?php echo htmlspecialchars($room['type_name'] ?? 'Standard'); ?>
                                    </span>
                                    <span class="room-status <?php echo $status_class; ?>" style="margin-left: 10px;">
                                        <?php echo $status_text; ?>
                                    </span>
                                    
                                    <div class="room-details">
                                        <div class="room-detail-item">
                                            <span class="room-detail-label">Bed Type:</span>
                                            <span class="room-detail-value"><?php echo ucfirst($room['bed_type']); ?></span>
                                        </div>
                                        <div class="room-detail-item">
                                            <span class="room-detail-label">Floor:</span>
                                            <span class="room-detail-value">Floor <?php echo $room['floor_number']; ?></span>
                                        </div>
                                        <div class="room-detail-item">
                                            <span class="room-detail-label">Max People:</span>
                                            <span class="room-detail-value"><?php echo $room['max_people'] ?? 2; ?> persons</span>
                                        </div>
                                        <?php if (!empty($room['base_price'])): ?>
                                        <div class="room-detail-item">
                                            <span class="room-detail-label">Price/Night:</span>
                                            <span class="room-detail-value">$<?php echo number_format($room['base_price'], 2); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="room-actions">
                                        <a href="room.php?delete_id=<?php echo $room['id']; ?>&page=<?php echo $current_page; ?>" 
                                           onclick="return confirm('⚠️ Are you sure you want to delete Room <?php echo addslashes(htmlspecialchars($room['room_number'])); ?>?\n\nThis action cannot be undone!');">
                                            <button class="btn btn-danger btn-sm" type="button">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($current_page > 1): ?>
                            <a href="?page=1"><i class="fas fa-angle-double-left"></i> First</a>
                            <a href="?page=<?php echo $current_page - 1; ?>"><i class="fas fa-angle-left"></i> Previous</a>
                        <?php else: ?>
                            <span class="disabled"><i class="fas fa-angle-double-left"></i> First</span>
                            <span class="disabled"><i class="fas fa-angle-left"></i> Previous</span>
                        <?php endif; ?>
                        
                        <?php
                        $start_page = max(1, $current_page - 2);
                        $end_page = min($total_pages, $current_page + 2);
                        
                        for ($i = $start_page; $i <= $end_page; $i++):
                        ?>
                            <?php if ($i == $current_page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($current_page < $total_pages): ?>
                            <a href="?page=<?php echo $current_page + 1; ?>">Next <i class="fas fa-angle-right"></i></a>
                            <a href="?page=<?php echo $total_pages; ?>">Last <i class="fas fa-angle-double-right"></i></a>
                        <?php else: ?>
                            <span class="disabled">Next <i class="fas fa-angle-right"></i></span>
                            <span class="disabled">Last <i class="fas fa-angle-double-right"></i></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function validateForm() {
    var roomNumber = document.querySelector('input[name="room_number"]').value.trim();
    var roomType = document.querySelector('select[name="troom"]').value;
    var bedType = document.querySelector('select[name="bed"]').value;
    
    if (roomNumber === '') {
        alert('Please enter room number.');
        document.querySelector('input[name="room_number"]').focus();
        return false;
    }
    
    if (roomType === '') {
        alert('Please select room type.');
        document.querySelector('select[name="troom"]').focus();
        return false;
    }
    
    if (bedType === '') {
        alert('Please select bed type.');
        document.querySelector('select[name="bed"]').focus();
        return false;
    }
    
    return confirm('Add this room?');
}
</script>

<?php include 'layout_footer.php'; ?>
</body>
</html>