<?php
    include '../config.php';
    include 'layout_header.php';

    // Add new room
    if (isset($_POST['add_room'])) {
        $type = trim($_POST['type'] ?? '');
        $bedding = trim($_POST['bedding'] ?? '');
        
        if (empty($type)) {
            echo "<script>Swal.fire({title: 'Error', text: 'Room type is required', icon: 'error'});</script>";
        } else {
            $sql = "INSERT INTO room (type, bedding) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $type, $bedding);
            
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>Swal.fire({title: 'Success', text: 'Room added successfully', icon: 'success'}).then(() => { location.href='rooms.php'; });</script>";
            }
            mysqli_stmt_close($stmt);
        }
    }

    $sql = "SELECT * FROM room ORDER BY type, id DESC";
    $rooms_result = mysqli_query($conn, $sql);
    $room_count = mysqli_num_rows($rooms_result);
?>

        <div class="row">
            <div class="col-md-4">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">Add New Room</h3>
                    </div>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Room Type *</label>
                            <select class="form-control" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Superior Room">Superior Room</option>
                                <option value="Deluxe Room">Deluxe Room</option>
                                <option value="Guest House">Guest House</option>
                                <option value="Single Room">Single Room</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bedding Type *</label>
                            <select class="form-control" name="bedding" required>
                                <option value="">Select Bedding</option>
                                <option value="Single">Single</option>
                                <option value="Double">Double</option>
                                <option value="Triple">Triple</option>
                                <option value="Quad">Quad</option>
                            </select>
                        </div>
                        <button type="submit" name="add_room" class="btn btn-primary" style="width: 100%;">Add Room</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="content-box">
                    <div class="content-box-header">
                        <h3 class="content-box-title">All Rooms (<?php echo $room_count; ?>)</h3>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Room ID</th>
                                <th>Type</th>
                                <th>Bedding</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($room_count > 0) {
                                while ($room = mysqli_fetch_assoc($rooms_result)) {
                                    echo "
                                    <tr>
                                        <td><strong>#{$room['id']}</strong></td>
                                        <td>{$room['type']}</td>
                                        <td>{$room['bedding']}</td>
                                        <td><span class='badge badge-success'>Available</span></td>
                                        <td>
                                            <a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a>
                                            <a href='#' onclick='confirmDelete({$room['id']}, \"room\")' class='btn btn-sm btn-danger' style='padding: 5px 10px; font-size: 12px;'>Delete</a>
                                        </td>
                                    </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align: center;'>No rooms found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

<?php include 'layout_footer.php'; ?>
