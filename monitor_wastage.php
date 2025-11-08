<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Wastage</title>
    <link rel="stylesheet" href="monitor_wastage.css">
</head>
<body>
    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="logo">HealthHub</div>
        <div class="hamburger" id="hamburger">&#9776;</div>
        <ul class="nav-menu" id="nav-menu">
            <li><a href="authorities.html">Dashboard</a></li>
            <li><a href="vaccine_distribution.html">Vaccine Distribution</a></li>
            <li class="active"><a href="#">Monitor Wastage</a></li>
            <li><a href="analyze_data.html">Analyze Data</a></li>
        </ul>
        <div class="user-info">Welcome, Authority</div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <header>
            <h1>Monitor Vaccine Wastage</h1>
        </header>

        <!-- Filter Section -->
        <section class="filter-section">
            <div class="filter-item">
                <label for="center">Center:</label>
                <select id="center">
                    <option value="">All Centers</option>
                    <option value="center1">Center 1</option>
                    <option value="center2">Center 2</option>
                </select>
            </div>
            <div class="filter-item">
                <label for="vaccine">Vaccine Type:</label>
                <select id="vaccine">
                    <option value="">All Vaccines</option>
                    <option value="pfizer">Pfizer</option>
                    <option value="moderna">Moderna</option>
                    <option value="astrazeneca">AstraZeneca</option>
                </select>
            </div>
            <div class="filter-item">
                <label for="date">Date:</label>
                <input type="date" id="date">
            </div>
            <button class="filter-btn">Filter</button>
        </section>

        <!-- Search Section -->
        <section class="search-section">
            <input type="text" placeholder="Search by center or vaccine..." id="search">
        </section>

        <!-- Wastage Table -->
        <section class="wastage-table">
            <table>
                <thead>
                    <tr>
                        <th>Center Name</th>
                        <th>Vaccine Type</th>
                        <th>Total Stock</th>
                        <th>Wasted Quantity</th>
                        <th>Reason</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Center 1</td>
                        <td>Pfizer</td>
                        <td>500</td>
                        <td>10</td>
                        <td>Expired</td>
                        <td>
                            <button class="action-btn edit">Edit</button>
                            <button class="action-btn delete">Delete</button>
                        </td>
                    </tr>
                    <tr>
                        <td>Center 2</td>
                        <td>Moderna</td>
                        <td>300</td>
                        <td>5</td>
                        <td>Damaged</td>
                        <td>
                            <button class="action-btn edit">Edit</button>
                            <button class="action-btn delete">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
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
    </script>
</body>
</html>
