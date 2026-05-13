<?php
    include '../config.php';
    include 'layout_header.php';

    // Get all bookings with filters
    $filter_status = $_GET['status'] ?? 'all';
    
    $sql = "SELECT rb.*, p.finaltotal FROM roombook rb 
            LEFT JOIN payment p ON rb.id = p.id
            WHERE 1=1";
    
    if ($filter_status != 'all') {
        $sql .= " AND rb.stat = '$filter_status'";
    }
    
    $sql .= " ORDER BY rb.cin DESC LIMIT 100";
    $bookings_result = mysqli_query($conn, $sql);
    $booking_count = mysqli_num_rows($bookings_result);

    // Get statistics
    $stats_sql = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN stat='Confirm' THEN 1 ELSE 0 END) as confirmed,
        SUM(CASE WHEN stat='NotConfirm' THEN 1 ELSE 0 END) as pending
        FROM roombook";
    $stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_sql));
?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <div class="stat-icon primary"><i class="fas fa-bookmark"></i></div>
                    <div class="stat-value"><?php echo $stats['total']; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card success">
                    <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value"><?php echo $stats['confirmed']; ?></div>
                    <div class="stat-label">Confirmed</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
                    <div class="stat-value"><?php echo $stats['pending']; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon secondary"><i class="fas fa-calendar-plus"></i></div>
                    <a href="bookings.php" class="btn btn-primary" style="width: 100%; margin-top: 15px;">New Booking</a>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="content-box mb-4">
            <div class="content-box-header">
                <h3 class="content-box-title">Filter</h3>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="bookings.php?status=all" class="btn btn-primary" style="padding: 8px 15px;">All</a>
                <a href="bookings.php?status=Confirm" class="btn btn-primary" style="padding: 8px 15px;">Confirmed</a>
                <a href="bookings.php?status=NotConfirm" class="btn btn-primary" style="padding: 8px 15px;">Pending</a>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Bookings (<?php echo $booking_count; ?>)</h3>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Guest Name</th>
                            <th>Room Type</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Nights</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($booking_count > 0) {
                            while ($booking = mysqli_fetch_assoc($bookings_result)) {
                                $status = $booking['stat'] == 'Confirm' ? 
                                    '<span class="badge badge-success">Confirmed</span>' : 
                                    '<span class="badge badge-warning">Pending</span>';
                                
                                echo "
                                <tr>
                                    <td><strong>#{$booking['id']}</strong></td>
                                    <td>{$booking['Name']}</td>
                                    <td>{$booking['RoomType']}</td>
                                    <td>" . date('M d', strtotime($booking['cin'])) . "</td>
                                    <td>" . date('M d', strtotime($booking['cout'])) . "</td>
                                    <td><strong>{$booking['nodays']}</strong></td>
                                    <td>{$status}</td>
                                    <td>\$" . number_format($booking['finaltotal'] ?? 0, 2) . "</td>
                                    <td>
                                        <a href='roombookedit.php?id={$booking['id']}' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a>
                                        <a href='#' onclick='confirmDelete({$booking['id']}, \"booking\")' class='btn btn-sm btn-danger' style='padding: 5px 10px; font-size: 12px;'>Delete</a>
                                    </td>
                                </tr>
                                ";
                            }
                        } else {
                            echo "<tr><td colspan='9' style='text-align: center;'>No bookings found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

<?php include 'layout_footer.php'; ?>
