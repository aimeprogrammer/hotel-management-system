<?php
include '../config.php';
include 'layout_header.php';

// Pagination configuration
$records_per_page = 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Handle staff deletion
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $delete_sql = "DELETE FROM staff WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($delete_stmt, "i", $delete_id);
    
    if (mysqli_stmt_execute($delete_stmt)) {
        header("Location: staff.php?msg=deleted&page=" . $current_page);
        exit;
    }
    mysqli_stmt_close($delete_stmt);
}

// Handle success/error messages
$success_msg = '';
$error_msg = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') {
        $success_msg = "Staff member added successfully!";
    } elseif ($_GET['msg'] == 'deleted') {
        $success_msg = "Staff member deleted successfully!";
    } elseif ($_GET['msg'] == 'updated') {
        $success_msg = "Staff member updated successfully!";
    } elseif ($_GET['msg'] == 'error') {
        $error_msg = "An error occurred. Please try again.";
    }
}

// Process add staff form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addstaff'])) {
    $staffname = trim($_POST['staffname'] ?? '');
    $staffposition = trim($_POST['staffposition'] ?? '');
    
    // Validation
    if (empty($staffname)) {
        $error_msg = "Staff name is required.";
    } elseif (empty($staffposition)) {
        $error_msg = "Position is required.";
    } else {
        // Check if staff already exists
        $check_sql = "SELECT id FROM staff WHERE full_name = ? AND position = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "ss", $staffname, $staffposition);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error_msg = "This staff member already exists!";
        } else {
            // Insert new staff
            $sql = "INSERT INTO staff (full_name, position) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $staffname, $staffposition);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: staff.php?msg=added");
                exit;
            } else {
                $error_msg = "Insert failed: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

// Process edit staff form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editstaff'])) {
    $edit_id = (int)$_POST['edit_id'];
    $staffname = trim($_POST['edit_staffname'] ?? '');
    $staffposition = trim($_POST['edit_staffposition'] ?? '');
    
    if (empty($staffname) || empty($staffposition)) {
        $error_msg = "Both name and position are required.";
    } else {
        $sql = "UPDATE staff SET full_name = ?, position = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $staffname, $staffposition, $edit_id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: staff.php?msg=updated");
            exit;
        } else {
            $error_msg = "Update failed: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// Get total records for pagination
$total_sql = "SELECT COUNT(*) as total FROM staff";
$total_result = mysqli_query($conn, $total_sql);
$total_records = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch staff records with pagination
$sql = "SELECT id, full_name, position, created_at FROM staff ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $records_per_page, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management | Derick Hotel</title>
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
        
        .content-box {
            padding: 20px;
        }
        
        .content-box-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .content-box-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .content-box-description {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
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
        
        .form-card, .table-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-title, .table-title {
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
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
            margin-right: 5px;
        }
        
        .btn-edit:hover {
            background: #218838;
        }
        
        .w-100 {
            width: 100%;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead {
            background: #f8f9fa;
        }
        
        .data-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-manager { background: #667eea; color: white; }
        .badge-receptionist { background: #48bb78; color: white; }
        .badge-security { background: #4299e1; color: white; }
        .badge-cook { background: #ed8936; color: white; }
        .badge-waiter { background: #9f7aea; color: white; }
        .badge-cleaner { background: #fbbf24; color: #333; }
        .badge-default { background: #a0aec0; color: white; }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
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
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .modal-body {
            margin-bottom: 20px;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .row {
                flex-direction: column;
            }
            
            .content-box-title {
                font-size: 22px;
            }
            
            .pagination a, .pagination span {
                padding: 6px 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<div class="content-box">
    <div class="content-box-header">
        <div class="content-box-title">
            <i class="fa fa-users"></i> 👨‍💼 Staff Management
        </div>
        <div class="content-box-description">
            Manage your hotel staff members - add, edit, view, and delete staff records
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $total_records; ?></div>
            <div class="stat-label">Total Staff</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💼</div>
            <div class="stat-number">
                <?php 
                $position_sql = "SELECT COUNT(DISTINCT position) as count FROM staff";
                $position_result = mysqli_query($conn, $position_sql);
                $position_count = mysqli_fetch_assoc($position_result)['count'];
                echo $position_count;
                ?>
            </div>
            <div class="stat-label">Different Positions</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-number">
                <?php 
                $new_sql = "SELECT COUNT(*) as count FROM staff WHERE DATE(created_at) = CURDATE()";
                $new_result = mysqli_query($conn, $new_sql);
                $new_count = mysqli_fetch_assoc($new_result)['count'];
                echo $new_count;
                ?>
            </div>
            <div class="stat-label">Added Today</div>
        </div>
    </div>
    
    <!-- Messages -->
    <?php if ($success_msg): ?>
        <div class="alert alert-success">
            <i class="fa fa-check-circle"></i> <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error_msg): ?>
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i> <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Add Staff Form -->
        <div class="col-12 col-lg-4">
            <div class="form-card">
                <div class="form-title">
                    <i class="fa fa-user-plus"></i> Add New Staff
                </div>
                <form action="" method="POST" onsubmit="return validateAddForm()">
                    <div class="form-group">
                        <label class="form-label" for="staffname">
                            <i class="fa fa-user"></i> Full Name <span style="color: red;">*</span>
                        </label>
                        <input type="text" id="staffname" name="staffname" class="form-control" 
                               placeholder="Enter staff full name" required autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="staffposition">
                            <i class="fa fa-briefcase"></i> Position <span style="color: red;">*</span>
                        </label>
                        <select id="staffposition" name="staffposition" class="form-control" required>
                            <option value="" selected disabled>Select position</option>
                            <option value="Manager">👔 Manager</option>
                            <option value="Assistant Manager">👔 Assistant Manager</option>
                            <option value="Receptionist">📞 Receptionist</option>
                            <option value="Front Desk">💁 Front Desk</option>
                            <option value="Cook">🍳 Cook</option>
                            <option value="Chef">👨‍🍳 Chef</option>
                            <option value="Helper">🛠️ Helper</option>
                            <option value="Cleaner">🧹 Cleaner</option>
                            <option value="Housekeeping">🛏️ Housekeeping</option>
                            <option value="Waiter">🍽️ Waiter</option>
                            <option value="Bartender">🍸 Bartender</option>
                            <option value="Security">🔒 Security</option>
                            <option value="Driver">🚗 Driver</option>
                            <option value="Accountant">💰 Accountant</option>
                            <option value="Maintenance">🔧 Maintenance</option>
                            <option value="Laundry Attendant">🧺 Laundry Attendant</option>
                            <option value="Bellboy">🛎️ Bellboy</option>
                            <option value="Concierge">⭐ Concierge</option>
                            <option value="Event Coordinator">🎉 Event Coordinator</option>
                            <option value="Spa Attendant">💆 Spa Attendant</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100" name="addstaff">
                        <i class="fa fa-save"></i> Add Staff Member
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Staff List -->
        <div class="col-12 col-lg-8">
            <div class="table-card">
                <div class="table-title">
                    <i class="fa fa-list"></i> Staff Directory
                    <span style="font-size: 14px; color: #666; margin-left: 10px;">
                        Showing <?php echo min($offset + 1, $total_records); ?> - <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?>
                    </span>
                </div>
                
                <?php if (!$result || mysqli_num_rows($result) == 0): ?>
                    <div class="empty-state">
                        <i class="fa fa-users"></i>
                        <p>No staff members found.</p>
                        <p>Add your first staff member using the form on the left.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Position</th>
                                    <th>Joined Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $counter = $offset + 1;
                                while ($row = mysqli_fetch_assoc($result)): 
                                    $position_class = 'badge-default';
                                    $position_lower = strtolower($row['position']);
                                    
                                    if (strpos($position_lower, 'manager') !== false) $position_class = 'badge-manager';
                                    elseif (strpos($position_lower, 'receptionist') !== false) $position_class = 'badge-receptionist';
                                    elseif (strpos($position_lower, 'security') !== false) $position_class = 'badge-security';
                                    elseif (strpos($position_lower, 'cook') !== false || strpos($position_lower, 'chef') !== false) $position_class = 'badge-cook';
                                    elseif (strpos($position_lower, 'waiter') !== false || strpos($position_lower, 'bartender') !== false) $position_class = 'badge-waiter';
                                    elseif (strpos($position_lower, 'cleaner') !== false || strpos($position_lower, 'housekeeping') !== false) $position_class = 'badge-cleaner';
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $position_class; ?>">
                                                <?php echo htmlspecialchars($row['position'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            if (!empty($row['created_at'])) {
                                                echo date('M d, Y', strtotime($row['created_at']));
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo addslashes(htmlspecialchars($row['full_name'])); ?>', '<?php echo addslashes(htmlspecialchars($row['position'])); ?>')" 
                                                        class="btn btn-edit btn-sm">
                                                    <i class="fa fa-edit"></i> Edit
                                                </button>
                                                <a href="staff.php?delete_id=<?php echo $row['id']; ?>&page=<?php echo $current_page; ?>" 
                                                   onclick="return confirm('⚠️ Are you sure you want to delete <?php echo addslashes(htmlspecialchars($row['full_name'])); ?>?\n\nThis action cannot be undone!');">
                                                    <button class="btn btn-danger btn-sm" type="button">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($current_page > 1): ?>
                            <a href="?page=1"><i class="fa fa-angle-double-left"></i> First</a>
                            <a href="?page=<?php echo $current_page - 1; ?>"><i class="fa fa-angle-left"></i> Previous</a>
                        <?php else: ?>
                            <span class="disabled"><i class="fa fa-angle-double-left"></i> First</span>
                            <span class="disabled"><i class="fa fa-angle-left"></i> Previous</span>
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
                            <a href="?page=<?php echo $current_page + 1; ?>">Next <i class="fa fa-angle-right"></i></a>
                            <a href="?page=<?php echo $total_pages; ?>">Last <i class="fa fa-angle-double-right"></i></a>
                        <?php else: ?>
                            <span class="disabled">Next <i class="fa fa-angle-right"></i></span>
                            <span class="disabled">Last <i class="fa fa-angle-double-right"></i></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <i class="fa fa-edit"></i> Edit Staff Member
        </div>
        <form action="" method="POST">
            <div class="modal-body">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="edit_staffname" id="edit_staffname" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Position</label>
                    <select name="edit_staffposition" id="edit_staffposition" class="form-control" required>
                        <option value="Manager">Manager</option>
                        <option value="Assistant Manager">Assistant Manager</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Front Desk">Front Desk</option>
                        <option value="Cook">Cook</option>
                        <option value="Chef">Chef</option>
                        <option value="Helper">Helper</option>
                        <option value="Cleaner">Cleaner</option>
                        <option value="Housekeeping">Housekeeping</option>
                        <option value="Waiter">Waiter</option>
                        <option value="Bartender">Bartender</option>
                        <option value="Security">Security</option>
                        <option value="Driver">Driver</option>
                        <option value="Accountant">Accountant</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" onclick="closeEditModal()">Cancel</button>
                <button type="submit" name="editstaff" class="btn btn-primary">Update Staff</button>
            </div>
        </form>
    </div>
</div>

<script>
function validateAddForm() {
    var name = document.getElementById('staffname').value.trim();
    var position = document.getElementById('staffposition').value;
    
    if (name === '') {
        alert('Please enter staff name.');
        document.getElementById('staffname').focus();
        return false;
    }
    
    if (position === '') {
        alert('Please select a position.');
        document.getElementById('staffposition').focus();
        return false;
    }
    
    return confirm('Add this staff member?');
}

function openEditModal(id, name, position) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_staffname').value = name;
    document.getElementById('edit_staffposition').value = position;
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    var modal = document.getElementById('editModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

<?php include 'layout_footer.php'; ?>
</body>
</html>