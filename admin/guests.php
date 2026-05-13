<?php
include '../config.php';
include 'layout_header.php';

// Pagination configuration
$records_per_page = 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Handle guest deletion
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Check if guest has any bookings
    $check_sql = "SELECT COUNT(*) as count FROM bookings WHERE customer_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $delete_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $booking_count = mysqli_fetch_assoc($check_result)['count'];
    mysqli_stmt_close($check_stmt);
    
    if ($booking_count > 0) {
        $error_msg = "Cannot delete this guest because they have existing bookings!";
    } else {
        $delete_sql = "DELETE FROM guest WHERE id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $delete_id);
        
        if (mysqli_stmt_execute($delete_stmt)) {
            header("Location: guests.php?msg=deleted&page=" . $current_page);
            exit;
        }
        mysqli_stmt_close($delete_stmt);
    }
}

// Handle edit guest
if (isset($_POST['edit_guest'])) {
    $edit_id = (int)$_POST['edit_id'];
    $name = trim($_POST['edit_name'] ?? '');
    $email = trim($_POST['edit_email'] ?? '');
    $phone = trim($_POST['edit_phone'] ?? '');
    $country = trim($_POST['edit_country'] ?? '');
    $national_id = trim($_POST['edit_national_id'] ?? '');
    $gender = trim($_POST['edit_gender'] ?? '');
    
    if (empty($name) || empty($email)) {
        $error_msg = "Name and Email are required!";
    } else {
        $sql = "UPDATE guest SET name = ?, email = ?, phone = ?, country = ?, national_id = ?, gender = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $name, $email, $phone, $country, $national_id, $gender, $edit_id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: guests.php?msg=updated");
            exit;
        } else {
            $error_msg = "Update failed: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// Add new guest
if (isset($_POST['add_guest'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $national_id = trim($_POST['national_id'] ?? '');
    $gender = trim($_POST['gender'] ?? 'other');

    if (empty($name) || empty($email)) {
        $error_msg = "Name and Email are required!";
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM guest WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error_msg = "Email already exists!";
        } else {
            $sql = "INSERT INTO guest (name, email, phone, country, national_id, gender) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $phone, $country, $national_id, $gender);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: guests.php?msg=added");
                exit;
            } else {
                $error_msg = "Failed to add guest: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

// Handle success/error messages
$success_msg = '';
$error_msg = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') {
        $success_msg = "Guest added successfully!";
    } elseif ($_GET['msg'] == 'deleted') {
        $success_msg = "Guest deleted successfully!";
    } elseif ($_GET['msg'] == 'updated') {
        $success_msg = "Guest updated successfully!";
    }
}

// Get total records for pagination
$total_sql = "SELECT COUNT(*) as total FROM guest";
$total_result = mysqli_query($conn, $total_sql);
$total_records = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get all guests with pagination
$sql = "SELECT * FROM guest ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $records_per_page, $offset);
mysqli_stmt_execute($stmt);
$guests_result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Management | Derick Hotel</title>
    <style>
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .alert {
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a67d8;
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
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th,
        .data-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .data-table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .pagination a {
            background: white;
            color: #667eea;
            border: 1px solid #ddd;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        
        .pagination .active {
            background: #667eea;
            color: white;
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
            border-radius: 10px;
            padding: 25px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .badge-male {
            background: #cce5ff;
            color: #004085;
        }
        
        .badge-female {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }
        
        .col-md-4 {
            flex: 1.2;
            min-width: 300px;
        }
        
        .col-md-8 {
            flex: 2;
            min-width: 300px;
        }
        
        .content-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .content-box-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .content-box-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="content-box">
    <div class="content-box-header">
        <div class="content-box-title">
            <i class="fas fa-users"></i> Guest Management
        </div>
        <div class="content-box-description">
            Manage hotel guests - add, edit, view, and delete guest records
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_records; ?></div>
            <div class="stat-label">Total Guests</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                $male_sql = "SELECT COUNT(*) as count FROM guest WHERE gender = 'male'";
                $male_result = mysqli_query($conn, $male_sql);
                echo mysqli_fetch_assoc($male_result)['count'];
                ?>
            </div>
            <div class="stat-label">Male Guests</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                $female_sql = "SELECT COUNT(*) as count FROM guest WHERE gender = 'female'";
                $female_result = mysqli_query($conn, $female_sql);
                echo mysqli_fetch_assoc($female_result)['count'];
                ?>
            </div>
            <div class="stat-label">Female Guests</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                $country_sql = "SELECT COUNT(DISTINCT country) as count FROM guest";
                $country_result = mysqli_query($conn, $country_sql);
                echo mysqli_fetch_assoc($country_result)['count'];
                ?>
            </div>
            <div class="stat-label">Countries</div>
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
        <!-- Add Guest Form -->
        <div class="col-md-4">
            <div class="content-box">
                <div class="content-box-header">
                    <h3 class="content-box-title">
                        <i class="fas fa-user-plus"></i> Add New Guest
                    </h3>
                </div>
                <form method="POST" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="name" required placeholder="Enter full name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span style="color: red;">*</span></label>
                        <input type="email" class="form-control" name="email" required placeholder="Enter email address">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" name="phone" placeholder="Enter phone number">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Country</label>
                        <input type="text" class="form-control" name="country" placeholder="Enter country">
                    </div>
                    <div class="form-group">
                        <label class="form-label">National ID</label>
                        <input type="text" class="form-control" name="national_id" placeholder="Enter national ID">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="other">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <button type="submit" name="add_guest" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-save"></i> Add Guest
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Guests List -->
        <div class="col-md-8">
            <div class="content-box">
                <div class="content-box-header">
                    <h3 class="content-box-title">
                        <i class="fas fa-list"></i> All Guests
                        <span style="font-size: 14px; color: #666; margin-left: 10px;">
                            Showing <?php echo min($offset + 1, $total_records); ?> - <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?>
                        </span>
                    </h3>
                </div>
                
                <?php if (mysqli_num_rows($guests_result) == 0): ?>
                    <div class="empty-state">
                        <i class="fas fa-users" style="font-size: 48px; opacity: 0.5;"></i>
                        <p>No guests found. Add your first guest using the form.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Country</th>
                                    <th>Gender</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $counter = $offset + 1;
                                while ($guest = mysqli_fetch_assoc($guests_result)): 
                                    $gender_badge = $guest['gender'] == 'male' ? 'badge-male' : ($guest['gender'] == 'female' ? 'badge-female' : '');
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        </td>
                                            <strong><?php echo htmlspecialchars($guest['name']); ?></strong>
                                            <?php if (!empty($guest['national_id'])): ?>
                                                <br><small style="color: #999;">ID: <?php echo htmlspecialchars($guest['national_id']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <td><?php echo htmlspecialchars($guest['email']); ?></div>
                                        <td><?php echo !empty($guest['phone']) ? htmlspecialchars($guest['phone']) : '-'; ?></div>
                                        <td><?php echo !empty($guest['country']) ? htmlspecialchars($guest['country']) : '-'; ?></div>
                                        <td>
                                            <?php if ($guest['gender'] != 'other' && !empty($guest['gender'])): ?>
                                                <span class="badge <?php echo $gender_badge; ?>">
                                                    <?php echo ucfirst($guest['gender']); ?>
                                                </span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </div>
                                        <td>
                                            <div class="action-buttons">
                                                <button onclick="openEditModal(<?php echo $guest['id']; ?>, '<?php echo addslashes(htmlspecialchars($guest['name'])); ?>', '<?php echo addslashes(htmlspecialchars($guest['email'])); ?>', '<?php echo addslashes(htmlspecialchars($guest['phone'] ?? '')); ?>', '<?php echo addslashes(htmlspecialchars($guest['country'] ?? '')); ?>', '<?php echo addslashes(htmlspecialchars($guest['national_id'] ?? '')); ?>', '<?php echo $guest['gender']; ?>')" 
                                                        class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a href="guests.php?delete_id=<?php echo $guest['id']; ?>&page=<?php echo $current_page; ?>" 
                                                   onclick="return confirm('⚠️ Are you sure you want to delete <?php echo addslashes(htmlspecialchars($guest['name'])); ?>?\n\nThis action cannot be undone!');">
                                                    <button class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </tbody>
                         </div>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($current_page > 1): ?>
                            <a href="?page=1"><i class="fas fa-angle-double-left"></i> First</a>
                            <a href="?page=<?php echo $current_page - 1; ?>"><i class="fas fa-angle-left"></i> Previous</a>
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
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <i class="fas fa-edit"></i> Edit Guest
        </div>
        <form method="POST">
            <input type="hidden" name="edit_id" id="edit_id">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="edit_name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="edit_email" id="edit_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" name="edit_phone" id="edit_phone" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Country</label>
                <input type="text" name="edit_country" id="edit_country" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">National ID</label>
                <input type="text" name="edit_national_id" id="edit_national_id" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Gender</label>
                <select name="edit_gender" id="edit_gender" class="form-control">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" onclick="closeEditModal()">Cancel</button>
                <button type="submit" name="edit_guest" class="btn btn-primary">Update Guest</button>
            </div>
        </form>
    </div>
</div>

<script>
function validateForm() {
    var name = document.querySelector('input[name="name"]').value.trim();
    var email = document.querySelector('input[name="email"]').value.trim();
    
    if (name === '') {
        alert('Please enter guest name.');
        return false;
    }
    
    if (email === '') {
        alert('Please enter email address.');
        return false;
    }
    
    return true;
}

function openEditModal(id, name, email, phone, country, national_id, gender) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone || '';
    document.getElementById('edit_country').value = country || '';
    document.getElementById('edit_national_id').value = national_id || '';
    document.getElementById('edit_gender').value = gender || 'other';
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