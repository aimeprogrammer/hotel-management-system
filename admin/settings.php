<?php
    include '../config.php';
    include 'layout_header.php';

    // Get users
    $users_sql = "SELECT * FROM users WHERE role IN ('admin', 'staff', 'receptionist')";
    $users_result = mysqli_query($conn, $users_sql);
    $users_count = mysqli_num_rows($users_result);

    // Get hotel settings (from environment or create defaults)
    $hotel_settings = [
        'name' => 'Derrick Hotel',
        'address' => '123 Main Street, City, Country',
        'phone' => '+1-555-0100',
        'email' => 'info@derrickhotel.com',
        'currency' => 'USD',
        'timezone' => 'UTC'
    ];
?>

        <div class="row">
            <!-- Hotel Settings -->
            <div class="col-md-6">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Hotel Information</h3>
                    </div>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Hotel Name</label>
                            <input type="text" class="form-control" value="<?php echo $hotel_settings['name']; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <textarea class="form-control"><?php echo $hotel_settings['address']; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" value="<?php echo $hotel_settings['phone']; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?php echo $hotel_settings['email']; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Currency</label>
                            <select class="form-control">
                                <option selected>USD</option>
                                <option>EUR</option>
                                <option>GBP</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
                    </form>
                </div>
            </div>

            <!-- System Settings -->
            <div class="col-md-6">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">System Settings</h3>
                    </div>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Date Format</label>
                            <select class="form-control">
                                <option>MM/DD/YYYY</option>
                                <option>DD/MM/YYYY</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Timezone</label>
                            <select class="form-control">
                                <option>UTC</option>
                                <option>EST</option>
                                <option>CST</option>
                                <option>PST</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Notifications</label>
                            <select class="form-control">
                                <option>Enabled</option>
                                <option>Disabled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Backup Frequency</label>
                            <select class="form-control">
                                <option>Daily</option>
                                <option>Weekly</option>
                                <option>Monthly</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- User Management -->
        <div class="content-box mt-4">
            <div class="content-box-header">
                <h3 class="content-box-title">User Accounts (<?php echo $users_count; ?>)</h3>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($users_count > 0) {
                        mysqli_data_seek($users_result, 0);
                        while ($user = mysqli_fetch_assoc($users_result)) {
                            $role_badge = match($user['role']) {
                                'admin' => '<span class="badge badge-danger">Admin</span>',
                                'receptionist' => '<span class="badge badge-primary">Receptionist</span>',
                                default => '<span class="badge badge-success">Staff</span>'
                            };
                            
                            echo "
                            <tr>
                                <td><strong>{$user['username']}</strong></td>
                                <td>{$role_badge}</td>
                                <td>" . date('M d, Y', strtotime($user['created_at'])) . "</td>
                                <td><span class='badge badge-success'>Active</span></td>
                                <td>
                                    <a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a>
                                    <a href='#' class='btn btn-sm btn-danger' style='padding: 5px 10px; font-size: 12px;'>Delete</a>
                                </td>
                            </tr>
                            ";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center;'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Room Types Management -->
        <div class="content-box mt-4">
            <div class="content-box-header">
                <h3 class="content-box-title">Room Types & Pricing</h3>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Room Type</th>
                        <th>Base Price</th>
                        <th>Max Occupancy</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Superior Room</td>
                        <td>$150</td>
                        <td>2 Guests</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td><a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a></td>
                    </tr>
                    <tr>
                        <td>Deluxe Room</td>
                        <td>$200</td>
                        <td>2 Guests</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td><a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a></td>
                    </tr>
                    <tr>
                        <td>Guest House</td>
                        <td>$250</td>
                        <td>4 Guests</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td><a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a></td>
                    </tr>
                    <tr>
                        <td>Single Room</td>
                        <td>$100</td>
                        <td>1 Guest</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td><a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

<?php include 'layout_footer.php'; ?>
