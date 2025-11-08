<!-- authority.php -->
<?php
session_start();

// Check if authority is logged in
if (!isset($_SESSION['authority_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "vaccine_registration");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get authority information
$authority_id = $_SESSION['authority_id'];
$authority_name = $_SESSION['authority_fullname'];
$authority_region = $_SESSION['authority_region'];

// Fetch dashboard statistics
// Total vaccines in authority's region
$total_vaccines_query = "SELECT SUM(total_vaccines) as total FROM vaccine_centers WHERE region = ?";
$stmt = $conn->prepare($total_vaccines_query);
$stmt->bind_param("s", $authority_region);
$stmt->execute();
$total_vaccines_result = $stmt->get_result();
$total_vaccines = $total_vaccines_result->fetch_assoc()['total'] ?? 0;

// Total distributed vaccines
$distributed_query = "SELECT SUM(distributed_vaccines) as distributed FROM vaccine_centers WHERE region = ?";
$stmt = $conn->prepare($distributed_query);
$stmt->bind_param("s", $authority_region);
$stmt->execute();
$distributed_result = $stmt->get_result();
$distributed_vaccines = $distributed_result->fetch_assoc()['distributed'] ?? 0;

// Total wastage
$wastage_query = "SELECT SUM(wastage_count) as wastage FROM vaccine_centers WHERE region = ?";
$stmt = $conn->prepare($wastage_query);
$stmt->bind_param("s", $authority_region);
$stmt->execute();
$wastage_result = $stmt->get_result();
$total_wastage = $wastage_result->fetch_assoc()['wastage'] ?? 0;

// Total centers
$centers_query = "SELECT COUNT(*) as centers FROM vaccine_centers WHERE region = ?";
$stmt = $conn->prepare($centers_query);
$stmt->bind_param("s", $authority_region);
$stmt->execute();
$centers_result = $stmt->get_result();
$total_centers = $centers_result->fetch_assoc()['centers'] ?? 0;

// Recent distributions
$recent_distributions_query = "SELECT vd.vaccine_type, vd.quantity, vd.distribution_date, vc.center_name 
                              FROM vaccine_distribution vd 
                              JOIN vaccine_centers vc ON vd.center_id = vc.id 
                              WHERE vd.authority_id = ? 
                              ORDER BY vd.created_at DESC 
                              LIMIT 5";
$stmt = $conn->prepare($recent_distributions_query);
$stmt->bind_param("i", $authority_id);
$stmt->execute();
$recent_distributions = $stmt->get_result();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authorities Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --dark-bg: #343a40;
            --text-color: #333;
            --border-color: #dee2e6;
        }

        [data-theme="dark"] {
            --primary-color: #3498db;
            --secondary-color: #ecf0f1;
            --light-bg: #1a1a1a;
            --dark-bg: #2d2d2d;
            --text-color: #f5f5f5;
            --border-color: #444;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background: var(--dark-bg);
            color: white;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu li.active a {
            background: var(--primary-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .theme-toggle {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 20px;
            padding: 5px;
            border-radius: 50%;
            transition: background 0.3s;
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.1);
        }

        .hamburger {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* Main Content */
        .main-content {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        header h1 {
            color: var(--secondary-color);
            margin-bottom: 30px;
            font-size: 2.5rem;
        }

        /* Overview Cards */
        .overview-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid var(--primary-color);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: var(--secondary-color);
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .card p {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .card:nth-child(2) { border-left-color: var(--success-color); }
        .card:nth-child(3) { border-left-color: var(--danger-color); }
        .card:nth-child(4) { border-left-color: var(--warning-color); }

        /* Quick Links */
        .quick-links {
            margin-bottom: 40px;
        }

        .quick-links h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .link-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-color);
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .link-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Recent Activity */
        .recent-activity {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .recent-activity h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
        }

        .activity-table th,
        .activity-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .activity-table th {
            background: var(--light-bg);
            color: var(--secondary-color);
            font-weight: 600;
        }

        /* Dark mode styles */
        [data-theme="dark"] .card,
        [data-theme="dark"] .link-card,
        [data-theme="dark"] .recent-activity {
            background: var(--dark-bg);
            color: var(--text-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: var(--dark-bg);
                flex-direction: column;
                gap: 0;
            }

            .nav-menu.show {
                display: flex;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-menu a {
                display: block;
                padding: 15px 20px;
                border-radius: 0;
            }

            .main-content {
                padding: 20px;
            }

            .overview-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="logo">HealthHub</div>
        <div class="hamburger" id="hamburger">&#9776;</div>
        <ul class="nav-menu" id="nav-menu">
            <li class="active"><a href="#">Dashboard</a></li>
            <li><a href="vaccine-distribution.php">Vaccine Distribution</a></li>
            <li><a href="monitor_wastage.php">Monitor Wastage</a></li>
            <li><a href="analyze_data.php">Analyze Data</a></li>
        </ul>
        <div class="user-info">
            <button class="theme-toggle" id="themeToggle">
                <span id="sunIcon">☀️</span>
                <span id="moonIcon" style="display: none;">🌙</span>
            </button>
            <span>Welcome, <?php echo htmlspecialchars($authority_name); ?> (<?php echo htmlspecialchars($authority_region); ?>)</span>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <header>
            <h1>Authorities Dashboard</h1>
            <p>Region: <?php echo htmlspecialchars($authority_region); ?></p>
        </header>

        <!-- Overview Cards -->
        <section class="overview-cards">
            <div class="card">
                <h3>Total Vaccines</h3>
                <p><?php echo number_format($total_vaccines); ?></p>
            </div>
            <div class="card">
                <h3>Distributed</h3>
                <p><?php echo number_format($distributed_vaccines); ?></p>
            </div>
            <div class="card">
                <h3>Wastage</h3>
                <p><?php echo number_format($total_wastage); ?></p>
            </div>
            <div class="card">
                <h3>Centers</h3>
                <p><?php echo number_format($total_centers); ?></p>
            </div>
        </section>

        <!-- Quick Links -->
        <section class="quick-links">
            <h2>Quick Access</h2>
            <div class="links">
                <a href="vaccine_distribution.php" class="link-card">
                    <h3>Vaccine Distribution</h3>
                    <p>Manage vaccine allocation to centers</p>
                </a>
                <a href="monitor_wastage.php" class="link-card">
                    <h3>Monitor Wastage</h3>
                    <p>Track and analyze vaccine wastage</p>
                </a>
                <a href="analyze_data.php" class="link-card">
                    <h3>Analyze Data</h3>
                    <p>View reports and analytics</p>
                </a>
            </div>
        </section>

        <!-- Recent Activity -->
        <section class="recent-activity">
            <h2>Recent Distributions</h2>
            <?php if ($recent_distributions->num_rows > 0): ?>
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>Vaccine Type</th>
                            <th>Quantity</th>
                            <th>Center</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($distribution = $recent_distributions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($distribution['vaccine_type']); ?></td>
                            <td><?php echo number_format($distribution['quantity']); ?></td>
                            <td><?php echo htmlspecialchars($distribution['center_name']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($distribution['distribution_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No recent distributions found.</p>
            <?php endif; ?>
        </section>
    </main>

    <script>
        // Hamburger menu toggle
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('show');
        });

        // Highlight active menu item
        const navItems = document.querySelectorAll('.nav-menu li');
        navItems.forEach(item => {
            item.addEventListener('click', () => {
                navItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
            });
        });

        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');

        // Check for saved theme preference
        const currentTheme = localStorage.getItem('theme') || 'light';
        if (currentTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'inline';
        }

        themeToggle.addEventListener('click', () => {
            if (document.documentElement.getAttribute('data-theme') === 'light') {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'inline';
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
                sunIcon.style.display = 'inline';
                moonIcon.style.display = 'none';
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('show');
            }
        });
    </script>
</body>
</html>