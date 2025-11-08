<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: Login_reg.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vaccine_registration");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_staff'])) {
        // Add new staff
        $name = trim($_POST['staff_name']);
        $role = trim($_POST['staff_role']);
        $email = trim($_POST['staff_email']);
        $phone = trim($_POST['staff_phone']);
        $shift = trim($_POST['staff_shift']);
        $status = trim($_POST['staff_status']);
        
        $stmt = $conn->prepare("INSERT INTO staff (name, role, email, phone, shift, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $role, $email, $phone, $shift, $status);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Staff member added successfully!";
        } else {
            $_SESSION['error'] = "Error adding staff member: " . $conn->error;
        }
        header("Location: staff.php");
        exit();
    }
    
    if (isset($_POST['delete_staff'])) {
        // Delete staff
        $staff_id = $_POST['staff_id'];
        $stmt = $conn->prepare("DELETE FROM staff WHERE id = ?");
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        header("Location: staff.php");
        exit();
    }
}

// Get all staff members
$staff_data = [];
$result = $conn->query("SELECT * FROM staff ORDER BY id DESC");
if ($result) {
    $staff_data = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management - VaccineTrack</title>
    <link rel="stylesheet" href="center.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Staff specific styles */
        .staff-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .staff-table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .staff-table {
            width: 100%;
            border-collapse: collapse;
        }

        .staff-table th, .staff-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .staff-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .status-leave {
            background: #fff3cd;
            color: #856404;
        }

        .shift-scheduling {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .shift-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 15px;
        }

        .shift-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .shift-card h4 {
            margin-bottom: 10px;
            color: #333;
        }

        .shift-time {
            color: #666;
            margin-bottom: 15px;
        }

        .assigned-staff {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .staff-count {
            color: #666;
            font-size: 14px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .phone {
            color: #666;
            font-size: 12px;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            color: #333;
        }

        .close {
            color: #aaa;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #333;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Alert messages */
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <nav class="mobile-nav">
            <div class="mobile-logo">
                <i class="fas fa-clinic-medical"></i>
                <span>Staff Management</span>
            </div>
            <button class="hamburger-menu" onclick="toggleMobileSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="mobile-sidebar-overlay" id="mobileOverlay" onclick="closeMobileSidebar()"></div>

    <!-- Mobile Sidebar -->
    <aside class="mobile-sidebar" id="mobileSidebar">
        <div class="mobile-sidebar-header">
            <div class="logo">
                <i class="fas fa-clinic-medical"></i>
                <span>VaccineTrack</span>
            </div>
            <button class="close-sidebar" onclick="closeMobileSidebar()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <ul class="mobile-sidebar-menu">
            <li class="mobile-menu-item">
                <a href="center.php" class="mobile-menu-link" onclick="closeMobileSidebar()">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Overview</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="stock.php" class="mobile-menu-link" onclick="closeMobileSidebar()">
                    <i class="fas fa-vial"></i>
                    <span>Stock Management</span>
                </a>
            </li>
            <li class="mobile-menu-item active">
                <a href="staff.php" class="mobile-menu-link" onclick="closeMobileSidebar()">
                    <i class="fas fa-users"></i>
                    <span>Staff Management</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="center.php#capacity-planning" class="mobile-menu-link" onclick="closeMobileSidebar()">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Capacity Planning</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="center.php#analytics" class="mobile-menu-link" onclick="closeMobileSidebar()">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="admin_logout.php" class="mobile-menu-link" onclick="closeMobileSidebar();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Desktop Header -->
    <header class="dashboard-header">
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-clinic-medical"></i>
                <a href="center.php" style="color: inherit; text-decoration: none;">
                    <span>Center Dashboard</span>
                </a>
            </div>
            <div class="header-controls">
                <div class="user-info">
                    <i class="fas fa-user-md"></i>
                    <span>Welcome, <?php echo $_SESSION['admin_fullname']; ?></span>
                </div>
                <a href="admin_logout.php" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Dashboard -->
    <div class="dashboard-container">
        <!-- Desktop Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="center.php" class="menu-link">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Overview</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="stock.php" class="menu-link">
                        <i class="fas fa-vial"></i>
                        <span>Stock Management</span>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="staff.php" class="menu-link">
                        <i class="fas fa-users"></i>
                        <span>Staff Management</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="center.php#capacity-planning" class="menu-link">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Capacity Planning</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="center.php#analytics" class="menu-link">
                        <i class="fas fa-chart-bar"></i>
                        <span>Analytics</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Staff Management Section -->
            <section id="staff-management" class="content-section active">
                <div class="section-header">
                    <h1>Staff Management</h1>
                    <p>Manage your vaccination center staff</p>
                </div>

                <!-- Alert Messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="staff-controls">
                    <button class="btn btn-primary" onclick="openAddStaffModal()">
                        <i class="fas fa-user-plus"></i> Add Staff Member
                    </button>
                    <div class="filter-controls">
                        <select id="staffFilter" onchange="filterStaff()">
                            <option value="all">All Staff</option>
                            <option value="active">Active Only</option>
                            <option value="on-leave">On Leave</option>
                        </select>
                    </div>
                </div>

                <div class="staff-table-container">
                    <table class="staff-table">
                        <thead>
                            <tr>
                                <th>Staff ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Contact</th>
                                <th>Shift</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="staffTableBody">
                            <?php if (!empty($staff_data)): ?>
                                <?php foreach($staff_data as $staff): ?>
                                <tr>
                                    <td>STF<?php echo str_pad($staff['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($staff['name']); ?></td>
                                    <td><?php echo ucfirst($staff['role']); ?></td>
                                    <td>
                                        <div><?php echo htmlspecialchars($staff['email']); ?></div>
                                        <div class="phone"><?php echo htmlspecialchars($staff['phone']); ?></div>
                                    </td>
                                    <td><?php echo ucfirst($staff['shift']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $staff['status']; ?>">
                                            <?php echo ucfirst(str_replace('-', ' ', $staff['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                       
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this staff member?')">
                                            <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                            <input type="hidden" name="delete_staff">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #666;">No staff members found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Shift Scheduling -->
                <div class="shift-scheduling">
                    <h3>Shift Schedule</h3>
                    <div class="shift-grid">
                        <div class="shift-card">
                            <h4>Morning Shift</h4>
                            <div class="shift-time">08:00 - 16:00</div>
                            <div class="assigned-staff">
                                <span class="staff-count">
                                    <?php 
                                        $morning_count = array_reduce($staff_data, function($count, $staff) {
                                            return $count + ($staff['shift'] === 'morning' && $staff['status'] === 'active' ? 1 : 0);
                                        }, 0);
                                        echo $morning_count . ' staff assigned';
                                    ?>
                                </span>
                                <button class="btn btn-sm btn-primary" onclick="manageShift('morning')">
                                    Manage
                                </button>
                            </div>
                        </div>
                        <div class="shift-card">
                            <h4>Evening Shift</h4>
                            <div class="shift-time">16:00 - 00:00</div>
                            <div class="assigned-staff">
                                <span class="staff-count">
                                    <?php 
                                        $evening_count = array_reduce($staff_data, function($count, $staff) {
                                            return $count + ($staff['shift'] === 'evening' && $staff['status'] === 'active' ? 1 : 0);
                                        }, 0);
                                        echo $evening_count . ' staff assigned';
                                    ?>
                                </span>
                                <button class="btn btn-sm btn-primary" onclick="manageShift('evening')">
                                    Manage
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Add Staff Modal -->
    <div id="addStaffModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Staff Member</h3>
                <span class="close" onclick="closeAddStaffModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="addStaffForm">
                    <div class="form-group">
                        <label for="staff_name">Full Name:</label>
                        <input type="text" id="staff_name" name="staff_name" placeholder="Enter full name" required>
                    </div>
                    <div class="form-group">
                        <label for="staff_role">Role:</label>
                        <select id="staff_role" name="staff_role" required>
                            <option value="">Select Role</option>
                            <option value="doctor">Doctor</option>
                            <option value="nurse">Nurse</option>
                            <option value="assistant">Assistant</option>
                            <option value="administrator">Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="staff_email">Email:</label>
                        <input type="email" id="staff_email" name="staff_email" placeholder="Enter email address" required>
                    </div>
                    <div class="form-group">
                        <label for="staff_phone">Phone:</label>
                        <input type="tel" id="staff_phone" name="staff_phone" placeholder="Enter phone number" required>
                    </div>
                    <div class="form-group">
                        <label for="staff_shift">Preferred Shift:</label>
                        <select id="staff_shift" name="staff_shift" required>
                            <option value="morning">Morning (08:00-16:00)</option>
                            <option value="evening">Evening (16:00-00:00)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="staff_status">Status:</label>
                        <select id="staff_status" name="staff_status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on-leave">On Leave</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeAddStaffModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary" name="add_staff">Add Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Mobile sidebar functions
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            sidebar.classList.toggle('active');
            overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
            
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            sidebar.classList.remove('active');
            overlay.style.display = 'none';
            document.body.style.overflow = '';
        }

        // Close sidebar when clicking on a link
        document.querySelectorAll('.mobile-menu-link').forEach(link => {
            link.addEventListener('click', closeMobileSidebar);
        });

        // Modal functions
        function openAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'block';
        }

        function closeAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'none';
            document.getElementById('addStaffForm').reset();
        }

        function editStaff(staffId) {
            alert('Edit functionality for staff ID: ' + staffId);
            // In a real application, you would open an edit modal with pre-filled data
        }

        function filterStaff() {
            const filterValue = document.getElementById('staffFilter').value;
            // Simple client-side filtering
            const rows = document.querySelectorAll('#staffTableBody tr');
            rows.forEach(row => {
                const status = row.querySelector('.status-badge').textContent.toLowerCase().replace(' ', '-');
                if (filterValue === 'all' || status === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function manageShift(shift) {
            alert('Managing ' + shift + ' shift');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('addStaffModal');
            if (event.target == modal) {
                closeAddStaffModal();
            }
        }

        // Close with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAddStaffModal();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Close mobile sidebar when clicking overlay
            document.getElementById('mobileOverlay').addEventListener('click', closeMobileSidebar);
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    closeMobileSidebar();
                }
            });
        });
    </script>
</body>
</html>