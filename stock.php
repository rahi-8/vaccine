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
    if (isset($_POST['add_stock'])) {
        // Add new stock
        $vaccine_type = trim($_POST['vaccine_type']);
        $quantity = intval($_POST['quantity']);
        $expiry_date = trim($_POST['expiry_date']);
        $batch_number = trim($_POST['batch_number']);
        $supplier = trim($_POST['supplier']);
        $reorder_level = intval($_POST['reorder_level']);
        
        $stmt = $conn->prepare("INSERT INTO vaccine_stock (vaccine_type, quantity, expiry_date, batch_number, supplier, reorder_level) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissii", $vaccine_type, $quantity, $expiry_date, $batch_number, $supplier, $reorder_level);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Vaccine stock added successfully!";
        } else {
            $_SESSION['error'] = "Error adding vaccine stock: " . $conn->error;
        }
        header("Location: stock.php");
        exit();
    }
    
    if (isset($_POST['update_stock'])) {
        // Update stock quantity
        $stock_id = intval($_POST['stock_id']);
        $quantity = intval($_POST['quantity']);
        
        $stmt = $conn->prepare("UPDATE vaccine_stock SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $quantity, $stock_id);
        $stmt->execute();
        header("Location: stock.php");
        exit();
    }
    
    if (isset($_POST['delete_stock'])) {
        // Delete stock
        $stock_id = intval($_POST['stock_id']);
        $stmt = $conn->prepare("DELETE FROM vaccine_stock WHERE id = ?");
        $stmt->bind_param("i", $stock_id);
        $stmt->execute();
        header("Location: stock.php");
        exit();
    }
}

// Get all vaccine stock
$stock_data = [];
$result = $conn->query("SELECT * FROM vaccine_stock ORDER BY vaccine_type");
if ($result) {
    $stock_data = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management - VaccineTrack</title>
    <link rel="stylesheet" href="center.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Stock specific styles */
        .stock-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .stock-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .vaccine-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .vaccine-header {
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .vaccine-header.polio {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }

        .vaccine-header.typhoid {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }

        .vaccine-header.influenza {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }

        .stock-status {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .stock-status.adequate {
            background: rgba(255,255,255,0.2);
        }

        .stock-status.low {
            background: rgba(231, 76, 60, 0.8);
        }

        .stock-status.critical {
            background: rgba(192, 57, 43, 0.9);
        }

        .vaccine-info {
            padding: 20px;
        }

        .stock-level {
            text-align: center;
            margin-bottom: 15px;
        }

        .stock-count {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            display: block;
        }

        .stock-label {
            color: #7f8c8d;
            font-size: 14px;
        }

        .stock-details {
            border-top: 1px solid #ecf0f1;
            padding-top: 15px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .detail-item .label {
            color: #7f8c8d;
        }

        .detail-item .value {
            color: #2c3e50;
            font-weight: 500;
        }

        .vaccine-actions {
            padding: 15px 20px;
            background: #f8f9fa;
            display: flex;
            gap: 10px;
            border-top: 1px solid #e9ecef;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .analytics-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .chart-container {
            height: 300px;
            margin-top: 15px;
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
                <span>Stock Management</span>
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
            <li class="mobile-menu-item active">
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
                <li class="menu-item active">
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
            <!-- Stock Management Section -->
            <section id="stock-management" class="content-section active">
                <div class="section-header">
                    <h1>Vaccine Stock Management</h1>
                    <p>Track and manage your vaccine inventory</p>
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

                <div class="stock-controls">
                    <button class="btn btn-primary" onclick="openAddStockModal()">
                        <i class="fas fa-plus"></i> Add New Stock
                    </button>
                    
                </div>

                <div class="stock-grid">
                    <?php if (!empty($stock_data)): ?>
                        <?php foreach($stock_data as $stock): ?>
                            <?php
                            // Determine status and class
                            $status = 'adequate';
                            $status_class = 'adequate';
                            if ($stock['quantity'] <= $stock['reorder_level'] * 0.3) {
                                $status = 'critical';
                                $status_class = 'critical';
                            } elseif ($stock['quantity'] <= $stock['reorder_level']) {
                                $status = 'low';
                                $status_class = 'low';
                            }
                            
                            // Determine header class based on vaccine type
                            $header_class = strtolower($stock['vaccine_type']);
                            ?>
                            <div class="vaccine-card">
                                <div class="vaccine-header <?php echo $header_class; ?>">
                                    <h3><?php echo htmlspecialchars($stock['vaccine_type']); ?> Vaccine</h3>
                                    <span class="stock-status <?php echo $status_class; ?>">
                                        <?php echo ucfirst($status); ?> Stock
                                    </span>
                                </div>
                                <div class="vaccine-info">
                                    <div class="stock-level">
                                        <span class="stock-count"><?php echo $stock['quantity']; ?></span>
                                        <span class="stock-label">Doses Available</span>
                                    </div>
                                    <div class="stock-details">
                                        <div class="detail-item">
                                            <span class="label">Expiry Date:</span>
                                            <span class="value"><?php echo $stock['expiry_date']; ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="label">Batch Number:</span>
                                            <span class="value"><?php echo htmlspecialchars($stock['batch_number']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="label">Reorder Level:</span>
                                            <span class="value"><?php echo $stock['reorder_level']; ?> doses</span>
                                        </div>
                                        <?php if (!empty($stock['supplier'])): ?>
                                        <div class="detail-item">
                                            <span class="label">Supplier:</span>
                                            <span class="value"><?php echo htmlspecialchars($stock['supplier']); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="vaccine-actions">
                                    <button class="btn btn-sm btn-warning" onclick="updateStock(<?php echo $stock['id']; ?>, '<?php echo $stock['vaccine_type']; ?>')">
                                        <i class="fas fa-edit"></i> Update
                                    </button>
                                    <?php if ($status === 'low' || $status === 'critical'): ?>
                                    <button class="btn btn-sm btn-primary" onclick="reorderStock('<?php echo $stock['vaccine_type']; ?>')">
                                        <i class="fas fa-shopping-cart"></i> Reorder
                                    </button>
                                    <?php endif; ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this stock?')">
                                        <input type="hidden" name="stock_id" value="<?php echo $stock['id']; ?>">
                                        <input type="hidden" name="delete_stock">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-stock" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-vial" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                            <h3>No Vaccine Stock Available</h3>
                            <p>Add your first vaccine stock to get started</p>
                            <button class="btn btn-primary" onclick="openAddStockModal()">
                                <i class="fas fa-plus"></i> Add First Stock
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Stock Analytics -->
                <?php if (!empty($stock_data)): ?>
                <div class="analytics-section">
                    <h3>Stock Usage Analytics</h3>
                    <div class="chart-container">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <!-- Add Stock Modal -->
    <div id="addStockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Vaccine Stock</h3>
                <span class="close" onclick="closeAddStockModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="addStockForm">
                    <div class="form-group">
                        <label for="vaccine_type">Vaccine Type:</label>
                        <select id="vaccine_type" name="vaccine_type" required>
                            <option value="">Select Vaccine</option>
                            <option value="Polio">Polio Vaccine</option>
                            <option value="Typhoid">Typhoid Vaccine</option>
                            <option value="Influenza">Influenza Vaccine</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" min="1" placeholder="Enter quantity" required>
                    </div>
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date:</label>
                        <input type="date" id="expiry_date" name="expiry_date" required>
                    </div>
                    <div class="form-group">
                        <label for="batch_number">Batch Number:</label>
                        <input type="text" id="batch_number" name="batch_number" placeholder="Enter batch number" required>
                    </div>
                    <div class="form-group">
                        <label for="supplier">Supplier:</label>
                        <input type="text" id="supplier" name="supplier" placeholder="Enter supplier name">
                    </div>
                    <div class="form-group">
                        <label for="reorder_level">Reorder Level:</label>
                        <input type="number" id="reorder_level" name="reorder_level" min="1" value="50" placeholder="Enter reorder level" required>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeAddStockModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary" name="add_stock">Add Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Stock Modal -->
    <div id="updateStockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Stock Quantity</h3>
                <span class="close" onclick="closeUpdateStockModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="updateStockForm">
                    <input type="hidden" id="update_stock_id" name="stock_id">
                    <input type="hidden" name="update_stock">
                    <div class="form-group">
                        <label for="update_quantity">New Quantity:</label>
                        <input type="number" id="update_quantity" name="quantity" min="0" required>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeUpdateStockModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Stock</button>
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
        function openAddStockModal() {
            document.getElementById('addStockModal').style.display = 'block';
            // Set default expiry date to tomorrow
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            document.getElementById('expiry_date').valueAsDate = tomorrow;
        }

        function closeAddStockModal() {
            document.getElementById('addStockModal').style.display = 'none';
            document.getElementById('addStockForm').reset();
        }

        function openUpdateStockModal(stockId, currentQuantity) {
            document.getElementById('update_stock_id').value = stockId;
            document.getElementById('update_quantity').value = currentQuantity;
            document.getElementById('updateStockModal').style.display = 'block';
        }

        function closeUpdateStockModal() {
            document.getElementById('updateStockModal').style.display = 'none';
            document.getElementById('updateStockForm').reset();
        }

        // Stock management functions
        function updateStock(stockId, vaccineType) {
            // Get current quantity from the card
            const card = document.querySelector(`[onclick="updateStock(${stockId}, '${vaccineType}')"]`).closest('.vaccine-card');
            const currentQuantity = card.querySelector('.stock-count').textContent;
            openUpdateStockModal(stockId, currentQuantity);
        }

        function reorderStock(vaccineType) {
            const reorderQuantity = prompt(`Enter reorder quantity for ${vaccineType} vaccine:`, 100);
            if (reorderQuantity !== null && !isNaN(reorderQuantity)) {
                alert(`Reorder request for ${reorderQuantity} doses of ${vaccineType} vaccine has been sent to supplier`);
            }
        }

        function exportStockData() {
            alert('Stock data exported successfully as CSV file');
            // In a real application, this would generate and download a CSV file
        }

        // Initialize stock chart
        function initializeStockChart() {
            const stockCtx = document.getElementById('stockChart');
            if (!stockCtx) return;
            
            // Destroy existing chart if it exists
            if (window.stockChartInstance) {
                window.stockChartInstance.destroy();
            }
            
            // Get data from PHP
            const stockData = <?php echo json_encode($stock_data); ?>;
            
            const labels = stockData.map(item => item.vaccine_type);
            const quantities = stockData.map(item => item.quantity);
            const reorderLevels = stockData.map(item => item.reorder_level);
            
            window.stockChartInstance = new Chart(stockCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Current Stock',
                            data: quantities,
                            backgroundColor: [
                                'rgba(46, 139, 87, 0.7)',
                                'rgba(23, 162, 184, 0.7)',
                                'rgba(255, 193, 7, 0.7)'
                            ],
                            borderColor: [
                                'rgba(46, 139, 87, 1)',
                                'rgba(23, 162, 184, 1)',
                                'rgba(255, 193, 7, 1)'
                            ],
                            borderWidth: 1
                        },
                        {
                            label: 'Reorder Level',
                            data: reorderLevels,
                            type: 'line',
                            borderColor: 'rgba(220, 53, 69, 1)',
                            borderWidth: 2,
                            fill: false,
                            pointStyle: 'line'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Doses'
                            }
                        }
                    },
                    plugins: {
                        title: {
                            display: true,
                            text: 'Vaccine Stock Levels'
                        }
                    }
                }
            });
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.getElementsByClassName('modal');
            for (let modal of modals) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        }

        // Close with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAddStockModal();
                closeUpdateStockModal();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeStockChart();
            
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