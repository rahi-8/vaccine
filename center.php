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

// Get admin details
$admin_id = $_SESSION['admin_id'];
$admin_stmt = $conn->prepare("SELECT fullname, center_name FROM admins WHERE id = ?");
$admin_stmt->bind_param("i", $admin_id);
$admin_stmt->execute();
$admin_result = $admin_stmt->get_result();
$admin_data = $admin_result->fetch_assoc();

// Get real-time statistics
$stats = [];

// Total users registered at this center
$users_result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($users_result) {
    $stats['total_users'] = $users_result->fetch_assoc()['count'];
} else {
    $stats['total_users'] = 0;
}

// Total vaccinations at this center
$vaccinations_result = $conn->query("SELECT COUNT(*) as count FROM vaccinations");
if ($vaccinations_result) {
    $stats['total_vaccinations'] = $vaccinations_result->fetch_assoc()['count'];
} else {
    $stats['total_vaccinations'] = 0;
}

// Today's vaccinations
$today_result = $conn->query("SELECT COUNT(*) as count FROM vaccinations WHERE DATE(registration_date) = CURDATE()");
if ($today_result) {
    $stats['today_vaccinations'] = $today_result->fetch_assoc()['count'];
} else {
    $stats['today_vaccinations'] = 0;
}

// Active staff count
$staff_result = $conn->query("SELECT COUNT(*) as count FROM staff WHERE status = 'active'");
if ($staff_result) {
    $stats['active_staff'] = $staff_result->fetch_assoc()['count'];
} else {
    $stats['active_staff'] = 0;
}

// Vaccine stock
$stock_result = $conn->query("SELECT SUM(quantity) as total_stock FROM vaccine_stock WHERE expiry_date > CURDATE()");
if ($stock_result) {
    $stats['vaccine_stock'] = $stock_result->fetch_assoc()['total_stock'] ?? 0;
} else {
    $stats['vaccine_stock'] = 0;
}

// Today's appointments
$appointments_result = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = CURDATE() AND status != 'cancelled'");
if ($appointments_result) {
    $stats['today_appointments'] = $appointments_result->fetch_assoc()['count'];
} else {
    $stats['today_appointments'] = 0;
}

// Completed appointments today
$completed_result = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = CURDATE() AND status = 'completed'");
if ($completed_result) {
    $stats['completed_appointments'] = $completed_result->fetch_assoc()['count'];
} else {
    $stats['completed_appointments'] = 0;
}

// Get recent vaccinations
$recent_vaccinations = [];
$recent_query = $conn->query("
    SELECT v.*, u.fullname, u.email, u.phone 
    FROM vaccinations v 
    LEFT JOIN users u ON v.user_id = u.id 
    ORDER BY v.registration_date DESC 
    LIMIT 5
");

if ($recent_query && $recent_query->num_rows > 0) {
    while($row = $recent_query->fetch_assoc()) {
        $recent_vaccinations[] = $row;
    }
}

// Get today's queue
$today_queue = [];
$queue_query = $conn->query("
    SELECT a.*, u.fullname, u.phone 
    FROM appointments a 
    LEFT JOIN users u ON a.user_id = u.id 
    WHERE DATE(a.appointment_date) = CURDATE() 
    ORDER BY a.appointment_time ASC 
    LIMIT 10
");

if ($queue_query && $queue_query->num_rows > 0) {
    while($row = $queue_query->fetch_assoc()) {
        $today_queue[] = $row;
    }
}

// Get center capacity
$capacity_result = $conn->query("SELECT daily_capacity FROM center_settings WHERE id = 1");
if ($capacity_result && $capacity_result->num_rows > 0) {
    $capacity_data = $capacity_result->fetch_assoc();
    $daily_capacity = $capacity_data['daily_capacity'];
} else {
    $daily_capacity = 100; // Default capacity
}

// Calculate available slots
$available_slots = $daily_capacity - $stats['today_appointments'];
$completion_rate = $stats['today_appointments'] > 0 ? 
    round(($stats['completed_appointments'] / $stats['today_appointments']) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination Center Dashboard - VaccineTrack</title>
    <link rel="stylesheet" href="center.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <nav class="mobile-nav">
            <div class="mobile-logo">
                <i class="fas fa-clinic-medical"></i>
                <span>Dashboard</span>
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
            <li class="mobile-menu-item active">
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
            <li class="mobile-menu-item">
                <a href="staff.php" class="mobile-menu-link" onclick="closeMobileSidebar()">
                    <i class="fas fa-users"></i>
                    <span>Staff Management</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="#capacity-planning" class="mobile-menu-link" onclick="showSection('capacity-planning'); closeMobileSidebar();">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Capacity Planning</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="#analytics" class="mobile-menu-link" onclick="showSection('analytics'); closeMobileSidebar();">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
            </li>
            <li class="mobile-menu-item">
                <a href="#" class="mobile-menu-link" onclick="logout(); closeMobileSidebar();">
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
                <span><?php echo htmlspecialchars($admin_data['center_name'] ?? 'Center Dashboard'); ?></span>
            </div>
            <div class="header-controls">
                <div class="user-info">
                    <i class="fas fa-user-md"></i>
                    <span><?php echo htmlspecialchars($admin_data['fullname'] ?? 'Center Admin'); ?></span>
                </div>
                <button class="btn btn-logout" onclick="logout()">
                    <!-- <i class="fas fa-sign-out-alt"></i> Logout -->
                    <a href="index.php" >Logout</a>
                </button>
            </div>
        </nav>
    </header>

    <!-- Main Dashboard -->
    <div class="dashboard-container">
        <!-- Desktop Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li class="menu-item active">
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
                <li class="menu-item">
                    <a href="staff.php" class="menu-link">
                        <i class="fas fa-users"></i>
                        <span>Staff Management</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#capacity-planning" class="menu-link" onclick="showSection('capacity-planning')">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Capacity Planning</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#analytics" class="menu-link" onclick="showSection('analytics')">
                        <i class="fas fa-chart-bar"></i>
                        <span>Analytics</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Overview Section -->
            <section id="overview" class="content-section active">
                <div class="section-header">
                    <h1>Center Overview</h1>
                    <p>Welcome to <?php echo htmlspecialchars($admin_data['center_name'] ?? 'your center'); ?> management dashboard</p>
                </div>

                <!-- Stats Cards with Real Data -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon vaccine">
                            <i class="fas fa-syringe"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Vaccinations</h3>
                            <span class="stat-number"><?php echo $stats['total_vaccinations']; ?></span>
                            <span class="stat-change positive">+<?php echo $stats['today_vaccinations']; ?> today</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon staff">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Active Staff</h3>
                            <span class="stat-number"><?php echo $stats['active_staff']; ?></span>
                            <span class="stat-change">Managing operations</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon appointment">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Today's Appointments</h3>
                            <span class="stat-number"><?php echo $stats['today_appointments']; ?></span>
                            <span class="stat-change"><?php echo $stats['completed_appointments']; ?> completed</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stock">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Vaccine Stock</h3>
                            <span class="stat-number"><?php echo $stats['vaccine_stock']; ?></span>
                            <span class="stat-change <?php echo $stats['vaccine_stock'] < 50 ? 'negative' : 'positive'; ?>">
                                <?php echo $stats['vaccine_stock'] < 50 ? 'Low stock' : 'Adequate'; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Recent Vaccinations Table -->
                <div class="recent-activities">
                    <h3>Recent Vaccinations</h3>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Vaccine Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_vaccinations)): ?>
                                    <?php foreach ($recent_vaccinations as $vaccination): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($vaccination['fullname']); ?></td>
                                            <td><?php echo htmlspecialchars($vaccination['vaccine_type'] ?? 'N/A'); ?></td>
                                            <td><?php echo date('M j, Y', strtotime($vaccination['registration_date'])); ?></td>
                                            <td>
                                                <span class="status-badge completed">Completed</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center;">No recent vaccinations found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h2>Quick Actions</h2>
                    <div class="actions-grid">
                        <a href="stock.php" class="action-btn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Manage Stock</span>
                        </a>
                        <a href="staff.php" class="action-btn">
                            <i class="fas fa-user-plus"></i>
                            <span>Manage Staff</span>
                        </a>
                        <button class="action-btn" onclick="showSection('capacity-planning')">
                            <i class="fas fa-edit"></i>
                            <span>Update Capacity</span>
                        </button>
                        <button class="action-btn" onclick="generateReport()">
                            <i class="fas fa-file-export"></i>
                            <span>Generate Report</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Capacity Planning Section -->
            <section id="capacity-planning" class="content-section">
                <div class="section-header">
                    <h1>Capacity Planning</h1>
                    <p>Manage daily appointments and capacity</p>
                </div>

                <div class="capacity-controls">
                    <div class="capacity-setting">
                        <label for="dailyCapacity">Daily Capacity:</label>
                        <input type="number" id="dailyCapacity" value="<?php echo $daily_capacity; ?>" min="1" max="500">
                        <button class="btn btn-primary" onclick="updateDailyCapacity()">
                            Update Capacity
                        </button>
                    </div>
                    <div class="current-stats">
                        <div class="stat-item">
                            <span class="stat-value" id="todayAppointments"><?php echo $stats['today_appointments']; ?></span>
                            <span class="stat-label">Today's Appointments</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value" id="availableSlots"><?php echo $available_slots; ?></span>
                            <span class="stat-label">Available Slots</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value" id="completionRate"><?php echo $completion_rate; ?>%</span>
                            <span class="stat-label">Completion Rate</span>
                        </div>
                    </div>
                </div>

                <!-- Weekly Schedule -->
                <div class="weekly-schedule">
                    <h3>Weekly Appointment Schedule</h3>
                    <div class="schedule-grid" id="scheduleGrid">
                        <!-- Schedule will be populated dynamically -->
                    </div>
                </div>

                <!-- Queue Management -->
                <div class="queue-management">
                    <h3>Today's Queue</h3>
                    <div class="queue-list">
                        <?php if (!empty($today_queue)): ?>
                            <?php foreach ($today_queue as $index => $appointment): ?>
                                <div class="queue-item">
                                    <span class="queue-number"><?php echo str_pad($index + 1, 3, '0', STR_PAD_LEFT); ?></span>
                                    <span class="patient-name"><?php echo htmlspecialchars($appointment['fullname']); ?></span>
                                    <span class="queue-time"><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></span>
                                    <span class="queue-status <?php echo $appointment['status']; ?>">
                                        <?php echo ucfirst($appointment['status']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-queue">No appointments scheduled for today</div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Analytics Section -->
            <section id="analytics" class="content-section">
                <div class="section-header">
                    <h1>Analytics & Reports</h1>
                    <p>Comprehensive analytics for your center</p>
                </div>

                <div class="analytics-grid">
                    <div class="analytics-card">
                        <h3>Vaccination Trends</h3>
                        <div class="chart-container">
                            <canvas id="vaccinationTrendChart"></canvas>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <h3>Appointment Statistics</h3>
                        <div class="chart-container">
                            <canvas id="appointmentStatsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Real Data Summary -->
                <div class="data-summary">
                    <h3>Center Performance Summary</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Total Registered Users</span>
                            <span class="summary-value"><?php echo $stats['total_users']; ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Total Vaccinations</span>
                            <span class="summary-value"><?php echo $stats['total_vaccinations']; ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Today's Performance</span>
                            <span class="summary-value"><?php echo $completion_rate; ?>%</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Active Staff</span>
                            <span class="summary-value"><?php echo $stats['active_staff']; ?></span>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Generate Report Modal -->
    <div id="generateReportModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3>Generate Report</h3>
                <span class="close" onclick="closeGenerateReportModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="generateReportForm" action="generate_report.php" method="POST">
                    <div class="form-group">
                        <label for="reportType">Report Type:</label>
                        <select id="reportType" name="report_type" required onchange="toggleReportOptions()">
                            <option value="">Select Report Type</option>
                            <option value="stock">Stock Report</option>
                            <option value="staff">Staff Report</option>
                            <option value="appointments">Appointments Report</option>
                            <option value="performance">Performance Analytics</option>
                            <option value="comprehensive">Comprehensive Report</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reportPeriod">Report Period:</label>
                        <select id="reportPeriod" name="report_period" required onchange="toggleReportOptions()">
                            <option value="today">Today</option>
                            <option value="week" selected>This Week</option>
                            <option value="month">This Month</option>
                            <option value="quarter">This Quarter</option>
                            <option value="year">This Year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>

                    <div id="customDateRange" class="form-group" style="display: none;">
                        <div class="date-range">
                            <div class="form-group">
                                <label for="startDate">Start Date:</label>
                                <input type="date" id="startDate" name="start_date">
                            </div>
                            <div class="form-group">
                                <label for="endDate">End Date:</label>
                                <input type="date" id="endDate" name="end_date">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reportFormat">Format:</label>
                        <select id="reportFormat" name="report_format" required>
                            <option value="pdf">PDF Document</option>
                            <option value="excel">Excel Spreadsheet</option>
                            <option value="csv">CSV File</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeGenerateReportModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download"></i> Generate Report
                        </button>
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

        // Dashboard functionality
        function showSection(sectionId) {
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            document.getElementById(sectionId).classList.add('active');
            
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });
            
            const activeLink = document.querySelector(`.menu-link[href="#${sectionId}"]`);
            if (activeLink) {
                activeLink.parentElement.classList.add('active');
            }
            
            history.pushState(null, null, `#${sectionId}`);
            closeMobileSidebar();
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // Update daily capacity via AJAX
        function updateDailyCapacity() {
            const capacity = document.getElementById('dailyCapacity').value;
            
            fetch('update_capacity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `capacity=${capacity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Daily capacity updated successfully!');
                    location.reload();
                } else {
                    alert('Error updating capacity: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating capacity');
            });
        }

        // Initialize weekly schedule with real data
        function initializeWeeklySchedule() {
            const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            const scheduleGrid = document.getElementById('scheduleGrid');
            
            // Fetch weekly data from backend
            fetch('get_weekly_schedule.php')
                .then(response => response.json())
                .then(data => {
                    days.forEach(day => {
                        const dayData = data[day] || { booked: 0, capacity: <?php echo $daily_capacity; ?> };
                        const scheduleItem = document.createElement('div');
                        scheduleItem.className = 'schedule-item';
                        scheduleItem.innerHTML = `
                            <h4>${day}</h4>
                            <div class="schedule-slots">
                                <span class="slots-booked">${dayData.booked}/${dayData.capacity}</span>
                                <span class="slots-available">${dayData.capacity - dayData.booked} available</span>
                            </div>
                        `;
                        scheduleGrid.appendChild(scheduleItem);
                    });
                })
                .catch(error => {
                    console.error('Error loading schedule:', error);
                    // Fallback to default data
                    days.forEach(day => {
                        const scheduleItem = document.createElement('div');
                        scheduleItem.className = 'schedule-item';
                        scheduleItem.innerHTML = `
                            <h4>${day}</h4>
                            <div class="schedule-slots">
                                <span class="slots-booked">0/<?php echo $daily_capacity; ?></span>
                                <span class="slots-available"><?php echo $daily_capacity; ?> available</span>
                            </div>
                        `;
                        scheduleGrid.appendChild(scheduleItem);
                    });
                });
        }

        // Initialize charts with real data
        function initializeCharts() {
            // Vaccination Trend Chart
            const trendCtx = document.getElementById('vaccinationTrendChart').getContext('2d');
            
            fetch('get_vaccination_stats.php')
                .then(response => response.json())
                .then(data => {
                    new Chart(trendCtx, {
                        type: 'line',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Vaccinations',
                                data: data.values,
                                borderColor: 'rgba(46, 139, 87, 1)',
                                backgroundColor: 'rgba(46, 139, 87, 0.1)',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                });

            // Appointment Stats Chart
            const appointmentCtx = document.getElementById('appointmentStatsChart').getContext('2d');
            new Chart(appointmentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'Scheduled', 'Cancelled'],
                    datasets: [{
                        data: [<?php echo $stats['completed_appointments']; ?>, <?php echo $stats['today_appointments'] - $stats['completed_appointments']; ?>, 0],
                        backgroundColor: [
                            'rgba(46, 139, 87, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 99, 132, 0.8)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // Report Generation Functions
        function generateReport() {
            document.getElementById('generateReportModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeGenerateReportModal() {
            document.getElementById('generateReportModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        function toggleReportOptions() {
            const customRange = document.getElementById('customDateRange');
            const periodSelect = document.getElementById('reportPeriod');
            
            if (periodSelect.value === 'custom') {
                customRange.style.display = 'block';
            } else {
                customRange.style.display = 'none';
            }
        }

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            const generateReportModal = document.getElementById('generateReportModal');
            if (event.target === generateReportModal) {
                closeGenerateReportModal();
            }
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeGenerateReportModal();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeWeeklySchedule();
            initializeCharts();
            
            // Show section based on URL hash
            const hash = window.location.hash.substring(1);
            if (hash && document.getElementById(hash)) {
                showSection(hash);
            }
            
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