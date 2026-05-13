<?php
    include '../config.php';
    include 'layout_header.php';

    // Get statistics for dashboard
    $stats = [];

    // Total Rooms
    $sql = "SELECT COUNT(*) as count FROM room";
    $result = mysqli_query($conn, $sql);
    $stats['total_rooms'] = mysqli_fetch_assoc($result)['count'] ?? 0;

    // Available Rooms
    $sql = "SELECT COUNT(*) as count FROM roombook WHERE stat = 'NotConfirm'";
    $result = mysqli_query($conn, $sql);
    $stats['available_rooms'] = $stats['total_rooms'] - (mysqli_fetch_assoc($result)['count'] ?? 0);

    // Total Bookings
    $sql = "SELECT COUNT(*) as count FROM roombook";
    $result = mysqli_query($conn, $sql);
    $stats['total_bookings'] = mysqli_fetch_assoc($result)['count'] ?? 0;

    // Total Staff
    $sql = "SELECT COUNT(*) as count FROM staff";
    $result = mysqli_query($conn, $sql);
    $stats['total_staff'] = mysqli_fetch_assoc($result)['count'] ?? 0;

    // Total Revenue
    $sql = "SELECT COALESCE(SUM(finaltotal), 0) as total FROM payment";
    $result = mysqli_query($conn, $sql);
    $stats['total_revenue'] = mysqli_fetch_assoc($result)['total'] ?? 0;

    // Today's Check-ins
    $today = date('Y-m-d');
    $sql = "SELECT COUNT(*) as count FROM roombook WHERE cin = '$today'";
    $result = mysqli_query($conn, $sql);
    $stats['checkins_today'] = mysqli_fetch_assoc($result)['count'] ?? 0;

    // Today's Check-outs
    $sql = "SELECT COUNT(*) as count FROM roombook WHERE cout = '$today'";
    $result = mysqli_query($conn, $sql);
    $stats['checkouts_today'] = mysqli_fetch_assoc($result)['count'] ?? 0;

    // Occupancy Rate
    $booked = $stats['total_bookings'];
    $total = $stats['total_rooms'];
    $stats['occupancy_rate'] = $total > 0 ? round(($booked / $total) * 100, 1) : 0;

    // Get chart data for bookings by room type
    $room_types = ['Superior Room', 'Deluxe Room', 'Guest House', 'Single Room'];
    $room_counts = [];
    foreach ($room_types as $type) {
        $sql = "SELECT COUNT(*) as count FROM roombook WHERE RoomType = '$type'";
        $result = mysqli_query($conn, $sql);
        $room_counts[] = mysqli_fetch_assoc($result)['count'] ?? 0;
    }

    // Get recent bookings for table
    $sql = "SELECT * FROM roombook ORDER BY id DESC LIMIT 5";
    $recent_bookings = mysqli_query($conn, $sql);

    // Get revenue by date for chart
    $sql = "SELECT cout, SUM(finaltotal) as daily_revenue FROM payment GROUP BY cout ORDER BY cout DESC LIMIT 7";
    $revenue_result = mysqli_query($conn, $sql);
    $revenue_dates = [];
    $revenue_values = [];
    while ($row = mysqli_fetch_assoc($revenue_result)) {
        $revenue_dates[] = $row['cout'];
        $revenue_values[] = $row['daily_revenue'];
    }
?>

        <!-- KPI Cards -->
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card primary">
                    <div class="stat-icon primary">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_rooms']; ?></div>
                    <div class="stat-label">Total Rooms</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stat-card success">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['available_rooms']; ?></div>
                    <div class="stat-label">Available Rooms</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stat-card warning">
                    <div class="stat-icon warning">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_bookings']; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon secondary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-value">$<?php echo number_format($stats['total_revenue'], 0); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>
        </div>

        <!-- Secondary KPI Row -->
        <div class="row mt-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card primary">
                    <div class="stat-icon primary">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['checkins_today']; ?></div>
                    <div class="stat-label">Check-ins Today</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stat-card danger">
                    <div class="stat-icon warning">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['checkouts_today']; ?></div>
                    <div class="stat-label">Check-outs Today</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stat-card success">
                    <div class="stat-icon success">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['occupancy_rate']; ?>%</div>
                    <div class="stat-label">Occupancy Rate</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon secondary">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_staff']; ?></div>
                    <div class="stat-label">Total Staff</div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Bookings by Room Type</h3>
                    </div>
                    <canvas id="roomTypesChart" height="250"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Revenue Trend (Last 7 Days)</h3>
                    </div>
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Bookings Table -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Recent Bookings</h3>
                        <a href="bookings.php" class="btn btn-primary">View All</a>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Guest Name</th>
                                <th>Room Type</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (mysqli_num_rows($recent_bookings) > 0) {
                                while ($booking = mysqli_fetch_assoc($recent_bookings)) {
                                    $status = $booking['stat'] == 'Confirm' ? 
                                        '<span class="badge badge-success">Confirmed</span>' : 
                                        '<span class="badge badge-warning">Pending</span>';
                                    
                                    echo "
                                    <tr>
                                        <td><strong>{$booking['Name']}</strong></td>
                                        <td>{$booking['RoomType']}</td>
                                        <td>" . date('M d, Y', strtotime($booking['cin'])) . "</td>
                                        <td>" . date('M d, Y', strtotime($booking['cout'])) . "</td>
                                        <td>{$status}</td>
                                       <td><strong>\$" . ($booking['NoofRoom'] * 1000) . "</strong></td>

                                    </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align: center;'>No bookings found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Quick Actions</h3>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                        <a href="guests.php" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i class="fas fa-user-plus"></i> Add Guest
                        </a>
                        <a href="rooms.php" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i class="fas fa-plus-square"></i> Add Room
                        </a>
                        <a href="bookings.php" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i class="fas fa-calendar-plus"></i> New Booking
                        </a>
                        <a href="staff.php" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i class="fas fa-user-tie"></i> Add Staff
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- End main-content -->

    <!-- Charts Configuration -->
    <script>
        // Room Types Chart
        const roomTypesCtx = document.getElementById('roomTypesChart')?.getContext('2d');
        if (roomTypesCtx) {
            new Chart(roomTypesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Superior Room', 'Deluxe Room', 'Guest House', 'Single Room'],
                    datasets: [{
                        data: [<?php echo implode(',', $room_counts); ?>],
                        backgroundColor: [
                            '#1e3a8a',
                            '#3b82f6',
                            '#10b981',
                            '#f59e0b'
                        ],
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart')?.getContext('2d');
        if (revenueCtx) {
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: [<?php echo implode(',', array_map(function($d) { return "'" . date('M d', strtotime($d)) . "'"; }, $revenue_dates)); ?>],
                    datasets: [{
                        label: 'Revenue',
                        data: [<?php echo implode(',', $revenue_values); ?>],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#1e3a8a',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>

<?php include 'layout_footer.php'; ?>
