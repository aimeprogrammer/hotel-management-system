<?php
    include '../config.php';
    include 'layout_header.php';

    // Get date range
    $end_date = $_GET['end_date'] ?? date('Y-m-d');
    $start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));

    // Revenue Report
    $revenue_sql = "SELECT DATE(cin) as date, SUM(finaltotal) as daily_revenue, COUNT(*) as bookings
                    FROM payment 
                    WHERE cin BETWEEN '$start_date' AND '$end_date'
                    GROUP BY DATE(cin)
                    ORDER BY date DESC";
    $revenue_result = mysqli_query($conn, $revenue_sql);

    // Occupancy Report
    // Legacy schema uses:
    // - roombook columns: id, Name, RoomType, Bed, NoofRoom, cin, cout, stat...
    // There is no rb.RoomNo column, so we count occupied rooms using rb.NoofRoom.
    $occupancy_sql = "SELECT 
        COUNT(DISTINCT rb.id) as total_bookings,
        AVG(DATEDIFF(rb.cout, rb.cin)) as avg_nights,
        (SELECT COUNT(*) FROM room) as total_rooms,
        COUNT(DISTINCT rb.NoofRoom) as occupied_rooms
        FROM roombook rb
        WHERE rb.cin BETWEEN '$start_date' AND '$end_date'";
    $occupancy = mysqli_fetch_assoc(mysqli_query($conn, $occupancy_sql));

    $occupancy_rate = $occupancy['total_rooms'] > 0 ? 
        round(($occupancy['occupied_rooms'] / $occupancy['total_rooms']) * 100, 2) : 0;
?>

        <!-- Report Filters -->
        <div class="content-box mb-4">
            <div class="content-box-header">
                <h3 class="content-box-title">Report Filters</h3>
            </div>
            <form method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
                <div>
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                </div>
                <div>
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon secondary"><i class="fas fa-percent"></i></div>
                    <div class="stat-value"><?php echo $occupancy_rate; ?>%</div>
                    <div class="stat-label">Occupancy Rate</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card success">
                    <div class="stat-icon success"><i class="fas fa-bed"></i></div>
                    <div class="stat-value"><?php echo $occupancy['occupied_rooms']; ?>/<?php echo $occupancy['total_rooms']; ?></div>
                    <div class="stat-label">Rooms Occupied</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card primary">
                    <div class="stat-icon primary"><i class="fas fa-book"></i></div>
                    <div class="stat-value"><?php echo $occupancy['total_bookings']; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <div class="stat-icon warning"><i class="fas fa-moon"></i></div>
                    <div class="stat-value"><?php echo number_format($occupancy['avg_nights'] ?? 0, 1); ?></div>
                    <div class="stat-label">Avg Stay (nights)</div>
                </div>
            </div>
        </div>

        <!-- Daily Revenue Chart -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Daily Revenue</h3>
                    </div>
                    <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Revenue Table -->
        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Revenue Details</h3>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Bookings</th>
                        <th>Daily Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($revenue_result)) {
                        echo "
                        <tr>
                            <td>" . date('M d, Y', strtotime($row['date'])) . "</td>
                            <td>{$row['bookings']}</td>
                            <td><strong>\$" . number_format($row['daily_revenue'], 2) . "</strong></td>
                        </tr>
                        ";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        // Revenue Chart Data
        var revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
                datasets: [{
                    label: 'Daily Revenue',
                    data: [1200, 1900, 1500, 2100, 1800, 1600, 1700],
                    backgroundColor: '#3b82f6',
                    borderColor: '#1e3a8a',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>

<?php include 'layout_footer.php'; ?>
