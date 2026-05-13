<?php
    include '../config.php';
    include 'layout_header.php';

    // Get housekeeping tasks
    $sql = "SELECT h.*, r.type, s.full_name as staff_name FROM housekeeping h 
            LEFT JOIN room r ON h.room_id = r.id 
            LEFT JOIN staff s ON h.assigned_to = s.id 
            ORDER BY h.priority DESC, h.scheduled_date ASC";
    $tasks_result = mysqli_query($conn, $sql);
    $task_count = mysqli_num_rows($tasks_result);

    // Get statistics
    $stats_sql = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status='in_progress' THEN 1 ELSE 0 END) as in_progress
        FROM housekeeping";
    $stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_sql));
?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <div class="stat-icon primary"><i class="fas fa-tasks"></i></div>
                    <div class="stat-value"><?php echo $stats['total']; ?></div>
                    <div class="stat-label">Total Tasks</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card success">
                    <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value"><?php echo $stats['completed']; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <div class="stat-icon warning"><i class="fas fa-spinner"></i></div>
                    <div class="stat-value"><?php echo $stats['in_progress']; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon secondary"><i class="fas fa-plus-circle"></i></div>
                    <button class="btn btn-primary" style="width: 100%; margin-top: 15px;" onclick="Swal.fire({title: 'Coming Soon', text: 'Add task feature'})">Add Task</button>
                </div>
            </div>
        </div>

        <!-- Tasks Table -->
        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Housekeeping Tasks</h3>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Task Type</th>
                        <th>Priority</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                        <th>Scheduled Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($task_count > 0) {
                        while ($task = mysqli_fetch_assoc($tasks_result)) {
                            $priority_badge = match($task['priority']) {
                                'high' => '<span class="badge badge-danger">High</span>',
                                'medium' => '<span class="badge badge-warning">Medium</span>',
                                default => '<span class="badge badge-primary">Normal</span>'
                            };
                            
                            $status_badge = match($task['status']) {
                                'completed' => '<span class="badge badge-success">Completed</span>',
                                'in_progress' => '<span class="badge badge-warning">In Progress</span>',
                                default => '<span class="badge badge-primary">Pending</span>'
                            };
                            
                            $staff_name = $task['staff_name'] ?? 'Unassigned';

                            echo "
                            <tr>
                                <td><strong>{$task['type']}</strong></td>
                                <td>" . ucfirst(str_replace('_', ' ', $task['task_type'])) . "</td>
                                <td>{$priority_badge}</td>
                                <td>{$staff_name}</td>
                                <td>{$status_badge}</td>
                                <td>" . date('M d, Y', strtotime($task['scheduled_date'])) . "</td>
                                <td>
                                    <a href='#' class='btn btn-sm btn-primary' style='padding: 5px 10px; font-size: 12px;'>Edit</a>
                                </td>
                            </tr>
                            ";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center;'>No tasks found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

<?php include 'layout_footer.php'; ?>
