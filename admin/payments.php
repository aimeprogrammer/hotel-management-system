<?php
    include '../config.php';
    include 'layout_header.php';

    $sql = "SELECT * FROM payment ORDER BY id DESC LIMIT 100";
    $payments_result = mysqli_query($conn, $sql);
    $payment_count = mysqli_num_rows($payments_result);

    // Get statistics
    $stats_sql = "SELECT 
        COUNT(*) as total,
        SUM(finaltotal) as total_amount,
        AVG(finaltotal) as avg_amount
        FROM payment";
    $stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_sql));
?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon secondary"><i class="fas fa-dollar-sign"></i></div>
                    <div class="stat-value">$<?php echo number_format($stats['total_amount'], 0); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card primary">
                    <div class="stat-icon primary"><i class="fas fa-receipt"></i></div>
                    <div class="stat-value"><?php echo $stats['total']; ?></div>
                    <div class="stat-label">Total Payments</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card success">
                    <div class="stat-icon success"><i class="fas fa-chart-line"></i></div>
                    <div class="stat-value">$<?php echo number_format($stats['avg_amount'], 0); ?></div>
                    <div class="stat-label">Average Payment</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <div class="stat-icon warning"><i class="fas fa-download"></i></div>
                    <button class="btn btn-primary" style="width: 100%; margin-top: 15px;">Export CSV</button>
                </div>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Payment Records (<?php echo $payment_count; ?>)</h3>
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
                            <th>Room Total</th>
                            <th>Meal Total</th>
                            <th>Final Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($payment_count > 0) {
                            while ($payment = mysqli_fetch_assoc($payments_result)) {
                                echo "
                                <tr>
                                    <td><strong>#{$payment['id']}</strong></td>
                                    <td>{$payment['Name']}</td>
                                    <td>{$payment['RoomType']}</td>
                                    <td>" . date('M d', strtotime($payment['cin'])) . "</td>
                                    <td>" . date('M d', strtotime($payment['cout'])) . "</td>
                                    <td>\$" . number_format($payment['roomtotal'], 2) . "</td>
                                    <td>\$" . number_format($payment['mealtotal'], 2) . "</td>
                                    <td><strong>\$" . number_format($payment['finaltotal'], 2) . "</strong></td>
                                    <td>
                                        <a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Invoice</a>
                                    </td>
                                </tr>
                                ";
                            }
                        } else {
                            echo "<tr><td colspan='9' style='text-align: center;'>No payments found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

<?php include 'layout_footer.php'; ?>
